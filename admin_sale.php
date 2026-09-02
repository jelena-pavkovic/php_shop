<?php
$sqlAkcije = "SELECT a.*, p.naziv AS proizvod_naziv, k.naziv AS kategorija_naziv 
                                FROM akcije a 
                                LEFT JOIN proizvodi p ON a.proizvodID = p.proizvodID
                                LEFT JOIN kategorije k ON a.kategorijaID = k.kategorijaID";
$stmtAkcije = $pdo->prepare($sqlAkcije);
$stmtAkcije->execute();
$akcije = $stmtAkcije->fetchAll(PDO::FETCH_ASSOC);

$sqlProizvodi = "SELECT proizvodID, naziv FROM proizvodi";
$stmtProizvodi = $pdo->prepare($sqlProizvodi);
$stmtProizvodi->execute();
$proizvodi = $stmtProizvodi->fetchAll(PDO::FETCH_ASSOC);

$sqlKategorije = "SELECT * FROM kategorije";
$stmtKategorije = $pdo->prepare($sqlKategorije);
$stmtKategorije->execute();
$kategorije = $stmtKategorije->fetchAll(PDO::FETCH_ASSOC);
?>

<button class="btn btn-secondary mb-3" data-bs-toggle="modal" data-bs-target="#addSaleModal">Add Sale</button>

<form method="POST" action="upd_sale.php">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Product</th>
                <th>Category</th>
                <th>Percentage (%)</th>
                <th>Starts</th>
                <th>Ends</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($akcije as $akcija): ?>
                <tr>
                    <td><?= htmlspecialchars($akcija['proizvod_naziv'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($akcija['kategorija_naziv'] ?? '-') ?></td>
                    <td>
                        <input type="hidden" name="akcije[<?= $akcija['akcijaID'] ?>][akcijaID]"
                            value="<?= $akcija['akcijaID'] ?>">
                        <input type="number" name="akcije[<?= $akcija['akcijaID'] ?>][postotak]"
                            value="<?= $akcija['postotak'] ?>" class="form-control" min="0" max="100" required>
                    </td>
                    <td>
                        <input type="date" name="akcije[<?= $akcija['akcijaID'] ?>][start_at]"
                            value="<?= $akcija['start_at'] ?>" class="form-control" required>
                    </td>
                    <td>
                        <input type="date" name="akcije[<?= $akcija['akcijaID'] ?>][end_at]"
                            value="<?= $akcija['end_at'] ?>" class="form-control" required>
                    </td>
                    <td>
                        <a href="delete_sale.php?id=<?= $akcija['akcijaID'] ?>" class="btn btn-danger btn-sm"
                            onclick="return confirm('Da li ste sigurni da želite da obrišete ovu akciju?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="text-end mb-4">
        <button type="submit" class="btn btn-secondary">Save changes</button>
    </div>
</form>


<div class="modal fade" id="addSaleModal" tabindex="-1" aria-labelledby="addSaleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="ins_sale.php">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addSaleModalLabel">New sale</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Zatvori"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="proizvodID" class="form-label">Proizvod (opciono)</label>
                        <select name="proizvodID" id="proizvodID" class="form-select">
                            <option value="">-- Select a product or leave blank --</option>
                            <?php foreach ($proizvodi as $p): ?>
                                <option value="<?= $p['proizvodID'] ?>"><?= htmlspecialchars($p['naziv']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="kategorijaID" class="form-label">Kategorija (opciono)</label>
                        <select name="kategorijaID" id="kategorijaID" class="form-select">
                            <option value="">-- Choose a category or leave blank --</option>
                            <?php foreach ($kategorije as $k): ?>
                                <option value="<?= $k['kategorijaID'] ?>">
                                    <?= htmlspecialchars($k['naziv']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="postotak" class="form-label">Percentage (%)</label>
                        <input type="number" class="form-control" id="postotak" name="postotak" min="0" max="100"
                            required>
                    </div>
                    <div class="mb-3">
                        <label for="start_at" class="form-label">Start of sale</label>
                        <input type="date" class="form-control" id="start_at" name="start_at" required>
                    </div>
                    <div class="mb-3">
                        <label for="end_at" class="form-label">End of sale</label>
                        <input type="date" class="form-control" id="end_at" name="end_at" required>
                    </div>
                    <small class="text-muted">Enter a product or a category.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-secondary">Add sale</button>
                </div>
            </div>
        </form>
    </div>
</div>