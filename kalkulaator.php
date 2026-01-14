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
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
</head>
<body>

<!-- NAV -->
<nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">Tervise Keskus</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="index.php">Avaleht</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="teenused.php">Teenused</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active fw-bold" href="kalkulaator.php">Kalkulaator</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php#contact">Kontakt</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php#cart">
            <i class="fa fa-shopping-cart"></i> Ostukorv
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- SISU -->
<div class="container" style="margin-top:100px; max-width:600px;">
    <h2 class="mb-4 text-center">Paketi hinna kalkulaator</h2>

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

        <button type="submit" class="btn btn-primary w-100">Arvuta</button>
    </form>

    <?php if ($total !== null): ?>
        <div class="alert alert-success mt-4 text-center">
            <strong>Kokkuhind:</strong> €<?= $total ?>
        </div>
    <?php endif; ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
