# Journal de travail : ETU<4896>

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** :RANDRIANALIJAONA Miora Hanitra
- **Numéro d'étudiant** : ETU004896
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/andrianina2430/cantine-s3--RASAMOELISON---RANDRIANALIJAONA-.git
- **Binôme** :RASAMOELISON Solotiana Andrianina

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
|2026-12-18 | T1 : route POST/reserver|7d305c4b1ece86e69fd91a3cb6ae47ac9750a990 | |B |
| 2026-12-18 | T3 : délai R3|8b14b955cab66fb4555faff107dcac7ccb33f8d1 | N1-15 ... N1-18| B|
| 2026-12-18 |T5 : calcul du montant |535f14e98fa889458a37b53b2a1d77358258a758 |N2-01 ... N2-09 | B|
| 2026-12-18 |T7 : jeux d' essai du niveau 2 , réponses dans `notes.md` |6e0bdbe07bb96c45c53f589baab6b9b14deee072 | | B|

## Difficultés rencontrées

(Un problème, la cause trouvée, la solution.)

Problème : Risque de surréservation et prix à 0 si le menu est introuvable.

Cause trouvée : Validation (COUNT(*)) et enregistrement (SELECT prix + INSERT) séparés hors transaction, et (int) $stmt->fetchColumn() masque le retour false.

Solution : Vérifier que le menu existe avant de lire son prix, nettoyer menu avec trim(), et faire la vérification et l'insertion dans une même transaction.
## Apprentissages

(Deux ou trois phrases : une notion maintenant comprise, une erreur à ne plus faire.)

Je comprends mieux l'importance d'encadrer validation et insertion dans une même transaction pour garantir la cohérence des données. L'erreur à ne plus faire est de caster directement un résultat SQL avec (int) sans tester s'il vaut false.