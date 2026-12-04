<section id="portada" class="hero-section text-white text-center py-5 position-relative overflow-hidden">
    <div class="container py-4 position-relative z-1">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <img src="<?= $base ?>/resources/imagenes/logo.png" alt="Logo de Tinta Pléyades"
                    class="rounded-circle border border-ink-accent border-2 shadow mb-3 bg-black"
                    style="height: 90px; width: 90px; object-fit: cover;">
                <span class="badge bg-ink-accent text-white fs-6 mb-3 px-3 py-2 rounded-pill shadow-sm d-block">
                    <i class="fa-solid fa-pen-nib me-1"></i> Evidencia U4: Publicación de Aplicaciones Web
                </span>
                <h2 class="display-4 mb-3 text-white brand-title">Tinta Pléyades</h2>
                <p class="lead mb-4 text-light">
                    Sistema web para administrar un estudio de tatuajes: el catálogo de diseños, los estilos,
                    los tatuadores, los clientes y la agenda de citas. Desarrollado con PHP orientado a objetos,
                    arquitectura MVC, Front Controller y MariaDB.
                </p>
                <a href="<?= $base ?>/tatuaje/main" class="btn btn-ink btn-lg px-4 shadow">
                    Ver catálogo <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
                <a href="<?= $base ?>/user/login" class="btn btn-outline-light btn-lg px-4 ms-2">
                    Iniciar Sesión
                </a>
            </div>
        </div>
    </div>
    <div class="hero-bg-overlay"></div>
</section>

<section id="accesos" class="py-4 bg-light border-bottom">
    <div class="container">
        <p class="text-center text-muted small mb-3">
            <i class="fa-solid fa-lock me-1"></i> Accesos rápidos (requieren iniciar sesión)
        </p>
        <div class="row g-3 justify-content-center">
            <div class="col-6 col-lg-3">
                <a href="<?= $base ?>/tatuaje/main" class="text-decoration-none">
                    <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                        <div class="card-body p-3">
                            <i class="fa-solid fa-pen-nib fs-3 text-ink mb-2"></i>
                            <h3 class="h6 fw-bold text-dark mb-1">Catálogo</h3>
                            <p class="text-muted small mb-0">Diseños disponibles y sus precios.</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-lg-3">
                <a href="<?= $base ?>/cita/main" class="text-decoration-none">
                    <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                        <div class="card-body p-3">
                            <i class="fa-solid fa-calendar-check fs-3 text-ink mb-2"></i>
                            <h3 class="h6 fw-bold text-dark mb-1">Citas</h3>
                            <p class="text-muted small mb-0">Agenda de sesiones del estudio.</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-lg-3">
                <a href="<?= $base ?>/cliente/main" class="text-decoration-none">
                    <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                        <div class="card-body p-3">
                            <i class="fa-solid fa-address-card fs-3 text-ink mb-2"></i>
                            <h3 class="h6 fw-bold text-dark mb-1">Clientes</h3>
                            <p class="text-muted small mb-0">Registro de clientes.</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-lg-3">
                <a href="<?= $base ?>/tatuador/main" class="text-decoration-none">
                    <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                        <div class="card-body p-3">
                            <i class="fa-solid fa-user-pen fs-3 text-ink mb-2"></i>
                            <h3 class="h6 fw-bold text-dark mb-1">Tatuadores</h3>
                            <p class="text-muted small mb-0">Equipo de artistas.</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<section id="estilos" class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="h3">Estilos que trabajamos</h2>
            <p class="text-muted">Cada diseño del catálogo pertenece a uno de estos estilos</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-ink text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                            style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-eye fs-4"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Realismo</h3>
                        <p class="text-muted small mb-0">Retratos y escenas con sombreado detallado, en negro y gris o a color.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-ink text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                            style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-anchor fs-4"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Tradicional</h3>
                        <p class="text-muted small mb-0">Líneas gruesas y paleta limitada con motivos clásicos como rosas y anclas.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-ink text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                            style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-square fs-4"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Blackwork</h3>
                        <p class="text-muted small mb-0">Tinta negra sólida, patrones geométricos y contraste alto.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-ink text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                            style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-feather fs-4"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Fine line</h3>
                        <p class="text-muted small mb-0">Trazos delgados para piezas pequeñas, delicadas y minimalistas.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-ink text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                            style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-droplet fs-4"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Acuarela</h3>
                        <p class="text-muted small mb-0">Manchas de color con degradados que imitan la pintura en agua.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-ink text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                            style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-dragon fs-4"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Neotradicional</h3>
                        <p class="text-muted small mb-0">Evolución del tradicional con más detalle y una paleta más amplia.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="cuidados" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="h3">Del diseño a la cicatrización</h2>
            <p class="text-muted">Así es el proceso de un tatuaje en el estudio</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-ink text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                            style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-comments fs-4"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">1. Consulta y diseño</h3>
                        <p class="text-muted small mb-0">Se define la idea, la zona del cuerpo y el tamaño. Con eso se prepara el diseño y se agenda la cita.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-ink text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                            style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-pen-nib fs-4"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">2. Sesión</h3>
                        <p class="text-muted small mb-0">Se prepara la piel, se usa material desechable y el tatuador trabaja el diseño acordado.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-ink text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                            style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-hand-holding-heart fs-4"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">3. Cuidados posteriores</h3>
                        <p class="text-muted small mb-0">Lavar con jabón neutro, hidratar con poca crema y evitar sol, alberca y rascado mientras cicatriza.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="proyecto" class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="h3">Datos del proyecto</h2>
            <p class="text-muted">Información académica de la evidencia</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-ink text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                            style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-school fs-4"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Institución</h3>
                        <p class="text-muted small mb-0">Universidad Politécnica del Estado de Morelos (UPEMOR)</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-ink text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                            style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-graduation-cap fs-4"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Carrera</h3>
                        <p class="text-muted small mb-0">Ingeniería en Tecnologías de la Información e Innovación Digital (IID)</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-ink text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                            style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-laptop-code fs-4"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Asignatura</h3>
                        <p class="text-muted small mb-0">Aplicaciones Web - Grupo 4A</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-ink text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                            style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-chalkboard-user fs-4"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Docente</h3>
                        <p class="text-muted small mb-0">Nancy Zúñiga Escobedo</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="equipo" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="h3">Equipo Pléyades</h2>
            <p class="text-muted">Integrantes que desarrollaron el proyecto</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-ink text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                            style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-user fs-4"></i>
                        </div>
                        <h3 class="h5 mb-0">Ricardo Emiliano Barrera Perez</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-ink text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                            style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-user fs-4"></i>
                        </div>
                        <h3 class="h5 mb-0">Diego Armando Galindo Escalante</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-ink text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                            style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-user fs-4"></i>
                        </div>
                        <h3 class="h5 mb-0">Oscar Enrique Tapia Ortiz</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="repositorio" class="py-5 border-top">
    <div class="container text-center">
        <h2 class="h3 mb-2">Repositorio del proyecto</h2>
        <p class="text-muted mb-3">El código fuente completo está disponible en GitHub</p>
        <a href="https://github.com/SPECTRUM00-prog/tatuajes" target="_blank" class="btn btn-ink px-4">
            <i class="fa-brands fa-github me-2"></i>github.com/SPECTRUM00-prog/tatuajes
        </a>
    </div>
</section>
