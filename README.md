# Laravel API REST - Gerenciamento de Funcionários

API REST desenvolvida com Laravel, incluindo autenticação JWT, soft delete, validação de dados, documentação Swagger e testes unitários.

## Tecnologias

- **Laravel 10**
- **PostgreSQL**
- **JWT Authentication** (tymon/jwt-auth)
- **Swagger/OpenAPI** (darkaonline/l5-swagger)
- **Eloquent ORM**
- **PHPUnit** (Testes unitários)

## Funcionalidades

- ✅ Autenticação JWT (registro e login)
- ✅ CRUD completo de funcionários
- ✅ Soft delete em funcionários
- ✅ Validação de dados em todas as requisições
- ✅ Documentação Swagger completa
- ✅ Testes unitários e de integração
- ✅ Arquitetura MVC

## Requisitos

- PHP >= 8.1
- Composer
- PostgreSQL
- Extensões PHP: pdo, pdo_pgsql, mbstring, openssl, tokenizer, xml, ctype, json

## Instalação

1. Clone o repositório:
```bash
git clone <repository-url>
cd php-sample-project
```

2. Instale as dependências:
```bash
composer install
```

3. Configure o arquivo `.env` (veja `ENV_SETUP.md` para detalhes):
```bash
cp .env.example .env
```

