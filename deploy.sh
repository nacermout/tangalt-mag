#!/bin/bash

# Configuration des chemins
SRC="/Applications/MAMP/htdocs/tangalt-mag-TEST-Admin/wp-content/themes/tangalt-mag-test"
DEST="/Applications/MAMP/htdocs/tangalt-mag/wp-content/themes/tangalt-mag"

echo "🚀 Déploiement du thème Tangalt vers la production..."

# 1. Copie des fichiers (en excluant .git et .gitignore)
rsync -av --exclude='.git' --exclude='.gitignore' --exclude='deploy.sh' "$SRC/" "$DEST/"

# 2. Correction du nom du thème dans style.css pour la production
# On remplace "Tangalt Magazine TEST" par "Tangalt Magazine"
sed -i '' 's/Theme Name: Tangalt Magazine TEST/Theme Name: Tangalt Magazine/g' "$DEST/style.css"

echo "✅ Déploiement terminé avec succès !"
echo "Le thème en production a été mis à jour et son nom a été corrigé."
