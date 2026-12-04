<section id="tatuaje" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2"><?= $titleDlg ?></h2>
            <p class="text-muted">Proporciona los datos del diseño</p>

            <?php foreach ($errors as $error) { ?>
            <div class="alert alert-danger py-2"><?= e($error) ?></div>
            <?php } ?>

            <form method="post" action="./new">
                <input type="hidden" id="id" name="id" value="<?= e($objTatuaje->getId()) ?>" required>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="text" id="name" name="name" class="form-control"
                            placeholder="Proporciona el nombre del diseño" value="<?= e($objTatuaje->getName()) ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="text" id="description" name="description" class="form-control"
                            placeholder="Proporciona la descripción" value="<?= e($objTatuaje->getDescription()) ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="number" id="price" name="price" class="form-control" step="0.01" min="1"
                            placeholder="Proporciona el precio" value="<?= e($objTatuaje->getPrice()) ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <select id="estilo" name="estilo" class="form-select" required>
                            <option value="">Selecciona el estilo</option>
                            <?php
                            foreach ($listEstilo as $item) { ?>
                            <option value="<?= e($item->getName()) ?>"
                                <?= $objTatuaje->getEstilo() === $item->getName() ? "selected" : "" ?>>
                                <?= e($item->getName()) ?></option>
                            <?php
                            } ?>
                        </select>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-2">
                        <input type="submit" class="btn btn-ink" value="Guardar">
                    </div>
                    <div class="col-md-2">
                        <a href="./main" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
