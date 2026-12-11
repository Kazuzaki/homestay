<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;

class VNPayService
{
    public function createPaymentAndRedirect(Booking $booking)
    {
        if ($booking->payment_status === 'fully_paid') {
            abort(403, 'Booking đã thanh toán');
        }

        if ($booking->payment_status === 'deposit_paid') {
            $amount = $booking->getRemainingAmount();
            $paymentType = 'remaining';
        } elseif ($booking->payment_type === '50_percent') {
            $amount = $booking->deposit_amount;
            $paymentType = 'deposit';
        } else {
            $amount = $booking->total_price;
            $paymentType = 'full';
        }

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'transaction_id' => 'TXN' . time() . rand(1000, 9999),
            'amount' => $amount,
            'payment_method' => 'vnpay',
            'payment_type' => $paymentType,
            'status' => 'pending'
        ]);

        Log::info('💳 Payment created', [
            'payment_id' => $payment->id,
            'transaction_id' => $payment->transaction_id,
            'amount' => $amount
        ]);

        return $this->generateVNPayUrl($booking, $payment, $amount);
    }

    private function generateVNPayUrl($booking, $payment, $amount)
    {
        $vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
        $vnp_Returnurl = route('payments.vnpay.return');
        $vnp_TmnCode = config('services.vnpay.tmn_code');
        $vnp_HashSecret = config('services.vnpay.hash_secret');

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

        Log::info('🔐 VNPay Input Data BEFORE sort', $inputData);

        ksort($inputData);

        Log::info('🔐 VNPay Input Data AFTER sort', $inputData);

        $query = "";
        $i = 0;
        $hashdata = "";
        
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }

        $vnp_Url = $vnp_Url . "?" . $query;
        
        if (isset($vnp_HashSecret)) {
            $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
            $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
        }

        Log::info('🔐 VNPay Hash Data', [
            'hashdata' => $hashdata,
            'secure_hash' => $vnpSecureHash ?? 'N/A'
        ]);

        Log::info('🌐 VNPay Final URL', [
            'url' => $vnp_Url
        ]);

        return $vnp_Url;
    }

    /**
     *  LẤY IP CLIENT 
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
     */
    public function handleReturn($request)
    {
        $vnp_HashSecret = config('services.vnpay.hash_secret');
        $inputData = $request->all();
        
        $vnp_SecureHash = $inputData['vnp_SecureHash'] ?? '';
        unset($inputData['vnp_SecureHash']);
        unset($inputData['vnp_SecureHashType']);
        
        ksort($inputData);
        
        $hashData = "";
        $i = 0;
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }
        
        $secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);
        
        Log::info('🔍 VNPay Return', [
            'input_data' => $inputData,
            'calculated_hash' => $secureHash,
            'received_hash' => $vnp_SecureHash,
            'hash_valid' => $secureHash === $vnp_SecureHash
        ]);
        
        return [
            'valid' => $secureHash === $vnp_SecureHash,
            'data' => $inputData
        ];
    }
}