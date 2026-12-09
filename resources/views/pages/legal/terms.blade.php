@extends('layouts.app')

{{-- Algemene voorwaarden, huisstijl december 2026. Tekst uit het websiteconcept v2, gebaseerd op de eerdere
     versie van deze pagina en aangevuld met tickets, het klantportaal en hulp op afstand.
     Bedrijfsgegevens en datum komen uit config/legal.php. --}}

@php
	$l = (array) config('legal', []);
@endphp

@section('title', 'Algemene voorwaarden | Beter Geregeld ICT')
@section('description', 'De algemene voorwaarden van Beter Geregeld ICT (Steenbouw B.V.).')
@section('robots', 'noindex,follow')

@section('content')

<div class="bg2-kruimel"><div class="bg2-wrap"><a href="{{ route('home') }}">Home</a> &gt; Algemene voorwaarden</div></div>

<section class="bg2-sectie">
	<div class="bg2-wrap bg2-twee">
		@include('pages.legal._zijmenu', ['actief' => 'legal.terms'])
		<article class="bg2-breed bg2-kader bg2-kader-ruim bg2-artikel" style="max-width:820px">
			<h1 class="bg2-h1" style="font-size:34px;margin-bottom:6px">Algemene voorwaarden</h1>
			<p class="bg2-klein" style="margin-bottom:24px">Laatst bijgewerkt: {{ $l['updated'] ?? '' }}</p>
<p>Deze algemene voorwaarden gelden voor alle aanbiedingen, diensten en overeenkomsten van Steenbouw B.V., handelend onder de naam Beter Geregeld ICT (KvK 88321703).</p>
<a href="/downloads/Algemene-voorwaarden-Beter-Geregeld-ICT.pdf" download="Algemene-voorwaarden-Beter-Geregeld-ICT.pdf" style="display:inline-flex;align-items:center;gap:8px;min-height:44px;padding:0 16px;margin:0 0 8px;border:1px solid #245563;color:#245563;font-weight:600;text-decoration:none"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3v12m0 0-4.5-4.5M12 15l4.5-4.5M4 17v3h16v-3"/></svg>Download als pdf (44 kB)</a>
<h2>1. Definities</h2>
<p>Onder "wij" en "ons" verstaan we Steenbouw B.V., handelend onder de naam Beter Geregeld ICT. Onder "klant" verstaan we de ondernemer met wie wij een overeenkomst sluiten. Onder "diensten" verstaan we het ontwikkelen en onderhouden van software, websites, webshops, klantportalen, koppelingen, automatisering en aanverwante diensten zoals hosting en beheer.</p>
<h2>2. Toepasselijkheid</h2>
<p>Deze voorwaarden gelden voor elk aanbod en elke overeenkomst. Afwijkingen gelden alleen als we die schriftelijk hebben bevestigd. Voorwaarden van de klant wijzen we uitdrukkelijk van de hand.</p>
<h2>3. Aanbod</h2>
<p>Ons aanbod is vrijblijvend, tenzij anders vermeld. Kennelijke vergissingen of fouten binden ons niet.</p>
<h2>4. Offertes en totstandkoming</h2>
<p>U ontvangt een offerte met een duidelijke prijs. De overeenkomst komt tot stand zodra u de offerte schriftelijk of digitaal accepteert.</p>
<h2>5. Prijzen en betaling</h2>
<p>Prijzen zijn exclusief btw, tenzij anders vermeld. De prijs in de offerte is de prijs die u betaalt. Facturen betaalt u binnen de termijn die op de factuur staat. Een abonnement blijft actief zolang het loopt.</p>
<h2>6. Uitvoering en oplevering</h2>
<p>We voeren de opdracht naar beste inzicht en vermogen uit. Opgegeven termijnen zijn een indicatie en geen fatale termijnen. We stemmen het resultaat met u af voordat het live gaat.</p>
<h2>7. Medewerking van de klant</h2>
<p>U levert tijdig de informatie en materialen aan die we nodig hebben, zoals teksten, beelden en toegang tot systemen, en u zorgt dat u die mag gebruiken. Vertraging in aanlevering kan de oplevering vertragen.</p>
<h2>8. Duur en opzegging</h2>
<p>Doorlopende diensten, zoals hosting, onderhoud en abonnementen, gaan we aan voor onbepaalde tijd. Ze zijn maandelijks opzegbaar, tenzij schriftelijk anders is afgesproken.</p>
<h2>9. Intellectueel eigendom</h2>
<p>De broncode en de onderliggende systemen van wat wij ontwikkelen blijven eigendom van Beter Geregeld ICT, tenzij schriftelijk anders is afgesproken. Zolang u aan uw betalingsverplichtingen voldoet, mag u het opgeleverde werk gebruiken voor uw onderneming. Content die u zelf aanlevert, blijft van u.</p>
<h2>10. Aansprakelijkheid</h2>
<p>Onze aansprakelijkheid is beperkt tot het bedrag dat voor de betreffende opdracht is betaald, of bij een abonnement tot het bedrag over de voorgaande drie maanden. We zijn niet aansprakelijk voor indirecte schade, zoals gederfde omzet of gevolgschade. Deze beperking geldt niet bij opzet of bewuste roekeloosheid.</p>
<h2>11. Overmacht</h2>
<p>Bij overmacht, zoals storingen bij leveranciers of uitval van internet, mogen we onze verplichtingen opschorten zolang de overmacht duurt, zonder dat we schadevergoeding verschuldigd zijn.</p>
<h2>12. Verwerking van persoonsgegevens</h2>
<p>Verwerken we bij de uitvoering persoonsgegevens namens u, dan leggen we de afspraken daarover vast in een verwerkersovereenkomst.</p>
<h2>13. Klachten</h2>
<p>Bent u ergens niet tevreden over? Laat het ons binnen een redelijke termijn weten, dan zoeken we samen naar een oplossing.</p>
<h2>14. Wijzigingen</h2>
<p>We kunnen deze voorwaarden aanpassen. De meest recente versie staat altijd op deze pagina en geldt voor nieuwe overeenkomsten.</p>
<h2>15. Toepasselijk recht</h2>
<p>Op onze overeenkomsten is Nederlands recht van toepassing. Geschillen leggen we voor aan de bevoegde rechter in het arrondissement waar wij gevestigd zijn.</p>
		</article>
	</div>
</section>

@endsection
