#!/bin/bash

# Script Deployment untuk cPanel
# Jalankan script ini setelah clone repository di cPanel

echo "🚀 Memulai deployment Tabunganku..."

# Install Composer dependencies
echo "📦 Installing Composer dependencies..."
composer install --optimize-autoloader --no-dev

# Copy .env file
if [ ! -f .env ]; then
    echo "📝 Creating .env file..."
    cp .env.example .env
    echo "⚠️  PENTING: Edit file .env dengan konfigurasi database dan APP_KEY Anda!"
else
    echo "✅ .env file sudah ada"
fi

# Generate application key
echo "🔑 Generating application key..."
php artisan key:generate

# Install NPM dependencies dan build assets
echo "📦 Installing NPM dependencies..."
npm install

echo "🏗️  Building assets..."
npm run build

# Setup storage link
echo "🔗 Creating storage link..."
php artisan storage:link

# Run database migrations
echo "🗄️  Running database migrations..."
php artisan migrate --force

# Clear and cache config
echo "🧹 Clearing cache..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

echo "📦 Caching config..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set permissions
echo "🔐 Setting permissions..."
chmod -R 755 storage
chmod -R 755 bootstrap/cache

echo "✅ Deployment selesai!"
echo ""
echo "⚠️  Jangan lupa:"
echo "1. Edit file .env dengan database credentials"
echo "2. Pastikan document root mengarah ke folder 'public'"
echo "3. Pastikan PHP version >= 8.2"
echo "4. Aktifkan extension: fileinfo, mbstring, openssl, PDO, tokenizer, XML, ctype, JSON"
