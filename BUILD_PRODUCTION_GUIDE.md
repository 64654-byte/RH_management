# Guide du Script de Build Production - HRFlow

## 📋 Vue d'ensemble

Le script `build-production.sh` est un outil complet d'automatisation pour préparer votre application Symfony HRFlow pour la production. Il exécute toutes les étapes nécessaires dans l'ordre correct avec une gestion d'erreurs robuste.

## ✨ Fonctionnalités

### ✅ Vérifications Automatiques
- **Version PHP** : Vérifie que PHP >= 8.2 est installé
- **Structure du projet** : Confirme qu'il s'agit d'un projet Symfony valide
- **Fichiers critiques** : Valide la présence des fichiers essentiels

### 🔧 Étapes d'Optimisation

Le script exécute **8 étapes critiques** :

1. **Vérification PHP** : Version >= 8.2 requise
2. **Nettoyage des caches** : Suppression des caches dev/test
3. **Installation Composer** : Mode production optimisé
4. **Audit de sécurité** : Détection des vulnérabilités
5. **Compilation assets** : AssetMapper ou Webpack Encore
6. **Cache production** : Warmup du cache Symfony
7. **Migrations BDD** : Exécution automatique en mode silencieux
8. **Optimisation .env** : Génération de .env.local.php

### 🛡️ Gestion des Erreurs
- Arrêt immédiat en cas d'échec critique (`set -e`)
- Codes de sortie appropriés
- Messages d'erreur détaillés et colorés
- Rapport final avec statistiques

## 🚀 Utilisation

### Prérequis

**Obligatoires :**
- PHP >= 8.2
- Composer
- Git (pour version control)

**Optionnels :**
- Node.js + npm/yarn (si vous utilisez Webpack Encore)
- MySQL/PostgreSQL (si vous avez une base de données)

### Installation

1. **Copiez le script dans la racine de votre projet** :
```bash
cd /path/to/your/symfony/project
# Le script build-production.sh doit être à la racine
```

2. **Rendez le script exécutable** :
```bash
chmod +x build-production.sh
```

### Exécution

**Méthode 1 : Exécution directe**
```bash
./build-production.sh
```

**Méthode 2 : Avec bash**
```bash
bash build-production.sh
```

**Méthode 3 : Avec sortie dans un fichier log**
```bash
./build-production.sh 2>&1 | tee build-$(date +%Y%m%d-%H%M%S).log
```

## 📊 Sortie du Script

### Affichage Standard

Le script utilise des couleurs pour faciliter la lecture :

- 🟢 **VERT** : Succès et messages positifs
- 🔵 **BLEU** : Informations
- 🟡 **JAUNE** : Avertissements
- 🔴 **ROUGE** : Erreurs critiques
- 🔷 **CYAN** : En-têtes d'étapes

### Exemple de Sortie

```
╔════════════════════════════════════════════════════════════════╗
║    🚀 BUILD PRODUCTION - HRFLOW SYMFONY APPLICATION           ║
╚════════════════════════════════════════════════════════════════╝

ℹ Répertoire du projet: /var/www/hrflow
ℹ Date de build: 2026-08-21 18:30:45

════════════════════════════════════════════════════════════════
[1/8] Vérification de la version PHP
════════════════════════════════════════════════════════════════
ℹ Version PHP détectée: 8.4.21
✓ Version PHP valide (8.4.21 >= 8.2)

[... étapes suivantes ...]

╔════════════════════════════════════════════════════════════════╗
║         ✓ BUILD PRODUCTION TERMINÉ AVEC SUCCÈS !              ║
╚════════════════════════════════════════════════════════════════╝

Résumé du build:
  • PHP: 8.4.21
  • Composer: Dépendances optimisées
  • Cache prod: 5.0 MiB
  • Vendor: 42 MiB
  • Environment: Production

✓ Le projet est prêt pour la production!
```

## 🔍 Détails des Étapes

### Étape 1 : Vérification PHP
```bash
# Vérifie que PHP est installé et >= 8.2
php -r "echo PHP_VERSION;"
```

**Erreurs possibles :**
- PHP non installé → `print_error`
- Version PHP < 8.2 → `print_error`

---

### Étape 2 : Nettoyage des Caches
```bash
rm -rf var/cache/dev
rm -rf var/cache/test
rm -rf var/cache/prod
```

