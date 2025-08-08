#!/bin/bash

set -e  # Exit on any command failure

echo "Starting deployment at $(date)"

# Step 1: git pull
echo "Running git pull..."
if git pull origin main; then
    echo "Git pull successful."

    # Step 2: Check if composer.lock changed before and after composer update
    LOCK_BEFORE=$(md5sum composer.lock | awk '{ print $1 }')

    echo "Running composer update..."
    if composer update --no-interaction --no-progress --prefer-dist; then
        LOCK_AFTER=$(md5sum composer.lock | awk '{ print $1 }')

        if [ "$LOCK_BEFORE" != "$LOCK_AFTER" ]; then
            echo "Composer dependencies updated."
        else
            echo "No changes in composer dependencies."
        fi

        # Step 3: Run migrations
        echo "Running artisan migrate..."
        if php artisan migrate --force; then
            echo "Migration successful."

            # Step 4: Run seeder
            echo "Running PermissionTableSeeder..."
            if php artisan db:seed --class=PermissionTableSeeder --force; then
                echo "Seeder executed successfully."
                echo "Deployment completed successfully at $(date)."
                # You can add notification commands here for success
                exit 0
            else
                echo "Seeder failed!"
                # Add failure notification here
                exit 1
            fi
        else
            echo "Migration failed!"
            # Add failure notification here
            exit 1
        fi
    else
        echo "Composer update failed!"
        # Add failure notification here
        exit 1
    fi
else
    echo "Git pull failed!"
    # Add failure notification here
    exit 1
fi
