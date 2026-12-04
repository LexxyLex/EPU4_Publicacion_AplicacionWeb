<header class="bg-ink text-white py-3 border-bottom border-3 border-ink-accent">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <img src="<?= $base ?>/resources/imagenes/logo.png" alt="Logo de Tinta Pléyades"
                class="rounded-circle border border-2 border-ink-accent bg-black"
                style="height: 55px; width: 55px; object-fit: cover;">
            <h1 class="h4 mb-0 text-light brand-title">
                Tinta Pléyades
            </h1>
        </div>
        <nav aria-label="Accesos de sesión">
            <ul class="nav align-items-center">
                <?php if (!isset($_SESSION["login"])) { ?>
                <li class="nav-item">
                    <a href="<?= $base ?>/user/new" class="nav-link text-white-50 px-2 hover-light">
                        <i class="fa-solid fa-user-plus me-1"></i> Registrarse
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= $base ?>/user/login" class="btn btn-sm btn-outline-ink ms-2">
                        <i class="fa-solid fa-right-to-bracket me-1"></i> Iniciar Sesión
                    </a>
                </li>
                <?php } else { ?>
                <li class="nav-item">
                    <span class="nav-link text-white-50 px-2">
                        <i class="fa-solid fa-user me-1"></i> <?= e($_SESSION["userName"]) ?>
                    </span>
                </li>
                <li class="nav-item">
                    <a href="<?= $base ?>/user/logout" class="btn btn-sm btn-outline-ink ms-2">
                        <i class="fa-solid fa-right-from-bracket me-1"></i> Cerrar Sesión
                    </a>
                </li>
                <?php } ?>
            </ul>
        </nav>
    </div>
</header>
