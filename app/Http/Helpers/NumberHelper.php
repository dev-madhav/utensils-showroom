<?php
namespace App\Helpers;

class NumberHelper
{
    private static array $ones = [
        '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
        'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen',
        'Seventeen', 'Eighteen', 'Nineteen'
    ];
    private static array $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

    public static function toWords(float $amount): string
    {
        $rupees = (int) floor($amount);
        $paise  = (int) round(($amount - $rupees) * 100);
        $words  = self::convertToWords($rupees) . ' Rupees';
        if ($paise > 0) $words .= ' and ' . self::convertToWords($paise) . ' Paise';
        return $words;
    }

    private static function convertToWords(int $n): string
    {
        if ($n < 0)   return 'Minus ' . self::convertToWords(-$n);
        if ($n === 0) return 'Zero';
        if ($n < 20)  return self::$ones[$n];
        if ($n < 100) return self::$tens[(int)($n/10)] . (($n%10) ? ' ' . self::$ones[$n%10] : '');
        if ($n < 1000) return self::$ones[(int)($n/100)] . ' Hundred' . (($n%100) ? ' ' . self::convertToWords($n%100) : '');
        if ($n < 100000) return self::convertToWords((int)($n/1000)) . ' Thousand' . (($n%1000) ? ' ' . self::convertToWords($n%1000) : '');
        if ($n < 10000000) return self::convertToWords((int)($n/100000)) . ' Lakh' . (($n%100000) ? ' ' . self::convertToWords($n%100000) : '');
        return self::convertToWords((int)($n/10000000)) . ' Crore' . (($n%10000000) ? ' ' . self::convertToWords($n%10000000) : '');
    }
}
