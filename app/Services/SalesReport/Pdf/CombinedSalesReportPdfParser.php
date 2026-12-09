<?php

namespace App\Services\SalesReport\Pdf;

use RuntimeException;

class CombinedSalesReportPdfParser
{
    private const INTEGER = '(?:\d{1,3}(?:,\d{3})+|\d+)';
    private const DECIMAL = self::INTEGER . '\.\d{2}';
    private const CURRENCY = '(?:\$' . self::DECIMAL . '|\(\$' . self::DECIMAL . '\))';
    private const EMPLOYEE_MONEY = '(?:' . self::DECIMAL . '|\(' . self::DECIMAL . '\))';

    public function parse(string $text): array
    {
        $lines = preg_split('/\r\n|\r|\n/', str_replace("\f", "\n\f\n", $text));
        if (!preg_match('/\A\s*[^\r\n]+?\h*\(\h*(\d+)\h*\)\h*$/', $lines[0], $store)) {
            throw new RuntimeException('The store number in the Combined Sales Summary could not be read.');
        }

        [$categories, $retailGross, $retailEnd] = $this->retail($lines);
        [$summary, $summaryGross, $summaryEnd] = $this->summary($lines, $retailEnd);
        if ($retailGross !== $summaryGross) {
            throw new RuntimeException('Combined Sales Summary gross sales do not match the retail category total.');
        }

        $employee = $this->employeeTotals($lines, $summaryEnd, $retailGross);
        preg_match('/\bFrom\h*:\h*(\d{1,2}\/\d{1,2}\/\d{4})\b/i', $text, $date);
        $reportDate = isset($date[1]) ? \DateTimeImmutable::createFromFormat('!m/d/Y', $date[1]) : false;

        return [
            'report_date' => $reportDate ? $reportDate->format('Y-m-d') : null,
            'store_number' => $store[1],
            'categories' => $categories,
            'summary' => $summary,
            'employee_totals' => $employee,
            'errors' => [],
        ];
    }

    private function retail(array $lines): array
    {
        $started = false;
        $category = null;
        $categories = [];
        $units = $amount = 0;
        $totalsPattern = '\h+(' . self::INTEGER . ')\h+(' . self::INTEGER . ')\h+';

        foreach ($lines as $index => $line) {
            if (preg_match('/^\h*Category\h+Invoices\h+Units\h+Price\h+Amount\h*$/i', $line)) {
                $started = true;
                continue;
            }
            if (!$started) {
                continue;
            }
            if (preg_match('/^\h*Gross Sales\h*:' . $totalsPattern . '(' . self::CURRENCY . ')\h*$/i', $line, $gross)) {
                $grossAmount = $this->cents($gross[3]);
                if (!$categories || $category !== null || $units !== $this->integer($gross[2]) || $amount !== $grossAmount) {
                    throw new RuntimeException('Combined Sales Summary category totals do not match retail gross sales and units.');
                }

                return [array_values($categories), $grossAmount, $index];
            }
            if (preg_match('/^\h*Total\h*:' . $totalsPattern . '\d+(?:\.\d+)?%\h+(' . self::CURRENCY . ')\h*$/i', $line, $total)) {
                if ($category === null || isset($categories[strtolower($category)])) {
                    throw new RuntimeException('A Combined Sales Summary retail category is missing or duplicated.');
                }
                $categoryUnits = $this->integer($total[2]);
                $categoryAmount = $this->cents($total[3]);
                $categories[strtolower($category)] = [
                    'name' => $category,
                    'total_units' => $categoryUnits,
                    'total_amount' => $categoryAmount / 100,
                    'display_order' => count($categories),
                ];
                $units += $categoryUnits;
                $amount += $categoryAmount;
                $category = null;
                continue;
            }
            $label = trim($line);
            if ($category === null && strcasecmp($label, 'Combined Sales Summary') !== 0
                && strcasecmp($label, 'Retail Sales @ Regular Price') !== 0
                && preg_match('/^[A-Z][A-Z0-9 &\x27()\/-]*$/i', $label)) {
                $category = $label;
            }
        }

        throw new RuntimeException('Combined Sales Summary retail gross sales could not be read.');
    }

