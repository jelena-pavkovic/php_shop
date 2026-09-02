<button class="btn btn-secondary mb-3" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
    Add Category
</button>

<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="ins_category.php">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addCategoryModalLabel">Dodaj novu kategoriju</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Zatvori"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="naziv" class="form-label">Naziv kategorije</label>
                        <input type="text" class="form-control" id="naziv" name="naziv" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Otkaži</button>
                    <button type="submit" class="btn btn-secondary">Dodaj kategoriju</button>
                </div>
            </div>
        </form>
    </div>
</div>