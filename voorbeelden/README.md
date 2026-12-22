# Voorbeeldsites voor klanten

Eén map per voorbeeld (kleine letters, cijfers en streepjes), met een `index.html` en
absolute links vanaf `/`. Deze map staat bewust buiten `public/`: een voorbeeld is alleen te
zien op `https://{naam}-{code}.betergeregeld.com/`.

1. Zet de statische site in `voorbeelden/{map}` en deploy.
2. Maak in het beheer onder Sales > Voorbeeldsites een voorbeeld aan; de code komt er vanzelf bij.
3. Kopieer de link en stuur die naar de klant.

Zet codes of volledige links nooit in deze repo. Bestanden in `public/` met hetzelfde pad
(zoals `/favicon.svg`) gaan voor; zet iconen van een voorbeeld dus onder `/assets/`.

`jaden` komt uit `~/casas-de-jan`, branch `v2-bedrijf`:
`python build.py --preview=<pad naar deze repo>/voorbeelden/jaden --base=`

## Hoe het op de server staat (22-12-2026)

- **Plesk:** site `*.betergeregeld.com` in de webspace betergeregeld.com, document root
  `httpdocs\public`, PHP fastcgi-8.3, eigen kopie van het Cloudflare Origin-certificaat.
  Bestaande subdomeinen (ocs, telefonie, bricksync, ...) hebben hun eigen IIS-site en gaan voor.
- **DNS:** bewust GEEN wildcard-record. In IIS staan nog oude subdomeinen (tempo01, toegang,
  cookie, gerritsen, hollandhoisting, offerte) die anders ineens bereikbaar worden. Elk voorbeeld
  krijgt een eigen A-record naar 85.215.166.3, **proxied**.
- **Toegang:** elk voorbeeld staat achter Cloudflare Access (Zero Trust, team wandering-wind-fa4a):
  een self-hosted app op het adres van het voorbeeld, inlogmethode alleen *One-time PIN*, policy
  *Emails* met de adressen van de klant + Joshua + Dennis. Eerst de Access-app, dan pas het
  DNS-record, anders staat het voorbeeld even open. De inlogpagina (logo `public/images/site/bg-logo-login.png`)
  geldt voor alle apps.

## Kale naam (jaden.betergeregeld.com)

Mooier om te sturen, maar te raden: alleen samen met Access. Het beheer maakt altijd een adres met
code; een kale naam zet je zo:

`php artisan tinker --execute="App\Models\Voorbeeldsite::find(ID)->forceFill(['subdomein' => 'jaden'])->save();"`

De middleware toont een kale naam alleen als er een voorbeeld met precies dat subdomein is;
`www`, `ipv4` en `ipv6` tellen nooit mee. Nu in gebruik: `jaden` (Jan).
