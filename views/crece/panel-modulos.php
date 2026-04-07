<nav class="navbar navbar-pm navbar-expand-lg fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand navbar-brand-pm" href="/panel-modulos">
            <div class="inicio-pm">
                <div>
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="30"
                        height="30"
                        viewBox="0 0 24 24"
                        fill="#FFF">
                        <path d="M12.707 2.293l9 9c.63 .63 .184 1.707 -.707 1.707h-1v6a3 3 0 0 1 -3 3h-1v-7a3 3 0 0 0 -2.824 -2.995l-.176 -.005h-2a3 3 0 0 0 -3 3v7h-1a3 3 0 0 1 -3 -3v-6h-1c-.89 0 -1.337 -1.077 -.707 -1.707l9 -9a1 1 0 0 1 1.414 0m.293 11.707a1 1 0 0 1 1 1v7h-4v-7a1 1 0 0 1 .883 -.993l.117 -.007z" />
                    </svg>
                </div>
                <div>
                    <p>Panel</p>
                </div>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
            <svg
                xmlns="http://www.w3.org/2000/svg"
                width="40"
                height="40"
                viewBox="0 0 24 24"
                fill="none"
                stroke="#FFF"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M4 6l16 0" />
                <path d="M4 12l16 0" />
                <path d="M4 18l16 0" />
            </svg>
        </button>
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
            <div class="offcanvas-header">
                <img src="/build/img/logo-crece.webp" alt="Logo del programa CRECE" class="navbar--logo navbar--logo__offcanvas" />
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body mt-3">
                <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                    <li class="offcanvas-body nav-item">
                        <a class="nav-link-c-pm nav-link-c--active-pm" aria-current="page" href="/panel-modulos">Panel</a>
                    </li>
                    <li class="offcanvas-body nav-item">
                        <a class="nav-link-c-pm" href="#">Perfil</a>
                    </li>
                    <li class="offcanvas-body nav-item">
                        <a class="nav-link-c-pm" href="/logout">Cerrar sesión</a>
                    </li>
                    <li class="offcanvas-body nav-item">
                        <a class="nav-link-c-pm" href="#">Saber más</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