**Pourquoi ?**
- Éviter les conflits entre environnements
- Garantir un cache propre pour la production

---

### Étape 3 : Installation Composer
```bash
composer install \
  --no-dev \
  --optimize-autoloader \
  --classmap-authoritative \
  --no-interaction \
  --no-scripts
```

**Options expliquées :**
- `--no-dev` : Exclut les packages de développement (PHPUnit, debug, etc.)
- `--optimize-autoloader` : Génère un autoloader optimisé
- `--classmap-authoritative` : Mode le plus rapide (pas de scan filesystem)
- `--no-interaction` : Pas de questions interactives
- `--no-scripts` : Évite les scripts Composer qui pourraient échouer

**Résultat :** ~34 packages dev supprimés, taille vendor réduite

---

### Étape 4 : Audit de Sécurité
```bash
composer audit --no-interaction
```

**Ce qui est vérifié :**
- Vulnérabilités connues dans les packages
- CVE (Common Vulnerabilities and Exposures)
- Recommandations de mise à jour

**Comportement :**
- ✅ Aucune vulnérabilité → Continue
- ⚠️ Vulnérabilités détectées → Demande confirmation
- ❌ Refus utilisateur → Arrêt du build

---

### Étape 5 : Compilation Assets

**Si AssetMapper (détecté) :**
```bash
php bin/console asset-map:compile --env=prod
```

**Si Webpack Encore (détecté) :**
```bash
npm install --production  # ou yarn install
npm run build            # ou yarn build
```

**Résultat :**
- Assets compilés dans `public/assets/`
- Manifest et import map générés
- Optimisation CSS/JS appliquée

---

### Étape 6 : Cache Production
```bash
php bin/console cache:warmup --env=prod --no-debug
```

**Ce qui est généré :**
- Container Symfony compilé
- Routes pré-calculées
- Templates Twig compilés
- Configuration en cache

**Bénéfice :** 10-50x plus rapide au premier chargement

---

### Étape 7 : Migrations Base de Données
```bash
php bin/console doctrine:migrations:migrate \
  --no-interaction \
  --env=prod \
  --allow-no-migration
```

**Comportement :**
- Vérifie les migrations en attente
- Exécute automatiquement sans confirmation
- Applique les indexes de performance

**⚠️ ATTENTION :** Cette étape modifie votre base de données !

---

### Étape 8 : Optimisation .env
```bash
composer dump-env prod
```

**Résultat :** Génère `.env.local.php`

**Avantages :**
- Plus rapide que le parsing de fichiers .env texte
- Variables compilées en PHP natif
- Pas de bibliothèque dotenv chargée

**Exemple de gain :** ~5-10ms par requête

---

## 🔧 Personnalisation

### Modifier la Version PHP Minimale

```bash
# Dans build-production.sh, ligne ~30
REQUIRED_PHP_VERSION="8.3"  # Changez à votre version souhaitée
```

### Désactiver une Étape

Commentez la section correspondante :

```bash
################################################################################
# ÉTAPE 4: AUDIT DE SÉCURITÉ DES DÉPENDANCES
################################################################################

# print_step "Vérification de la sécurité des dépendances"
# ... reste de la section commenté
```

### Ajouter des Étapes Personnalisées

Ajoutez avant le "RAPPORT FINAL" :

```bash
################################################################################
# ÉTAPE 9: VOTRE ÉTAPE PERSONNALISÉE
################################################################################

print_step "Description de votre étape"

# Votre code ici
if your_command; then
    print_success "Étape réussie"
else
    print_error "Échec de l'étape"
fi
```

### Variables d'Environnement

Le script respecte les variables suivantes :

```bash
# Forcer un mode non-interactif
export CI=true

# Changer le niveau de verbosité Composer
export COMPOSER_PROCESS_TIMEOUT=600
```

---

## 🐛 Dépannage

### Erreur : "PHP version X.X.X is required"

**Solution :**
```bash
# Vérifiez votre version PHP
php --version

# Si plusieurs versions installées
which php
/usr/bin/php --version

# Utilisez une version spécifique
/usr/bin/php8.4 bin/console about
```

### Erreur : "composer.json not found"

