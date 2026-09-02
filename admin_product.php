<button class="btn btn-secondary mb-3" data-bs-toggle="modal" data-bs-target="#addProductModal">Add Product</button>

<?php
$sql = "SELECT * FROM proizvodi";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$proizvodi = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sqlKat = "SELECT * FROM kategorije";
$stmtKat = $pdo->prepare($sqlKat);
$stmtKat->execute();
$kategorije = $stmtKat->fetchAll(PDO::FETCH_ASSOC);

$sqlProiz = "SELECT * FROM proizvodjaci";
$stmtProiz = $pdo->prepare($sqlProiz);
$stmtProiz->execute();
$proizvodjaci = $stmtProiz->fetchAll(PDO::FETCH_ASSOC);
?>

<form method="POST" action="upd_product.php">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Image</th>
                <th>Price (RSD)</th>
                <th>Quantity</th>
                <th>Category</th>
                <th>Manufacturer</th>
                <th>Status</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($proizvodi as $proizvod): ?>
                <tr>
                    <td><?= htmlspecialchars($proizvod['naziv']) ?></td>
                    <td><img src="<?= htmlspecialchars($proizvod['imgURL']) ?>" width="50"></td>
                    <td><input type="number" name="proizvodi[<?= $proizvod['proizvodID'] ?>][cena]"
                            value="<?= $proizvod['cena'] ?>" class="form-control"></td>
                    <td><input type="number" name="proizvodi[<?= $proizvod['proizvodID'] ?>][stanje]"
                            value="<?= $proizvod['stanje'] ?>" class="form-control"></td>
                    <td>
                        <select name="proizvodi[<?= $proizvod['proizvodID'] ?>][kategorijaID]" class="form-select">
                            <?php foreach ($kategorije as $k): ?>
                                <option value="<?= $k['kategorijaID'] ?>" <?= $k['kategorijaID'] == $proizvod['kategorijaID'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($k['naziv']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <select name="proizvodi[<?= $proizvod['proizvodID'] ?>][proizvodjacID]" class="form-select">
                            <?php foreach ($proizvodjaci as $p): ?>
                                <option value="<?= $p['proizvodjacID'] ?>" <?= $p['proizvodjacID'] == $proizvod['proizvodjacID'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($p['naziv']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <select name="proizvodi[<?= $proizvod['proizvodID'] ?>][status]" class="form-select">
                            <option value="Y" <?= $proizvod['status'] === 'Y' ? 'selected' : '' ?>>Yes</option>
                            <option value="N" <?= $proizvod['status'] === 'N' ? 'selected' : '' ?>>No</option>
                        </select>
                    </td>
                    <td>
                        <a href="delete_product.php?id=<?= $proizvod['proizvodID'] ?>" class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="text-end">
        <button type="submit" class="btn btn-secondary">Save Changes</button>
    </div>
</form>

<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="ins_product.php">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addProductModalLabel">Add New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="naziv" class="form-label">Name</label>
                        <input type="text" class="form-control" id="naziv" name="naziv" required>
                    </div>
                    <div class="mb-3">
                        <label for="imgURL" class="form-label">Image URL</label>
                        <input type="text" class="form-control" id="imgURL" name="imgURL">
                    </div>
                    <div class="mb-3">
                        <label for="cena" class="form-label">Price (RSD)</label>
                        <input type="number" class="form-control" id="cena" name="cena" required>
                    </div>
                    <div class="mb-3">
                        <label for="stanje" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="stanje" name="stanje" required>
                    </div>
                    <div class="mb-3">
                        <label for="kategorijaID" class="form-label">Category</label>
                        <select name="kategorijaID" class="form-select" required>
                            <?php foreach ($kategorije as $k): ?>
                                <option value="<?= $k['kategorijaID'] ?>"><?= htmlspecialchars($k['naziv']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="proizvodjacID" class="form-label">Manufacturer</label>
                        <select name="proizvodjacID" class="form-select" required>
                            <?php foreach ($proizvodjaci as $p): ?>
                                <option value="<?= $p['proizvodjacID'] ?>"><?= htmlspecialchars($p['naziv']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Y">Yes</option>
                            <option value="N">No</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-secondary">Add Product</button>
                </div>
            </div>
        </form>
    </div>
</div>