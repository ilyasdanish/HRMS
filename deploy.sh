#!/bin/bash

# Ensure this script has execute permissions on itself
if [ ! -x "$0" ]; then
  chmod +x "$0"
fi

set -e  # Exit immediately on any error

echo "Starting deployment at $(date)"

# Step 1: Discard local changes and clean untracked files
echo "Resetting local changes..."
git fetch --all
git reset --hard origin/main
git clean -fd

# Step 2: Save commit hash before pull
BEFORE_COMMIT=$(git rev-parse HEAD)

# Step 3: Pull latest changes
echo "Running git pull..."
git pull origin main --rebase
AFTER_COMMIT=$(git rev-parse HEAD)

# Step 4: Check if anything changed
if [ "$BEFORE_COMMIT" = "$AFTER_COMMIT" ]; then
    echo "No changes detected. Skipping composer update, migrations, and seeding."
    echo "Deployment finished at $(date)"
    exit 0
fi

# Step 5: Check if composer.lock changed before update
LOCK_BEFORE=$(md5sum composer.lock | awk '{ print $1 }')

echo "Running composer install..."
composer install --no-interaction --no-progress --prefer-dist --optimize-autoloader

LOCK_AFTER=$(md5sum composer.lock | awk '{ print $1 }')
if [ "$LOCK_BEFORE" != "$LOCK_AFTER" ]; then
    echo "Composer dependencies updated."
else
    echo "No changes in composer dependencies."
fi

# Step 6: Run migrations
echo "Running artisan migrate..."
php artisan migrate --force

# Step 7: Run seeder
echo "Running PermissionTableSeeder..."
php artisan db:seed --class=PermissionTableSeeder --force

echo "Deployment completed successfully at $(date)."
