# Contexto para Agentes — `cigu-theme`

Tema clásico de WordPress para la Coordinación de Igualdad de Género (CIGU — UNAM).

## Estándares de código (PHP)

- **PSR-12**: aplica formato PSR-12 en todo el código PHP (indentación de 4 espacios, llaves de apertura según norma, líneas ≤ 120 caracteres, `<?php` sin etiqueta de cierre `?>` en archivos puramente PHP, espacios alrededor de operadores y estructuras de control).
- **PSR-4**: toda clase, interfaz o servicio PHP nuevo debe vivir bajo `src/` con namespace raíz `CiguTheme\` mapeado 1:1 a la estructura de directorios (`CiguTheme\Customizer\HeroSection` → `src/Customizer/HeroSection.php`). Las plantillas obligatorias de WordPress (`functions.php`, `front-page.php`, `header.php`, `footer.php`, `template-parts/**`) permanecen en sus rutas nativas de tema.
- **Seguridad WordPress**: valida `ABSPATH` al inicio de cada archivo PHP de tema, sanitiza entradas del Customizer (`sanitize_text_field`, `sanitize_textarea_field`, `esc_url_raw`, `absint`, `rest_sanitize_boolean`) y escapa toda salida HTML (`esc_html`, `esc_attr`, `esc_url`).
- **Código autoexplicativo**: expresa la intención mediante nombres claros de funciones, variables y clases. Escribe comentarios solo para documentar contratos públicos (PHPDoc) o explicar el *por qué* de una decisión no obvia o restricción externa; omite comentarios que repitan lo que el código ya expresa.

## Commits y control de versiones

- **Commits atómicos**: cada commit debe encapsular un único cambio lógico completo y verificable (sin mezclar refactor, formato y nuevas funcionalidades). El repositorio debe pasar las validaciones de CI en cada commit individual.
- **Conventional Commits**: obligatorio y validado por Husky + `commitlint` (`.husky/commit-msg` y `package.json`). Usa `<tipo>(<alcance opcional>): <descripción>` con encabezado ≤ 300 caracteres. Tipos principales: `feat`, `fix`, `docs`, `refactor`, `style`, `ci`, `chore`, `test`.
- **Ramas**: integra cambios mediante Pull Request hacia `dev` o `main` desde ramas descriptivas (`feature/*`, `fix/*`, `docs/*`). Consulta `CONTRIBUTING.md` para el flujo completo.

## Reglas de CI (`.github/workflows/ci.yml`)

El pipeline en `push` y `pull_request` hacia `main` y `dev` falla si no se cumplen las tres puertas:

1. **Sintaxis PHP 8.3**: todos los archivos `.php` (excluyendo `node_modules/` y `recursos/`) deben pasar `php -l`.
2. **Codificación UTF-8 sin BOM**: todos los archivos `.php`, `.css` y `.js` deben guardarse en UTF-8 sin BOM (nunca UTF-16 ni con BOM).
3. **Estructura obligatoria de WordPress**: `style.css` (con cabecera `Theme Name:`), `functions.php` e `index.php` deben existir en la raíz.

Ejecuta la verificación local antes de cerrar cualquier tarea con cambios de código (usa la skill `cigu-ci-check`).

## Skills del proyecto (`.agents/skills/`)

- **`cigu-contribute`**: usa al preparar ramas, dividir cambios en commits atómicos, seguir reglas de contribución o redactar un PR.
- **`cigu-ci-check`**: usa antes de hacer commit o PR para validar localmente sintaxis PHP, encoding UTF-8 sin BOM y estructura WordPress.
- **`cigu-wp-section`**: usa al crear o modificar secciones de la página de inicio (`template-parts/sections/`) o controles del Personalizador (`inc/customizer.php`).

## Skills recomendadas (Matt Pocock)

Para elevar la calidad de planificación, depuración y revisión en este repositorio, se recomienda instalar la colección de skills de Matt Pocock ([`mattpocock/skills`](https://github.com/mattpocock/skills)):

- **`code-review`**: revisión en dos ejes (estándares del repo y cumplimiento de especificación).
- **`diagnosing-bugs`**: ciclo estructurado de diagnóstico de errores y regresiones.
- **`grilling` (`grill-me`)**: entrevista rápida para afinar decisiones de diseño antes de implementar.
- **`pr`**: redacción clara y estructurada de descripciones de Pull Request.
- **`writing-for-agents`**: mantenimiento limpio de `AGENTS.md` y skills del repositorio.
- **`resolving-merge-conflicts`**: resolución segura de conflictos de merge/rebase.
- **`tdd`**: desarrollo guiado por pruebas al introducir lógica en `src/` o plugins complementarios.
