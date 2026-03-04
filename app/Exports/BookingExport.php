<?php

namespace App\Exports;

use App\Models\Booking;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BookingExport implements FromQuery, WithHeadings, WithMapping, WithStyles
{
    use Exportable;

    private Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function query()
    {
        $query = Booking::with(['user', 'manager']);

        if ($type = $this->request->input('booking_type')) {
            $query->where('booking_type', $type);
        }

        if ($status = $this->request->input('status')) {
            $query->where('status', $status);
        }

        if ($managerId = $this->request->input('manager_id')) {
            $query->where('manager_id', $managerId);
        }

        if ($dateFrom = $this->request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo = $this->request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        return $query->latest();
    }

    public function headings(): array
    {
        return [
            '# Бронирования',
            'Дата',
            'Клиент',
            'Телефон',
            'Тип',
            'Сумма',
            'Оплачено',
            'Остаток',
            'Статус',
            'Менеджер',
        ];
    }

    public function map($booking): array
    {
        $typeLabels = [
            'tour' => 'Тур',
            'flight' => 'Авиабилет',
            'hotel' => 'Отель',
            'visa' => 'Виза',
        ];

        $statusLabels = [
            'pending' => 'Ожидание',
            'confirmed' => 'Подтверждён',
            'paid' => 'Оплачен',
            'cancelled' => 'Отменён',
            'refunded' => 'Возврат',
            'completed' => 'Завершён',
        ];

        return [
            $booking->booking_number,
            $booking->created_at->format('d.m.Y H:i'),
            $booking->user?->name ?? '—',
            $booking->user?->phone ?? '—',
            $typeLabels[$booking->booking_type] ?? $booking->booking_type,
            number_format($booking->total_price, 2, '.', ''),
            number_format($booking->paid_amount, 2, '.', ''),
            number_format($booking->remainingAmount(), 2, '.', ''),
            $statusLabels[$booking->status] ?? $booking->status,
            $booking->manager?->name ?? '—',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
