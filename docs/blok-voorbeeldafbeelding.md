# Voorbeeldafbeelding van blokken

Als je in de editor een blok zoekt in het blokkenmenu, zie je rechts een voorbeeld van dat blok. Vroeger probeerde WordPress het blok echt te tonen. Dat ging vaak mis en dan stond er "Dit blok is een fout tegengekomen". Nu tonen we een vast plaatje: `preview.svg`.

## Hoe het werkt

1. In `block.json` staat bij `example` een vlag: `wefabric_inserter_preview`.
2. WordPress gebruikt de gegevens uit `example` alleen voor het voorbeeld in het blokkenmenu.
3. Bovenaan `render.php` kijkt `render_block_preview()` of die vlag aan staat. Zo ja, dan toont hij `preview.svg` en stopt. Zo nee, dan wordt het blok gewoon getoond.

De functie staat in [inc/block-preview.php](../inc/block-preview.php). Het thema laadt alles in de map `inc` vanzelf.

Op de echte pagina en in de editor zelf verandert er niets. Het plaatje is alleen te zien in het blokkenmenu.

## Een voorbeeldafbeelding toevoegen aan een blok

### 1. Maak `preview.svg`

Zet het bestand in de map van het blok, naast `render.php`.

- Formaat: `viewBox="0 0 1200 640"` (breed, zoals de andere plaatjes).
- Houd het simpel: grijze vlakken en een paar woorden, zodat je ziet wat voor blok het is.
- Kijk naar een bestaand plaatje als voorbeeld, bijvoorbeeld `gutenberg/blocks/accordeon/preview.svg`.

### 2. Pas `block.json` aan

```json
"example": {
  "attributes": {
    "mode": "preview",
    "data": {
      "wefabric_inserter_preview": true
    }
  }
}
```

### 3. Pas `render.php` aan

Zet deze regel helemaal bovenaan:

```php
<?php if (render_block_preview($block, __DIR__)) return; ?>
```

`__DIR__` betekent: zoek `preview.svg` in dezelfde map als `render.php`.

### Blok in een child-thema

Heeft het blok een eigen map in het child-thema, zet `preview.svg` dan daar en gebruik ook `__DIR__`.

Gebruikt het blok in het child-thema het plaatje van het hoofdthema, geef dan de map van het hoofdthema mee:

```php
<?php if (render_block_preview($block, get_template_directory() . '/gutenberg/blocks/uitgelicht-object')) return; ?>
```

## Controleren

1. Open een pagina in de editor.
2. Klik op het plusje en zoek het blok.
3. Ga met de muis over het blok. Rechts moet het plaatje staan, zonder foutmelding.

Zie je het plaatje niet? Kijk dan of:

- `preview.svg` echt in de map staat die je meegeeft;
- de vlag `wefabric_inserter_preview` goed gespeld is in `block.json`;
- de regel in `render.php` echt helemaal bovenaan staat.

## Naar andere sites

Het hoofdthema staat in elke site als submodule (`htdocs/content/themes/theme`). Een site krijgt de plaatjes pas als je daar het thema bijwerkt:

```bash
git submodule update --remote htdocs/content/themes/theme
git add htdocs/content/themes/theme
git commit -m "Thema bijwerken"
```

Daarna de site deployen zoals normaal.

## Claude Code

Claude Code kan de plaatjes zelf maken. De instructies en de controle staan in het hoofdthema, in de map `claude`:

- `claude/blok-preview.md`: de stappen voor Claude.
- `claude/check-block-previews.sh`: de controle. Draait elke keer als Claude wil stoppen. Mist een blok in `theme-child` een plaatje, dan moet Claude dat eerst maken.

Een site zet dit aan met twee kleine bestanden. Kopieer ze van een site die het al heeft (bijvoorbeeld Rondaan):

- `.claude/settings.json`: start de controle uit het hoofdthema.
- `.claude/skills/blok-preview/SKILL.md`: verwijst naar `claude/blok-preview.md`.

Deze twee bestanden zijn op elke site hetzelfde. Verbeteringen doe je in het hoofdthema. Ze komen op een site als je het thema bijwerkt.

Open daarna Claude Code in de site en vraag: "Maak de ontbrekende voorbeeldafbeeldingen."

Let op: zo komen ook alle andere nieuwe thema-wijzigingen mee. Kijk bij een site die lang niet is bijgewerkt eerst wat er verandert. Blokken die alleen in het child-thema van een site staan, krijgen geen plaatje. Die moet je per site toevoegen zoals hierboven.
