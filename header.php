<!DOCTYPE html>
<html <?php
/**
 * Plantilla de Encabezado
 * 
 * Muestra la sección <head>, Muestra el menú.
 * Dentro de head viven las metaetiquetas que usamos para dar posicionamiento, nombre de la página
 * ejecuta el hook wp_head
 * 
 * @package     cigu-theme
 * @author      Área de Sistemas CIGU
 * @since       1.0.0
 * @link        https://developer.wordpress.org/reference/functions/language_attributes/
 * @link        https://developer-wordpress-org.translate.goog/reference/functions/bloginfo/?_x_tr_sl=en&_x_tr_tl=es&_x_tr_hl=es&_x_tr_pto=tc
 * @link        https://developer.wordpress.org/reference/functions/wp_head/
 * @link        https://developer.wordpress.org/reference/functions/body_class/
 * @link        https://developer.wordpress.org/reference/functions/wp_body_open/
 * @link        https://developer.wordpress.org/reference/functions/esc_url/
 */
 language_attributes(); 
 ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Coordinación de Igualdad de Género de la UNAM: políticas, formación, atención y recursos para una universidad igualitaria.">
    <?php wp_head(); ?>
</head>
<body id="inicio" <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <!-- Skip link (accesibilidad) -->
    <a href="#main-content" class="skip-link">Saltar al contenido principal</a>

    <!-- Banner superior dinámico: Podcast Violeta y Oro (Domingos 11:00 AM) -->
    <aside class="podcast-strip" id="podcastStrip" aria-label="Anuncio del podcast semanal Violeta y Oro">
        <div class="podcast-strip-container">
            <i class="fas fa-podcast" aria-hidden="true"></i>
            <span class="podcast-strip-text" id="podcastStripText">
                Próximo episodio de <strong>Violeta y Oro</strong> (Domingos 11:00 AM):
            </span>
            <span class="podcast-strip-short" id="podcastStripShort" aria-hidden="true">
                <strong>Violeta y Oro</strong> en:
            </span>
            <span class="countdown" id="podcastCountdown" aria-hidden="true">
                <span class="countdown-unit" id="cd-days">00</span><span class="countdown-label">d</span>
                <span class="countdown-unit" id="cd-hours">00</span><span class="countdown-label">h</span>
                <span class="countdown-unit" id="cd-mins">00</span><span class="countdown-label">m</span>
                <span class="countdown-unit" id="cd-secs">00</span><span class="countdown-label">s</span>
            </span>
            <span class="sr-only" id="podcastSrText">Próximo episodio de Violeta y Oro: domingo a las 11:00 horas.</span>
            <a href="#actividades-podcast" class="podcast-strip-cta" id="podcastStripCta">Ver episodios</a>
        </div>
    </aside>

    <!-- Comienza el header -->
    <header>
        <div class="header-container">
            <!-- Logotipo UNAM + CIGU enlazado al inicio -->
            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo" aria-label="Coordinación para la Igualdad de Género UNAM — Ir al inicio">
                <img src="https://www.icat.unam.mx/wp-content/uploads/2021/11/Copia-de-Logotipo-UNAM.-Oro.-Fondo-transparente.png" alt="Escudo de la UNAM">
                <span class="logo-divider" aria-hidden="true"></span>
                <span class="logo-cigu">
                    <!-- Placeholder SVG del logotipo institucional de la CIGU (sustituible por el archivo oficial) -->
                    <svg class="logo-cigu-mark" viewBox="0 0 48 48" role="img" aria-label="Logotipo CIGU" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="24" cy="24" r="22" fill="rgba(215,172,48,0.18)" stroke="#F0C862" stroke-width="2.5"/>
                        <text x="24" y="29" text-anchor="middle" fill="#FFFFFF" font-family="Segoe UI, sans-serif" font-size="13" font-weight="800" letter-spacing="0.5">CIGU</text>
                    </svg>
                    <span class="logo-text">
                        <span class="logo-title" style="display:block;">Igualdad de Género</span>
                        <span class="logo-subtitle" style="display:block;">UNAM</span>
                    </span>
                </span>
            </a>

            <button type="button" class="menu-toggle" aria-label="Abrir menú principal" aria-expanded="false" aria-controls="mainNav">
                <svg class="icon-bars" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
                <svg class="icon-close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>

            <!-- Menú Principal: Conoce la CIGU, Cursos, Actividades, Recursos -->
            <nav class="main-nav" id="mainNav" aria-label="Menú principal">
                <ul class="nav-list">
                    <li class="has-dropdown">
                        <a href="#conoce-la-cigu" class="dropdown-toggle" aria-haspopup="true" aria-expanded="false">
                            Conoce la CIGU
                            <svg class="chevron-svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </a>
                        <ul class="dropdown">
                            <li><a href="#conoce-nosotras">Nosotras</a></li>
                            <li><a href="#conoce-organigrama">Organigrama</a></li>
                            <li><a href="#conoce-ejes-de-trabajo">Ejes de trabajo</a></li>
                            <li><a href="#areas-title">Áreas CIGU</a></li>
                            <li><a href="#conoce-programas">Programas</a></li>
                            <li><a href="#conoce-proyectos">Proyectos</a></li>
                            <li><a href="#conoce-informes">Informes</a></li>
                            <li class="has-subdropdown">
                                <a href="#prevencion-atencion-asesoria" class="subdropdown-toggle" aria-haspopup="true" aria-expanded="false">
                                    <span>Prevención, atención y asesoría</span>
                                    <svg class="subchevron-svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                </a>
                                <ul class="subdropdown">
                                    <li><a href="#pocs">POCs</a></li>
                                    <li><a href="#cinigs">CInIGs</a></li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li class="has-dropdown">
                        <a href="#cursos" class="dropdown-toggle" aria-haspopup="true" aria-expanded="false">
                            Cursos
                            <svg class="chevron-svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </a>
                        <ul class="dropdown">
                            <li><a href="#cursos-comunidad">Comunidad UNAM</a></li>
                            <li><a href="#cursos-docentes">Docentes UNAM</a></li>
                            <li><a href="#cursos-publico-general">Público General</a></li>
                        </ul>
                    </li>
                    <li class="has-dropdown">
                        <a href="#eventos-title" class="dropdown-toggle" aria-haspopup="true" aria-expanded="false">
                            Actividades
                            <svg class="chevron-svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </a>
                        <ul class="dropdown">
                            <li><a href="#eventos-title">Calendario y próximos eventos</a></li>
                            <li><a href="#la-boletina">La Boletina</a></li>
                            <li><a href="#actividades-podcast">Podcast</a></li>
                            <li><a href="#actividades-prensa">Prensa</a></li>
                        </ul>
                    </li>
                    <li class="has-dropdown">
                        <a href="#recursos-title" class="dropdown-toggle" aria-haspopup="true" aria-expanded="false">
                            Recursos
                            <svg class="chevron-svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </a>
                        <ul class="dropdown">
                            <li><a href="#recursos-publicaciones">Publicaciones</a></li>
                            <li class="has-subdropdown">
                                <a href="#recursos-materiales" class="subdropdown-toggle" aria-haspopup="true" aria-expanded="false">
                                    <span>Materiales educativos</span>
                                    <svg class="subchevron-svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                </a>
                                <ul class="subdropdown">
                                    <li><a href="#recursos-glosario">Glosario</a></li>
                                    <li><a href="#recursos-videos">Videos</a></li>
                                    <li><a href="#recursos-infografias">Infografías</a></li>
                                </ul>
                            </li>
                            <li><a href="#recursos-blog">Blog</a></li>
                            <!-- Entradas a micrositios -->
                            <li class="dropdown-microsite">
                                <a href="#recursos-biblioteca" aria-label="Biblioteca Digital, micrositio repositorio">
                                    <span>Biblioteca Digital ↗</span>
                                    <span class="dropdown-badge">Repositorio</span>
                                </a>
                            </li>
                            <li class="dropdown-microsite">
                                <a href="#estadisticas-de-genero" aria-label="Estadísticas de Género, micrositio de estadísticas">
                                    <span>Estadísticas de Género ↗</span>
                                    <span class="dropdown-badge">Micrositio</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </nav>

            <!-- Buscador conectado a WordPress -->
            <div class="search-wrapper" id="searchWrapper">
                <button type="button" class="search-toggle" id="searchToggle" aria-label="Abrir buscador" aria-expanded="false" aria-controls="searchForm">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>
                <form class="search-form" id="searchForm" role="search" action="<?php echo esc_url(home_url('/')); ?>" method="get">
                    <label for="searchInput" class="sr-only">Buscar en el sitio</label>
                    <input
                        type="search"
                        id="searchInput"
                        name="s"
                        value="<?php echo esc_attr(get_search_query()); ?>"
                        class="search-input"
                        placeholder="Buscar en la CIGU…"
                        autocomplete="off"
                        aria-label="Buscar en el sitio"
                    >
                    <button type="submit" class="search-submit" aria-label="Buscar">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                    <button type="button" class="search-close" id="searchClose" aria-label="Cerrar buscador">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </header>
