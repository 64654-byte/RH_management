# 🚀 Quick Start - Build Production en 3 Minutes

## Pour les Pressés

```bash
# 1. Rendre le script exécutable
chmod +x build-production.sh

# 2. Lancer le build
./build-production.sh

# 3. Vérifier le résultat
php bin/console about --env=prod
```

C'est tout ! ✅

---

## Commandes Pré-Build (Recommandées)

```bash
# Sauvegarder votre base de données
php bin/console doctrine:schema:dump > backup_$(date +%Y%m%d).sql

# Vérifier l'état de Git
git status
git log --oneline -5

# Créer un tag de version
git tag -a v1.0.0 -m "Version production 1.0.0"
```

---

## Script Complet Copy-Paste

```bash
#!/bin/bash
# Build Production Express - HRFlow

# Navigation vers le projet
cd /path/to/your/hrflow/project

# Vérification rapide
if [ ! -f "build-production.sh" ]; then
    echo "❌ Script build-production.sh introuvable!"
    exit 1
fi

# Rendre exécutable
chmod +x build-production.sh

# Exécution avec log
echo "🚀 Démarrage du build production..."
./build-production.sh 2>&1 | tee "build-$(date +%Y%m%d-%H%M%S).log"

# Vérification finale
if [ $? -eq 0 ]; then
    echo "✅ Build réussi!"
    echo ""
    echo "📊 Informations système:"
    php bin/console about --env=prod
    echo ""
    echo "✨ Application prête pour production!"
else
    echo "❌ Build échoué. Consultez le fichier log."
    exit 1
fi
```

Sauvegardez ce script comme `quick-build.sh` et exécutez-le !

---

## En Cas de Problème

### Problème 1 : Permission Denied

```bash
chmod +x build-production.sh
sudo chown $USER:$USER build-production.sh
```

### Problème 2 : Composer Timeout

```bash
export COMPOSER_PROCESS_TIMEOUT=600
./build-production.sh
```

### Problème 3 : Cache Verrouillé

```bash
rm -rf var/cache/*
./build-production.sh
```

---

## Vérifications Post-Build

```bash
# Test 1: Application répond
php bin/console about --env=prod

# Test 2: Routes configurées
php bin/console debug:router --env=prod | head -20

# Test 3: Base de données connectée
php bin/console dbal:run-sql "SELECT 1" --env=prod

# Test 4: Cache valide
ls -lh var/cache/prod

# Test 5: Assets compilés
ls -lh public/assets/
```

Si tous ces tests passent → **Déploiement OK** ✅

---

## Commande Ultra-Rapide (One-Liner)

```bash
chmod +x build-production.sh && ./build-production.sh && php bin/console about --env=prod
```

---

**⏱️ Temps moyen d'exécution :** 30-90 secondes (selon la taille du projet)

**🎯 Résultat attendu :** "✓ BUILD PRODUCTION TERMINÉ AVEC SUCCÈS !"
