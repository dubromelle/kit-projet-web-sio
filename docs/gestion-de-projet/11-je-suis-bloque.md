# 11. Je suis bloqué, que faire ?

**Règle d'équipe :** bloqué depuis **15 minutes** ? On le dit (étiquette `bloquant` sur la carte, ou au chef de
projet). Le courage de dire qu'on est bloqué fait partie de Scrum.

## Je ne sais pas quoi faire

| Situation | Que faire |
|---|---|
| Je ne sais pas ce qu'on doit faire à cette séance | Lire l'énoncé de la séance, puis [la marche à suivre](05-marche-a-suivre.md) |
| Je n'ai pas de carte | Prendre la carte la plus haute de **À faire**, se l'assigner, la passer en **En cours** |
| Il n'y a plus rien dans « À faire » | Relire les PR en attente, puis demander au chef de projet de piocher dans le Backlog |
| Je ne comprends pas une user story | Relire les critères d'acceptation ; sinon, **demander au client** (l'enseignant), pas deviner |
| Je ne sais pas comment remplir un document | Lire les consignes `>` du modèle, puis [la page des documents](06-les-documents.md) |
| Je ne comprends pas un mot | [Vocabulaire](10-vocabulaire.md) |

## Mon environnement ne marche pas

| Situation | Que faire |
|---|---|
| Docker, ports, base de données | [Dépannage du guide Docker](../guides/installation-docker.md#5-dépannage), puis un SISR de l'équipe |
| Mes nouvelles tables n'apparaissent pas | `docker compose down -v` puis `docker compose up -d` (efface les données locales) |
| Les tests ne se lancent pas | [Guide des tests](../guides/tests-unitaires.md#messages-fréquents) |

## Git et GitHub

| Situation | Que faire |
|---|---|
| `push` refusé sur `main` | Normal : `main` est protégée. Créer une branche : `git switch -c feature/...`, puis `git push -u origin ...` |
| Conflit | [Guide du circuit](../guides/circuit-github.md#ma-branche-est-en-retard-sur-main-ou-github-signale-un-conflit) ; demander de l'aide à l'auteur de l'autre modification |
| Le pipeline est rouge | Onglet **Checks** de la PR, cliquer sur l'étape rouge, lire le message (fichier et ligne). Corriger sur la **même branche**, pousser : le pipeline se relance |
| J'ai commité sur `main` en local | `git switch -c feature/ma-branche` (emporte les commits), puis `git switch main` et `git reset --hard origin/main` |
| J'ai poussé un mot de passe | **Changer le mot de passe immédiatement**, puis prévenir l'enseignant. Supprimer le fichier ne suffit pas |

## L'équipe

| Situation | Que faire |
|---|---|
| Deux personnes travaillent sur la même chose | Le tableau dit qui fait quoi : une carte, une personne |
| Ma PR attend une relecture depuis longtemps | Le dire au daily ; la relecture passe **avant** un nouveau développement |
| Un désaccord technique | Chacun argumente 2 minutes, puis le chef de projet tranche ; si le désaccord porte sur le besoin, le client tranche |
| On n'aura pas le temps de tout faire | Normal en agile : terminer les « M » d'abord, prévenir le client à la revue |
| Un membre ne participe pas | En parler en rétrospective ; si ça continue, le chef de projet prévient l'enseignant |

## Toujours bloqué ?

Préparez votre question : **ce que je veux faire**, **ce que j'ai essayé**, **le message d'erreur exact**
(capture ou copie). Puis appelez l'enseignant. Une IA peut aussi aider à comprendre un message d'erreur
(sans y coller de mot de passe ni de `.env`).
