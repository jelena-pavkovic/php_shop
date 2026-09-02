<?php include 'session_checker.php'; ?>
<?php include 'conn.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="style/shopStyle.css" rel="stylesheet">
</head>

<body>
    <?php
    include 'nav.php';
    prikaziNav();
    ?>

    <div class="row mt-5 pt-5">
        <div class="col-md-3 col-12 mb-4 mt-4">
            <div id="list-example" class="list-group ms-2 sticky-top">
                <a class="list-group-item list-group-item-action" href="#pisaci-pribor">Stationery</a>
                <a class="list-group-item list-group-item-action" href="#pribor-za-sto">Office supply</a>
                <a class="list-group-item list-group-item-action" href="#registratori-arhiviranje">Registrars and
                    archiving</a>
            </div>
        </div>
        <div class="col-md-9 col-12">
            <?php
            if (isset($_GET['msg'])) {
                $messages = [
                    'uspesno' => ['alert-success', ' Proizvod je uspešno dodat u korpu!'],
                    'greska' => ['alert-danger', ' Došlo je do greške pri dodavanju proizvoda.'],
                    'nema_dovoljno' => ['alert-warning', ' Nema dovoljno proizvoda na stanju.']
                ];

                if (isset($messages[$_GET['msg']])) {
                    echo '
                        <div class="alert ' . $messages[$_GET['msg']][0] . ' alert-dismissible fade show" role="alert">
                            <strong>' . $messages[$_GET['msg']][1] . '</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>';
                }
            }
            ?>
            <div data-bs-spy="scroll" data-bs-target="#list-example" data-bs-smooth-scroll="true"
                class="scrollspy-example pt-3" tabindex="0">
                <?php
                include 'shop_prikaz.php';

                prikaziProizvodePoKategoriji($pdo, 1, "Stationery", "pisaci-pribor");
                prikaziProizvodePoKategoriji($pdo, 2, "Office supply", "pribor-za-sto");
                prikaziProizvodePoKategoriji($pdo, 3, "Registrars and archiving", "registratori-arhiviranje");
                ?>
            </div>
        </div>
    </div>

    <!-- Bootsrtap script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
        crossorigin="anonymous"></script>

    <!-- Modal -->
    <div class="modal fade" id="addToCartModal" tabindex="-1" aria-labelledby="addToCartModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addToCartModalLabel">Add to Cart</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="ins_chart.php" method="post">
                    <div class="modal-body">
                        <input type="hidden" name="ID_proizvoda" id="modal_proizvodID">
                        <input type="hidden" name="cena" id="modal_cena">
                        <input type="hidden" name="ID_korisnika" value="<?php echo $_SESSION['korisnikID']; ?>">
                        <div class="mb-3">
                            <label for="modal_kolicina" class="form-label">Quantity:</label>
                            <input type="number" class="form-control" id="modal_kolicina" name="kolicina" value="1" min="1" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-outline-secondary">Add</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var addToCartModal = document.getElementById('addToCartModal');
        addToCartModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var proizvodID = button.getAttribute('data-proizvod-id');
            var cena = button.getAttribute('data-cena');
            var stanje = button.getAttribute('data-stanje');

            var modalProizvodID = addToCartModal.querySelector('#modal_proizvodID');
            var modalCena = addToCartModal.querySelector('#modal_cena');
            var modalKolicina = addToCartModal.querySelector('#modal_kolicina');

            modalProizvodID.value = proizvodID;
            modalCena.value = cena;
            modalKolicina.max = stanje;
        });
    });
    </script>
</body>

</html>