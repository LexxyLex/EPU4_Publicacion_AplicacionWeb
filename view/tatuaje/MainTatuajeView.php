<section id="tatuaje" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2">Catálogo de tatuajes</h2>
            <p class="text-muted">Diseños disponibles en el estudio con su precio de referencia</p>
            <div class="row justify-content-center mt-3">
                <div class="col-md-6">
                    <input type="text" id="filter-tatuaje" class="form-control"
                        placeholder="🔍 Filtrar diseño (ej. Rosa con daga)...">
                </div>
                <div class="col-md-3">
                    <a href="./new" class="btn btn-ink btn-sm mt-2">Agregar nuevo diseño</a>
                </div>
                <div class="col-md-12 mt-2">
                    <?php foreach ($errors as $error) { ?>
                    <div class="alert alert-danger py-2"><?= e($error) ?></div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="row g-4" id="tatuaje-list">
            <?php
            foreach ($listTatuaje as $tatuaje) { ?>
            <div class="col-md-4 tatuaje-card" data-nombre="<?= e($tatuaje->getName()) ?>">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-ink text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                            style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-pen-nib fs-4"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2"><?= e($tatuaje->getName()) ?></h3>
                        <p class="text-muted small mb-1"><?= e($tatuaje->getDescription()) ?></p>
                        <p class="fw-bold text-ink mb-0">$<?= e($tatuaje->getPrice()) ?></p>
                        <p class="text-muted small"><i class="fa-solid fa-tag me-1"></i><?= e($tatuaje->getEstilo()) ?></p>

                        <div class="d-flex justify-content-center align-items-center gap-2 mt-3">
                            <button class="btn btn-outline-dark btn-sm btn-info-card"
                                data-info="Diseño: <?= e($tatuaje->getName()) ?> | Precio: $<?= e($tatuaje->getPrice()) ?> | Estilo: <?= e($tatuaje->getEstilo()) ?>">Ver</button>

                            <form method="post" action="./edit" class="m-0">
                                <input type="hidden" name="id" value="<?= e($tatuaje->getId()) ?>" required>
                                <button type="submit" class="btn btn-outline-warning btn-sm">Editar</button>
                            </form>

                            <form method="post" action="./delete" class="m-0 form-eliminar">
                                <input type="hidden" name="id" value="<?= e($tatuaje->getId()) ?>" required>
                                <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            }
            ?>
        </div>
    </div>
</section>
