#!/bin/bash

# Farm Marketplace Setup Script

echo "🚀 Setting up Farm Marketplace..."

# Wait for database to be ready
echo "⏳ Waiting for database..."
while ! docker-compose exec -T db pg_isready -U farm_user -d farm_marketplace; do
    sleep 2
done

echo "✅ Database is ready!"

# Run migrations
echo "📊 Running migrations..."
docker-compose exec app php artisan migrate --force

# Run seeders
echo "🌱 Running seeders..."
docker-compose exec app php artisan db:seed --force

# Create storage link
echo "🔗 Creating storage link..."
docker-compose exec app php artisan storage:link

# Set permissions
echo "🔐 Setting permissions..."
docker-compose exec app chown -R www-data:www-data storage bootstrap/cache

echo "✅ Setup complete!"
echo ""
echo "🌐 Application: http://localhost"
echo "📊 MinIO Console: http://localhost:9001"
echo "🔑 MinIO Credentials: minioadmin / minioadmin123"
echo ""
echo "👤 Default Admin User:"
echo "   Email: admin@farmmarketplace.com"
echo "   Password: password"
echo ""
echo "🌱 Default Farmer User:"
echo "   Email: farmer@farmmarketplace.com"
echo "   Password: password"
echo ""
echo "🛒 Default Customer User:"
echo "   Email: customer@farmmarketplace.com"
echo "   Password: password"

