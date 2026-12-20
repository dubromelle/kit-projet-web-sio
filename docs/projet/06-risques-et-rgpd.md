# 06 · Analyse des risques et conformité RGPD

> **À quoi sert ce document ?** Penser à la sécurité **dès le début** coûte moins cher que corriger après une attaque.
> Ce document recense ce qui peut mal tourner (risques projet et risques de sécurité) et vérifie que l'application
> respecte le RGPD. Il est mis à jour à chaque sprint.

## 1. Risques projet

> Ce qui peut empêcher de livrer. Probabilité et impact : 1 (faible) à 3 (fort). Criticité = probabilité × impact.

| N° | Risque | Probabilité | Impact | Criticité | Action pour le réduire |
|---|---|---|---|---|---|
| RP1 | Docker ne fonctionne pas sur un poste | 2 | 2 | 4 | Les SISR installent et vérifient tous les postes en séance 1 |
| RP2 | Un membre absent | | | | |
| RP3 | Conflits Git en fin de sprint | | | | |
| RP4 | | | | | |

## 2. Besoins de sécurité (DICP)

> Pour les données de votre application, quel est le besoin de 1 (faible) à 4 (très fort) ?

| Critère | Question | Besoin (1 à 4) | Justification |
|---|---|---|---|
| **D**isponibilité | Est-ce grave si le site est arrêté une journée ? | | |
| **I**ntégrité | Est-ce grave si une donnée est modifiée sans autorisation ? | | |
| **C**onfidentialité | Est-ce grave si une donnée est vue par quelqu'un qui ne devrait pas ? | | |
| **P**reuve | Faut-il savoir qui a fait quoi ? | | |

## 3. Menaces et protections

> Le kit protège déjà contre les menaces ci-dessous : vérifiez que **vos** pages utilisent bien ces protections.
> Ajoutez les menaces propres à votre sujet. Explications et exemples : [docs/guides/securite.md](../guides/securite.md).

| Menace | Exemple d'attaque | Protection dans le projet | Vérifié en recette ? |
|---|---|---|---|
| Injection SQL | `' OR 1=1 --` dans un champ | Requêtes préparées | ☐ |
| XSS (injection de script) | `<script>` saisi dans un nom | `e()` à chaque affichage | ☐ |
| CSRF (requête forcée) | Un autre site envoie un formulaire à votre place | `champ_csrf()` + `verifier_csrf()` | ☐ |
| Accès non autorisé | Un utilisateur tape l'adresse d'une page admin | `exiger_role('admin')` | ☐ |
| Vol de mot de passe | Base de données copiée | `password_hash()`, mots de passe de démonstration remplacés en production | ☐ |
| Fuite de secrets | Mot de passe de la base publié sur GitHub | `.env` hors dépôt, secrets GitHub, `.htaccess` | ☐ |
| Perte de données | Mauvaise manipulation en production | Sauvegarde et restauration testées (fiche d'exploitation) | ☐ |
| | | | ☐ |

## 4. Données personnelles (RGPD)

> Une donnée personnelle permet d'identifier une personne, directement (nom, adresse électronique) ou indirectement.

### Registre simplifié du traitement

| Question | Réponse |
|---|---|
| Quelles données personnelles collecte-t-on ? | <!-- ex. nom, identifiant --> |
| Pourquoi (finalité) ? | |
| Sont-elles toutes **nécessaires** (minimisation) ? | |
| Qui y a accès ? | |
| Combien de temps les garde-t-on ? | |
| Où sont-elles hébergées ? | InfinityFree (vérifier le pays des serveurs) |
| Comment une personne exerce-t-elle ses droits (accès, rectification, effacement) ? | |

### Règles de l'équipe

- [ ] Aucune donnée **réelle** dans le dépôt public, dans les tests ni dans les captures : seulement des données inventées.
- [ ] Aucune donnée personnelle ni aucun mot de passe transmis à une IA.
- [ ] La page `mentions-legales.php` est complétée.
- [ ] Les mots de passe respectent les recommandations de la CNIL (`est_mot_de_passe_robuste()`).

---
**Check-list avant la PR :** ☐ au moins 4 risques projet ☐ DICP justifié ☐ menaces propres au sujet ajoutées ☐ registre complet
