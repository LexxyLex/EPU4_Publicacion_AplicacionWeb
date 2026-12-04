<section id="estilo" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2"><?= $titleDlg ?></h2>
            <p class="text-muted">Proporciona los datos del estilo</p>

            <?php foreach ($errors as $error) { ?>
            <div class="alert alert-danger py-2"><?= e($error) ?></div>
            <?php } ?>

            <form method="post" action="./new">
                <input type="hidden" id="id" name="id" value="<?= e($objEstilo->getId()) ?>" required>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="text" id="name" name="name" class="form-control"
                            placeholder="Proporciona el nombre del estilo" value="<?= e($objEstilo->getName()) ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="text" id="description" name="description" class="form-control"
                            placeholder="Proporciona la descripción" value="<?= e($objEstilo->getDescription()) ?>" required>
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
