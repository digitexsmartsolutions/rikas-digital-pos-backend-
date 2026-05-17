<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\SaleItem;

class ReceiptService
{
    /**
     * Generate ESC/POS compatible receipt
     */
    public function generateEscPosReceipt(Sale $sale): string
    {
        $receipt = "";

        // Initialize printer
        $receipt .= chr(27) . chr(64); // Reset printer
        $receipt .= chr(27) . chr(33) . chr(8); // Font size

        // Header - Centered
        $receipt .= $this->center("RIKAS DIGITAL POS") . "\n";
        $receipt .= $this->center("Receipt") . "\n";
        $receipt .= $this->center(str_repeat("=", 32)) . "\n\n";

        // Sale Number
        $receipt .= "Sale #: " . $sale->sale_number . "\n";
        $receipt .= "Date: " . $sale->created_at->format('d/m/Y H:i') . "\n";
        $receipt .= "Cashier: " . $sale->cashier->name . "\n";
        $receipt .= str_repeat("-", 32) . "\n\n";

        // Items Header
        $receipt .= sprintf("%-15s %5s %8s\n", "Item", "Qty", "Total");
        $receipt .= str_repeat("-", 32) . "\n";

        // Sale Items
        foreach ($sale->items as $item) {
            $name = substr($item->product->name, 0, 15);
            $receipt .= sprintf("%-15s %5d %8.2f\n", $name, $item->quantity, $item->line_total);
        }

        $receipt .= str_repeat("-", 32) . "\n";

        // Totals
        $receipt .= sprintf("%-20s %12.2f\n", "Subtotal:", $sale->subtotal);
        if ($sale->discount_amount > 0) {
            $receipt .= sprintf("%-20s %12.2f\n", "Discount:", $sale->discount_amount);
        }
        if ($sale->tax_amount > 0) {
            $receipt .= sprintf("%-20s %12.2f\n", "Tax:", $sale->tax_amount);
        }
        $receipt .= str_repeat("=", 32) . "\n";
        $receipt .= sprintf("%-20s %12.2f\n", "TOTAL:", $sale->total_amount);

        // Payment
        $receipt .= str_repeat("-", 32) . "\n";
        $receipt .= "Payment: " . ucfirst($sale->payment_method) . "\n";
        if ($sale->payment_reference) {
            $receipt .= "Ref: " . $sale->payment_reference . "\n";
        }

        // Footer
        $receipt .= str_repeat("=", 32) . "\n";
        $receipt .= $this->center("Thank You!") . "\n";
        $receipt .= $this->center("Visit Again") . "\n\n";

        // Cut paper
        $receipt .= chr(27) . chr(105); // Partial cut

        return $receipt;
    }

    /**
     * Generate HTML receipt
     */
    public function generateHtmlReceipt(Sale $sale): string
    {
        $html = "";
        $html .= "<div style='font-family: monospace; width: 80mm; margin: 0 auto;'>";
        $html .= "<h2 style='text-align: center;'>RIKAS DIGITAL POS</h2>";
        $html .= "<p style='text-align: center;'>Receipt</p>";
        $html .= "<hr>";

        $html .= "<p>Sale #: " . $sale->sale_number . "</p>";
        $html .= "<p>Date: " . $sale->created_at->format('d/m/Y H:i') . "</p>";
        $html .= "<p>Cashier: " . $sale->cashier->name . "</p>";
        $html .= "<hr>";

        $html .= "<table style='width: 100%;'>";
        foreach ($sale->items as $item) {
            $html .= "<tr>";
            $html .= "<td>" . $item->product->name . "</td>";
            $html .= "<td style='text-align: right;'>" . $item->quantity . " x " . number_format($item->unit_price, 2) . "</td>";
            $html .= "<td style='text-align: right;'>" . number_format($item->line_total, 2) . "</td>";
            $html .= "</tr>";
        }
        $html .= "</table>";

        $html .= "<hr>";
        $html .= "<p>Subtotal: " . number_format($sale->subtotal, 2) . "</p>";
        if ($sale->discount_amount > 0) {
            $html .= "<p>Discount: -" . number_format($sale->discount_amount, 2) . "</p>";
        }
        if ($sale->tax_amount > 0) {
            $html .= "<p>Tax: " . number_format($sale->tax_amount, 2) . "</p>";
        }
        $html .= "<h3 style='text-align: right;'>Total: " . number_format($sale->total_amount, 2) . "</h3>";

        $html .= "<hr>";
        $html .= "<p>Payment: " . ucfirst($sale->payment_method) . "</p>";
        $html .= "<p style='text-align: center; margin-top: 20px;'>Thank You!</p>";
        $html .= "</div>";

        return $html;
    }

    private function center(string $text, int $width = 32): string
    {
        $padding = ($width - strlen($text)) / 2;
        return str_repeat(" ", (int)$padding) . $text;
    }
}
