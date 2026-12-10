# Voorbeeldafbeelding voor blokken (instructies voor Claude)

Deze instructies staan in het hoofdthema, zodat elke site dezelfde versie gebruikt. Een site laadt ze via een korte skill in `.claude/skills/blok-preview/SKILL.md`. Zie `docs/blok-voorbeeldafbeelding.md`, kopje "Claude Code", voor het aanzetten op een site.

De uitleg van het systeem staat in `htdocs/content/themes/theme/docs/blok-voorbeeldafbeelding.md`. Lees die eerst. De functie `render_block_preview()` staat in `htdocs/content/themes/theme/inc/block-preview.php`.

Blokken van de site zelf staan in `htdocs/content/themes/theme-child/gutenberg/blocks/`. Blokken van het hoofdthema staan in `htdocs/content/themes/theme/gutenberg/blocks/`.

## Controleren welke blokken iets missen

```bash
cd htdocs/content/themes/theme-child/gutenberg/blocks
for d in */; do
  d=${d%/}
  [ -f "$d/render.php" ] || continue
  svg=$([ -f "$d/preview.svg" ] && echo ja || echo nee)
  json=$(grep -q wefabric_inserter_preview "$d/block.json" 2>/dev/null && echo ja || echo nee)
  php=$(head -1 "$d/render.php" | grep -q render_block_preview && echo ja || echo nee)
  echo "$d  svg=$svg  block.json=$json  render.php=$php"
done
```

Een blok dat via `get_template_directory()` het plaatje van het hoofdthema gebruikt, hoeft geen eigen `preview.svg` te hebben. Heeft zo'n blok geen eigen `block.json` (alleen een eigen `render.php`), dan geldt de `block.json` van het hoofdthema. `block.json=nee` is dan geen fout.

## Stappen per blok

1. **Bekijk het blok.** Lees `render.php`, de Blade-view en de ACF-velden, zodat je weet hoe het blok er op de site uitziet.

2. **Lijkt het blok op een blok uit het hoofdthema?** Gebruik dan het plaatje van het hoofdthema in plaats van een nieuw plaatje (zie stap 4). Anders: maak een eigen plaatje.

3. **Maak `preview.svg`** in de map van het blok.
   - `viewBox="0 0 1200 640"`, achtergrond `#f4f4f3`.
   - Alleen grijstinten: `#5f5f5b` (tekst, donker), `#8f8f8b` (randen), `#a9a9a5`, `#d9d9d6` (vlakken), `#ffffff`.
   - Font: `-apple-system, 'Helvetica Neue', Arial, sans-serif`.
   - Titel linksboven op x=80, y=82, 44px, vet. Marges van 80px.
   - Afbeeldingen als grijs vlak met kruis of bergje-icoon. Neppe teksten zoals "Ergensdorp", nooit echte klantdata.
   - Neem een plaatje uit het hoofdthema als stijlvoorbeeld, bijvoorbeeld `htdocs/content/themes/theme/gutenberg/blocks/accordeon/preview.svg`.

4. **Pas `block.json` aan:** zet onder `example`:
   ```json
   "example": {
     "attributes": {
       "mode": "preview",
       "data": { "wefabric_inserter_preview": true }
     }
   }
   ```
   Laat de rest van `block.json` staan.

5. **Pas `render.php` aan:** deze regel helemaal bovenaan:
   ```php
   <?php if (render_block_preview($block, __DIR__)) return; ?>
   ```
   Gebruikt het blok het plaatje van het hoofdthema, geef dan die map mee:
   ```php
   <?php if (render_block_preview($block, get_template_directory() . '/gutenberg/blocks/<naam>')) return; ?>
   ```

6. **Bekijk het plaatje.** Zet de SVG om naar PNG en open die met Read:
   ```bash
   qlmanage -t -s 1200 -o "$SCRATCHPAD" preview.svg
   ```
   Klopt de opbouw met het echte blok? Valt er tekst buiten beeld? Pas aan tot het goed is.

7. **Meld** welke blokken een plaatje hebben gekregen. Vraag de gebruiker om het in de editor te controleren (plusje, blok zoeken, met de muis eroverheen).
