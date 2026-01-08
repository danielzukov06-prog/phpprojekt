<?php
$services = [];
$file = fopen("spa.csv", "r");

while (($data = fgetcsv($file, 1000, ",")) !== false) {
    $services[] = $data;
}
fclose($file);
?>

<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>Teenused</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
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
                $imgIndex = 1; // pildid korduvad
            }
        ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="<?= $image ?>" class="card-img-top" alt="<?= htmlspecialchars($name) ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($name) ?></h5>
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

</body>
</html>
