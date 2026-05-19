<?php

namespace App\Helpers;

class FinancialYearHelper
{
    /**
     * Get the current financial year in YYYY-YY format.
     * FY starts in April.
     */
    public static function currentFY(): string
    {
        $currentYear = now()->year;
        $currentMonth = now()->month;

        if ($currentMonth >= 4) {
            return $currentYear . '-' . substr($currentYear + 1, -2);
        } else {
            return ($currentYear - 1) . '-' . substr($currentYear, -2);
        }
    }

    /**
     * Get financial years from start year to current.
     */
    public static function getFinancialYears(int $startYear): array
    {
        $currentFY = self::currentFY();
        $years = [];

        $year = $startYear;
        while (true) {
            $fy = $year . '-' . substr($year + 1, -2);
            $years[] = $fy;
            if ($fy === $currentFY) {
                break;
            }
            $year++;
        }

        return $years;
    }
}