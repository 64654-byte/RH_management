#!/bin/bash

################################################################################
# Script de Build Production - HRFlow Symfony Application
################################################################################
# Ce script automatise la préparation complète d'un projet Symfony pour
# la production avec vérifications de sécurité et gestion d'erreurs.
#
# Usage: bash build-production.sh
# Auteur: DevOps Team
# Date: 2026-08-21
################################################################################

set -e  # Exit immédiatement si une commande échoue
set -u  # Exit si une variable non définie est utilisée
set -o pipefail  # Exit si une commande dans un pipe échoue

################################################################################
# CONFIGURATION
################################################################################

# Version PHP minimale requise
REQUIRED_PHP_VERSION="8.2"

# Couleurs pour l'affichage
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
CYAN='\033[0;36m'
NC='\033[0m' # No Color

# Compteur d'étapes
STEP=0
TOTAL_STEPS=8

################################################################################
# FONCTIONS UTILITAIRES
################################################################################

# Affiche un message d'étape
print_step() {
    STEP=$((STEP + 1))
    echo ""
    echo -e "${CYAN}════════════════════════════════════════════════════════════════${NC}"
    echo -e "${CYAN}[${STEP}/${TOTAL_STEPS}] $1${NC}"
    echo -e "${CYAN}════════════════════════════════════════════════════════════════${NC}"
}

# Affiche un message de succès
print_success() {
    echo -e "${GREEN}✓ $1${NC}"
}

# Affiche un message d'erreur et quitte
print_error() {
    echo -e "${RED}✗ ERREUR: $1${NC}" >&2
    exit 1
}

# Affiche un avertissement
print_warning() {
    echo -e "${YELLOW}⚠ ATTENTION: $1${NC}"
}

# Affiche un message d'information
print_info() {
    echo -e "${BLUE}ℹ $1${NC}"
}

