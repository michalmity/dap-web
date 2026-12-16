#!/bin/sh
# Ukázkový obsah pro předvedení klientovi: podstránky, reference s fotkami a volná místa.
# Texty v [hranatých závorkách] jsou zástupné – nahradit skutečnými údaji od klienta.
# Skript jde pouštět opakovaně: co už existuje (podle slugu), znovu nezakládá.
#
# Spuštění: docker compose run --rm cli sh /scripts/demo-content.sh
set -e

FOTO=/var/www/html/wp-content/themes/dap/assets/img/foto

# page <slug> <název> <obsah>
page() {
  ID=$(wp post list --post_type=page --name="$1" --post_status=any --field=ID)
  if [ -z "$ID" ]; then
    wp post create --post_type=page --post_name="$1" --post_title="$2" --post_content="$3" --post_status=publish --porcelain >/dev/null
    echo "Stránka: $2"
  elif [ -z "$(wp post get "$ID" --field=post_content)" ]; then
    wp post update "$ID" --post_content="$3" >/dev/null   # prázdnou stránku z setup.sh doplníme
    echo "Doplněna stránka: $2"
  fi
}

# term <název> <slug>
term() {
  wp term get druh_prace "$2" --by=slug --field=term_id >/dev/null 2>&1 || wp term create druh_prace "$1" --slug="$2" >/dev/null
}

# reference <slug> <název> <druh-slug> <foto> <alt> <pořadí> <místo> <perex> <text>
reference() {
  [ -n "$(wp post list --post_type=reference --name="$1" --post_status=any --field=ID)" ] && return 0
  ID=$(wp post create --post_type=reference --post_name="$1" --post_title="$2" --post_status=publish \
       --menu_order="$6" --post_excerpt="$8" --post_content="$9" --porcelain)
  wp post term set "$ID" druh_prace "$3" --by=slug >/dev/null
  wp post meta update "$ID" dap_misto "$7" >/dev/null
  wp post meta update "$ID" dap_rok "[rok]" >/dev/null
  wp post meta update "$ID" dap_investor "[investor]" >/dev/null
  wp post meta update "$ID" dap_rozsah "[rozsah v m²]" >/dev/null
  MID=$(wp media import "$FOTO/$4" --post_id="$ID" --featured_image --title="$2" --alt="$5" --porcelain)
  echo "Reference: $2 (obrázek $MID)"
}

# job <slug> <název> <úvazek> <obsah>
job() {
  [ -n "$(wp post list --post_type=volne_misto --name="$1" --post_status=any --field=ID)" ] && return 0
  ID=$(wp post create --post_type=volne_misto --post_name="$1" --post_title="$2" --post_status=publish --post_content="$4" --porcelain)
  wp post meta update "$ID" dap_uvazek "$3" >/dev/null
  wp post meta update "$ID" dap_misto "Praha" >/dev/null
  echo "Volné místo: $2"
}

# --- Stránky ---------------------------------------------------------------
page sluzby "Služby" '<h2>Dlažby</h2>
<p>Pokládáme a opravujeme chodníky, pěší zóny a náměstí z žulové kostky, mozaiky i betonové dlažby. Obnovujeme historické mozaikové chodníky v původních vzorech.</p>
<ul><li>žulová a čedičová kostka</li><li>mozaikové chodníky a vzory</li><li>betonová a zámková dlažba</li><li>obrubníky a odvodnění</li></ul>
<h2>Asfalty</h2>
<p>Opravujeme a pokládáme asfaltové povrchy vozovek, chodníků a parkovišť. Frézování, vysprávky, nové vrstvy i úpravy kolem tramvajových tratí.</p>
<ul><li>pokládka asfaltových vrstev</li><li>frézování a vysprávky</li><li>přechody a varovné pásy</li></ul>
<h2>Údržba</h2>
<p>Pro Technickou správu komunikací a městské části zajišťujeme průběžnou údržbu a rychlé opravy povrchů po celé Praze.</p>'

