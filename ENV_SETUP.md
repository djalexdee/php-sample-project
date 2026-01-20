# Configuração do Arquivo .env

Crie um arquivo `.env` na raiz do projeto com o seguinte conteúdo:

```env
APP_NAME=Laravel
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_TIMEZONE=UTC
APP_URL=http://localhost

APP_LOCALE=pt_BR
APP_FALLBACK_LOCALE=pt_BR
APP_FAKER_LOCALE=pt_BR

APP_MAINTENANCE_DRIVER=file
APP_MAINTENANCE_STORE=database

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=laravel
DB_USERNAME=postgres
DB_PASSWORD=postgres

# Opcional: Configurações para pgAdmin (se usar docker-compose)
PGADMIN_DEFAULT_EMAIL=admin@admin.com
PGADMIN_DEFAULT_PASSWORD=admin
PGADMIN_PORT=5050

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database

CACHE_STORE=database
CACHE_PREFIX=

MEMCACHED_HOST=127.0.0.1

REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=log
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

JWT_SECRET=
JWT_ALGO=HS256
JWT_TTL=60

SWAGGER_VERSION=3.0.0
L5_SWAGGER_GENERATE_ALWAYS=true
L5_SWAGGER_CONST_HOST=localhost:8000
```

Após criar o arquivo, execute:
```bash
php artisan key:generate
php artisan jwt:secret
```

## Usando Docker Compose

O projeto inclui um arquivo `docker-compose.yml` com PostgreSQL e pgAdmin configurados.

### Iniciar os serviços:
```bash
docker-compose up -d
```

### Parar os serviços:
```bash
docker-compose down
```

### Parar e remover volumes (limpar dados):
```bash
docker-compose down -v
```

### Ver logs:
```bash
docker-compose logs -f postgres
```

### Acessar pgAdmin:
Após iniciar os serviços, acesse:
- URL: http://localhost:5050
- Email: admin@admin.com
- Senha: admin

**Configurar conexão no pgAdmin:**
- Host: postgres (nome do serviço no docker-compose)
- Port: 5432
- Database: laravel
- Username: postgres
- Password: postgres
