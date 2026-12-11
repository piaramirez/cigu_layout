# Propuesta CIGU (`cigu-theme`)

Tema personalizado de WordPress para el sitio web de la **Coordinación de Igualdad de Género (CIGU)** de la **Universidad Nacional Autónoma de México (UNAM)**.

## Características principales

- **Página de inicio modular (`front-page.php`)**: construida con *template parts* independientes y reutilizables:
  - **Banner principal (`Hero`)**: imagen de fondo, título, descripción, botón de acción y altura configurables desde el Personalizador.
  - **Carrusel de actividades destacadas**: accesible (navegación por teclado, gestos táctiles, soporte para `prefers-reduced-motion` y pausa en hover/foco), configurable de 1 a 10 diapositivas, dimensiones y ajuste de imagen (`object-fit`).
  - **Nuestras Áreas de Trabajo**: 3 tarjetas editables con ícono de Font Awesome, título, descripción y enlace.
  - **Próximos Eventos**: integración lista para el plugin de eventos mediante el shortcode `[cigu_eventos limit="3"]`, con maqueta base de respaldo cuando el plugin no está activo.
  - **Recursos Descargables**: 3 tarjetas editables con ícono, título, descripción y enlace a PDF, además de un botón inferior configurable.
  - **Súmate**: sección de llamado a la acción para becariado, servicio social y voluntariado.
- **Personalizador de WordPress (`Customizer`)**: gestión visual de textos, imágenes, enlaces y visibilidad de secciones con soporte de *Selective Refresh*.
- **Encabezado y accesibilidad**: enlace *skip-link*, menú responsivo con submenús desplegables, buscador nativo de WordPress (`?s=`) y cintilla con cuenta regresiva semanal para el podcast **Violeta y Oro** (viernes 18:00 hrs).
- **Soporte base de WordPress**: `title-tag`, `post-thumbnails`, `custom-logo`, `html5`, menús registrados (`primary` y `footer`), carga de Font Awesome 6.4.0 y versionado automático de CSS/JS con `filemtime()`.

## Requisitos

- **WordPress** (instalación local o servidor)
- **PHP** 8.3 (validado en CI)
- **Node.js y npm** (opcional en producción; necesario en desarrollo para los hooks de Git)

## Instalación y desarrollo local

1. Clona este repositorio dentro de la carpeta de temas de tu instalación de WordPress (`wp-content/themes/`):

   ```bash
   cd /ruta/a/wordpress/wp-content/themes/
   git clone https://github.com/piaramirez/cigu_layout.git
   cd cigu_layout
   ```

2. Instala las dependencias de desarrollo para habilitar los hooks de Husky (`lint-staged` y `commitlint`):

   ```bash
   npm install
   ```

3. En el panel de administración de WordPress, ve a **Apariencia → Temas** y activa **Propuesta CIGU**.

4. Configura el contenido de la página de inicio desde **Apariencia → Personalizar**:
   - **Banner principal**
   - **Carrusel para actividades destacadas**
   - **Área de trabajo**
   - **Sección recursos descargables**

## Estructura del proyecto

```text
cigu_layout/
├── .agents/
│   └── skills/
│       ├── cigu-ci-check/          # Skill de validación local de CI
│       ├── cigu-contribute/        # Skill especializado de contribución y commits atómicos
│       └── cigu-wp-section/        # Skill para secciones del tema y Customizer
├── .github/
│   └── workflows/
│       └── ci.yml                  # Validación automática en GitHub Actions
├── .husky/
│   ├── commit-msg                  # Validación de mensajes con commitlint
│   └── pre-commit                  # Linting PHP en archivos en staging
├── assets/
│   ├── css/
│   │   └── main.css                # Hoja de estilos principal
│   └── js/
│       └── main.js                 # Menú móvil, carrusel accesible, buscador y cuenta regresiva
├── inc/
│   └── customizer.php              # Registro de secciones y controles del Personalizador
├── template-parts/
│   ├── hero.php                    # Banner principal
│   └── sections/
│       ├── areas.php               # Nuestras Áreas de Trabajo
│       ├── eventos.php             # Próximos Eventos (con soporte de shortcode [cigu_eventos])
│       ├── noticias.php            # Carrusel de actividades destacadas
│       ├── recursos.php            # Recursos Descargables
│       └── sumate.php              # Sección Súmate
├── AGENTS.md                       # Contexto y reglas para agentes de IA
├── CONTRIBUTING.md                 # Guía y reglas de contribución
├── front-page.php                  # Plantilla de la página de inicio
├── functions.php                   # Configuración del tema y carga de assets
├── header.php                      # Encabezado, navegación, buscador y cintilla de podcast
├── footer.php                      # Pie de página
├── index.php                       # Plantilla base de respaldo
├── page.php                        # Plantilla de páginas
├── style.css                       # Metadatos del tema de WordPress
└── package.json                    # Scripts y herramientas de calidad de código
```

