<section id="cita" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2">Citas</h2>
            <p class="text-muted">Agenda de sesiones del estudio</p>
            <div class="row justify-content-center mt-3">
                <div class="col-md-6">
                    <input type="text" id="filter-cita" class="form-control"
                        placeholder="🔍 Filtrar por cliente (ej. Mariana)...">
                </div>
                <div class="col-md-3">
                    <a href="./new" class="btn btn-ink btn-sm mt-2">Agendar nueva cita</a>
                </div>
                <div class="col-md-12 mt-2">
                    <?php foreach ($errors as $error) { ?>
                    <div class="alert alert-danger py-2"><?= e($error) ?></div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="row g-4" id="cita-list">
            <?php
            foreach ($listCita as $cita) { ?>
            <div class="col-md-4 cita-card" data-nombre="<?= e($cita->getCliente()) ?>">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-ink text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                            style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-calendar-check fs-4"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2"><?= e($cita->getCliente()) ?></h3>
                        <p class="small mb-1"><i class="fa-solid fa-user-pen me-1"></i><?= e($cita->getTatuador()) ?></p>
                        <p class="text-muted small mb-1"><i class="fa-solid fa-pen-nib me-1"></i><?= e($cita->getTatuaje()) ?></p>
                        <p class="small mb-1"><i class="fa-regular fa-clock me-1"></i><?= e(date("d/m/Y H:i", strtotime($cita->getFecha()))) ?></p>
                        <?php $colores = ["Pendiente" => "warning text-dark", "Confirmada" => "success", "Realizada" => "secondary", "Cancelada" => "danger"]; ?>
                        <span class="badge bg-<?= $colores[$cita->getEstado()] ?? "dark" ?>"><?= e($cita->getEstado()) ?></span>

                        <div class="d-flex justify-content-center align-items-center gap-2 mt-3">
                            <button class="btn btn-outline-dark btn-sm btn-info-card"
                                data-info="Cliente: <?= e($cita->getCliente()) ?> | Tatuador: <?= e($cita->getTatuador()) ?> | Diseño: <?= e($cita->getTatuaje()) ?> | Estado: <?= e($cita->getEstado()) ?>">Ver</button>

                            <form method="post" action="./edit" class="m-0">
                                <input type="hidden" name="id" value="<?= e($cita->getId()) ?>" required>
                                <button type="submit" class="btn btn-outline-warning btn-sm">Editar</button>
                            </form>

                            <form method="post" action="./delete" class="m-0 form-eliminar">
                                <input type="hidden" name="id" value="<?= e($cita->getId()) ?>" required>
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
