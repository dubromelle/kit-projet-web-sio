# 9. Utiliser l'IA de façon raisonnée

Dans ce projet, l'IA est **autorisée et conseillée**, comme en entreprise. Mais c'est **vous** qui êtes
responsable de ce que vous livrez : l'IA se trompe, invente parfois des fonctions ou des faits, et ne connaît
pas votre projet.

## Les 5 règles du projet

1. **Jamais de donnée personnelle ni de secret** dans une IA : ni mot de passe, ni fichier `.env`, ni
   identifiant FTP, ni donnée réelle d'une personne. Ce que vous envoyez peut être conservé par le service.
2. **Comprendre avant de coller.** Si vous ne savez pas expliquer une ligne, ne la gardez pas : vous devrez
   la défendre en relecture et en soutenance.
3. **Vérifier** : tester en local, relire avec la check-list sécurité, lancer les tests. Un code d'IA qui
   construit une requête SQL avec `.` et une variable est **refusé**.
4. **Déclarer** : la rubrique « IA » de chaque PR dit quel outil, pour quoi faire, et ce que vous avez vérifié
   ou corrigé. Ce n'est pas une faute d'utiliser l'IA ; c'en est une de le cacher.
5. **Respecter le kit** : demander à l'IA d'utiliser **nos** fonctions (`db()`, `e()`, `champ_csrf()`,
   `exiger_role()`), sinon elle réinvente tout, souvent moins bien.

## Bien utiliser l'IA selon les étapes

| Étape | Utilisation utile | Attention |
|---|---|---|
| Cahier des charges | Lister des questions à poser au client ; reformuler une exigence pour la rendre vérifiable | L'IA ne connaît pas **votre** client : c'est lui qui décide |
| User stories | Proposer un découpage, des critères d'acceptation | Vérifier qu'ils sont testables et réalistes en une séance |
| MCD | Relire un modèle, repérer une cardinalité douteuse | Vous devez savoir justifier chaque association |
| Code | Expliquer un message d'erreur ; proposer une requête ; relire une fonction | Respecter les règles de sécurité ; tester |
| Tests | Proposer des cas limites | Les résultats attendus se calculent **à la main** |
| Documentation | Corriger l'orthographe, simplifier une phrase | Le contenu doit décrire **votre** application |

## Un bon message (*prompt*)

> Je développe une application PHP 8.4 / MariaDB avec PDO. J'utilise une fonction `db()` qui renvoie l'objet
> PDO, et `e()` pour échapper l'affichage. Écris une fonction `lister_jeux_par_joueurs(int $nb): array` qui
> renvoie les jeux jouables à `$nb` joueurs (colonnes `joueurs_min` et `joueurs_max`), avec une requête préparée.
> Explique chaque ligne.

Contexte précis, contraintes (sécurité, fonctions du projet), résultat attendu, demande d'explication :
c'est ce qui fait la différence.

## Ce que l'IA ne fait pas à votre place

Parler au client, décider des priorités, relire le code d'un coéquipier, prendre la parole en soutenance.
