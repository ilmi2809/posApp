<?php

namespace App\Services;

use App\Models\Order;
use Carbon\Carbon;

class InvoiceService
{
    private static array $romanMonths = [
        1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
        5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
        9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
    ];

    /**
     * Next number for the month. Two simultaneous orders can get the same number;
     * the unique index rejects one and OrderService retries it.
     */
    public function generateInvoiceNumber(?Carbon $date = null): string
    {
        $date = $date ?? Carbon::now();

        $count = Order::whereYear('created_at', $date->year)
            ->whereMonth('created_at', $date->month)
            ->count();

        return 'INV/'.self::$romanMonths[$date->month].'/'.$date->year.'/'.str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);
    }
}
