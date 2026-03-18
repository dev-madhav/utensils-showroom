<?php
// app/Helpers/helpers.php  — auto-loaded via composer.json "files"

if (! function_exists('rupees')) {
    /**
     * Format a number as Indian Rupee.
     *   rupees(12345.60)  →  "₹12,345.60"
     */
    function rupees(float|int|string $amount, int $decimals = 2): string
    {
        $symbol = config('showroom.currency', '₹');
        return $symbol . number_format((float) $amount, $decimals, '.', ',');
    }
}

if (! function_exists('amount_in_words')) {
    /**
     * Convert numeric amount to Indian words for invoices.
     *   amount_in_words(1250.50)  →  "One Thousand Two Hundred Fifty Rupees and Fifty Paise Only"
     */
    function amount_in_words(float $amount): string
    {
        $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven',
                 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen',
                 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty',
                 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

        $convert = function (int $n) use (&$convert, $ones, $tens): string {
            if ($n === 0) return '';
            if ($n < 20)  return $ones[$n] . ' ';
            if ($n < 100) return $tens[(int)($n / 10)] . ' ' . $convert($n % 10);
            if ($n < 1000)     return $ones[(int)($n / 100)]   . ' Hundred '    . $convert($n % 100);
            if ($n < 100000)   return $convert((int)($n / 1000))   . 'Thousand '   . $convert($n % 1000);
            if ($n < 10000000) return $convert((int)($n / 100000)) . 'Lakh '       . $convert($n % 100000);
            return $convert((int)($n / 10000000)) . 'Crore ' . $convert($n % 10000000);
        };

        $rupees = (int) floor($amount);
        $paise  = (int) round(($amount - $rupees) * 100);

        $words = trim($convert($rupees)) . ' Rupees';
        if ($paise > 0) {
            $words .= ' and ' . trim($convert($paise)) . ' Paise';
        }
        return $words . ' Only';
    }
}

if (! function_exists('stock_badge')) {
    /**
     * Returns Bootstrap badge HTML for stock status.
     */
    function stock_badge(int $qty, int $min): string
    {
        if ($qty <= 0)   return '<span class="badge bg-danger">Out of Stock</span>';
        if ($qty <= $min) return '<span class="badge bg-warning text-dark">Low Stock</span>';
        return '<span class="badge bg-success">In Stock</span>';
    }
}

if (! function_exists('setting')) {
    /**
     * Quick helper to fetch a setting value.
     *   setting('company_name', 'My Shop')
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return \App\Models\Setting::get($key, $default);
    }
}

if (! function_exists('gst_split')) {
    /**
     * Returns CGST + SGST for intra-state, or IGST for inter-state.
     */
    function gst_split(float $amount, float $gstPercent, bool $interstate = false): array
    {
        $total = round($amount * $gstPercent / 100, 2);
        if ($interstate) {
            return ['igst' => $total, 'cgst' => 0, 'sgst' => 0, 'total' => $total];
        }
        $half = round($total / 2, 2);
        return ['cgst' => $half, 'sgst' => $half, 'igst' => 0, 'total' => $total];
    }
}
