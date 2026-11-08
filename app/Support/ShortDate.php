<?php

declare(strict_types=1);

namespace App\Support;

final class ShortDate
{
    /**
     * Singkat nama bulan Indonesia, mis. "24 September 2026" menjadi "24 Sep 2026".
     */
    public static function indonesian(string $date): string
    {
        return strtr($date, [
            'Januari' => 'Jan', 'Februari' => 'Feb', 'Maret' => 'Mar', 'April' => 'Apr',
            'Mei' => 'Mei', 'Juni' => 'Jun', 'Juli' => 'Jul', 'Agustus' => 'Agu',
            'September' => 'Sep', 'Oktober' => 'Okt', 'November' => 'Nov', 'Desember' => 'Des',
        ]);
    }
}
