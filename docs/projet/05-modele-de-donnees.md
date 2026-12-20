# 05 · Modèle de données (MCD et schéma relationnel)

> **À quoi sert ce document ?** Il décrit les données de l'application et leurs liens. Il permet d'écrire ensuite les
> `CREATE TABLE` dans `bdd/init.sql`. Visez **3 à 4 tables** en plus de `utilisateurs` (la table `categories` est
> un exemple, à supprimer ou à réutiliser).
>
> Vous pouvez faire le MCD avec Looping (export en image dans `maquettes/`) **ou** directement ci-dessous en Mermaid :
> GitHub le dessine automatiquement.

## 1. Dictionnaire des données

| Donnée | Signification | Type | Contraintes |
|---|---|---|---|
| <!-- nom_salle --> | <!-- nom affiché de la salle --> | <!-- VARCHAR(50) --> | <!-- obligatoire, unique --> |

## 2. MCD

<!-- Exemple avec la table fournie : un utilisateur crée des réservations, une réservation concerne une catégorie. -->
```mermaid
erDiagram
    UTILISATEUR ||--o{ RESERVATION : "effectue"
    CATEGORIE   ||--o{ RESERVATION : "concerne"
    UTILISATEUR {
        int id
        string identifiant
        string role
    }
    CATEGORIE {
        int id
        string nom
    }
    RESERVATION {
        int id
        date date_reservation
    }
```

## 3. Schéma relationnel

> Notation : clé primaire **soulignée** (ici en gras), clé étrangère précédée de `#`.

- utilisateurs (**id**, identifiant, mot_de_passe, nom, role)
- 

## 4. Règles de gestion

> Les règles que la base ou le code doivent faire respecter.
<!-- Exemple : « Une salle ne peut pas être réservée deux fois sur le même créneau. » -->

- RG1 : 

---
**Check-list avant la PR :** ☐ chaque donnée du cahier des charges apparaît ☐ chaque association a ses cardinalités ☐ le schéma relationnel est cohérent avec le MCD ☐ `bdd/init.sql` sera modifié dans une PR séparée