4. **Opção 1: Usar Docker Compose (Recomendado)**
   
   Inicie o PostgreSQL com Docker:
   ```bash
   docker-compose up -d
   ```
   
   Isso iniciará:
   - PostgreSQL na porta 5432
   - pgAdmin na porta 5050 (http://localhost:5050)

5. **Opção 2: PostgreSQL Local**
   
   Certifique-se de ter PostgreSQL instalado e configurado localmente.

6. Configure as variáveis de ambiente no `.env`:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=laravel
DB_USERNAME=postgres
DB_PASSWORD=postgres

JWT_SECRET=
```

7. Gere a chave da aplicação:
```bash
php artisan key:generate
```

8. Gere a chave JWT:
```bash
php artisan jwt:secret
```

9. Execute as migrations:
```bash
php artisan migrate
```

10. Gere a documentação Swagger:
```bash
php artisan l5-swagger:generate
```

## Como Rodar a Aplicação

### Iniciar o Servidor de Desenvolvimento

Após completar a instalação, inicie o servidor Laravel:

```bash
php artisan serve
```

Por padrão, o servidor será iniciado na porta **8000** e estará acessível em:
```
http://localhost:8000
```

### Especificar uma Porta Diferente

Se a porta 8000 estiver em uso, você pode especificar outra porta:

```bash
php artisan serve --port=8080
```

Ou especificar um host e porta:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

### Verificar se a Aplicação Está Rodando

Acesse no navegador:
- **API Base**: http://localhost:8000
- **Documentação Swagger**: http://localhost:8000/api/documentation
- **Status da API**: http://localhost:8000/api (verifica se está funcionando)

### Pré-requisitos Antes de Rodar

1. **PostgreSQL deve estar rodando**:
   ```bash
   # Se estiver usando Docker
   docker-compose up -d
   
   # Verificar se está rodando
   docker-compose ps
   ```

2. **Banco de dados configurado**:
   - Verifique se o arquivo `.env` está configurado corretamente
   - Certifique-se de que as migrations foram executadas: `php artisan migrate`

3. **Chaves geradas**:
   - `APP_KEY` deve estar no `.env` (gerado com `php artisan key:generate`)
   - `JWT_SECRET` deve estar no `.env` (gerado com `php artisan jwt:secret`)

### Parar o Servidor

Para parar o servidor, pressione `Ctrl + C` no terminal onde ele está rodando.

### Problema: "Too Many Attempts"

Se você receber o erro `Too Many Attempts`, significa que o rate limiting bloqueou muitas requisições. Soluções:

**Opção 1: Aguardar**
- Espere 1 minuto antes de fazer novas requisições (o limite é por minuto)

**Opção 2: Limpar Cache de Rate Limiting**
```bash
php artisan cache:clear
```

**Opção 3: Desabilitar Rate Limiting em Desenvolvimento (Temporário)**
Edite `app/Http/Kernel.php` e comente a linha do throttle:
```php
'api' => [
    // \Illuminate\Routing\Middleware\ThrottleRequests::class.':120,1',
    \Illuminate\Routing\Middleware\SubstituteBindings::class,
],
```

**Opção 4: Aumentar o Limite**
O limite atual é de 120 requisições por minuto. Para aumentar mais, ajuste em `app/Http/Kernel.php`:
```php
\Illuminate\Routing\Middleware\ThrottleRequests::class.':500,1', // 500 por minuto
```

## Endpoints da API

### Autenticação

#### POST /api/auth/register
Registra um novo usuário.

**Body:**
```json
{
  "email": "user@example.com",
  "password": "password123",
  "name": "Nome do Usuário"
}
```

#### POST /api/auth/login
Realiza login e retorna token JWT.

**Body:**
```json
{
  "email": "user@example.com",
  "password": "password123"
}
```

**Response:**
```json
{
  "access_token": "jwt-token",
  "token_type": "bearer",
  "expires_in": 3600
}
```

### Funcionários (requer autenticação)

Todos os endpoints de funcionários requerem o header:
```
Authorization: Bearer <token>
```

#### POST /api/employees
Cria um novo funcionário.

**Body:**
```json
{
  "name": "João Silva",
  "age": 30,
  "role": "Desenvolvedor"
}
```

#### GET /api/employees
Lista todos os funcionários.

#### GET /api/employees/:id
Busca um funcionário por ID.

#### PUT /api/employees/:id
Atualiza um funcionário.

**Body (todos os campos são opcionais):**
```json
{
  "name": "João Silva",
  "age": 31,
  "role": "Desenvolvedor Senior"
}
```

#### DELETE /api/employees/:id
Remove um funcionário (soft delete).

## Documentação Swagger

Após configurar o projeto, acesse:
```
http://localhost:8000/api/documentation
```

## Testes

Execute os testes unitários:
```bash
php artisan test
```

Ou use o PHPUnit diretamente:
```bash
vendor/bin/phpunit
```

## Docker Compose

O projeto inclui um `docker-compose.yml` com:
- **PostgreSQL 15**: Banco de dados principal
- **pgAdmin 4**: Interface web para gerenciamento do banco

### Comandos úteis:

```bash
# Iniciar serviços
docker-compose up -d

# Parar serviços
docker-compose down

# Parar e remover volumes (limpar dados)
docker-compose down -v

# Ver logs
docker-compose logs -f postgres

# Ver status dos containers
docker-compose ps
```

### Acessar pgAdmin:

1. Acesse http://localhost:5050
2. Faça login com:
   - Email: `admin@admin.com`
   - Senha: `admin`
3. Adicione um novo servidor:
   - Host: `postgres` (nome do serviço)
   - Port: `5432`
   - Database: `laravel`
   - Username: `postgres`
   - Password: `postgres`

## Validações

### Registro de Usuário
- `name`: obrigatório, string, máximo 255 caracteres
- `email`: obrigatório, email válido, único
- `password`: obrigatório, mínimo 8 caracteres

### Login
- `email`: obrigatório, email válido
- `password`: obrigatório

### Funcionário (Criação)
- `name`: obrigatório, string, máximo 255 caracteres
- `age`: obrigatório, inteiro, entre 18 e 100
- `role`: obrigatório, string, máximo 255 caracteres

### Funcionário (Atualização)
- Todos os campos são opcionais
- `name`: string, máximo 255 caracteres
- `age`: inteiro, entre 18 e 100
- `role`: string, máximo 255 caracteres

## Estrutura do Projeto

```
php-sample-project/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   └── EmployeeController.php
│   │   ├── Middleware/
│   │   └── Requests/
│   │       ├── LoginRequest.php
│   │       ├── RegisterRequest.php
│   │       ├── StoreEmployeeRequest.php
│   │       └── UpdateEmployeeRequest.php
│   └── Models/
│       ├── User.php
│       └── Employee.php
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── routes/
│   └── api.php
├── tests/
│   ├── Feature/
│   │   ├── AuthTest.php
│   │   └── EmployeeTest.php
│   └── Unit/
│       └── EmployeeTest.php
└── config/
    ├── auth.php
    ├── jwt.php
    └── l5-swagger.php
```

## Testes com Postman

O projeto inclui uma collection do Postman pronta para testar todos os endpoints da API.

### Arquivos Incluídos

- **postman_collection.json** - Collection com todos os endpoints
- **postman_environment.json** - Variáveis de ambiente
- **POSTMAN_SETUP.md** - Guia completo de configuração

### Como Usar

1. Importe a collection e o environment no Postman
2. Configure a variável `base_url` no environment (padrão: `http://localhost:8000`)
3. Execute primeiro **Registrar Usuário** ou **Login** para obter o token JWT
4. O token será automaticamente salvo e usado nas próximas requisições

Veja o arquivo `POSTMAN_SETUP.md` para instruções detalhadas.

## Licença

MIT
