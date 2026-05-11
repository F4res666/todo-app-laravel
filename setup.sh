#!/bin/bash
set -e

echo ""
echo "╔════════════════════════════════════════╗"
echo "║     TodoApp — First-Time Setup         ║"
echo "╚════════════════════════════════════════╝"
echo ""

# 1. Copy .env
if [ ! -f .env ]; then
  cp .env.example .env
  echo "✅ .env file created"
else
  echo "ℹ️  .env already exists, skipping"
fi

# 2. Install composer dependencies
echo ""
echo "📦 Installing PHP dependencies (this may take a minute)..."
composer install --no-interaction --prefer-dist --optimize-autoloader

# 3. Generate app key
echo ""
echo "🔑 Generating application key..."
php artisan key:generate

# 4. Create SQLite database and run migrations
echo ""
echo "🗄️  Setting up database..."
touch database/database.sqlite
php artisan migrate --force

# 5. Fix storage permissions
echo ""
echo "📁 Setting storage permissions..."
chmod -R 775 storage bootstrap/cache 2>/dev/null || true

echo ""
echo "╔════════════════════════════════════════╗"
echo "║  ✅  Setup complete!                   ║"
echo "║                                        ║"
echo "║  Run:  php artisan serve               ║"
echo "║  Open: http://localhost:8000           ║"
echo "║                                        ║"
echo "║  Register a new account to get started ║"
echo "╚════════════════════════════════════════╝"
echo ""
