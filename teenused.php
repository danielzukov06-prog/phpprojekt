<?php
$services = [];
$file = fopen("spa.csv", "r");

while (($data = fgetcsv($file, 1000, ",")) !== false) {
    $services[] = $data;
}
fclose($file);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teenused</title>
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
          <a class="nav-link active fw-bold" href="teenused.php">Teenused</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="kalkulaator.php">Kalkulaator</a>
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
<div class="container" style="margin-top:100px;">
    <h2 class="mb-4 text-center">Meie teenused</h2>

    <div class="row">
        <?php
        $imgIndex = 1;
        foreach ($services as $service):
            $name = $service[0];
            $price = $service[1];

            $image = "img/services/service-$imgIndex.jpg";
            $imgIndex++;
            if ($imgIndex > 6) {
                $imgIndex = 1;
            }
        ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="<?= $image ?>" class="card-img-top" alt="<?= htmlspecialchars($name) ?>">
                    <div class="card-body d-flex flex-column">
                    <h3 class="card-title h5"><?= htmlspecialchars($name) ?></h3>
                        <p class="card-text">Hind: <strong><?= $price ?> €</strong></p>

                        <form method="post" action="cart.php" class="mt-auto">
                            <input type="hidden" name="service" value="<?= htmlspecialchars($name) ?>">
                            <input type="hidden" name="price" value="<?= $price ?>">
                            <button type="submit" class="btn btn-primary w-100">
                                Lisa ostukorvi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
