<?php
namespace App\Services; use App\Models\Opportunity; use App\Models\Project; class ProposalGeneratorService { public function generate(Project $project, Opportunity $opportunity): string { return <<<MD
# Conceptaanvraag: {$opportunity->title}

## Samenvatting
Project '{$project->name}' richt zich op {$project->description}.

## Doelstellingen
- Innovatie binnen {$project->sector}
- Waarde in {$project->region}

## Aanpak
1. Voorbereiding
2. Uitvoering
3. Evaluatie

## Begroting
Totaal: €{$project->budget_eur}\nGevraagd: €{min($project->budget_eur,$opportunity->max_amount_eur)}

## Impact
Duurzaamheid & economische groei.

> Stub tekst – verfijn voor indiening.
MD; } }