page o-nas "O nás" '<p>DAP a.s. – Dlaždičské a asfaltérské práce – pracuje na pražských ulicích od roku 1992. Pro Technickou správu komunikací vedeme sdružení v rámcové dohodě na údržbu pražských komunikací.</p>
<p>Máme vlastní dlaždiče a asfaltéry, takže stavbu zvládneme od přípravy po předání.</p>
<h2>Proč DAP</h2>
<ul><li>přes 30 let zkušeností v Praze</li><li>vlastní parta, žádní subdodavatelé na pokládku</li><li>integrovaný systém řízení (kvalita, životní prostředí, BOZP)</li></ul>'

page kontakt "Kontakt" '<p>[Fakturační údaje, bankovní spojení, datová schránka.]</p>'

page certifikaty "Certifikáty" '<p>[Seznam certifikátů ISO 9001, ISO 14001, ISO 45001 a dalších s možností stažení PDF.]</p>'

page politika-ims "Politika IMS" '<p>[Text politiky integrovaného systému řízení – kvalita, životní prostředí, bezpečnost a ochrana zdraví při práci.]</p>'

page zverejneni "Zveřejnění" '<p>[Povinně zveřejňované informace – výroční zprávy, informace pro akcionáře.]</p>'

# --- Reference -------------------------------------------------------------
term "Dlažba" dlazba
term "Asfalt" asfalt
term "Údržba" udrzba

reference tramvajova-trat-v-dlazbe "Tramvajová trať v dlažbě" dlazba praha-tramvaj.jpg \
  "Pražská ulice s tramvajovou tratí v dlažbě" 1 "[Ulice], Praha 2" \
  "Obnova dlážděného povrchu kolem tramvajové trati v centru Prahy." \
  "<p>[Popis stavby: co bylo potřeba, jak jsme postupovali, v jakém termínu a za provozu tramvají.]</p>"

reference ulice-z-zulove-kostky "Ulice z žulové kostky" dlazba zulova-kostka.jpg \
  "Ulice z žulové kostky" 2 "[Ulice], Praha [X]" \
  "Nová dlažba z žulové kostky včetně obrubníků a odvodnění." \
  "<p>[Popis stavby: rozsah, použitý materiál, vzor kladení, spolupráce s investorem.]</p>"

reference novy-povrch-a-prechod "Nový povrch a přechod" asfalt asfalt-prechod.jpg \
  "Nový asfalt a přechod s varovným pásem" 3 "[Ulice], Praha [X]" \
  "Nový asfaltový povrch, bezbariérový přechod a varovné pásy." \
  "<p>[Popis stavby: frézování, pokládka vrstev, úprava přechodu pro nevidomé.]</p>"

reference oprava-u-tramvajove-trati "Oprava u tramvajové trati" udrzba oprava-trati.jpg \
  "Oprava povrchu u tramvajové trati" 4 "[Ulice], Praha [X]" \
  "Rychlá oprava povrchu u tramvajové trati v rámci údržby pro TSK." \
  "<p>[Popis zásahu: rozsah poškození, postup opravy, doba uzavírky.]</p>"

# --- Volná místa -----------------------------------------------------------
job dlazdic "Dlaždič / dlaždička" "Plný úvazek" '<p>Hledáme dlaždiče do stálé party. Kladení žulové kostky, mozaiky a betonové dlažby na pražských ulicích.</p>
<h2>Nabízíme</h2><ul><li>stálou práci v Praze</li><li>pět týdnů dovolené</li><li>[další benefity]</li></ul>
<h2>Očekáváme</h2><ul><li>praxi v oboru nebo chuť se učit</li><li>[další požadavky]</li></ul>'

job asfalter "Asfaltér / asfaltérka" "Plný úvazek" '<p>Hledáme asfaltéry pro opravy a pokládku asfaltových povrchů v Praze.</p>
<h2>Nabízíme</h2><ul><li>stálou práci v Praze</li><li>pět týdnů dovolené</li><li>[další benefity]</li></ul>
<h2>Očekáváme</h2><ul><li>praxi s pokládkou asfaltu</li><li>[další požadavky]</li></ul>'

wp rewrite flush --hard >/dev/null
echo "Hotovo."
