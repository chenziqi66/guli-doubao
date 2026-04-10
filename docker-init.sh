#!/bin/bash

echo "Setting permissions..."
chown -R www-data:www-data /var/www/html/uploads
chmod -R 777 /var/www/html/uploads

echo "Waiting for MySQL to start..."
until php -r "new PDO('mysql:host=db;dbname=incentive_management', 'root', 'root');" 2>/dev/null; do
    echo "MySQL not ready yet, waiting..."
    sleep 3
done

echo "Initializing database..."
php /var/www/html/init-db.php

echo "Docker initialization complete!"
apache2-foreground
