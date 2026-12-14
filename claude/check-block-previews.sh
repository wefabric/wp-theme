#!/usr/bin/env bash
# Stop hook: houdt Claude tegen zolang een child-blok geen voorbeeldafbeelding heeft.
# Staat in het hoofdthema, zodat elke site dezelfde versie gebruikt.
# Zie claude/blok-preview.md en docs/blok-voorbeeldafbeelding.md.

input=$(cat)

# Niet blijven lussen: na één keer tegenhouden mag Claude stoppen.
if [ "$(echo "$input" | jq -r '.stop_hook_active // false')" = "true" ]; then
  exit 0
fi

blocks="${CLAUDE_PROJECT_DIR:-.}/htdocs/content/themes/theme-child/gutenberg/blocks"
[ -d "$blocks" ] || exit 0

missing=()
for dir in "$blocks"/*/; do
  name=$(basename "$dir")
  render="$dir/render.php"
  [ -f "$render" ] || continue

  problems=()
  head -1 "$render" | grep -q render_block_preview || problems+=("render.php")

  # Blokken die het plaatje van het hoofdthema gebruiken hebben zelf niets nodig.
  if ! head -1 "$render" | grep -q get_template_directory; then
    [ -f "$dir/preview.svg" ] || problems+=("preview.svg")
    grep -q wefabric_inserter_preview "$dir/block.json" 2>/dev/null || problems+=("block.json")
  fi

  [ ${#problems[@]} -gt 0 ] && missing+=("$name (${problems[*]})")
done

[ ${#missing[@]} -eq 0 ] && exit 0

reason="Deze blokken missen nog een voorbeeldafbeelding: ${missing[*]}. Gebruik de skill blok-preview om ze af te maken voordat je stopt."
jq -n --arg r "$reason" '{decision: "block", reason: $r}'
