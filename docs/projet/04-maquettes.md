# 04 · Maquettes

> **À quoi sert ce document ?** Il montre l'apparence des écrans **avant** de les programmer, pour que le client
> valide l'enchaînement des pages. Une maquette simple suffit : papier photographié, draw.io, Figma, Excalidraw...
> Les images vont dans le dossier `maquettes/` (format PNG ou JPG, nom sans espace ni accent).

## Plan du site (enchaînement des pages)

> Quelles pages existent, et comment passe-t-on de l'une à l'autre ? Vous pouvez garder ce schéma et le compléter.

```mermaid
flowchart LR
    A[Accueil] --> C[Connexion]
    C -->|admin| AD[Administration]
    C -->|utilisateur| E[Mon espace]
    AD --> L[Liste des catégories] --> F[Formulaire catégorie]
```

## Écrans

> Une section par écran : l'image, puis le rôle concerné et les éléments importants.

### Écran 1 : <!-- nom -->

![Écran 1](maquettes/ecran-1.png)

- **Rôle :** 
- **Éléments :** 
- **User stories concernées :** US

---
**Check-list avant la PR :** ☐ chaque user story « M » a son écran ☐ le plan du site est à jour ☐ les images s'affichent sur GitHub
