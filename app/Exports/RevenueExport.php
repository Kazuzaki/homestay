<?php

namespace App\Exports;

use App\Models\Payment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RevenueExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        return Payment::with(['booking.room.homestay', 'booking.user'])
            ->where('status', 'success')
            ->whereBetween('paid_at', [$this->startDate, $this->endDate])
            ->orderBy('paid_at', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Mã giao dịch',
            'Mã đặt phòng',
            'Khách hàng',
            'Email',
            'Số điện thoại',
            'Homestay',
            'Loại thanh toán',
            'Số tiền',
            'Ngày thanh toán',
        ];
    }

    public function map($payment): array
    {
        return [
            $payment->transaction_id,
            $payment->booking->booking_code,
            $payment->booking->user->name,
            $payment->booking->user->email,
            $payment->booking->user->phone,
            $payment->booking->room->homestay->name,
            $this->getPaymentTypeLabel($payment->payment_type),
            number_format($payment->amount, 0, ',', '.') . ' VNĐ',
            $payment->paid_at->format('d/m/Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    private function getPaymentTypeLabel($type)
    {
        $labels = [
            'deposit' => 'Đặt cọc',
            'full' => 'Thanh toán đủ',
            'remaining' => 'Thanh toán còn lại',
        ];
        return $labels[$type] ?? $type;
    }
}

// app/Exports/BookingsExport.php
namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BookingsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        return Booking::with(['user', 'room.homestay', 'room.roomType'])
            ->whereBetween('created_at', [$this->startDate, $this->endDate])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Mã đặt phòng',
            'Khách hàng',
            'Email',
            'Số điện thoại',
            'Homestay',
            'Loại phòng',
            'Số phòng',
            'Check-in',
            'Check-out',
            'Số đêm',
            'Số khách',
            'Tổng tiền',
            'Trạng thái đặt phòng',
            'Trạng thái thanh toán',
            'Ngày đặt',
        ];
    }

    public function map($booking): array
    {
        return [
            $booking->booking_code,
            $booking->user->name,
            $booking->user->email,
            $booking->user->phone,
            $booking->room->homestay->name,
            $booking->room->roomType->name,
            $booking->room->room_number,
            $booking->check_in->format('d/m/Y'),
            $booking->check_out->format('d/m/Y'),
            $booking->getTotalNights(),
            $booking->guests,
            number_format($booking->total_price, 0, ',', '.') . ' VNĐ',
            $this->getBookingStatusLabel($booking->booking_status),
            $this->getPaymentStatusLabel($booking->payment_status),
            $booking->created_at->format('d/m/Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    private function getBookingStatusLabel($status)
    {
        $labels = [
            'pending' => 'Chờ xác nhận',
            'confirmed' => 'Đã xác nhận',
            'checked_in' => 'Đã check-in',
            'checked_out' => 'Đã check-out',
            'cancelled' => 'Đã hủy',
        ];
        return $labels[$status] ?? $status;
    }

    private function getPaymentStatusLabel($status)
    {
        $labels = [
            'pending' => 'Chưa thanh toán',
            'deposit_paid' => 'Đã đặt cọc',
            'fully_paid' => 'Đã thanh toán đủ',
            'refunded' => 'Đã hoàn tiền',
        ];
        return $labels[$status] ?? $status;
    }
}