git fetch
git clean -fd
git checkout demo
git reset --hard origin/demo
composer i -n --no-dev
php artisan migrate
php artisan config:cache
php artisan route:cache
