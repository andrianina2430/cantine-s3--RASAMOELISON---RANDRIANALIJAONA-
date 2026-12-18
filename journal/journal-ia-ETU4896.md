# Journal IA : ETU<4896>

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** :RANDRIANALIJAONA Miora Hanitra
- **Numéro d'étudiant** : ETU004896

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 |2026-12-18 |Chat GPT |Revue de Reservations::valider() et enregistrer() pour repérer bugs et failles |Modifiée — pistes pertinentes sur fetchColumn() et transactions, mais propositions de refactoring hors périmètre conservées à part | Lecture ligne par ligne + test d’un code menu inexistant|7d305c4b1ece86e69fd91a3cb6ae47ac9750a990 |
| 2 |2026-12-18|Chat GPT |Identification des cas limites de dates (nbJours, ecart) et typage strict | Gardée — cohérent avec declare(strict_types=1) et DateTimeImmutable si Dates::lire le retourne| | 7d305c4b1ece86e69fd91a3cb6ae47ac9750a990|
| 3 |2026-12-18|Claude|Revue de Reservations (valider, enregistrer) et points de vigilance|Modifiée — pistes pertinentes sur transactions et fetchColumn(), refactoring complet mis de côté|Lecture ligne par ligne + test d’un code menu absent|14b47f65e1291f507724a615301f422ac62bd14b|
| 4 |2026-12-18|Chat GPT|Revue de ValidationSaisie (verifierR1, verifierR2) et cas limites | Gardée — remarques exactes sur trim() manquant sur menu, clés absentes et double lecture menus | Tests avec client UTF-8, couverts = "0", "50", "51", "12abc", dates inversées|14b47f65e1291f507724a615301f422ac62bd14b |

## Bilan personnel

Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : Si l’IA suggère de « corriger l’injection SQL » en réécrivant les requêtes alors que prepare() et les paramètres nommés (:code, :client, etc.) sont déjà utilisés, c’est inexact/inutile : je l’ai vu en relisant les appels $pdo->prepare(...) et execute([...]).

Une partie de mon code que je sais expliquer sans l'aide de l'IA : L’enchaînement ?? dans valider(), la normalisation avec trim() et casts explicites, ainsi que le calcul de $nbJours et $montant avant l’INSERT avec statut = 'confirmee'.
