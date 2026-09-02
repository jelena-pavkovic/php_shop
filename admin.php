<?php
include 'session_checker.php';

if (!isset($_SESSION['tip']) || $_SESSION['tip'] !== 'A') {
    header("Location: user.php");
    exit();
}
?>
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
    <link rel="stylesheet" href="style/adminStyle.css">
</head>

<body>
    <?php
    include 'nav.php';
    prikaziNav();
    ?>
    <div class="container mt-5">
        <h1 class="mt-5 pt-4">Admin page</h1>
    </div>
    <div class="row">
        <div class="col-md-3 col-12 mb-4 mt-4">
            <div id="list-example" class="list-group ms-2 sticky-top">
                <a class="list-group-item list-group-item-action" href="#proizvod">Product</a>
                <a class="list-group-item list-group-item-action" href="#akcija">Sale</a>
                <a class="list-group-item list-group-item-action" href="#korisnici">Users</a>
                <a class="list-group-item list-group-item-action" href="#kategorija">Category</a>
                <a class="list-group-item list-group-item-action" href="#proizvodjac">Producer</a>
            </div>
        </div>
        <div class="col-md-9 col-12">
            <div data-bs-spy="scroll" data-bs-target="#list-example" data-bs-smooth-scroll="true"
                class="scrollspy-example" tabindex="0">
                <h4 id="proizvod">Product</h4>
                <?php
                include 'admin_product.php';
                ?>

                <h4 id="akcija">Sale</h4>
                <?php
                include 'admin_sale.php';
                ?>

                <h4 id="korisnici">Users</h4>
                <?php
                $sql = "SELECT korisnikID, username, email, telefon, tip, aktivan FROM korisnici";
                $stmt = $pdo->prepare($sql);
                $stmt->execute();
                $korisnici = $stmt->fetchAll(PDO::FETCH_ASSOC);
                ?>

                <form method="POST" action="upd_user.php">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Type</th>
                                <th>Active</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($korisnici as $k): ?>
                                <tr>
                                    <td><?= htmlspecialchars($k['username']) ?></td>
                                    <td><?= htmlspecialchars($k['email']) ?></td>
                                    <td><?= htmlspecialchars($k['telefon']) ?></td>
                                    <td><?= $k['tip'] === 'A' ? 'Admin' : 'Korisnik' ?></td>
                                    <td>
                                        <input type="hidden" name="korisnici[<?= $k['korisnikID'] ?>][korisnikID]"
                                            value="<?= $k['korisnikID'] ?>">
                                        <select name="korisnici[<?= $k['korisnikID'] ?>][aktivan]" class="form-select">
                                            <option value="1" <?= $k['aktivan'] ? 'selected' : '' ?>>Active</option>
                                            <option value="0" <?= !$k['aktivan'] ? 'selected' : '' ?>>Blocked</option>
                                        </select>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="text-end">
                        <button type="submit" class="btn btn-secondary">Save Changes</button>
                    </div>
                </form>

                <h4 id="kategorija">Category</h4>
                <button class="btn btn-secondary mb-3" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                    Add Category
                </button>

                <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <form method="POST" action="ins_category.php">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addCategoryModalLabel">Add Category</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Zatvori"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="naziv" class="form-label">Category name</label>
                                        <input type="text" class="form-control" id="naziv" name="naziv" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary"
                                        data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-secondary">Add Category</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <h4 id="proizvodjac">Producer</h4>
                <button class="btn btn-secondary mb-3" data-bs-toggle="modal" data-bs-target="#addProducerModal">
                    Add Producer
                </button>

                <div class="modal fade" id="addProducerModal" tabindex="-1" aria-labelledby="addProducerModal"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <form method="POST" action="ins_producer.php">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addProducerModal">Add Producer</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Zatvori"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="naziv" class="form-label">Producer name</label>
                                        <input type="text" class="form-control" id="naziv" name="naziv" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary"
                                        data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-secondary">Add Producer</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootsrtap script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
        crossorigin="anonymous"></script>
</body>

</html>