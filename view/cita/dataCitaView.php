<section id="cita" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2"><?= $titleDlg ?></h2>
            <p class="text-muted">Proporciona los datos de la cita</p>

            <?php foreach ($errors as $error) { ?>
            <div class="alert alert-danger py-2"><?= e($error) ?></div>
            <?php } ?>

            <form method="post" action="./new">
                <input type="hidden" id="id" name="id" value="<?= e($objCita->getId()) ?>" required>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <select id="cliente" name="cliente" class="form-select" required>
                            <option value="">Selecciona el cliente</option>
                            <?php
                            foreach ($listCliente as $item) { ?>
                            <option value="<?= e($item->getName()) ?>"
                                <?= $objCita->getCliente() === $item->getName() ? "selected" : "" ?>>
                                <?= e($item->getName()) ?></option>
                            <?php
                            } ?>
                        </select>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <select id="tatuador" name="tatuador" class="form-select" required>
                            <option value="">Selecciona el tatuador</option>
                            <?php
                            foreach ($listTatuador as $item) { ?>
                            <option value="<?= e($item->getName()) ?>"
                                <?= $objCita->getTatuador() === $item->getName() ? "selected" : "" ?>>
                                <?= e($item->getName()) ?></option>
                            <?php
                            } ?>
                        </select>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <select id="tatuaje" name="tatuaje" class="form-select" required>
                            <option value="">Selecciona el diseño</option>
                            <?php
                            foreach ($listTatuaje as $item) { ?>
                            <option value="<?= e($item->getName()) ?>"
                                <?= $objCita->getTatuaje() === $item->getName() ? "selected" : "" ?>>
                                <?= e($item->getName()) ?></option>
                            <?php
                            } ?>
                        </select>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="datetime-local" id="fecha" name="fecha" class="form-control"
                            placeholder="Fecha y hora" value="<?= e(str_replace(" ", "T", substr($objCita->getFecha(), 0, 16))) ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <select id="estado" name="estado" class="form-select" required>
                            <option value="">Selecciona el estado</option>
                            <?php
                            foreach ($listEstado as $item) { ?>
                            <option value="<?= e($item) ?>"
                                <?= $objCita->getEstado() === $item ? "selected" : "" ?>>
                                <?= e($item) ?></option>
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
