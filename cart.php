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
    <link href="style/chartStyle.css" rel="stylesheet">
</head>

<body>
    <?php
    include 'nav.php';
    prikaziNav();
    ?>

    <div class="container mt-5 pt-5">
        <h1>Your cart</h1>
    </div>

    <div class="container mt-4">
        <?php
        $korisnikID = $_SESSION['korisnikID'];

        $sql = "SELECT p.proizvodID, p.naziv, p.imgURL, p.cena, k.kolicina, k.ukupnaCena 
        FROM korpa k 
        JOIN proizvodi p ON k.proizvodID = p.proizvodID
        WHERE k.korisnikID = :korisnikID";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':korisnikID', $korisnikID, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $ukupnaSuma = 0;

        foreach ($result as $row) {
            $ukupnaSuma += $row['ukupnaCena'];
            echo '
            <div class="row shadow border py-1 px-3 mb-4 align-items-center">
                <div class="col-md-2">
                    <img src="' . htmlspecialchars($row['imgURL']) . '" class="img-fluid" alt="' . htmlspecialchars($row['naziv']) . '">
                </div>
                <div class="col-md-3">
                    <h5>' . htmlspecialchars($row['naziv']) . '</h5>
                </div>
                <div class="col-md-2">
                    <span>Price: ' . htmlspecialchars($row['cena']) . ' RSD</span>
                </div>
                <div class="col-md-2">
                    <span>qty. ' . htmlspecialchars($row['kolicina']) . '</span>
                </div>
                <div class="col-md-2 text-end">
                    <strong>Total: ' . htmlspecialchars(number_format($row['ukupnaCena'], 2, ',', '.')) . ' RSD</strong>
                </div>
                 <div class="col-md-1 text-end">
                    <form method="POST" action="remove_cart.php" onsubmit="return confirm(\'Da li ste sigurni da želite da uklonite ovaj proizvod?\');">
                        <input type="hidden" name="proizvodID" value="' . htmlspecialchars($row['proizvodID']) . '">
                        <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>';
        }

        if ($stmt->rowCount() > 0) {
            echo '
            <div class="row justify-content-end mt-3">
                <div class="col-md-5 text-end border-top pt-3">
                    <h2>Ukupno: ' . htmlspecialchars(number_format($ukupnaSuma, 2, ',', '.')) . ' RSD</h2>
                </div>
            </div>';
        } else {
            echo '<div class="alert alert-info">Vaša korpa je prazna.</div>';
        }
        ?>
    </div>

    <!-- Bootsrtap script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
        crossorigin="anonymous"></script>
</body>

</html>