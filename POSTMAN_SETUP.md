# Configuração do Postman

Este guia explica como importar e usar as collections do Postman para testar a API.

## Arquivos Incluídos

1. **postman_collection.json** - Collection com todos os endpoints da API
2. **postman_environment.json** - Variáveis de ambiente para facilitar os testes

## Como Importar

### 1. Importar a Collection

1. Abra o Postman
2. Clique em **Import** (botão no canto superior esquerdo)
3. Arraste o arquivo `postman_collection.json` ou clique em **Upload Files** e selecione o arquivo
4. Clique em **Import**

### 2. Importar o Environment

1. No Postman, clique no ícone de engrenagem (⚙️) no canto superior direito
2. Clique em **Import**
3. Selecione o arquivo `postman_environment.json`
4. Clique em **Import**
5. Selecione o environment "Laravel API REST - Environment" no dropdown no canto superior direito

## Variáveis de Ambiente

O environment inclui as seguintes variáveis:

- **base_url**: URL base da API (padrão: `http://localhost:8000`)
- **access_token**: Token JWT gerado após o login (preenchido automaticamente)
- **user_id**: ID do usuário criado (preenchido automaticamente)
- **user_email**: Email do usuário criado (preenchido automaticamente)
- **employee_id**: ID do funcionário criado (preenchido automaticamente)

## Fluxo de Teste Recomendado

### 1. Registrar um Usuário

1. Vá para a pasta **Autenticação**
2. Execute a requisição **Registrar Usuário**
3. Verifique a resposta (status 201)
4. As variáveis `user_id` e `user_email` serão salvas automaticamente

### 2. Fazer Login

1. Execute a requisição **Login**
2. Verifique a resposta (status 200)
3. O token JWT será salvo automaticamente na variável `access_token`
4. Este token será usado automaticamente em todas as requisições que requerem autenticação

### 3. Gerenciar Funcionários

1. Vá para a pasta **Funcionários**
2. **Criar Funcionário**: Crie um novo funcionário
   - O ID do funcionário será salvo automaticamente
3. **Listar Funcionários**: Veja todos os funcionários cadastrados
4. **Buscar Funcionário por ID**: Busque um funcionário específico
5. **Atualizar Funcionário**: Atualize informações do funcionário
   - Todos os campos são opcionais na atualização
6. **Deletar Funcionário**: Remove o funcionário (soft delete)

## Modelos de Body

### Registrar Usuário
```json
{
    "name": "João Silva",
    "email": "joao@example.com",
    "password": "password123"
}
```

### Login
```json
{
    "email": "joao@example.com",
    "password": "password123"
}
```

### Criar Funcionário
```json
{
    "name": "Maria Santos",
    "age": 28,
    "role": "Desenvolvedora Frontend"
}
```

### Atualizar Funcionário (Completo)
```json
{
    "name": "Maria Santos Silva",
    "age": 29,
    "role": "Desenvolvedora Full Stack"
}
```

### Atualizar Funcionário (Parcial - Apenas Idade)
```json
{
    "age": 30
}
```

## Autenticação

Todas as requisições na pasta **Funcionários** requerem autenticação JWT. O token é automaticamente incluído no header `Authorization: Bearer <token>` através da configuração Bearer Token no Postman.

## Validações

### Registrar Usuário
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

## Códigos de Resposta

- **200**: Sucesso
- **201**: Criado com sucesso
- **401**: Não autorizado (token inválido ou ausente)
- **404**: Recurso não encontrado
- **422**: Erro de validação

## Observações

- O token JWT expira após o tempo definido em `JWT_TTL` (padrão: 60 minutos)
- Quando o token expirar, você precisará fazer login novamente
- O soft delete não remove o registro fisicamente do banco de dados
- Use o environment importado para facilitar os testes
