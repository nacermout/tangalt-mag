#!/bin/bash
SRC="/Applications/MAMP/htdocs/tangalt-mag-TEST-Admin/wp-content/themes/tangalt-mag-test"
DEST="/Applications/MAMP/htdocs/tangalt-mag/wp-content/themes/tangalt-mag"
echo "🚀 Déploiement du thème Tangalt vers la production..."
rsync -av --exclude='.git' --exclude='.gitignore' --exclude='deploy.sh' "$SRC/" "$DEST/"
sed -i '' 's/Theme Name: Tangalt Magazine TEST/Theme Name: Tangalt Magazine/g' "$DEST/style.css"
echo "✅ Déploiement terminé !"
