# Journal IA : ETU<numéro>

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : RAKOTONDRATOVO Mihajamampionona Koloina Valimbavaka
- **Numéro d'étudiant** : ETU004767

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | GitHub Copilot | M'aider à créer la route `POST /reserver` avec les contrôles R1 à R4. | version plus simple, sans `preg_match`| `php -l public/index.php` : aucune erreur de syntaxe. | 47199da |
| 2 | 2026-12-18 | GitHub Copilot | Comprendre pourquoi une saisie de dates valides affiche une erreur R2. | Réponse à vérifier : l'explication par les champs vides ou les espaces était une hypothèse, pas une cause confirmée. | Test isolé avec `php -r` : `2026-03-04` passe le parseur PHP. La requête réelle du navigateur n'a pas encore été diagnostiquée. | ca27147 |
| 3 | 2026-12-18 | GitHub Copilot |corrige ma route `POST /annuler/@id` pour appliquer R8. | Code repris dans `public/index.php` | `php -l` réussi ; | À renseigner après commit |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : l'IA a proposé comme cause probable de l'erreur R2 que les champs étaient vides ou contenaient des espaces. Ce n'était pas confirmé. Le test PHP isolé prouve seulement que la chaîne `2026-03-04` est valide ; il faut encore vérifier les valeurs réellement envoyées par le formulaire.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : le contrôle R1 vérifie le nom, les couverts et l'existence du menu. `ctype_digit` refuse les valeurs qui ne sont pas composées de chiffres, puis la conversion en entier permet de vérifier que le nombre est entre 1 et 50. Pour R8, l'écart de jours détermine si le remboursement est entier, égal à la moitié (`intdiv`) ou nul ; l'annulation met à jour la ligne et conserve son montant d'origine.