**Solution :**
```bash
# Assurez-vous d'être dans la racine du projet
cd /path/to/hrflow
pwd
ls -la composer.json

# Puis relancez
./build-production.sh
```

### Erreur : "Permission denied"

**Solution :**
```bash
# Rendez le script exécutable
chmod +x build-production.sh

# Ou exécutez avec bash
bash build-production.sh
```

### Erreur : "Cannot remove var/cache/prod"

**Cause :** Processus PHP actif ou permissions

**Solution :**
```bash
# Arrêtez le serveur web
sudo systemctl stop apache2  # ou nginx

# Forcez la suppression
sudo rm -rf var/cache/*

# Restaurez les permissions
sudo chown -R www-data:www-data var/
```

### Avertissement : "Security vulnerabilities found"

**Options :**
1. **Mettre à jour les packages** :
```bash
composer update
composer audit --format=summary
```

2. **Continuer quand même** : Tapez `y` quand demandé

3. **Vérifier manuellement** :
```bash
composer audit --format=json > audit-report.json
```

### Erreur : "Database connection failed"

**Cause :** Credentials incorrects dans .env

**Solution :**
```bash
# Vérifiez votre fichier .env.prod.local
cat .env.prod.local | grep DATABASE_URL

# Testez la connexion
php bin/console dbal:run-sql "SELECT 1" --env=prod
```

---

## 📈 Optimisations Avancées

### 1. Activation OPcache

Ajoutez dans `php.ini` :

```ini
[opcache]
opcache.enable=1
opcache.memory_consumption=256
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=20000
opcache.validate_timestamps=0
opcache.save_comments=1
opcache.fast_shutdown=1
```

**Gain :** +500% performance

### 2. APCu pour le Cache

```bash
# Installation
pecl install apcu

# Configuration dans .env.prod.local
APP_CACHE=cache.adapter.apcu
```

### 3. Préchargement PHP 8+

Créez `config/preload.php` :

```php
<?php
if (file_exists(__DIR__ . '/../var/cache/prod/App_KernelProdContainer.preload.php')) {
    require __DIR__ . '/../var/cache/prod/App_KernelProdContainer.preload.php';
}
```

Dans `php.ini` :
```ini
opcache.preload=/path/to/config/preload.php
```

---

## 📝 Checklist Pré-Déploiement

Avant de lancer le script :

- [ ] ✅ Code committé dans Git
- [ ] ✅ Tests passent (PHPUnit)
- [ ] ✅ `.env.prod.local` configuré avec valeurs production
- [ ] ✅ Backup base de données créé
- [ ] ✅ Serveur web arrêté (si déploiement sur serveur actif)
- [ ] ✅ Droits d'accès vérifiés (`var/`, `public/`)

Après le script :

- [ ] ✅ Vérifier `php bin/console about --env=prod`
- [ ] ✅ Tester dans navigateur
- [ ] ✅ Vérifier logs : `tail -f var/log/prod.log`
- [ ] ✅ Monitorer performances

---

## 🔐 Sécurité

### Fichiers à NE PAS Versionner

Ajoutez à `.gitignore` :

```gitignore
.env.local
.env.prod.local
.env.local.php
var/cache/
var/log/
vendor/
```

### Permissions Recommandées

```bash
# Fichiers
find . -type f -exec chmod 644 {} \;

# Dossiers
find . -type d -exec chmod 755 {} \;

# Scripts exécutables
chmod +x bin/console
chmod +x build-production.sh

# Propriétaire web
chown -R www-data:www-data var/
chown -R www-data:www-data public/assets/
```

---

## 📚 Ressources

- [Documentation Symfony - Déploiement](https://symfony.com/doc/current/deployment.html)
- [Composer - Optimizations](https://getcomposer.org/doc/articles/autoloader-optimization.md)
- [PHP OPcache](https://www.php.net/manual/en/book.opcache.php)
- [Symfony Performance](https://symfony.com/doc/current/performance.html)

---

## 💬 Support

Si vous rencontrez des problèmes :

1. Vérifiez les logs : `var/log/prod.log`
2. Exécutez en mode verbose : `bash -x build-production.sh`
3. Consultez la documentation Symfony
4. Créez un rapport d'erreur avec la sortie complète

---

**Version :** 1.0.0  
**Dernière mise à jour :** 2026-08-21  
**Auteur :** DevOps Team - HRFlow
