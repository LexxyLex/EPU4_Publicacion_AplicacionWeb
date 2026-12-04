<section id="cliente" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2">Clientes</h2>
            <p class="text-muted">Personas que han agendado o realizado un tatuaje</p>
            <div class="row justify-content-center mt-3">
                <div class="col-md-6">
                    <input type="text" id="filter-cliente" class="form-control"
                        placeholder="🔍 Filtrar cliente (ej. Mariana)...">
                </div>
                <div class="col-md-3">
                    <a href="./new" class="btn btn-ink btn-sm mt-2">Agregar nuevo cliente</a>
                </div>
                <div class="col-md-12 mt-2">
                    <?php foreach ($errors as $error) { ?>
                    <div class="alert alert-danger py-2"><?= e($error) ?></div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="row g-4" id="cliente-list">
            <?php
            foreach ($listCliente as $cliente) { ?>
            <div class="col-md-4 cliente-card" data-nombre="<?= e($cliente->getName()) ?>">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-ink text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                            style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-address-card fs-4"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2"><?= e($cliente->getName()) ?></h3>
                        <p class="text-muted small mb-1"><?= e($cliente->getEmail()) ?></p>
                        <p class="small mb-0"><i class="fa-solid fa-phone me-1"></i><?= e($cliente->getPhone()) ?></p>

                        <div class="d-flex justify-content-center align-items-center gap-2 mt-3">
                            <button class="btn btn-outline-dark btn-sm btn-info-card"
                                data-info="Cliente: <?= e($cliente->getName()) ?> | Correo: <?= e($cliente->getEmail()) ?> | Teléfono: <?= e($cliente->getPhone()) ?>">Ver</button>

                            <form method="post" action="./edit" class="m-0">
                                <input type="hidden" name="id" value="<?= e($cliente->getId()) ?>" required>
                                <button type="submit" class="btn btn-outline-warning btn-sm">Editar</button>
                            </form>

                            <form method="post" action="./delete" class="m-0 form-eliminar">
                                <input type="hidden" name="id" value="<?= e($cliente->getId()) ?>" required>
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
