<form method="post">
    Taxable Annual Income:
    <input type="number" name="income" min="0" required>
    <input type="submit" name="submit" value="Compute Tax">
</form>

<?php
error_reporting(E_ERROR);
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $rawIncome = trim($_POST['income'] ?? '');
    if ($rawIncome === '') {
        $errors['income'] = "Taxable annual income is required.";
    } elseif (!is_numeric($rawIncome) || (float)$rawIncome < 0) {
        $errors['income'] = "Income must be a non-negative number.";
    }

    if (count($errors) === 0) {
        $taxableAmt = (float)$rawIncome;
        $brackets = [
            [1000000, 0.01],
            [1500000, 0.10],
            [2500000, 0.20],
            [4000000, 0.27],
            [INF, 0.29]
        ];

        $prevCap = 0;
        $taxSum = 0;

        echo "<h3>Tax Calculation</h3>";
        echo "Income: Rs. $taxableAmt <br>";

        foreach ($brackets as [$cap, $rate]) {
            $chunk = min(max($taxableAmt - $prevCap, 0), $cap - $prevCap);
            $slabTax = $chunk * $rate;
            $taxSum += $slabTax;

            if ($chunk > 0) {
                echo "Rs. $chunk x " . ($rate * 100) . "% = Rs. $slabTax <br>";
            }

            $prevCap = $cap;
            if ($taxableAmt <= $cap) break;
        }

        echo "<br>Total Tax: Rs. $taxSum";
        echo "<br>Net Income: Rs. " . ($taxableAmt - $taxSum);
    } else {
        echo implode("<br>", $errors);
    }
}
?>