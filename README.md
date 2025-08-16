# Subsimate

## 1. Samenvatting

Een AI-agent die automatisch subsidies en aanbestedingen zoekt, matcht en grotendeels schrijft voor Nederlandse bedrijven in sectoren met hoge subsidiepotjes (bouw, zorg, energie, innovatie).
Verdienmodel: combinatie van setup fee + succesfee.

## 2. Doelgroep

🎯 Primair

MKB in bouw, duurzame energie, innovatie (bedrijven 5–50 werknemers)

Geen eigen tender/subsidie-afdeling

Hoofdprobleem: weinig tijd en kennis om aanvragen te doen

🎯 Secundair

Accountants en adviseurs die diensten willen aanbieden aan hun klanten

ZZP’ers met grote projecten (innovatie, energieoplossingen)

## 3. Waardepropositie

“Vind en win meer subsidies en tenders zonder gedoe – AI doet het werk, jij pakt het geld.”

Belangrijkste voordelen:

80% minder tijd kwijt

Meer kans op toekenning door AI + menselijke check

Continu alerts voor nieuwe kansen

Lagere kosten dan externe consultant

## 4. Productfeatures MVP

Implementatie status in deze repo:
✅ Project intake formulier
✅ Voorbeeld opportunities (seed)
✅ Matching & score (heuristiek) + prioritering
✅ Conceptvoorstel generator (stub tekst)
✅ Deadline reminder command (php artisan deadlines:remind)

Nog niet (toekomst): echte data scraping / API, LLM RAG, auth & multi-user, notificatie UI + mail/SMS, betaalflow, workflow statuses.

## 5. Verdienmodel

💰 Setup fee: €500–€1.500 per aanvraag
💰 Succesfee: 5–10% van subsidie/tenderwaarde
💰 Optioneel SaaS: €99–€299 p/m voor onbeperkt zoeken + alerts

## 6. Technische Stack (MVP)

Frontend: Next.js of Laravel (simpel intakeformulier + dashboard)

Backend: Laravel of Node.js API

AI: GPT-4/4o + retrieval-augmented generation (RAG) voor subsidie-data

Database scraping: Python scripts + API’s waar mogelijk (TenderNed, RVO)

Integraties: E-mail/SMS reminders via Twilio, betalingen via Stripe/Mollie

## 7. MVP Roadmap (4–6 weken)

Week 1–2: Validatie & Datatoegang

Maak een lijst van 50–100 bedrijven in doelgroep, bel/mail voor interesse

Toegang regelen tot subsidie- en tenderdata (open API’s + scraping)

Week 3–4: Technische MVP

Intakeformulier en eenvoudige matching-UI bouwen

AI prompt flow ontwikkelen voor aanvraag-templates

Notificatiesysteem voor deadlines maken

Week 5–6: Lancering & Eerste Klanten

3–5 pilotklanten onboarden (gratis of lage fee)

Feedback ophalen, verbeteren

Website + eenvoudige marketingcampagne (LinkedIn + netwerk)

## 8. Marketingstrategie

LinkedIn leadcampagne gericht op “Subsidie mislopen? Laat AI het fixen”

Partnerschappen met accountantskantoren

Webinars / gratis quickscan aanbieden

SEO op “subsidie [sector] aanvragen”

## 9. Groei-opties

Uitbreiden naar Vlaanderen (zelfde type subsidies + taalvoordeel)

API aanbieden voor integratie met CRM’s

White-label SaaS voor adviesbureaus

📈 Eerste omzetdoel:
10 klanten in eerste 3 maanden → gemiddeld €1.500 per klant → €15.000 omzet + succesfees na toekenningen.

## 10. Wat is Subsimate?

## 11. Quickstart (MVP draaien)

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run dev
php artisan serve
```
Open <http://localhost:8000> → vul project in → bekijk matches → genereer voorstel.

Deadlines check (interne notificaties record):

```bash
php artisan deadlines:remind --days=14
```

Tests:

```bash
php artisan test
```

## 12. Architectuur (MVP)

Models: Project, Opportunity, MatchResult, Proposal, Notification  
Services: MatchingService, ProposalGeneratorService (stub)  
Command: deadlines:remind  
Views: intake, matches, proposal

## 13. Volgende Iteraties

- Auth (Breeze/Jetstream)
- Data connectors + queues (RVO, TenderNed)
- RAG + embeddings voor context
- Proposal workflow & versies + PDF/DOCX export
- Scheduler + e-mail/SMS notificaties
- Monitoring match kwaliteit & feedback loop

De Tender & Subsidie Schrijver (jouw AI-agent idee) is eigenlijk een slimme combinatie van:

🔎 1. Zoeken & Matchen

De agent scant automatisch alle relevante subsidie- en aanbestedingsdatabases (bijv. RVO, TenderNed, EU-portalen).
➡️ Hij matcht die met de gegevens van een bedrijf (sector, regio, project, budget).
➡️ Zo ontdekt een bedrijf direct welke kansen er openstaan.

✍️ 2. Schrijven & Voorbereiden

De AI genereert vervolgens een conceptaanvraag of tenderdocument.

Standaard structuren (achtergrond, doel, aanpak, begroting).

Inclusief onderbouwing met de juiste regelgeving & criteria.

Met menselijke editor nog scherper te maken, maar 80% van het werk is al gedaan.

⏰ 3. Deadline- en Procesbewaking

De agent houdt deadlines bij en stuurt reminders:

“Deze subsidie sluit over 5 dagen.”

“Je moet nog de financiële bijlage uploaden.”

Kan zelfs automatisch formulieren vullen en indienen.

💰 4. Verdienmodel

Setup fee voor het schrijven van een aanvraag.

Succesfee (5–10%) bij toekenning.

Eventueel SaaS-abonnement met alerts + eigen dashboard.

🏗️ Concreet voorbeeld

Een zonnepanelenbedrijf wil subsidie voor verduurzaming.

Agent scant → vindt 3 subsidies bij RVO en 1 EU-aanvraag.

Agent genereert 1 kant-en-klaar document met begroting en motivatie.

Eigenaar checkt, past klein beetje aan, en dient in.

Agent bewaakt deadlines en stuurt update zodra RVO terugkoppelt.

Kort gezegd:
👉 Het neemt bedrijven al het zoek-, schrijf- en deadlinewerk uit handen bij subsidies & tenders, zodat ze meer geld binnenhalen zonder gedoe.
