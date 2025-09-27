git fetch &&
git clean -fd &&
git checkout staging &&
git reset --hard origin/staging &&
composer i -n --no-dev &&
php artisan migrate &&
php artisan config:cache &&
php artisan route:cache