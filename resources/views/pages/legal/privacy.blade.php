@extends('layouts.app')

{{-- Privacyverklaring, huisstijl december 2026. Tekst uit het websiteconcept v2, gebaseerd op de eerdere
     versie van deze pagina en aangevuld met tickets, het klantportaal en hulp op afstand.
     Bedrijfsgegevens en datum komen uit config/legal.php. --}}

@php
	$l = (array) config('legal', []);
@endphp

@section('title', 'Privacyverklaring | Beter Geregeld ICT')
@section('description', 'Hoe Beter Geregeld ICT omgaat met uw persoonsgegevens: welke gegevens, waarom, hoe lang en uw rechten.')
@section('robots', 'noindex,follow')

@section('content')

<div class="bg2-kruimel"><div class="bg2-wrap"><a href="{{ route('home') }}">Home</a> &gt; Privacyverklaring</div></div>

<section class="bg2-sectie">
	<div class="bg2-wrap bg2-twee">
		@include('pages.legal._zijmenu', ['actief' => 'legal.privacy'])
		<article class="bg2-breed bg2-kader bg2-kader-ruim bg2-artikel" style="max-width:820px">
			<h1 class="bg2-h1" style="font-size:34px;margin-bottom:6px">Privacyverklaring</h1>
			<p class="bg2-klein" style="margin-bottom:24px">Laatst bijgewerkt: {{ $l['updated'] ?? '' }}</p>
<p>Beter Geregeld ICT gaat zorgvuldig om met uw persoonsgegevens, in lijn met de Algemene Verordening Gegevensbescherming (AVG). Hieronder leest u welke gegevens we verwerken, waarom we dat doen, hoe lang we ze bewaren en welke rechten u heeft.</p>

<h2>1. Wie is verantwoordelijk?</h2>
<p>Steenbouw B.V., handelend onder de naam Beter Geregeld ICT, gevestigd aan de T.B. Huurmanlaan 5, 1403 SL Bussum (KvK 88321703), is verantwoordelijk voor de verwerking van uw gegevens. U bereikt ons via <a href="mailto:info@betergeregeld.com">info@betergeregeld.com</a> of 088 254 5101.</p>

<h2>2. Welke gegevens verwerken we en waarom?</h2>
<p>Contact en offertes</p>
<p>Als u een bericht of offerteaanvraag stuurt, verwerken we uw naam, bedrijfsnaam, e-mailadres, telefoonnummer en uw bericht. We gebruiken die om uw vraag te beantwoorden en een voorstel te maken. Grondslag: de voorbereiding van een overeenkomst.</p>
<p>Tickets en support</p>
<p>Bij een ticket verwerken we uw contactgegevens, de omschrijving van de melding en eventuele bijlagen en schermafbeeldingen. Stuur in een bijlage alleen mee wat nodig is om het probleem op te lossen. Grondslag: de uitvoering van onze overeenkomst met u.</p>
<p>Klantportaal</p>
<p>Voor het klantportaal verwerken we de e-mailadressen en namen van de contactpersonen met toegang, de inlogcodes die we per e-mail sturen en een logboek van inlogpogingen. Dat logboek gebruiken we om misbruik te voorkomen. Grondslag: de uitvoering van de overeenkomst en ons gerechtvaardigd belang bij een veilig portaal.</p>
<p>Hulp op afstand</p>
<p>Voor hulp op afstand gebruiken we TeamViewer. Tijdens een sessie ziet onze medewerker uw scherm. TeamViewer verwerkt daarvoor verbindingsgegevens, zoals het TeamViewer-ID, het IP-adres en het tijdstip van de sessie. We nemen sessies niet op. Een sessie start alleen als u het programma zelf opent en uw ID en wachtwoord doorgeeft.</p>
<p>Facturatie</p>
<p>Voor facturen verwerken we bedrijfs- en factuurgegevens. Grondslag: de uitvoering van de overeenkomst en onze wettelijke administratieplicht.</p>
<p>Websitebezoek</p>
<p>Bij een bezoek aan de website worden technische gegevens verwerkt, zoals uw IP-adres, browser en de pagina's die u bekijkt. Dat is nodig om de site veilig en goed te laten werken. Analytische cookies plaatsen we alleen met uw toestemming; zie de <a href="{{ route('legal.cookies') }}">cookieverklaring</a>.</p>

<h2>3. Gegevens die wij voor klanten beheren</h2>
<p>Voor sommige klanten bouwen, hosten of beheren we software en websites waarin zij zelf persoonsgegevens opslaan, bijvoorbeeld van hun eigen klanten. Dan zijn wij verwerker en is de klant verantwoordelijk. Daarover maken we afspraken in een verwerkersovereenkomst. Deze privacyverklaring gaat over de gegevens waarvoor wij zelf verantwoordelijk zijn.</p>

<h2>4. Hoe lang bewaren we uw gegevens?</h2>
<ul>
<li>Aanvragen die niet tot een opdracht leiden: maximaal 12 maanden.</li>
<li>Tickets en correspondentie: zolang u klant bent en daarna maximaal 2 jaar.</li>
<li>Toegang tot het klantportaal: tot de toegang wordt ingetrokken. Inlogcodes vervallen na 15 minuten.</li>
<li>Facturen en administratie: 7 jaar, zoals de wet voorschrijft.</li>
</ul>

<h2>5. Met wie delen we gegevens?</h2>
<p>We verkopen uw gegevens nooit. We werken wel met dienstverleners die gegevens voor ons verwerken: onze hostingpartij, de partij die onze e-mail verstuurt, TeamViewer voor hulp op afstand en ons boekhoudpakket. Met hen sluiten we verwerkersafspraken. Gegevens die buiten de Europese Economische Ruimte worden verwerkt, zijn beschermd met de waarborgen die de AVG voorschrijft. We verstrekken gegevens alleen aan anderen als de wet ons daartoe verplicht.</p>

<h2>6. Beveiliging</h2>
<p>We beveiligen uw gegevens met passende technische en organisatorische maatregelen, waaronder versleutelde verbindingen en toegang alleen voor medewerkers die de gegevens nodig hebben.</p>

<h2>7. Uw rechten</h2>
<p>U heeft het recht om uw gegevens in te zien, te laten corrigeren of verwijderen, de verwerking te beperken, bezwaar te maken en uw gegevens over te laten dragen. Een gegeven toestemming kunt u altijd intrekken. Stuur uw verzoek naar <a href="mailto:info@betergeregeld.com">info@betergeregeld.com</a>; we reageren binnen een maand. Bent u het niet eens met hoe we met uw gegevens omgaan? Dan kunt u een klacht indienen bij de Autoriteit Persoonsgegevens.</p>

<h2>8. Wijzigingen</h2>
<p>We passen deze verklaring aan als onze werkwijze verandert. De meest recente versie staat altijd op deze pagina.</p>
		</article>
	</div>
</section>

@endsection
