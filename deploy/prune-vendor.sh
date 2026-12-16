#!/usr/bin/env bash
# Saca de vendor lo que nunca se carga en producción (tests, docs, idiomas sin usar) para gastar menos inodos en InfinityFree.
set -euo pipefail
V="${1:?ruta a vendor}"
find "$V" -depth -type d \( -iname tests -o -iname test -o -iname docs -o -iname doc -o -name .github -o -iname examples -o -iname benchmarks -o -iname fixtures \) -prune -exec rm -rf {} +
find "$V" -type f \( -iname '*.md' -o -iname '*.dist' -o -iname 'CHANGELOG*' -o -iname 'UPGRADE*' -o -name '.gitattributes' -o -name '.gitignore' -o -name '.editorconfig' -o -name 'phpstan*.neon' -o -name 'psalm*.xml' -o -name 'phpunit.xml*' -o -name 'Makefile' \) -delete
L="$V/nesbot/carbon/src/Carbon/Lang"
[ -d "$L" ] && find "$L" -type f ! -name 'en.php' ! -name 'en_*.php' ! -name 'es.php' ! -name 'es_*.php' -delete
find "$V" -type d -empty -delete
