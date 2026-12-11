<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Homestay;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Xác định khoảng thời gian
        $dateRange = $this->getDateRange($request);
        $fromDate = $dateRange['from'];
        $toDate = $dateRange['to'];

        // Thống kê chính
        $report = [
            'total_revenue' => Payment::where('status', 'success')
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->sum('amount'),
            'total_bookings' => Booking::whereBetween('created_at', [$fromDate, $toDate])
                ->count(),
            'new_customers' => User::where('role', 'customer')
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->count(),
            'average_booking' => 0,
            'cancelled_bookings' => Booking::where('booking_status', 'cancelled')
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->count(),
            'completed_bookings' => Booking::where('booking_status', 'checked_out')
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->count(),
        ];

        if ($report['total_bookings'] > 0) {
            $report['average_booking'] = $report['total_revenue'] / $report['total_bookings'];
        }

        // Dữ liệu biểu đồ
        $chartData = $this->getChartData($fromDate, $toDate, $request->period);

        // Top Homestays
        $topHomestays = DB::table('bookings')
            ->join('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->join('homestays', 'rooms.homestay_id', '=', 'homestays.id')
            ->join('payments', 'bookings.id', '=', 'payments.booking_id')
            ->whereBetween('bookings.created_at', [$fromDate, $toDate])
            ->where('payments.status', 'success')
            ->select(
                'homestays.id',
                'homestays.name as homestay_name',
                DB::raw('SUM(payments.amount) as revenue'),
                DB::raw('COUNT(DISTINCT bookings.id) as bookings_count')
            )
            ->groupBy('homestays.id', 'homestays.name')
            ->orderByDesc('revenue')
            ->limit(10)
            ->get();

        // Top Customers
        $topCustomers = User::where('role', 'customer')
            ->whereHas('bookings', function($query) use ($fromDate, $toDate) {
                $query->whereBetween('created_at', [$fromDate, $toDate]);
            })
            ->withSum(['bookings as total_spent' => function($query) use ($fromDate, $toDate) {
                $query->whereBetween('created_at', [$fromDate, $toDate]);
            }], 'total_price')
            ->withCount(['bookings as bookings_count' => function($query) use ($fromDate, $toDate) {
                $query->whereBetween('created_at', [$fromDate, $toDate]);
            }])
            ->having('total_spent', '>', 0)
            ->orderByDesc('total_spent')
            ->limit(10)
            ->get();

        // Thống kê doanh thu theo từng homestay
        $homestayRevenue = DB::table('bookings')
            ->join('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->join('homestays', 'rooms.homestay_id', '=', 'homestays.id')
            ->join('payments', 'bookings.id', '=', 'payments.booking_id')
            ->whereBetween('bookings.created_at', [$fromDate, $toDate])
            ->where('payments.status', 'success')
            ->select(
                'homestays.id',
                'homestays.name',
                'homestays.address',
                DB::raw('SUM(payments.amount) as total_revenue'),
                DB::raw('COUNT(DISTINCT bookings.id) as total_bookings'),
                DB::raw('AVG(payments.amount) as average_booking'),
                DB::raw('COUNT(DISTINCT bookings.user_id) as unique_customers')
            )
            ->groupBy('homestays.id', 'homestays.name', 'homestays.address')
            ->orderByDesc('total_revenue')
            ->get();

        $bookings = Booking::with(['user', 'room.homestay'])
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->latest()
            ->get();

        $homestays = Homestay::all();

        return view('admin.reports.index', compact(
            'report',
            'chartData',
            'topHomestays',
            'topCustomers',
            'homestayRevenue',
            'bookings',
            'homestays'
        ));
    }

    private function getDateRange(Request $request)
    {
        $period = $request->period ?? 'this_month';
        
        switch ($period) {
            case 'today':
                return [
                    'from' => now()->startOfDay(),
                    'to' => now()->endOfDay()
                ];
            
            case 'yesterday':
                return [
                    'from' => now()->subDay()->startOfDay(),
                    'to' => now()->subDay()->endOfDay()
                ];
            
            case 'this_week':
                return [
                    'from' => now()->startOfWeek(),
                    'to' => now()->endOfWeek()
                ];
            
            case 'last_week':
                return [
                    'from' => now()->subWeek()->startOfWeek(),
                    'to' => now()->subWeek()->endOfWeek()
                ];
            
            case 'this_month':
                return [
                    'from' => now()->startOfMonth(),
                    'to' => now()->endOfMonth()
                ];
            
            case 'last_month':
                return [
                    'from' => now()->subMonth()->startOfMonth(),
                    'to' => now()->subMonth()->endOfMonth()
                ];
            
            case 'this_year':
                return [
                    'from' => now()->startOfYear(),
                    'to' => now()->endOfYear()
                ];
            
            case 'last_year':
                return [
                    'from' => now()->subYear()->startOfYear(),
                    'to' => now()->subYear()->endOfYear()
                ];
            
            case 'custom':
                return [
                    'from' => $request->from_date 
                        ? Carbon::parse($request->from_date)->startOfDay() 
                        : now()->startOfMonth(),
                    'to' => $request->to_date 
                        ? Carbon::parse($request->to_date)->endOfDay() 
                        : now()->endOfDay()
                ];
            
            default:
                return [
                    'from' => now()->startOfMonth(),
                    'to' => now()->endOfMonth()
                ];
        }
    }

    private function getChartData($fromDate, $toDate, $period = null)
    {
        $chartData = [
            'labels' => [],
            'data' => []
        ];

        $start = Carbon::parse($fromDate);
        $end = Carbon::parse($toDate);
        $diffInDays = $start->diffInDays($end) + 1; // +1 để bao gồm cả ngày cuối

        // Xác định interval dựa trên khoảng thời gian hoặc period
        if ($period === 'today' || $diffInDays <= 1) {
            // Theo giờ cho 1 ngày
            for ($hour = 0; $hour < 24; $hour++) {
                $chartData['labels'][] = $hour . ':00';
                $hourStart = $start->copy()->setHour($hour)->setMinute(0)->setSecond(0);
                $hourEnd = $start->copy()->setHour($hour)->setMinute(59)->setSecond(59);
                
                $chartData['data'][] = Payment::where('status', 'success')
                    ->whereBetween('created_at', [$hourStart, $hourEnd])
                    ->sum('amount');
            }
        } elseif ($diffInDays <= 31) {
            // Theo ngày cho <= 31 ngày
            $current = $start->copy();
            while ($current->lte($end)) {
                $chartData['labels'][] = $current->format('d/m');
                
                $dayStart = $current->copy()->startOfDay();
                $dayEnd = $current->copy()->endOfDay();
                
                $chartData['data'][] = Payment::where('status', 'success')
                    ->whereBetween('created_at', [$dayStart, $dayEnd])
                    ->sum('amount');
                    
                $current->addDay();
            }
        } elseif ($diffInDays <= 90) {
            // Theo tuần cho <= 90 ngày
            $current = $start->copy()->startOfWeek();
            $weekNumber = 1;
            
            while ($current->lte($end)) {
                $weekEnd = $current->copy()->endOfWeek();
                
                // Không vượt quá ngày kết thúc
                if ($weekEnd->gt($end)) {
                    $weekEnd = $end->copy()->endOfDay();
                }
                
                // Không bắt đầu trước ngày đầu
                $weekStart = $current->copy();
                if ($weekStart->lt($start)) {
                    $weekStart = $start->copy()->startOfDay();
                }
                
                $chartData['labels'][] = $weekStart->format('d/m') . ' - ' . $weekEnd->format('d/m');
                $chartData['data'][] = Payment::where('status', 'success')
                    ->whereBetween('created_at', [$weekStart, $weekEnd])
                    ->sum('amount');
                    
                $current->addWeek();
                $weekNumber++;
            }
        } else {
            // Theo tháng cho > 90 ngày
            $current = $start->copy()->startOfMonth();
            
            while ($current->lte($end)) {
                $monthStart = $current->copy()->startOfMonth();
                $monthEnd = $current->copy()->endOfMonth();
                
                // Không bắt đầu trước ngày đầu
                if ($monthStart->lt($start)) {
                    $monthStart = $start->copy()->startOfDay();
                }
                
                // Không vượt quá ngày kết thúc
                if ($monthEnd->gt($end)) {
                    $monthEnd = $end->copy()->endOfDay();
                }
                
                $chartData['labels'][] = $current->format('m/Y');
                $chartData['data'][] = Payment::where('status', 'success')
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->sum('amount');
                    
                $current->addMonth();
            }
        }

        return $chartData;
    }

    public function exportRevenue(Request $request)
    {
        $dateRange = $this->getDateRange($request);
        
        $query = Booking::with(['room.homestay', 'user', 'payment'])
            ->whereBetween('created_at', [$dateRange['from'], $dateRange['to']])
            ->whereHas('payment', function($q) {
                $q->where('status', 'success');
            });

        if ($request->homestay_id) {
            $query->whereHas('room', function($q) use ($request) {
                $q->where('homestay_id', $request->homestay_id);
            });
        }

        $bookings = $query->orderBy('created_at', 'desc')->get();

        // Tạo Excel
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set page setup
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);

        // Title
        $sheet->setCellValue('A1', 'BÁO CÁO DOANH THU HOMESTAY');
        $sheet->mergeCells('A1:H1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(18)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFF'));
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('667eea');
        $sheet->getRowDimension('1')->setRowHeight(30);

        // Period info
        $sheet->setCellValue('A2', 'Kỳ báo cáo: ' . $dateRange['from']->format('d/m/Y') . ' - ' . $dateRange['to']->format('d/m/Y'));
        $sheet->mergeCells('A2:H2');
        $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(11);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Empty row
        $sheet->setCellValue('A3', '');

        // Column headers
        $headers = ['STT', 'Mã booking', 'Homestay', 'Phòng', 'Khách hàng', 'Check-in', 'Check-out', 'Doanh thu'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '4', $header);
            $col++;
        }

        // Style headers
        $sheet->getStyle('A4:H4')->getFont()->setBold(true)->setSize(12)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFF'));
        $sheet->getStyle('A4:H4')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('4472C4');
        $sheet->getStyle('A4:H4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension('4')->setRowHeight(25);

        // Data
        $row = 5;
        $totalRevenue = 0;
        $stt = 1;

        foreach ($bookings as $booking) {
            $sheet->setCellValue('A' . $row, $stt++);
            $sheet->setCellValue('B' . $row, $booking->booking_code);
            $sheet->setCellValue('C' . $row, $booking->room->homestay->name);
            $sheet->setCellValue('D' . $row, $booking->room->room_name);
            $sheet->setCellValue('E' . $row, $booking->user->name);
            $sheet->setCellValue('F' . $row, $booking->check_in->format('d/m/Y'));
            $sheet->setCellValue('G' . $row, $booking->check_out->format('d/m/Y'));
            $sheet->setCellValue('H' . $row, $booking->total_price);
            
            // Alternate row colors
            if ($row % 2 == 0) {
                $sheet->getStyle('A' . $row . ':H' . $row)->getFill()
                    ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F8FAFC');
            }
            
            $totalRevenue += $booking->total_price;
            $row++;
        }

        // Total row
        $sheet->setCellValue('A' . $row, '');
        $sheet->mergeCells('A' . $row . ':G' . $row);
        $sheet->setCellValue('G' . $row, 'TỔNG CỘNG:');
        $sheet->setCellValue('H' . $row, $totalRevenue);
        
        $sheet->getStyle('G' . $row . ':H' . $row)->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('H' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FCD34D');
        $sheet->getStyle('G' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        
        // Summary statistics
        $row += 2;
        $sheet->setCellValue('A' . $row, 'THỐNG KÊ TỔNG HỢP');
        $sheet->mergeCells('A' . $row . ':H' . $row);
        $sheet->getStyle('A' . $row)->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E2E8F0');
        
        $row++;
        $sheet->setCellValue('A' . $row, 'Tổng số booking:');
        $sheet->setCellValue('B' . $row, $bookings->count());
        $sheet->setCellValue('D' . $row, 'Doanh thu trung bình/booking:');
        $sheet->setCellValue('E' . $row, $bookings->count() > 0 ? $totalRevenue / $bookings->count() : 0);
        
        $row++;
        $sheet->setCellValue('A' . $row, 'Tổng doanh thu:');
        $sheet->setCellValue('B' . $row, $totalRevenue);
        $sheet->setCellValue('D' . $row, 'Ngày xuất báo cáo:');
        $sheet->setCellValue('E' . $row, now()->format('d/m/Y H:i:s'));

        // Format currency columns
        $lastRow = $row - 2;
        $sheet->getStyle('H5:H' . $lastRow)->getNumberFormat()->setFormatCode('#,##0"đ"');
        $sheet->getStyle('B' . ($row - 1) . ':B' . $row)->getNumberFormat()->setFormatCode('#,##0"đ"');
        $sheet->getStyle('E' . ($row - 1))->getNumberFormat()->setFormatCode('#,##0"đ"');

        // Borders
        $sheet->getStyle('A4:H' . $lastRow)->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('CBD5E1'));

        // Auto width
        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Download
        $filename = 'bao-cao-doanh-thu-' . date('Y-m-d-His') . '.xlsx';

        $writer = new Xlsx($spreadsheet);
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    public function exportBookings(Request $request)
    {
        $dateRange = $this->getDateRange($request);
        
        $query = Booking::with(['room.homestay', 'user']);

        $query->whereBetween('created_at', [$dateRange['from'], $dateRange['to']]);

        if ($request->status) {
            $query->where('booking_status', $request->status);
        }

        if ($request->homestay_id) {
            $query->whereHas('room', function($q) use ($request) {
                $q->where('homestay_id', $request->homestay_id);
            });
        }

        $bookings = $query->orderBy('created_at', 'desc')->get();

        // Tạo Excel
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Title
        $sheet->setCellValue('A1', 'BÁO CÁO BOOKINGS');
        $sheet->mergeCells('A1:I1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(18)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFF'));
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('667eea');
        $sheet->getRowDimension('1')->setRowHeight(30);

        // Period info
        $sheet->setCellValue('A2', 'Kỳ báo cáo: ' . $dateRange['from']->format('d/m/Y') . ' - ' . $dateRange['to']->format('d/m/Y'));
        $sheet->mergeCells('A2:I2');
        $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(11);

        // Column headers
        $headers = ['STT', 'Mã booking', 'Homestay', 'Phòng', 'Khách hàng', 'SĐT', 'Check-in', 'Check-out', 'Trạng thái'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '4', $header);
            $col++;
        }

        // Style headers
        $sheet->getStyle('A4:I4')->getFont()->setBold(true)->setSize(12)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFF'));
        $sheet->getStyle('A4:I4')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('4472C4');
        $sheet->getStyle('A4:I4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getRowDimension('4')->setRowHeight(25);

        // Data
        $row = 5;
        $stt = 1;
        $statusLabels = [
            'pending' => 'Chờ xác nhận',
            'confirmed' => 'Đã xác nhận',
            'checked_in' => 'Đang ở',
            'checked_out' => 'Hoàn thành',
            'cancelled' => 'Đã hủy'
        ];

        foreach ($bookings as $booking) {
            $sheet->setCellValue('A' . $row, $stt++);
            $sheet->setCellValue('B' . $row, $booking->booking_code);
            $sheet->setCellValue('C' . $row, $booking->room->homestay->name);
            $sheet->setCellValue('D' . $row, $booking->room->room_name);
            $sheet->setCellValue('E' . $row, $booking->user->name);
            $sheet->setCellValue('F' . $row, $booking->user->phone ?? 'N/A');
            $sheet->setCellValue('G' . $row, $booking->check_in->format('d/m/Y'));
            $sheet->setCellValue('H' . $row, $booking->check_out->format('d/m/Y'));
            $sheet->setCellValue('I' . $row, $statusLabels[$booking->booking_status] ?? $booking->booking_status);
            
            if ($row % 2 == 0) {
                $sheet->getStyle('A' . $row . ':I' . $row)->getFill()
                    ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F8FAFC');
            }
            
            $row++;
        }

        // Statistics
        $row += 2;
        $sheet->setCellValue('A' . $row, 'THỐNG KÊ');
        $sheet->mergeCells('A' . $row . ':I' . $row);
        $sheet->getStyle('A' . $row)->getFont()->setBold(true);
        
        $row++;
        $sheet->setCellValue('A' . $row, 'Tổng số booking:');
        $sheet->setCellValue('B' . $row, $bookings->count());

        // Borders
        $lastDataRow = $row - 3;
        $sheet->getStyle('A4:I' . $lastDataRow)->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('CBD5E1'));

        // Auto width
        foreach (range('A', 'I') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Download
        $filename = 'bao-cao-bookings-' . date('Y-m-d-His') . '.xlsx';

        $writer = new Xlsx($spreadsheet);
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }
}