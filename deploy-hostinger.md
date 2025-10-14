# Arquivos para DEPLOY na HOSTINGER
# Execute estes comandos antes de fazer upload

# 1. Instalar dependências de produção (sem dev)
composer install --optimize-autoloader --no-dev

# 2. Gerar chave da aplicação
php artisan key:generate --force

# 3. Limpar cache
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# 4. Otimizar para produção
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 5. Criar link simbólico do storage
php artisan storage:link

# 6. Executar migrações (após configurar banco)
# php artisan migrate --force
