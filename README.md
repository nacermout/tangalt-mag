# Tangalt Magazine — Environnement de Développement

Ce dépôt Git contient le thème de test pour Tangalt Magazine.

## 🛠 Commandes Utiles

### 🚢 Déploiement vers la Production
Pour envoyer vos modifications du site de test vers le site de production MAMP :
```bash
./deploy.sh
```
*Le script s'occupe de renommer automatiquement le thème de "TEST" à "Production".*

### 🔄 Gestion des versions (Git)
- **Voir les modifications en cours** : `git status`
- **Sauvegarder vos changements (Commit)** : 
  ```bash
  git add .
  git commit -m "Description de ce que vous avez fait"
  ```
- **Revenir en arrière (dernier commit)** : `git checkout .`

## 📂 Structure du Projet
- `/assets` : CSS, JS et Images.
- `/template-parts` : Composants réutilisables (En-tête, Sidebar, etc.).
- `single-*.php` : Templates spécifiques par genre d'article.

---
*Géré par Antigravity — Assistant IA*
