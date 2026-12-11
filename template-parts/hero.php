<?php
/**
 * Template Part: Hero principal
 *
 * Renderiza la sección Hero de la página de inicio obteniendo los valores
 * configurados desde el Personalizador de WordPress.
 *
 * @package     cigu-theme
 * @subpackage  Template_Parts
 * @author      Área de Sistemas CIGU
 * @since       1.0.0
 * @link        https://developer.wordpress.org/reference/functions/get_theme_mod/
 * @var string  $bg_image URL o destino de las imágenes
 * @var string  $titulo Titulo que tiene el  baner de presentación
 * @var string  $descripcion Datos dentro del baner, breve descripcion debajo del título
 * @var string  $btn_text Texto que tiene el botón
 * @var string  $btn_url url que lleva el boton
 * @var int     $padding recibe un numero entero para modificar el padding
 */

$bg_image    = get_theme_mod('cigu_hero_bg', 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?ixlib=rb-4.0.3');
$titulo      = get_theme_mod('cigu_hero_title', 'Construyendo una Universidad Igualitaria');
$descripcion = get_theme_mod('cigu_hero_desc', 'La Coordinación para la Igualdad de Género (CIGU) de la UNAM impulsa la igualdad, la no discriminación y la no violencia en la comunidad universitaria mediante políticas institucionales, formación, prevención y acompañamiento.');
$btn_texto   = get_theme_mod('cigu_hero_btn_text', 'Conoce más →');
$btn_url     = get_theme_mod('cigu_hero_btn_url', '#conoce-la-cigu');
$padding     = get_theme_mod('cigu_hero_size', '5rem 2rem');
$hero_style = sprintf(
    "padding: %s; background: linear-gradient(rgba(49, 38, 88, 0.85), rgba(74, 61, 122, 0.9)), url('%s') center/cover;",
    esc_attr($padding),
    esc_url($bg_image)
);
?>
<section class="hero" aria-labelledby="hero-title" style="<?php echo $hero_style; ?>">
    <div class="hero-content">
        <h1 id="hero-title"><?php echo esc_html($titulo); ?></h1>
        <p><?php echo esc_html($descripcion); ?></p>
        <?php if (!empty($btn_texto)) : ?>
            <a href="<?php echo esc_url($btn_url); ?>" class="hero-link">
                <?php echo esc_html($btn_texto); ?>
            </a>
        <?php endif; ?>
    </div>
</section>