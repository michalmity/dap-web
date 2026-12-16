# DAP a.s. – web

Nový web pro **DAP a.s. – Dlaždičské a asfaltérské práce** (Praha). WordPress s vlastní lehkou šablonou, bez page builderu.

Návrh: [DAP – návrh webu](https://claude.ai/artifact/Njdw3fy8yLQiBwzwAZphjS) (Úvod na počítači i na mobilu, logo, animace).

## Rychlý start (lokálně)

Potřeba: Docker Desktop.

```bash
cp .env.example .env
docker compose up -d
docker compose run --rm cli sh /scripts/setup.sh
docker compose run --rm cli sh /scripts/demo-content.sh   # ukázkový obsah (volitelné)
```

Web běží na <http://localhost:8080>, administrace na <http://localhost:8080/wp-admin> (`admin` / `admin`, **jen lokálně**).
Skript nainstaluje češtinu, zapne šablonu DAP, nastaví hezké adresy a založí stránky Úvod, Služby, O nás a Certifikáty.

Šablona je do kontejneru připojená přímo ze složky `wp-content/themes/dap`, takže se změny projeví hned po obnovení stránky.

Ukázkový obsah založí podstránky (Služby, O nás, Kontakt, Certifikáty, Politika IMS, Zveřejnění), čtyři reference s fotkami a dvě volná místa. Texty v `[hranatých závorkách]` jsou zástupné. Skript jde pouštět opakovaně, nic nezdvojí.

## Ukázka pro klienta (statická kopie)

1. V administraci nainstalovat plugin **Simply Static**.
2. *Simply Static → Settings*: Deploy = **ZIP Archive**, URL = **relativní adresy**.
3. *Dashboard → Push* a stáhnout ZIP.
4. ZIP přetáhnout na <https://app.netlify.com/drop> (přihlášený, jinak se web do hodiny smaže).

## Struktura

```
wp-content/themes/dap/
├── style.css                 hlavička šablony
├── functions.php             načte inc/*
├── inc/
│   ├── setup.php             podpora šablony, menu, styly a skripty, úklid <head>
│   ├── post-types.php        typy obsahu Reference, Volná místa + taxonomie Druh práce
│   ├── reference-meta.php    údaje u reference (místo, rok, investor, rozsah) a u volného místa
│   └── helpers.php           ikony, údaje o firmě, data pro posuvník referencí
├── template-parts/
│   ├── logo-cube.php         logo – 3D kostka
│   └── page-head.php         záhlaví podstránek
├── front-page.php            úvodní stránka
├── archive-reference.php     /reference/ (+ filtr podle druhu práce)
├── single-reference.php      detail reference
├── archive-volne_misto.php   /kariera/
├── single-volne_misto.php    detail volného místa
├── page.php, index.php, 404.php
└── assets/
    ├── css/main.css          všechny styly (proměnné barev nahoře)
    ├── js/logo-cube.js       animace loga
    ├── js/site.js            mobilní menu, posuvník referencí, detail v okně
    ├── fonts/                Barlow 400/500/700/800/900 (woff2, latin + latin-ext)
    └── img/                  favicon, logo SVG, ukázkové fotky
design/                       podklady: logo (SVG/PDF/PNG), náhledy návrhu
scripts/setup.sh              instalace a nastavení přes WP-CLI
```

## Značka

| | |
|---|---|
| Červená | `#D7192B` |
| Modrá | `#1F2C6E` |
| Tmavá (patička) | `#121A45` |
| Kámen (pozadí sekcí) | `#F4F2EC` |
| Linky | `#E6E1D6` |
| Text | `#3C4150` |
| Šedá stěna loga (světlý podklad) | `#DCE0E9` |

Písmo **Barlow** (SIL OFL) je přímo v šabloně, nic se nenačítá z Google Fonts. Logo Black 900, nadpisy ExtraBold 800, text Regular 400.

## Logo a animace

Kostka s ostrými rohy: nahoře **D** (červená), vlevo **A** (šedá `#DCE0E9`, na tmavém podkladu bílá), vpravo **P** (modrá). Písmena jsou obrysy z Barlow Black, vycentrované podle tvaru.

Animace (`assets/js/logo-cube.js`, 1,7 s):

1. kostka se na místě jednou překulí dopředu (stěny D, A, D, A),
2. dosedne,
3. vyklopí D doleva a P doprava → pruh **D A P**.

- **Počítač:** najetí myší nebo fokus klávesnicí rozloží, odjetí složí.
- **Dotyk:** první klepnutí rozloží, druhé otevře úvod (na úvodu kostku zase složí).
- **Omezený pohyb** (`prefers-reduced-motion`): bez kutálení, jen přepnutí.

Soubory loga v `design/logo/` (kostka i pruh, světlý i tmavý podklad). Konečnou barevnou variantu je ještě potřeba potvrdit s klientem.

## Obsah

- **Reference**: název, perex (krátký popis do okna na úvodu), text, náhledový obrázek, druh práce (Dlažba / Asfalt / Údržba) a údaje v pravém panelu. Pořadí na úvodu podle pole *Pořadí*, pak od nejnovější. Dokud žádné nejsou, ukazuje úvod ukázkové fotky se zástupnými texty.
- **Volná místa**: název, text, úvazek, místo výkonu. Výpis je na `/kariera/`.
- **Menu**: Vzhled → Menu → *Hlavní menu* a *Patička – Firma*. Bez nastavení se použije výchozí menu.
- **Kontakty** v patičce: `dap_company()` v `inc/helpers.php`.

## Ještě zbývá

- [ ] skutečné reference (texty, fotky, údaje) místo zástupných `[…]`
- [ ] podstránky Služby, O nás, Certifikáty, Politika IMS, Zveřejnění (obsah od klienta)
- [ ] ověřit práva k fotkám a nahradit ukázkové fotky v `assets/img/foto/`
- [ ] potvrdit barevnou variantu loga
- [ ] kontaktní formulář (podle potřeby), cookie lišta jen pokud přibude měření
- [ ] nasazení: hosting, SSL, zálohy, aktualizace
- [ ] SEO: přesměrování ze starých adres dap.cz, sitemap (WordPress ji má vestavěnou)

## Nasazení

Na server stačí nahrát složku `wp-content/themes/dap` (nebo ji nasadit z repozitáře přes Git / GitHub Actions) a v administraci šablonu aktivovat. Pak *Nastavení → Trvalé odkazy → Uložit*, aby se načetly adresy `/reference/` a `/kariera/`.

> Typy obsahu jsou v šabloně. Kdyby se šablona někdy měnila, je dobré `inc/post-types.php` a `inc/reference-meta.php` přesunout do `wp-content/mu-plugins`, aby reference v administraci nezmizely.
