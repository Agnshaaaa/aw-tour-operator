#!/bin/bash

# ============================================================
# AW Tour Operator - Pre-Deployment Script
# ============================================================
# Script ini otomatis:
# 1. Build assets production
# 2. Verify build output
# 3. Commit & push ke GitHub
# 4. Trigger Hostinger auto-deploy
#
# Usage: ./deploy.sh "commit message"
# ============================================================

set -e  # Exit on error

# Color codes
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Functions
log_info() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

log_warn() {
    echo -e "${YELLOW}[WARN]${NC} $1"
}

log_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# ============================================================
# 1. Pre-flight Checks
# ============================================================
log_info "Starting pre-deployment checks..."

# Check if we're on main branch
CURRENT_BRANCH=$(git branch --show-current)
if [ "$CURRENT_BRANCH" != "main" ]; then
    log_warn "You are on branch '$CURRENT_BRANCH', not 'main'"
    read -p "Continue anyway? (y/n) " -n 1 -r
    echo
    if [[ ! $REPLY =~ ^[Yy]$ ]]; then
        log_error "Deployment cancelled"
        exit 1
    fi
fi

# Check for uncommitted changes (excluding public/build)
if [ -n "$(git status --porcelain | grep -v 'public/build')" ]; then
    log_warn "You have uncommitted changes (excluding build files)"
    git status --short | grep -v 'public/build'
    read -p "Stage and commit these changes? (y/n) " -n 1 -r
    echo
    if [[ ! $REPLY =~ ^[Yy]$ ]]; then
        log_error "Please commit or stash your changes first"
        exit 1
    fi
fi

# Pull latest changes
log_info "Pulling latest changes from origin..."
git pull origin main

# ============================================================
# 2. Install Dependencies
# ============================================================
log_info "Checking dependencies..."

# Check if node_modules exists and is recent
if [ ! -d "node_modules" ] || [ "package.json" -nt "node_modules" ]; then
    log_info "Installing npm dependencies..."
    npm install
else
    log_info "npm dependencies up to date"
fi

# ============================================================
# 3. Build Production Assets
# ============================================================
log_info "Building production assets..."

# Clean previous build
if [ -d "public/build" ]; then
    log_info "Cleaning previous build..."
    rm -rf public/build
fi

# Run production build
log_info "Running: npm run build"
npm run build

# ============================================================
# 4. Verify Build Output
# ============================================================
log_info "Verifying build output..."

if [ ! -d "public/build" ]; then
    log_error "Build failed: public/build directory not found"
    exit 1
fi

if [ ! -f "public/build/manifest.json" ]; then
    log_error "Build failed: manifest.json not found"
    exit 1
fi

# Check if CSS and JS files exist
CSS_COUNT=$(find public/build/assets -name "*.css" 2>/dev/null | wc -l)
JS_COUNT=$(find public/build/assets -name "*.js" 2>/dev/null | wc -l)

if [ "$CSS_COUNT" -eq 0 ]; then
    log_error "Build failed: No CSS files generated"
    exit 1
fi

if [ "$JS_COUNT" -eq 0 ]; then
    log_error "Build failed: No JS files generated"
    exit 1
fi

log_info "Build successful: $CSS_COUNT CSS file(s), $JS_COUNT JS file(s)"

# Show file sizes
log_info "Build output sizes:"
du -sh public/build/assets/* 2>/dev/null || true

# ============================================================
# 5. Commit Changes
# ============================================================

# Get commit message
COMMIT_MSG="$1"
if [ -z "$COMMIT_MSG" ]; then
    log_warn "No commit message provided"
    read -p "Enter commit message: " COMMIT_MSG
fi

if [ -z "$COMMIT_MSG" ]; then
    log_error "Commit message cannot be empty"
    exit 1
fi

log_info "Staging changes..."
git add .

# Check if there are changes to commit
if git diff --staged --quiet; then
    log_warn "No changes to commit"
    read -p "Push anyway? (y/n) " -n 1 -r
    echo
    if [[ ! $REPLY =~ ^[Yy]$ ]]; then
        log_info "Deployment cancelled"
        exit 0
    fi
else
    log_info "Committing changes..."
    git commit -m "$COMMIT_MSG"
fi

# ============================================================
# 6. Push to GitHub
# ============================================================
log_info "Pushing to GitHub (origin main)..."
git push origin main

# ============================================================
# 7. Deployment Summary
# ============================================================
echo ""
echo "============================================================"
log_info "Deployment initiated successfully!"
echo "============================================================"
echo ""
log_info "Next steps:"
echo "  1. Hostinger will auto-deploy from GitHub"
echo "  2. Wait ~1-2 minutes for deployment to complete"
echo "  3. Visit: https://aw-top.com"
echo "  4. Test critical features:"
echo "     - Homepage"
echo "     - Destinations catalog"
echo "     - Quotation form"
echo "     - Admin login: https://aw-top.com/admin/login"
echo ""
log_info "Post-deploy commands (SSH to Hostinger):"
echo "  php artisan config:cache"
echo "  php artisan route:cache"
echo "  php artisan view:cache"
echo "  tail -f storage/logs/laravel.log"
echo ""
echo "============================================================"
echo ""

# Optional: Open browser
read -p "Open site in browser? (y/n) " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    if [[ "$OSTYPE" == "darwin"* ]]; then
        open https://aw-top.com
    elif [[ "$OSTYPE" == "linux-gnu"* ]]; then
        xdg-open https://aw-top.com
    fi
fi

log_info "Done! 🚀"