<main>
    <header class="encabezado-panel">
        <div class="encabezado-panel-instituciones">
            <a href="https://www.ipn.mx/" target="_blank">
                <img class="encabezado-panel__logo" src="/build/img/logo-ipn.webp" alt="IPN">
            </a>

            <a href="https://www.escom.ipn.mx/" target="_blank">
                <img class="encabezado-panel__logo" src="/build/img/logo-escom.webp" alt="ESCOM">
            </a>

            <a href="https://www.unam.mx/" target="_blank">
                <img class="encabezado-panel__logo" src="/build/img/logo-unam.webp" alt="UNAM">
            </a>

            <a href="https://suayed.iztacala.unam.mx/" target="_blank">
                <img class="encabezado-panel__logo" src="/build/img/logo-suayed.webp" alt="FES Iztacala / SUAYED">
            </a>

            <a href="https://labpsiit.iztacala.unam.mx/" target="_blank">
                <img class="encabezado-panel__logo" src="/build/img/logo-labpsiit.webp" alt="LABPSIIT">
            </a>
        </div>
        <div class="encabezado-panel-logo-crece">
            <img class="encabezado-panel__logo" src="/build/img/logo-crece.webp" alt="Logo del programa CRECE" />
        </div>
    </header>

    <section class="panel-section section-a">
        <div class="panel-grid">
            <div class="panel-text">
                <h1>Guía para el usuario</h1>
                <p>Guía para navegar dentro del sistema CRECE y seguimiento del progreso.</p>
                <a class="btn-pm" onclick="mostrarSeccionA()">Revisar</a>
            </div>
            <div class="panel-image">
                <div class="campo-girasol"></div>
            </div>
        </div>

        <div id="contenido-seccion-a" class="contenido-a">
            <span class="cerrar" onclick="cerrarSeccionA()">×</span>

            <h2 class="titulo-c-a">Conoce CRECE</h2>

            <h3>¡Te damos la más cordial bienvenida!</h3>

            <p>Al equipo del programa CRECE nos entusiasma que formes parte de este programa de acompañamiento y que puedas aprovechar todas las herramientas diseñadas para apoyar tu bienestar y calidad de vida.</p>

            <p>Para comenzar, te invitamos a ver el siguiente video donde conocerás en qué consiste el programa CRECE.</p>

            <div class="video-placeholder">Video A1 - ¿Qué es CRECE?</div>

            <p>Ahora que conoces más sobre CRECE, te invitamos a familiarizarte con tu espacio y con las acciones que puedes realizar dentro de él.</p>

            <h3>Panel principal</h3>
        </div>
    </section>
    <div class="divisor"></div>
    <!-- <section class="seccion-modulos">
        <h1 class="titulo-seccion-modulos">Recorrido del programa crece</h1>
        <div class="contenedor-modulos">
            <div class="modulo">
                <div class="icono-modulo">
                    <div class="icono-modulo-1">

                    </div>
                </div>
                <p class="num-modulo">Módulo 1</p>
                <h2 class="titulo-modulo">Reconociendo el terreno</h2>
                <p class="descripcion-modulo">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Repellat corrupti maxime eius, magnam in ipsa. Doloremque amet nisi ad atque porro nihil qui autem aliquid, accusantium, nulla officia cum ab.</p>
            </div>
            <div class="modulo">
                <div class="icono-modulo"></div>
                <p class="num-modulo">Número de módulo</p>
                <h2 class="titulo-modulo">Título módulo</h2>
                <p class="descripcion-modulo">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Repellat corrupti maxime eius, magnam in ipsa. Doloremque amet nisi ad atque porro nihil qui autem aliquid, accusantium, nulla officia cum ab.</p>
            </div>
            <div class="modulo">
                <div class="icono-modulo"></div>
                <p class="num-modulo">Número de módulo</p>
                <h2 class="titulo-modulo">Título módulo</h2>
                <p class="descripcion-modulo">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Repellat corrupti maxime eius, magnam in ipsa. Doloremque amet nisi ad atque porro nihil qui autem aliquid, accusantium, nulla officia cum ab.</p>
            </div>
            <div class="modulo">
                <div class="icono-modulo"></div>
                <p class="num-modulo">Número de módulo</p>
                <h2 class="titulo-modulo">Título módulo</h2>
                <p class="descripcion-modulo">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Repellat corrupti maxime eius, magnam in ipsa. Doloremque amet nisi ad atque porro nihil qui autem aliquid, accusantium, nulla officia cum ab.</p>
            </div>
            <div class="modulo">
                <div class="icono-modulo"></div>
                <p class="num-modulo">Número de módulo</p>
                <h2 class="titulo-modulo">Título módulo</h2>
                <p class="descripcion-modulo">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Repellat corrupti maxime eius, magnam in ipsa. Doloremque amet nisi ad atque porro nihil qui autem aliquid, accusantium, nulla officia cum ab.</p>
            </div>
            <div class="modulo">
                <div class="icono-modulo"></div>
                <p class="num-modulo">Número de módulo</p>
                <h2 class="titulo-modulo">Título módulo</h2>
                <p class="descripcion-modulo">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Repellat corrupti maxime eius, magnam in ipsa. Doloremque amet nisi ad atque porro nihil qui autem aliquid, accusantium, nulla officia cum ab.</p>
            </div>
            <div class="modulo">
                <div class="icono-modulo"></div>
                <p class="num-modulo">Número de módulo</p>
                <h2 class="titulo-modulo">Título módulo</h2>
                <p class="descripcion-modulo">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Repellat corrupti maxime eius, magnam in ipsa. Doloremque amet nisi ad atque porro nihil qui autem aliquid, accusantium, nulla officia cum ab.</p>
            </div>
        </div>
    </section> -->

    <section class="seccion-modulos">
        <h1 class="titulo-seccion-modulos">Recorrido del Programa CRECE</h1>
        <div class="contenedor-modulos">
            <?php foreach ($progresos as $modulo): ?>
                <?php
                $estaBloqueado = ($modulo['estatus'] === 'bloqueado');
                $esCompletado = ($modulo['estatus'] === 'completado');
                ?>

                <div class="modulo <?php echo $estaBloqueado ? 'modulo--bloqueado' : ''; ?>">
                    <div class="icono-modulo">
                        <?php if ($estaBloqueado): ?>
                            <div class="candado-pm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                            </div>
                        <?php else: ?>
                            <div class="icono-modulo-<?php echo $modulo['id_modulo']; ?>"></div>
                        <?php endif; ?>
                    </div>

                    <p class="num-modulo">Módulo <?php echo $modulo['id_modulo']; ?></p>
                    <h2 class="titulo-modulo"><?php echo s($modulo['nombre_modulo']); ?></h2>

                    <div class="modulo-footer">
                        <?php if ($estaBloqueado): ?>
                            <p class="descripcion-modulo">Este módulo se encuentra bloqueado. Completa las etapas anteriores para acceder.</p>
                            <span class="btn-pm btn-pm--bloqueado">Bloqueado</span>
                        <?php else: ?>

                            <div class="modulo-progreso-visual">
                                <?php
                                $totalCirculos = 5;

                                // Restamos 1 al valor de la base de datos para mostrar tareas COMPLETADAS
                                // Usamos max(0, ...) para evitar números negativos si el valor inicial fuera 0
                                $progresoActual = max(0, (int)$modulo['actividad_actual'] - 1);

                                // Nos aseguramos de no exceder los 5 círculos
                                $progresoActual = min(5, $progresoActual);

                                for ($i = 1; $i <= $totalCirculos; $i++):
                                ?>
                                    <div class="circulo-progreso <?php echo ($i <= $progresoActual) ? 'circulo-progreso--activo' : ''; ?>"></div>
                                <?php endfor; ?>
                            </div>

                            <a href="/modulo<?php echo $modulo['id_modulo']; ?>" class="btn-pm">
                                <?php echo $esCompletado ? 'Repasar' : 'Continuar'; ?>
                            </a>

                            <div class="descripcion-expandible">
                                <div class="descripcion-contenido">
                                    <p class="descripcion-modulo"><?php echo s($modulo['descripcion']); ?></p>
                                </div>
                            </div>

                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <div class="divisor"></div>

    <section class="panel-section section-b">
        <div class="panel-grid">
            <div class="panel-text">
                <h2>Integración y evaluación</h2>
                <p>Evaluación final del impacto formativo.</p>
            </div>
            <div class="panel-image">
                <img src="assets/atardecer.jpg" alt="Imagen sección B">
            </div>
        </div>
    </section>

    <footer class="main-footer footer-pm">
        <div class="footer-content contenedor">

            <div class="logo-icon-row">

                <div class="developed-by-logos">
                    <div class="circle-item"><img src="/build/img/logo-ipn.webp" alt="IPN" class="logo-item"></div>
                    <div class="circle-item"><img src="/build/img/logo-escom.webp" alt="ESCOM" class="logo-item"></div>
                    <div class="circle-item"><img src="/build/img/logo-unam.webp" alt="UNAM" class="logo-item"></div>
                    <div class="circle-item"><img src="/build/img/logo-suayed.webp" alt="FES Iztacala" class="logo-item"></div>
                    <div class="circle-item"><img src="/build/img/logo-labpsiit.webp" alt="Labpsiit" class="logo-item"></div>
                    <h4 class="footer-title developed">Desarrollado por</h4>
                </div>

                <div class="social-media-group">

                    <div class="circle-item social-icon-wrapper"><a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a></div>
                    <div class="circle-item social-icon-wrapper"><a href="#" class="social-icon"><i class="fab fa-instagram"></i></a></div>
                    <div class="circle-item social-icon-wrapper"><a href="#" class="social-icon"><i class="fab fa-youtube"></i></a></div>
                    <h4 class="footer-title social">Nuestras redes sociales</h4>
                </div>
            </div>

            <div class="contact-legal-info">
                <p>¿Tienes dudas?: <a href="mailto:correo@correo.com">correo@correo.com</a></p>
                <p><a href="#">Aviso de privacidad</a></p>
                <p>Domicilio: Av. de los Barrios No. 1, Los Reyes Iztacala, Tlalnepantla de Baz. Méx. 54090</p>
            </div>
        </div>
    </footer>
</main>

<script>
    function toggleModule(element) {
        document.querySelectorAll('.module-main').forEach(mod => {
            if (mod !== element) {
                mod.classList.remove('active');
            }
        });
        element.classList.toggle('active');
    }

    function mostrarSeccionA() {
        document.getElementById("contenido-seccion-a").style.display = "block";
    }

    function cerrarSeccionA() {
        document.getElementById("contenido-seccion-a").style.display = "none";
    }
</script>