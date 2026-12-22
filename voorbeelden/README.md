# Voorbeeldsites voor klanten

Eén map per voorbeeld (kleine letters, cijfers en streepjes), met een `index.html` en
absolute links vanaf `/`. Deze map staat bewust buiten `public/`: een voorbeeld is alleen te
zien op `https://{naam}-{code}.betergeregeld.com/`.

1. Zet de statische site in `voorbeelden/{map}` en deploy.
2. Maak in het beheer onder Sales > Voorbeeldsites een voorbeeld aan; de code komt er vanzelf bij.
3. Kopieer de link en stuur die naar de klant.

Zet codes of volledige links nooit in deze repo. Bestanden in `public/` met hetzelfde pad
(zoals `/favicon.svg`) gaan voor; gebruik in een voorbeeld dus bijvoorbeeld `/assets/favicon.svg`.

`jaden` komt uit `~/casas-de-jan`, branch `v2-bedrijf`:
`python build.py --preview=<pad naar deze repo>/voorbeelden/jaden --base=`

Eenmalig nodig: wildcard-DNS `*.betergeregeld.com` in Cloudflare (proxied) en een
wildcard-subdomein in Plesk met dezelfde document root en PHP-instellingen als de hoofdsite.
