<?php
$total = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $participants = (int)$_POST["participants"];
    $massage = isset($_POST["massage"]);
    $sauna = isset($_POST["sauna"]);

    $basePrice = 20;
    $massagePrice = 15;
    $saunaPrice = 30;

    $total = $participants * $basePrice;

    if ($massage) {
        $total += $participants * $massagePrice;
    }
    if ($sauna) {
        $total += $saunaPrice;
    }

    $order = date("Y-m-d H:i:s") .
        " | Osalejad: $participants" .
        " | Massaaž: " . ($massage ? "jah" : "ei") .
        " | Saun: " . ($sauna ? "jah" : "ei") .
        " | Kokku: €$total\n";

    file_put_contents("orders.txt", $order, FILE_APPEND);
}
?>

<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>Kalkulaator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Paketi hinna kalkulaator</h2>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Osalejate arv</label>
            <input type="number" name="participants" class="form-control" min="1" required>
        </div>

        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="massage" id="massage">
            <label class="form-check-label" for="massage">
                Massaaž (+15 € / osaleja)
            </label>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="sauna" id="sauna">
            <label class="form-check-label" for="sauna">
                Saun (+30 €)
            </label>
        </div>

        <button type="submit" class="btn btn-primary">Arvuta</button>
    </form>

    <?php if ($total !== null): ?>
        <div class="alert alert-success mt-4">
            <strong>Kokkuhind:</strong> €<?= $total ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
