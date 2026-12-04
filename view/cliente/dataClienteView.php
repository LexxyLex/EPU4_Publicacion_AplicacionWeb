<section id="cliente" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2"><?= $titleDlg ?></h2>
            <p class="text-muted">Proporciona los datos del cliente</p>

            <?php foreach ($errors as $error) { ?>
            <div class="alert alert-danger py-2"><?= e($error) ?></div>
            <?php } ?>

            <form method="post" action="./new">
                <input type="hidden" id="id" name="id" value="<?= e($objCliente->getId()) ?>" required>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="text" id="name" name="name" class="form-control"
                            placeholder="Proporciona el nombre" value="<?= e($objCliente->getName()) ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="email" id="email" name="email" class="form-control"
                            placeholder="Proporciona el correo electrónico" value="<?= e($objCliente->getEmail()) ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="text" id="phone" name="phone" class="form-control"
                            placeholder="Proporciona el teléfono" value="<?= e($objCliente->getPhone()) ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="date" id="birthdate" name="birthdate" class="form-control"
                            placeholder="Fecha de nacimiento" value="<?= e($objCliente->getBirthdate()) ?>" required>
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
