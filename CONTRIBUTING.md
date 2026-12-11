# Guía de Contribución — `cigu-theme`

Gracias por contribuir al tema de WordPress de la **Coordinación de Igualdad de Género (CIGU — UNAM)**. Estas reglas aplican tanto a colaboradores humanos como a agentes de IA (consulta también [`AGENTS.md`](AGENTS.md)).

## 1. Preparación del entorno

```bash
npm install
```

Esto instala y activa los hooks de **Husky**:
- `pre-commit`: ejecuta `lint-staged` (`php -l`) sobre archivos `.php` en *staging*.
- `commit-msg`: valida el mensaje con `commitlint` bajo Conventional Commits.

## 2. Flujo de ramas

- `main`: rama estable de producción.
- `dev`: rama de integración continua.
- Crea una rama descriptiva desde la rama base correspondiente antes de hacer cambios:
  - `feature/<nombre-corto>`: nueva sección, control del Customizer o funcionalidad.
  - `fix/<nombre-corto>`: corrección de errores.
  - `docs/<nombre-corto>`: documentación, README o guías.
  - `refactor/<nombre-corto>`: mejoras internas sin cambio de comportamiento.

Integra siempre mediante **Pull Request**; evita hacer `push` directo a `main`.

## 3. Commits atómicos y Conventional Commits

### Commits atómicos
- Cada commit debe representar **un único cambio lógico completo y verificable**.
- Separa en commits distintos: cambios de estructura/maquetado, controles del Customizer, refactors y correcciones de formato.
- Cada commit individual debe dejar el tema en un estado válido (sin errores de `php -l` ni archivos rotos).

### Formato Conventional Commits
Estructura obligatoria (encabezado máximo 300 caracteres):

```text
<tipo>(<alcance opcional>): <descripción breve en imperativo o presente>
```

Tipos recomendados:
- `feat`: nueva funcionalidad o sección del tema.
- `fix`: corrección de un bug.
- `refactor`: reestructuración de código sin cambiar funcionalidad.
- `style`: cambios de formato (PSR-12, CSS) sin cambio de lógica.
- `docs`: cambios en documentación (`README.md`, `CONTRIBUTING.md`, `AGENTS.md`).
- `ci`: cambios en `.github/workflows/`.
- `chore`: mantenimiento de herramientas, dependencias o hooks.
- `test`: pruebas automatizadas.

Ejemplos válidos:
- `feat(sumate): agrega controles del Customizer para la sección Súmate`
- `fix(customizer): corrige tipo de campo url en tarjetas de áreas`
- `docs(readme): agrega recomendación de skills de Matt Pocock`

## 4. Estándares de código (PHP)

### PSR-12 (estilo de código)
- Indentación con **4 espacios** (sin tabuladores en código PHP nuevo).
- Longitud máxima recomendada de línea: **120 caracteres**.
- Archivos puramente PHP deben omitir la etiqueta de cierre `?>` y terminar con una línea en blanco.
- Llaves de clases y métodos en nueva línea; llaves de estructuras de control en la misma línea con un espacio después de la palabra clave (`if ($cond) {`).
- Declara visibilidad explícita (`public`, `protected`, `private`) en propiedades y métodos.

### PSR-4 (autoloading y organización de clases)
- Las plantillas requeridas por la jerarquía de WordPress (`functions.php`, `front-page.php`, `header.php`, `footer.php`, `index.php`, `page.php`, `template-parts/**`) permanecen en sus ubicaciones estándar.
- Toda clase, servicio o módulo orientado a objetos nuevo debe residir en `src/` bajo el namespace raíz `CiguTheme\`, reflejando 1:1 la ruta de directorios:
  - `CiguTheme\Customizer\HeroSection` → `src/Customizer/HeroSection.php`
  - `CiguTheme\Events\ShortcodeRenderer` → `src/Events/ShortcodeRenderer.php`

### Seguridad en WordPress
- Protege el acceso directo al inicio de cada archivo PHP:
  ```php
  if (!defined('ABSPATH')) {
      exit;
  }
  ```
- Sanitiza toda entrada guardada en el Personalizador (`sanitize_text_field`, `sanitize_textarea_field`, `esc_url_raw`, `absint`, `rest_sanitize_boolean`).
- Escapa toda salida en plantillas (`esc_html`, `esc_attr`, `esc_url`).

### Política de comentarios
- Escribe código autoexplicativo usando nombres claros de variables, funciones y clases.
- Agrega comentarios únicamente para explicar el **por qué** de una decisión no obvia, una restricción externa o documentar contratos públicos (PHPDoc).
- Evita comentarios redundantes que describan línea por línea lo que el código ya expresa.

## 5. Validación local antes del Pull Request

Antes de abrir un PR, verifica localmente las mismas puertas que ejecuta [`.github/workflows/ci.yml`](.github/workflows/ci.yml):

1. **Sintaxis PHP 8.3**:
   ```bash
   find . -type f -name "*.php" -not -path "./node_modules/*" -not -path "./recursos/*" -print0 | xargs -0 -n1 -P4 php -l
   ```
2. **Codificación UTF-8 sin BOM**:
   ```bash
   file $(find . -type f \( -name "*.php" -o -name "*.css" -o -name "*.js" \) -not -path "./node_modules/*") | grep -iE "UTF-16|with BOM"
   ```
   *(El comando no debe devolver coincidencias.)*
3. **Estructura obligatoria de WordPress**: verificar que existen `style.css` (con `Theme Name:`), `functions.php` e `index.php`.

Si trabajas con un agente compatible, puedes apoyarte en las skills del repositorio:
- `.agents/skills/cigu-contribute/SKILL.md`
- `.agents/skills/cigu-ci-check/SKILL.md`
- `.agents/skills/cigu-wp-section/SKILL.md`

## 6. Checklist del Pull Request

- [ ] Rama creada desde `dev` o `main` según corresponda.
- [ ] Commits atómicos siguiendo Conventional Commits.
- [ ] Código PHP conforme a PSR-12 y PSR-4 (para clases en `src/`).
- [ ] Sin comentarios innecesarios ni redundantes.
- [ ] Salidas escapadas y entradas sanitizadas en WordPress.
- [ ] Validaciones de CI (PHP lint, UTF-8 sin BOM, estructura WP) pasando en verde.
- [ ] Descripción clara del cambio y, si aplica a UI, capturas de pantalla.