## Convenciones y calidad de código

### Scripts disponibles

- `npm run lint:php <archivo.php>`: valida la sintaxis de un archivo PHP con `php -l`.

### Hooks de Git (Husky)

- **`pre-commit`**: ejecuta `lint-staged`, que corre `php -l` sobre todos los archivos `.php` incluidos en el commit.
- **`commit-msg`**: valida que los mensajes sigan [Conventional Commits](https://www.conventionalcommits.org/) (por ejemplo: `feat: ...`, `fix: ...`, `docs: ...`, `chore: ...`) con un máximo de 300 caracteres en el encabezado.

### Integración Continua (GitHub Actions)

En cada `push` o `pull_request` hacia las ramas `main` y `dev`, el flujo [`.github/workflows/ci.yml`](.github/workflows/ci.yml) verifica:

1. **Sintaxis PHP 8.3** en todos los archivos `.php` del tema.
2. **Codificación UTF-8 sin BOM** en archivos `.php`, `.css` y `.js` (rechaza UTF-16 y BOM).
3. **Estructura obligatoria de WordPress**: existencia de `style.css` (con `Theme Name:`), `functions.php` e `index.php`.

## Contribución y trabajo con Agentes de IA

Consulta [`CONTRIBUTING.md`](CONTRIBUTING.md) para el flujo completo de ramas, **commits atómicos**, **Conventional Commits**, estándares **PSR-4 + PSR-12** y política de código autoexplicativo. El contexto para agentes vive en [`AGENTS.md`](AGENTS.md).

### Skills incluidas en el repositorio (`.agents/skills/`)

- **[`cigu-contribute`](.agents/skills/cigu-contribute/SKILL.md)**: guía paso a paso para contribuir (ramas, auditoría PSR-12/PSR-4, commits atómicos y PR).
- **[`cigu-ci-check`](.agents/skills/cigu-ci-check/SKILL.md)**: replica localmente las validaciones de `.github/workflows/ci.yml`.
- **[`cigu-wp-section`](.agents/skills/cigu-wp-section/SKILL.md)**: flujo estándar para crear o modificar secciones de inicio y controles del Customizer.

### Skills recomendadas de Matt Pocock

Si trabajas con agentes de programación, recomendamos instalar la colección de skills de **Matt Pocock** ([`github.com/mattpocock/skills`](https://github.com/mattpocock/skills)), especialmente útiles para este proyecto:

- **`code-review`**: revisión en paralelo de estándares del repositorio y cumplimiento de requerimientos.
- **`diagnosing-bugs`**: bucle estructurado para diagnosticar errores y regresiones.
- **`grilling` (`grill-me`)**: entrevista rápida para afinar decisiones de diseño antes de escribir código.
- **`pr`**: generación de descripciones claras y estructuradas para Pull Requests.
- **`writing-for-agents`**: buenas prácticas para mantener `AGENTS.md` y skills del repositorio.
- **`resolving-merge-conflicts`**: resolución ordenada de conflictos de merge o rebase.
- **`tdd`**: desarrollo guiado por pruebas al agregar módulos o plugins complementarios.

## Autoría y licencia

- **Autoría**: Equipo de Proyectos Especiales y Soporte Técnico — Área de Sistemas CIGU (UNAM).
- **Licencia**: [GNU General Public License v2 or later](http://www.gnu.org/licenses/gpl-2.0.html).
