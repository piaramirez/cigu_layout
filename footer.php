<?php
/**
 * Plantilla de Pie de Página (Footer).
 * Muestra las columnas que están en el pía de página: redes socailes, 
 * enlces rápidos, de interes y contactos, ejecuta el hook wp_footer
 * 
 * @package     cigu-theme
 * @author      Área de Sistemas CIGU
 * @since       1.0.0
 * @link        https://developer.wordpress.org/themes/basics/template-files/#template-partials
 * @link        https://developer.wordpress.org/reference/functions/wp_footer/
 */
?>
<!-- Empieza el footer-->
<footer>
    <!-- Empieza el contenido -->
    <div class="footer-container">
        <!-- Columna 1 -->
        <div class="footer-col">
            <h3>Coordinación de Igualdad de Género</h3>
            <p>Trabajamos para construir una universidad libre de violencia y discriminación, donde todas las personas tengan las mismas oportunidades de desarrollo.</p>
            <div class="social-links">
                <a href="#" aria-label="Facebook de la CIGU"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                <a href="#" aria-label="X (Twitter) de la CIGU"><i class="fab fa-x-twitter" aria-hidden="true"></i></a>
                <a href="#" aria-label="Instagram de la CIGU"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                <a href="#" aria-label="YouTube de la CIGU"><i class="fab fa-youtube" aria-hidden="true"></i></a>
            </div>
        </div>
        <!-- Columna 2 -->
        <div class="footer-col">
            <h3>Enlaces Rápidos</h3>
            <ul>
                <li><a href="#conoce-la-cigu"><i class="fas fa-chevron-right" aria-hidden="true"></i> Conoce la CIGU</a></li>
                <li><a href="#cursos"><i class="fas fa-chevron-right" aria-hidden="true"></i> Cursos</a></li>
                <li><a href="#eventos-title"><i class="fas fa-chevron-right" aria-hidden="true"></i> Actividades</a></li>
                <li><a href="#recursos-title"><i class="fas fa-chevron-right" aria-hidden="true"></i> Recursos</a></li>
            </ul>
        </div>
        <!-- Columna 3 -->
        <div class="footer-col">
            <h3>Enlaces de interés</h3>
            <ul>
                <li>
                    <a href="https://www.defensoria.unam.mx/" target="_blank" rel="noopener noreferrer">
                        <i class="fas fa-external-link-alt" aria-hidden="true"></i> Ruta de atención (Defensoría UNAM)
                    </a>
                </li>
                <li>
                    <a href="#gestion-administrativa" target="_blank" rel="noopener noreferrer">
                        <i class="fas fa-external-link-alt" aria-hidden="true"></i> Gestión administrativa
                    </a>
                </li>
                <li>
                    <a href="https://www.transparencia.unam.mx/" target="_blank" rel="noopener noreferrer">
                        <i class="fas fa-external-link-alt" aria-hidden="true"></i> Portal de Transparencia UNAM
                    </a>
                </li>
                <li>
                    <!-- URL externa de Protección de datos personales por conectar -->
                    <a href="#proteccion-datos-personales" target="_blank" rel="noopener noreferrer">
                        <i class="fas fa-external-link-alt" aria-hidden="true"></i> Protección de datos personales
                    </a>
                </li>
                <li>
                    <!-- URL externa de Protocolo Sanitario por conectar -->
                    <a href="#protocolo-sanitario" target="_blank" rel="noopener noreferrer">
                        <i class="fas fa-external-link-alt" aria-hidden="true"></i> Protocolo Sanitario
                    </a>
                </li>
            </ul>
        </div>
        <!-- Columna 4 -->
        <div class="footer-col">
            <h3>Contacto</h3>
            <div class="contact-info">
                <div><i class="fas fa-map-marker-alt" aria-hidden="true"></i> <span>Av. Universidad 3000, Torre de Rectoría, piso 10. Col. Ciudad Universitaria CP 04510, Coyoacán, Ciudad de México</span></div>
                <div><i class="fas fa-phone" aria-hidden="true"></i> <span>(55) 5622-0000 ext. 1234</span></div>
                <div><i class="fas fa-envelope" aria-hidden="true"></i> <span>igualdaddegenero@unam.mx</span></div>
                <div><i class="fas fa-clock" aria-hidden="true"></i> <span>Lunes a Viernes: 9:00 - 18:00 hrs</span></div>
            </div>
            <a href="#contacto-formulario" class="contact-form-link">
                Ir al formulario de contacto <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </div>
    <div class="copyright">
        <p>&copy; <?php echo date('Y'); ?> Coordinación de Igualdad de Género - UNAM. Todos los derechos reservados.</p>
    </div>
</footer>
    <?php wp_footer(); ?>
</body>
</html>