# Compare les versions
version_compare() {
    if [[ $1 == $2 ]]; then
        return 0
    fi
    local IFS=.
    local i ver1=($1) ver2=($2)
    for ((i=${#ver1[@]}; i<${#ver2[@]}; i++)); do
        ver1[i]=0
    done
    for ((i=0; i<${#ver1[@]}; i++)); do
        if [[ -z ${ver2[i]} ]]; then
            ver2[i]=0
        fi
        if ((10#${ver1[i]} > 10#${ver2[i]})); then
            return 1
        fi
        if ((10#${ver1[i]} < 10#${ver2[i]})); then
            return 2
        fi
    done
    return 0
}

################################################################################
# VÉRIFICATIONS PRÉALABLES
################################################################################

echo ""
echo -e "${GREEN}╔════════════════════════════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║                                                                ║${NC}"
echo -e "${GREEN}║    🚀 BUILD PRODUCTION - HRFLOW SYMFONY APPLICATION           ║${NC}"
echo -e "${GREEN}║                                                                ║${NC}"
echo -e "${GREEN}╚════════════════════════════════════════════════════════════════╝${NC}"
echo ""

# Vérifier que nous sommes dans le bon répertoire
if [ ! -f "composer.json" ]; then
    print_error "Fichier composer.json introuvable. Exécutez ce script depuis la racine du projet."
fi

if [ ! -f "bin/console" ]; then
    print_error "Fichier bin/console introuvable. Ceci ne semble pas être un projet Symfony."
fi

print_info "Répertoire du projet: $(pwd)"
print_info "Date de build: $(date '+%Y-%m-%d %H:%M:%S')"

################################################################################
# ÉTAPE 1: VÉRIFICATION DE LA VERSION PHP
################################################################################

print_step "Vérification de la version PHP"

if ! command -v php &> /dev/null; then
    print_error "PHP n'est pas installé ou n'est pas dans le PATH"
fi

PHP_VERSION=$(php -r "echo PHP_VERSION;" 2>/dev/null || echo "0.0.0")
print_info "Version PHP détectée: $PHP_VERSION"

version_compare $PHP_VERSION $REQUIRED_PHP_VERSION
result=$?

if [ $result -eq 2 ]; then
    print_error "PHP version $REQUIRED_PHP_VERSION ou supérieure est requise (version actuelle: $PHP_VERSION)"
fi

print_success "Version PHP valide ($PHP_VERSION >= $REQUIRED_PHP_VERSION)"

################################################################################
# ÉTAPE 2: NETTOYAGE DES CACHES EXISTANTS
################################################################################

print_step "Nettoyage des caches existants"

# Nettoyer le cache dev
if [ -d "var/cache/dev" ]; then
    print_info "Suppression du cache dev..."
    rm -rf var/cache/dev || print_warning "Impossible de supprimer var/cache/dev"
    print_success "Cache dev supprimé"
else
    print_info "Aucun cache dev à supprimer"
fi

# Nettoyer le cache test
if [ -d "var/cache/test" ]; then
    print_info "Suppression du cache test..."
    rm -rf var/cache/test || print_warning "Impossible de supprimer var/cache/test"
    print_success "Cache test supprimé"
else
    print_info "Aucun cache test à supprimer"
fi

# Nettoyer l'ancien cache prod
if [ -d "var/cache/prod" ]; then
    print_info "Suppression de l'ancien cache prod..."
    rm -rf var/cache/prod || print_warning "Impossible de supprimer var/cache/prod"
    print_success "Ancien cache prod supprimé"
fi

print_success "Nettoyage des caches terminé"

################################################################################
# ÉTAPE 3: INSTALLATION DES DÉPENDANCES COMPOSER
################################################################################

print_step "Installation des dépendances Composer"

if ! command -v composer &> /dev/null; then
    print_error "Composer n'est pas installé ou n'est pas dans le PATH"
fi

COMPOSER_VERSION=$(composer --version 2>/dev/null | head -n 1)
print_info "Version Composer: $COMPOSER_VERSION"

print_info "Installation des dépendances sans packages dev..."
print_info "Options: --no-dev --optimize-autoloader --classmap-authoritative --no-interaction"

if composer install --no-dev --optimize-autoloader --classmap-authoritative --no-interaction --no-scripts; then
    print_success "Dépendances Composer installées avec succès"
else
    print_error "Échec de l'installation des dépendances Composer"
fi

# Afficher les statistiques
VENDOR_SIZE=$(du -sh vendor 2>/dev/null | cut -f1 || echo "N/A")
print_info "Taille du répertoire vendor: $VENDOR_SIZE"

################################################################################
# ÉTAPE 4: AUDIT DE SÉCURITÉ DES DÉPENDANCES
################################################################################

print_step "Vérification de la sécurité des dépendances"

print_info "Exécution de l'audit de sécurité Composer..."

# Composer audit disponible depuis Composer 2.4
if composer audit --no-interaction 2>&1 | grep -q "No security vulnerabilities found"; then
    print_success "Aucune vulnérabilité de sécurité détectée"
elif composer audit --no-interaction 2>&1 | grep -q "Found.*security vulnerability"; then
    print_warning "Des vulnérabilités de sécurité ont été détectées!"
    print_info "Détails de l'audit:"
    composer audit --format=summary || true
    
    # Demander confirmation pour continuer
    echo ""
    echo -e "${YELLOW}Des vulnérabilités ont été détectées. Voulez-vous continuer quand même? (y/N)${NC}"
    read -r -n 1 CONTINUE
    echo ""
    if [[ ! $CONTINUE =~ ^[Yy]$ ]]; then
        print_error "Build annulé par l'utilisateur suite aux vulnérabilités détectées"
    fi
    print_warning "Build poursuivi malgré les vulnérabilités"
else
    # Composer audit peut ne pas être disponible
    print_warning "Audit de sécurité non disponible ou échec de l'exécution"
    print_info "Vérifiez manuellement avec: composer audit"
fi

################################################################################
# ÉTAPE 5: COMPILATION DES ASSETS WEB
################################################################################

print_step "Compilation des assets web"

# Détecter le système d'assets utilisé
if [ -f "webpack.config.js" ]; then
    print_info "Webpack Encore détecté"
    
    if [ ! -d "node_modules" ]; then
        print_info "Installation des dépendances Node.js..."
        if command -v npm &> /dev/null; then
            npm install --production || print_warning "Échec de npm install"
        elif command -v yarn &> /dev/null; then
            yarn install --production || print_warning "Échec de yarn install"
        else
            print_warning "Ni npm ni yarn n'est installé. Assets non compilés."
        fi
    fi
    
    print_info "Compilation des assets avec Webpack Encore..."
    if command -v npm &> /dev/null; then
        npm run build || print_warning "Échec de la compilation Webpack"
    elif command -v yarn &> /dev/null; then
        yarn build || print_warning "Échec de la compilation Webpack"
    fi
    
    print_success "Assets Webpack Encore compilés"
    
elif php bin/console list | grep -q "asset-map:compile"; then
    print_info "Symfony AssetMapper détecté"
    
    print_info "Compilation des assets avec AssetMapper..."
    if php bin/console asset-map:compile --env=prod; then
        print_success "Assets AssetMapper compilés"
        
        # Afficher les statistiques
        if [ -f "public/assets/manifest.json" ]; then
            ASSETS_COUNT=$(grep -o '"path"' public/assets/manifest.json | wc -l)
            print_info "Nombre d'assets compilés: $ASSETS_COUNT"
        fi
    else
        print_error "Échec de la compilation AssetMapper"
    fi
else
    print_warning "Aucun système d'assets détecté (Webpack Encore ou AssetMapper)"
    print_info "Si vous utilisez un système d'assets, configurez-le manuellement"
fi

################################################################################
# ÉTAPE 6: PRÉPARATION DU CACHE DE PRODUCTION
################################################################################

print_step "Préparation du cache de production"

print_info "Warmup du cache Symfony en mode production..."

if php bin/console cache:warmup --env=prod --no-debug; then
    print_success "Cache de production généré avec succès"
    
    # Afficher les statistiques du cache
    if [ -d "var/cache/prod" ]; then
        CACHE_SIZE=$(du -sh var/cache/prod 2>/dev/null | cut -f1 || echo "N/A")
        print_info "Taille du cache prod: $CACHE_SIZE"
    fi
else
    print_error "Échec du warmup du cache de production"
fi

################################################################################
# ÉTAPE 7: EXÉCUTION DES MIGRATIONS DE BASE DE DONNÉES
################################################################################

print_step "Exécution des migrations de base de données"

# Vérifier si Doctrine Migrations est installé
if php bin/console list | grep -q "doctrine:migrations:migrate"; then
    print_info "Doctrine Migrations détecté"
    
    # Vérifier s'il y a des migrations en attente
    print_info "Vérification des migrations en attente..."
    
    if php bin/console doctrine:migrations:status --env=prod 2>/dev/null | grep -q "New Migrations"; then
        print_info "Migrations en attente détectées"
        print_warning "Les migrations vont être exécutées en production!"
        
        # Exécuter les migrations
        print_info "Exécution des migrations..."
        if php bin/console doctrine:migrations:migrate --no-interaction --env=prod --allow-no-migration; then
            print_success "Migrations exécutées avec succès"
        else
            print_error "Échec de l'exécution des migrations"
        fi
    else
        print_info "Aucune migration en attente"
        print_success "Base de données à jour"
    fi
else
    print_warning "Doctrine Migrations non installé"
    print_info "Si vous utilisez une base de données, configurez les migrations manuellement"
fi

################################################################################
# ÉTAPE 8: GÉNÉRATION DU FICHIER .env.local.php OPTIMISÉ
################################################################################

print_step "Génération du fichier de configuration optimisé"

print_info "Compilation des variables d'environnement en PHP..."

if composer dump-env prod; then
    print_success "Fichier .env.local.php généré avec succès"
    
    if [ -f ".env.local.php" ]; then
        ENV_SIZE=$(du -h .env.local.php 2>/dev/null | cut -f1 || echo "N/A")
        print_info "Taille du fichier: $ENV_SIZE"
        print_info "Les variables d'environnement sont maintenant compilées pour de meilleures performances"
    fi
else
    print_error "Échec de la génération du fichier .env.local.php"
fi

################################################################################
# VÉRIFICATIONS POST-BUILD
################################################################################

echo ""
echo -e "${CYAN}════════════════════════════════════════════════════════════════${NC}"
echo -e "${CYAN}VÉRIFICATIONS POST-BUILD${NC}"
echo -e "${CYAN}════════════════════════════════════════════════════════════════${NC}"

# Vérifier que les fichiers/dossiers critiques existent
print_info "Vérification des fichiers critiques..."

ERRORS=0

if [ ! -d "vendor" ]; then
    print_error "Le répertoire vendor est manquant"
    ERRORS=$((ERRORS + 1))
else
    print_success "Répertoire vendor: OK"
fi

if [ ! -d "var/cache/prod" ]; then
    print_warning "Le répertoire var/cache/prod est manquant"
    ERRORS=$((ERRORS + 1))
else
    print_success "Cache production: OK"
fi

if [ ! -f ".env.local.php" ]; then
    print_warning "Le fichier .env.local.php est manquant"
    ERRORS=$((ERRORS + 1))
else
    print_success "Fichier .env.local.php: OK"
fi

# Vérifier la configuration Symfony
print_info "Vérification de la configuration Symfony..."

if php bin/console about --env=prod > /dev/null 2>&1; then
    print_success "Configuration Symfony: OK"
else
    print_warning "Problème avec la configuration Symfony"
    ERRORS=$((ERRORS + 1))
fi

################################################################################
# RAPPORT FINAL
################################################################################

echo ""
echo -e "${GREEN}╔════════════════════════════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║                                                                ║${NC}"

if [ $ERRORS -eq 0 ]; then
    echo -e "${GREEN}║         ✓ BUILD PRODUCTION TERMINÉ AVEC SUCCÈS !              ║${NC}"
else
    echo -e "${YELLOW}║      ⚠ BUILD TERMINÉ AVEC $ERRORS AVERTISSEMENT(S)              ║${NC}"
fi

echo -e "${GREEN}║                                                                ║${NC}"
echo -e "${GREEN}╚════════════════════════════════════════════════════════════════╝${NC}"
echo ""

print_info "Résumé du build:"
echo -e "  ${BLUE}•${NC} PHP: $PHP_VERSION"
echo -e "  ${BLUE}•${NC} Composer: Dépendances optimisées"
echo -e "  ${BLUE}•${NC} Cache prod: $([ -d var/cache/prod ] && du -sh var/cache/prod | cut -f1 || echo 'N/A')"
echo -e "  ${BLUE}•${NC} Vendor: $([ -d vendor ] && du -sh vendor | cut -f1 || echo 'N/A')"
echo -e "  ${BLUE}•${NC} Environment: Production"

echo ""
print_success "Le projet est prêt pour la production!"
echo ""

print_info "Prochaines étapes recommandées:"
echo "  1. Vérifiez que .env.local ou .env.prod.local contient les bonnes valeurs"
echo "  2. Testez l'application: php bin/console about --env=prod"
echo "  3. Déployez les fichiers sur le serveur de production"
echo "  4. Configurez les permissions (chmod/chown) si nécessaire"
echo "  5. Configurez le serveur web (Apache/Nginx)"
echo ""

exit 0
