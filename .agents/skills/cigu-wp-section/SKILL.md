---
name: cigu-wp-section
description: >-
  Creación o modificación de secciones del tema cigu-theme y sus controles en el
  Personalizador de WordPress. Úsala al añadir o editar archivos en
  template-parts/sections/, conectar secciones en front-page.php o registrar
  ajustes en inc/customizer.php.
---

# Secciones del tema y Personalizador (`cigu-theme`)

Procedimiento estándar para añadir o modificar una sección editable de la página de inicio respetando PSR-12, seguridad WordPress y la arquitectura actual del tema.

## Pasos

1. **Definir o actualizar el template part**
   - Crea o edita `template-parts/sections/<seccion>.php`.
   - Incluye la guarda de acceso directo al inicio:
     ```php
     if (!defined('ABSPATH')) {
         exit;
     }
     ```
   - Lee la visibilidad con `get_theme_mod('cigu_<seccion>_show', true)` y retorna temprano si está desactivada.
   - Escapa toda salida en HTML con `esc_html()`, `esc_attr()` y `esc_url()`.
   - Usa encabezados con `id="<seccion>-title"` y `aria-labelledby="<seccion>-title"` para accesibilidad y *Selective Refresh*.
   - *Criterio de término*: la plantilla renderiza con valores por defecto seguros y sin salida sin escapar.

2. **Conectar en `front-page.php`**
   - Invoca `get_template_part('template-parts/sections/<seccion>');` en el orden visual correspondiente dentro de `front-page.php`.
   - *Criterio de término*: la sección queda integrada en la página de inicio sin romper la semántica de `<main>`.

3. **Registrar controles en `inc/customizer.php`**
   - Registra la sección con `$wp_customize->add_section('cigu_<seccion>_section', ...)` usando text domain `'cigu-theme'`.
   - Asigna `sanitize_callback` adecuado a cada `add_setting`:
     - Booleanos: `'rest_sanitize_boolean'`
     - Texto simple / clases de ícono: `'sanitize_text_field'`
     - Textarea: `'sanitize_textarea_field'`
     - URLs / imágenes: `'esc_url_raw'`
     - Enteros positivos: `'absint'`
   - Verifica que los tipos de control sean válidos (`'text'`, `'textarea'`, `'url'`, `'checkbox'`, `'number'`, `'select'`, `WP_Customize_Image_Control`).
   - Agrega soporte de `selective_refresh` apuntando al selector `#<seccion>-title`.
   - *Criterio de término*: todos los ajustes tienen valor por defecto, sanitización y control válido en `cigu_customize_register()`.

4. **Revisar estilo, comentarios y CI**
   - Asegúrate de seguir PSR-12 y omitir comentarios redundantes.
   - Ejecuta la skill `cigu-ci-check` antes de finalizar.
   - *Criterio de término*: sintaxis PHP, UTF-8 sin BOM y estructura WordPress en verde.