    private function summary(array $lines, int $retailEnd): array
    {
        $items = [];
        $gross = null;
        $balance = 0;
        $pattern = '/(?:^|\h{2,})([a-z][a-z ]+?)\h*:\h+(' . self::CURRENCY . ')\h*$/i';

        for ($index = $retailEnd + 1; $index < count($lines); $index++) {
            if (!preg_match($pattern, $lines[$index], $match)) {
                continue;
            }
            $name = trim($match[1]);
            $key = strtolower($name);
            $amount = $this->cents($match[2]);
            if ($gross === null) {
                if ($key !== 'gross sales') {
                    continue;
                }
                $gross = $amount;
            }
            if (isset($items[$key])) {
                throw new RuntimeException('A Combined Sales Summary monetary row is duplicated: ' . $name . '.');
            }
            $items[$key] = $this->item($name, $amount, count($items));
            if ($key === 'royalty net sales') {
                if ($balance !== $amount) {
                    throw new RuntimeException('Combined Sales Summary amounts do not reconcile to royalty net sales.');
                }

                return [array_values($items), $gross, $index];
            }
            $balance += $amount;
        }

        throw new RuntimeException('Combined Sales Summary gross and royalty net sales block could not be located.');
    }

    private function employeeTotals(array $lines, int $summaryEnd, int $gross): array
    {
        // Later tables show slices of the employee columns and repeat the labels.
        // Only use the first table with the explicit report-wide Total column.
        $active = false;
        $totals = [];
        $totalColumnEnd = null;
        $pattern = '/^\h*([a-z][a-z -]+?)\h{2,}(' . self::EMPLOYEE_MONEY . ')(?:\h{2,}.*)?\h*$/i';
        $mapped = [
            'Sales Taxes' => 'Sales Taxes',
            'Prepaid Issued' => 'Prepaid Issued',
            'Prepaid Redeemed' => 'Prepaid Redeemed',
            'Gift Card Issued' => 'Gift Card Issued',
            'Gift Card Redeemed' => 'Gift Card Redeemed',
            'Delivery Fee' => 'Delivery Fee',
            'Cash Sales' => 'Cash Sales',
            'Credit Card Sales Retail Store' => 'Credit Card',
            'Credit Card Sales E-Commerce' => 'Credit Card Ecommerce',
        ];

        for ($index = $summaryEnd + 1; $index < count($lines); $index++) {
            $line = $lines[$index];
            if (!$active) {
                $active = preg_match('/^\h*Total\h{2,}[a-z]/i', $line) === 1;
                continue;
            }
            if ($line === "\f" || strcasecmp(trim($line), 'Combined Sales Summary') === 0) {
                break;
            }
            if (!preg_match($pattern, $line, $match, PREG_OFFSET_CAPTURE)) {
                continue;
            }
            $label = trim($match[1][0]);
            if ($label !== 'Gross Sales' && !isset($mapped[$label])) {
                // Drawer refunds, card subtotals and pending payments serve a
                // different purpose than royalty deductions and receipt fields.
                continue;
            }
            if (isset($totals[$label])) {
                throw new RuntimeException('A Combined Sales Summary employee Total row is duplicated: ' . $label . '.');
            }
            [$printedAmount, $amountOffset] = $match[2];
            $columnEnd = $amountOffset + strlen($printedAmount);
            if ($label === 'Gross Sales') {
                $totalColumnEnd = $columnEnd;
            }
            // A blank Total can leave an employee amount as the first visible number.
            if ($totalColumnEnd !== null && abs($columnEnd - $totalColumnEnd) <= 2) {
                $totals[$label] = $this->cents($printedAmount);
            }
        }

        if (($totals['Gross Sales'] ?? null) !== $gross) {
            throw new RuntimeException('The Combined Sales Summary employee Total column could not be verified against gross sales.');
        }

        $items = [];
        foreach ($mapped as $printedLabel => $ledgerLabel) {
            if (isset($totals[$printedLabel])) {
                $printedAmount = $totals[$printedLabel];
                // Card and gift-card tenders are shown as deductions from the drawer.
                $drawerDeduction = str_starts_with($printedLabel, 'Credit Card Sales ') || $printedLabel === 'Gift Card Redeemed';
                $items[] = $this->item($ledgerLabel, $drawerDeduction ? -$printedAmount : $printedAmount, count($items))
                    + ['pdf_amount' => $printedAmount / 100];
            }
        }

        return $items;
    }

    private function item(string $name, int $amount, int $order): array
    {
        return ['name' => $name, 'amount' => $amount / 100, 'display_order' => $order];
    }

    private function integer(string $value): int
    {
        return (int) str_replace(',', '', $value);
    }

    private function cents(string $value): int
    {
        $digits = str_replace(['$', ',', '.', '(', ')'], '', $value);

        return (str_starts_with($value, '(') ? -1 : 1) * (int) $digits;
    }
}
