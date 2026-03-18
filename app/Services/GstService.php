<?php
// =========================================================
// app/Services/GstService.php
// =========================================================
namespace App\Services;
use App\Models\{Product, Sale, Purchase, StockMovement};

class GstService
{
    /**
     * Split GST amount into CGST + SGST or IGST
     */
    public function split(float $gstPercent, float $taxableAmount, bool $isInterstate): array
    {
        $total = round($taxableAmount * $gstPercent / 100, 2);

        if ($isInterstate) {
            return ['cgst' => 0, 'sgst' => 0, 'igst' => $total, 'total' => $total,
                    'cgst_percent' => 0, 'sgst_percent' => 0, 'igst_percent' => $gstPercent];
        }

        $half = round($total / 2, 2);
        return ['cgst' => $half, 'sgst' => $half, 'igst' => 0, 'total' => $total,
                'cgst_percent' => $gstPercent / 2, 'sgst_percent' => $gstPercent / 2, 'igst_percent' => 0];
    }

    /**
     * Validate GST number format (India)
     */
    public function validateGstin(string $gstin): bool
    {
        return (bool) preg_match(
            '/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/',
            strtoupper($gstin)
        );
    }
}
