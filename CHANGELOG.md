# Changelog — MMIWorkflow

Toutes les évolutions notables, avec dates (ISO).

## [1.3.0] — 2026-10-28

### Modifié
- Migration Dolibarr 20.0 (RM3565).
- Documentation : README complet (fonctionnalités, prérequis, configuration) et CHANGELOG daté (RM3569).

## Historique daté

- 2026-10-28 — Merge branch '3567-lang-mmiworkflow' into '20.0'
- 2026-10-28 — RM3567 mmiworkflow : cles de langue deplacees depuis le coeur
- 2026-10-28 — Merge 19.0 into 20.0
- 2026-10-05 — Merge branch '3039-picking-par-palier' into '19.0'
- 2026-10-05 — RM3394 — nommer en anglais : lots_for_line(), $restriction, $tier
- 2026-10-05 — RM3039 — l'expédition s'en tient à ce que la ligne a vendu, et un bouton pour l'emprunter
- 2026-08-06 — Migration v20 : adapter les acces schema renommes en 20.0
- 2026-07-21 — Merge branch '2381-port-edit' into '19.0'
- 2026-07-21 — RM2381: draftify commande via setDraft() au lieu de l'UPDATE SQL direct
- 2026-05-04 — Bump version 1.3.0
- 2026-05-04 — Cleanup : drop unused modulebuilder scaffolding files
- 2026-05-04 — Hardening : add (int) casts on ids interpolated into SQL
- 2026-05-04 — Settings : rename MMI_MOVEMENT_LIST_ENHANCE to MMI_CORE_MOVEMENT_LIST_ENHANCE
- 2026-05-04 — Use getDolGlobalString / getDolGlobalInt instead of \$conf->global
- 2026-05-04 — Permissions : fix invoice draftify label
- 2026-05-04 — Permissions : use translation keys for labels
- 2026-05-04 — Module descriptor : disable substitutions module_part
- 2026-05-04 — Lang en_US : translate to English
- 2026-05-04 — Lang : drop unused modulebuilder boilerplate keys
- 2026-05-04 — Module descriptor : fix translated description key and typo
- 2026-05-04 — Lang fr_FR : remove duplicated MMI1ctFix key
- 2026-05-04 — Cleanup : consolidate SHIPPING_* trigger cases
- 2026-05-04 — Cleanup : remove duplicated 1ct_fix action block
- 2026-05-04 — README: describe module features
- 2026-05-04 — Bump version 1.2.0 and update changelog
