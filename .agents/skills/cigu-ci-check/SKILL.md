---
name: cigu-ci-check
description: >-
  Validación local de CI para cigu-theme. Úsala antes de hacer commit, abrir un PR
  o cerrar cualquier tarea que modifique archivos PHP, CSS o JS para replicar
  exactamente .github/workflows/ci.yml.
---

# Validación local de CI

Replica las tres puertas definidas en [`.github/workflows/ci.yml`](../../../.github/workflows/ci.yml). Ejecuta las tres sin omitir ninguna.

## Pasos

1. **Sintaxis PHP (`php -l`)**
   ```bash
   find . -type f -name "*.php" -not -path "./node_modules/*" -not -path "./recursos/*" -print0 | xargs -0 -n1 -P4 php -l
   ```
   - *Criterio de término*: todos los `.php` reportan `No syntax errors detected` y el comando sale con `0`.

2. **Codificación UTF-8 sin BOM**
   ```bash
   if file $(find . -type f \( -name "*.php" -o -name "*.css" -o -name "*.js" \) -not -path "./node_modules/*") | grep -iE "UTF-16|with BOM"; then
     echo "ERROR: archivos en UTF-16 o con BOM detectados"
     exit 1
   else
     echo "OK: todos los archivos están en UTF-8 sin BOM"
   fi
   ```
   - *Criterio de término*: cero archivos reportados en UTF-16 o con BOM. Si alguno falla, conviértelo a UTF-8 sin BOM antes de continuar.

3. **Estructura obligatoria de WordPress**
   ```bash
   for f in style.css functions.php index.php; do
     test -f "$f" || { echo "Falta $f"; exit 1; }
   done
   grep -q "Theme Name:" style.css || { echo "Falta cabecera Theme Name: en style.css"; exit 1; }
   echo "OK: estructura base de WordPress válida"
   ```
   - *Criterio de término*: existen los tres archivos obligatorios y `style.css` declara `Theme Name:`.

4. **Reporte final**
   - Reporta el resultado de las tres puertas (o corrige cualquier fallo y vuelve a ejecutar desde el paso fallido hasta quedar en verde).
