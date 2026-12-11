---
name: cigu-contribute
description: >-
  Flujo de contribución para cigu-theme. Úsala al crear ramas, dividir trabajo en
  commits atómicos con Conventional Commits, revisar cambios frente a CONTRIBUTING.md
  (PSR-12, PSR-4, política de comentarios) o preparar un Pull Request hacia dev o main.
---

# Contribución a `cigu-theme`

Aplica las reglas de [`CONTRIBUTING.md`](../../../CONTRIBUTING.md) y [`AGENTS.md`](../../../AGENTS.md) de forma verificable en cada contribución.

## Pasos

1. **Verificar rama y estado de Git**
   - Ejecuta `git status` y `git branch --show-current`.
   - Si estás en `main` o `dev`, crea una rama descriptiva (`feature/<nombre>`, `fix/<nombre>`, `docs/<nombre>` o `refactor/<nombre>`) antes de commitear.
   - *Criterio de término*: estás en una rama de trabajo dedicada y conoces todos los archivos modificados.

2. **Auditar calidad del diff**
   - Inspecciona `git diff` completo.
   - Verifica cumplimiento de **PSR-12** en código PHP modificado y **PSR-4** (`CiguTheme\` → `src/`) para cualquier clase nueva.
   - Elimina comentarios redundantes que solo parafraseen el código; conserva únicamente PHPDoc de contratos públicos y notas que expliquen el *por qué* de una decisión no obvia.
   - Confirma validación de `ABSPATH`, sanitización de entradas y escape de salidas (`esc_html`, `esc_attr`, `esc_url`) en archivos PHP de WordPress.
   - *Criterio de término*: cada archivo modificado pasa la auditoría sin pendientes.

3. **Ejecutar puertas de CI localmente**
   - Aplica la skill `cigu-ci-check` (sintaxis PHP `php -l`, codificación UTF-8 sin BOM y estructura obligatoria de WordPress).
   - *Criterio de término*: las tres verificaciones terminan en verde con código de salida `0`.

4. **Dividir en commits atómicos (Conventional Commits)**
   - Agrupa cambios por unidad lógica independiente (usa `git add -p` si un archivo mezcla cambios distintos).
   - Cada commit debe dejar el repositorio válido por sí solo y usar el formato `<tipo>(<alcance opcional>): <descripción>` (encabezado ≤ 300 caracteres, compatible con `.husky/commit-msg`).
   - Verifica que `git status` quede limpio tras el último commit.
   - *Criterio de término*: historial lineal de commits atómicos validados por Husky/commitlint.

5. **Preparar el Pull Request**
   - Resume el objetivo, los cambios por componente, la verificación local de CI y cualquier impacto visual (capturas si modifica UI).
   - Confirma que la rama destino es `dev` o `main` según lo acordado.
   - *Criterio de término*: checklist de `CONTRIBUTING.md` completo y listo para revisión.
