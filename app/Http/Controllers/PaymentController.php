<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Hiển thị trang thanh toán
     */
    public function create($bookingId)
    {
        $booking = Booking::with(['room.homestay', 'room.roomType'])
            ->where('user_id', auth()->id())
            ->findOrFail($bookingId);

        if ($booking->payment_status === 'fully_paid') {
            return redirect()->route('bookings.show', $bookingId)
                ->with('info', 'Đơn đặt phòng đã được thanh toán đầy đủ!');
        }

        return view('payments.create', compact('booking'));
    }

    /**
     * Tạo payment và đến VNPay
     */
    public function createPayment(Request $request)
    {
        Log::info('💳 PAYMENT CREATE START', [
            'user_id' => auth()->id(),
            'request' => $request->all()
        ]);

        try {
            $request->validate([
                'booking_id' => 'required|exists:bookings,id',
                'payment_type' => 'required|in:deposit,full,remaining'
            ]);

            $booking = Booking::where('user_id', auth()->id())
                ->findOrFail($request->booking_id);

            if ($booking->payment_status == 'fully_paid') {
                return back()->with('error', 'Đơn hàng này đã được thanh toán đầy đủ');
            }

            $amount = match($request->payment_type) {
                'deposit' => $booking->deposit_amount,
                'full' => $booking->total_price,
                'remaining' => $booking->getRemainingAmount(),
                default => 0
            };

            if ($amount <= 0) {
                return back()->with('error', 'Số tiền thanh toán không hợp lệ.');
            }

            Log::info('💰 Payment amount', [
                'payment_type' => $request->payment_type,
                'amount' => $amount
            ]);

            $payment = Payment::create([
                'booking_id' => $booking->id,
                'transaction_id' => 'TXN' . time() . rand(1000, 9999),
                'amount' => $amount,
                'payment_method' => 'vnpay',
                'payment_type' => $request->payment_type,
                'status' => 'pending'
            ]);

            Log::info('✅ Payment created', [
                'payment_id' => $payment->id,
                'transaction_id' => $payment->transaction_id
            ]);

            $vnpayUrl = $this->generateVNPayUrl($booking, $payment, $amount);

            Log::info('🚀 Redirecting to VNPay', ['url' => $vnpayUrl]);

            return redirect()->away($vnpayUrl);

        } catch (\Exception $e) {
            Log::error('❌ Payment creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Tạo URL VNPay
     */
    private function generateVNPayUrl($booking, $payment, $amount)
    {
        $vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
        $vnp_Returnurl = route('payments.vnpay.return');
        $vnp_TmnCode = config('services.vnpay.tmn_code');
        $vnp_HashSecret = config('services.vnpay.hash_secret');

        if (!$vnp_TmnCode || !$vnp_HashSecret) {
            throw new \Exception('Cấu hình VNPay chưa đầy đủ');
        }

        $vnp_IpAddr = $this->getClientIp();
        $vnp_Amount = intval($amount) * 100;

        $inputData = [
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $vnp_TmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => "vn",
            "vnp_OrderInfo" => "Thanh toan don hang " . $booking->booking_code,
            "vnp_OrderType" => "billpayment",
            "vnp_ReturnUrl" => $vnp_Returnurl,
            "vnp_TxnRef" => $payment->transaction_id,
        ];

        $inputData = array_filter($inputData, function($value) {
            return $value !== null && $value !== '';
        });

        ksort($inputData);

        $hashdata = http_build_query($inputData, '', '&');
        $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
        
        $vnp_Url = $vnp_Url . "?" . $hashdata . '&vnp_SecureHash=' . $vnpSecureHash;

        Log::info('✅ VNPay URL created', ['url' => $vnp_Url]);

        return $vnp_Url;
    }

    /**
     * Lấy IP client
     */
    private function getClientIp()
    {
        $ipaddress = '';
        
        if (isset($_SERVER['HTTP_CLIENT_IP'])) {
            $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
        } else if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else if (isset($_SERVER['HTTP_X_FORWARDED'])) {
            $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
        } else if (isset($_SERVER['HTTP_FORWARDED_FOR'])) {
            $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
        } else if (isset($_SERVER['HTTP_FORWARDED'])) {
            $ipaddress = $_SERVER['HTTP_FORWARDED'];
        } else if (isset($_SERVER['REMOTE_ADDR'])) {
            $ipaddress = $_SERVER['REMOTE_ADDR'];
        } else {
            $ipaddress = '127.0.0.1';
        }

        if (strpos($ipaddress, ',') !== false) {
            $ipaddress = explode(',', $ipaddress)[0];
        }

        if (!filter_var($ipaddress, FILTER_VALIDATE_IP)) {
            $ipaddress = '127.0.0.1';
        }

        return trim($ipaddress);
    }

    /**
     * Xử lý callback từ VNPay
     */
    public function vnpayReturn(Request $request)
    {
        Log::info('🔙 VNPay Return', ['params' => $request->all()]);

        try {
            $vnp_HashSecret = config('services.vnpay.hash_secret');
            $vnp_SecureHash = $request->vnp_SecureHash;
            
            $inputData = [];
            foreach ($request->all() as $key => $value) {
                if (substr($key, 0, 4) == "vnp_") {
                    $inputData[$key] = $value;
                }
            }
            
            unset($inputData['vnp_SecureHash']);
            ksort($inputData);
            
            $hashData = "";
            $i = 0;
            foreach ($inputData as $key => $value) {
                if ($i == 1) {
                    $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode($value);
                } else {
                    $hashData = $hashData . urlencode($key) . "=" . urlencode($value);
                    $i = 1;
                }
            }

            $secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);
            
            if ($secureHash !== $vnp_SecureHash) {
                Log::error('❌ Invalid VNPay signature');
                return view('payments.failed', [
                    'booking' => null,
                    'error' => 'Chữ ký không hợp lệ. Giao dịch có thể bị giả mạo.'
                ]);
            }

            Log::info('✅ VNPay signature valid');

            $payment = Payment::where('transaction_id', $request->vnp_TxnRef)->first();
            
            if (!$payment) {
                Log::error('❌ Payment not found', ['transaction_id' => $request->vnp_TxnRef]);
                return view('payments.failed', [
                    'booking' => null,
                    'error' => 'Không tìm thấy giao dịch.'
                ]);
            }

            $booking = $payment->booking;

            DB::beginTransaction();

            if ($request->vnp_ResponseCode == '00') {
                // THÀNH CÔNG
                $payment->update([
                    'status' => 'success',
                    'paid_at' => now(),
                    'vnpay_response' => json_encode($request->all())
                ]);

                // Cập nhật booking status
                if ($payment->payment_type == 'deposit') {
                    $booking->update([
                        'payment_status' => 'deposit_paid',
                        'booking_status' => 'confirmed'
                    ]);
                } else {
                    $booking->update([
                        'payment_status' => 'fully_paid',
                        'booking_status' => 'confirmed'
                    ]);
                }

                DB::commit();

                Log::info('✅ Payment successful', [
                    'payment_id' => $payment->id,
                    'booking_id' => $booking->id
                ]);

                return view('payments.success', [
                    'booking' => $booking->load('room.homestay'),
                    'payment' => $payment
                ]);

            } else {
                // THẤT BẠI
                $payment->update([
                    'status' => 'failed',
                    'vnpay_response' => json_encode($request->all())
                ]);

                DB::commit();

                Log::warning('⚠️ Payment failed', [
                    'payment_id' => $payment->id,
                    'response_code' => $request->vnp_ResponseCode
                ]);

                $errorMessage = $this->getVNPayResponseMessage($request->vnp_ResponseCode);

                return view('payments.failed', [
                    'booking' => $booking,
                    'error' => $errorMessage
                ]);
            }

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('❌ VNPay return error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return view('payments.failed', [
                'booking' => null,
                'error' => 'Có lỗi xảy ra khi xử lý thanh toán: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Lấy message lỗi VNPay
     */
    private function getVNPayResponseMessage($responseCode)
    {
        $messages = [
            '00' => 'Giao dịch thành công',
            '07' => 'Trừ tiền thành công. Giao dịch bị nghi ngờ.',
            '09' => 'Thẻ/Tài khoản chưa đăng ký dịch vụ InternetBanking.',
            '10' => 'Xác thực thông tin thẻ/tài khoản không đúng quá 3 lần',
            '11' => 'Đã hết hạn chờ thanh toán.',
            '12' => 'Thẻ/Tài khoản bị khóa.',
            '13' => 'Nhập sai mật khẩu xác thực giao dịch (OTP).',
            '24' => 'Khách hàng hủy giao dịch',
            '51' => 'Tài khoản không đủ số dư.',
            '65' => 'Tài khoản đã vượt quá hạn mức giao dịch trong ngày.',
            '75' => 'Ngân hàng thanh toán đang bảo trì.',
            '79' => 'Nhập sai mật khẩu thanh toán quá số lần quy định.',
            '99' => 'Các lỗi khác'
        ];

        return $messages[$responseCode] ?? 'Giao dịch thất bại';
    }
}