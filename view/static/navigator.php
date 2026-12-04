<nav class="navbar navbar-expand-lg navbar-dark bg-ink-soft sticky-top shadow-sm" aria-label="Navegación Principal">
    <div class="container">
        <h2 class="visually-hidden">Navegación Principal</h2>
        <a class="navbar-brand d-lg-none brand-title" href="<?= $base ?>/"><img
                src="<?= $base ?>/resources/imagenes/logo.png" alt="" class="rounded-circle me-1"
                style="height: 28px; width: 28px; object-fit: cover;"> Tinta Pléyades</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
            aria-controls="navbarMain" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 w-100 justify-content-around fw-semibold">
                <li class="nav-item"><a class="nav-link" href="<?= $base ?>/"><i
                            class="fa-solid fa-house me-1"></i> Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base ?>/#estilos"><i
                            class="fa-solid fa-palette me-1"></i> Estilos</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base ?>/#cuidados"><i
                            class="fa-solid fa-hand-holding-heart me-1"></i> Cuidados</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base ?>/#proyecto"><i
                            class="fa-solid fa-circle-info me-1"></i> Proyecto</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base ?>/#equipo"><i
                            class="fa-solid fa-users me-1"></i> Equipo</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base ?>/#repositorio"><i
                            class="fa-brands fa-github me-1"></i> Repositorio</a></li>
                <?php
                if (isset($_SESSION["login"])) { ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false"><i class="fa-solid fa-gear me-1"></i> Administración</a>
                    <ul class="dropdown-menu dropdown-menu-dark">
                        <li><a class="dropdown-item" href="<?= $base ?>/tatuaje/main"><i
                                    class="fa-solid fa-pen-nib me-2"></i>Catálogo</a></li>
                        <li><a class="dropdown-item" href="<?= $base ?>/estilo/main"><i
                                    class="fa-solid fa-palette me-2"></i>Estilos</a></li>
                        <li><a class="dropdown-item" href="<?= $base ?>/tatuador/main"><i
                                    class="fa-solid fa-user-pen me-2"></i>Tatuadores</a></li>
                        <li><a class="dropdown-item" href="<?= $base ?>/cliente/main"><i
                                    class="fa-solid fa-address-card me-2"></i>Clientes</a></li>
                        <li><a class="dropdown-item" href="<?= $base ?>/cita/main"><i
                                    class="fa-solid fa-calendar-check me-2"></i>Citas</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= $base ?>/user/main"><i
                                    class="fa-solid fa-user me-2"></i>Usuarios</a></li>
                    </ul>
                </li><?php
                } ?>
            </ul>
        </div>
    </div>
</nav>
