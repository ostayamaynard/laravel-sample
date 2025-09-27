git fetch
git clean -fd
git checkout production
git reset --hard origin/production
composer i -n --no-dev
php artisan migrate --force
php artisan config:cache
php artisan route:cache