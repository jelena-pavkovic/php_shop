<?php include 'session_checker.php'; ?>
<?php include 'conn.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style/userStyle.css">
</head>

<body>
    <?php
    include 'nav.php';
    prikaziNav();
    ?>

    <div class="hero container-fluid text-center">
        <h1>Shop</h1>
    </div>

    <div class="container">
        <h4 class="mt-5">Explore our Products</h4>
        <div class="row">
            <?php
            $sql = "SELECT p.proizvodID, p.naziv, p.imgURL, p.cena, a.postotak FROM proizvodi p JOIN akcije a ON (a.proizvodID = p.proizvodID OR a.kategorijaID = p.kategorijaID) WHERE NOW() BETWEEN a.start_at AND a.end_at";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (count($result) > 0) {
                $counter = 0;
                echo '<div class="row">';

                foreach ($result as $row) {
                    $staraCena = $row['cena'];
                    $popust = $row['postotak'];
                    $novaCena = $staraCena - ($staraCena * $popust / 100);

                    echo '
                        <div class="col-md-3 mb-4">
                            <div class="card h-100 shadow">
                                <img src="' . htmlspecialchars($row['imgURL']) . '" class="card-img-top" style="height: 200px; object-fit: cover;">
                                <div class="card-body">
                                    <h5 class="card-title">' . htmlspecialchars($row['naziv']) . '</h5>
                                    <p class="card-text text-muted text-decoration-line-through">' . number_format($staraCena, 2) . ' RSD</p>
                                    <p class="card-text fw-bold text-danger">Sale price: ' . number_format($novaCena, 2) . ' RSD</p>
                                    <p class="card-text"><span class="badge bg-danger">' . $popust . '% discount</span></p>
                                    <a href="shop.php#proizvod-' . $row['proizvodID'] . '" class="btn btn-secondary">Take a look</a>
                                </div>
                            </div>
                        </div>';
                }
                echo '</div>';
            } else {
                echo "<div class='col-12'><p>No products on sale at the moment.</p></div>";
            }

            ?>
        </div>
    </div>

    <!-- Bootsrtap script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
        crossorigin="anonymous"></script>
</body>

</html>