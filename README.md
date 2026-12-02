# REST API — Posts, Comments, Likes & Companies

Uma API REST desenvolvida com Laravel para gerir utilizadores, publicações, comentários, gostos e empresas. Disponibiliza operações para consultar, criar, atualizar, eliminar e pesquisar recursos através de endpoints HTTP.

## 🚀 Funcionalidades

- **Autenticação:** registo e login de utilizadores.
- **Perfis:** consulta de perfis de utilizadores.
- **Publicações:** listar, consultar detalhes, criar, atualizar e eliminar publicações.
- **Comentários:** criar, atualizar e eliminar comentários.
- **Likes:** adicionar gostos às publicações.
- **Empresas:** listar, consultar, criar, atualizar e eliminar empresas.
- **Pesquisa global:** pesquisar utilizadores, publicações, gostos, comentários e empresas.

## 🛠️ Tecnologias

- PHP
- Laravel
- Laravel Sanctum
- MySQL
- REST API
- JSON
- HTTP

## 🔐 Autenticação e Segurança

A API utiliza **Laravel Sanctum** para proteger os endpoints que exigem autenticação.

As rotas de registo e login são públicas. As restantes rotas estão protegidas pelo middleware:

`auth:sanctum`

Nas requisições autenticadas, utiliza o token de acesso no cabeçalho:

```http
Authorization: Bearer YOUR_ACCESS_TOKEN
Accept: application/json
```

### Rate Limiting

A API utiliza o middleware `throttle:60,1` nas rotas protegidas.

- Limite: 60 requisições por minuto.
- As requisições que ultrapassarem o limite podem receber a resposta HTTP `429 — Too Many Requests`.

## 📡 API Endpoints

Base URL:

```text
http://127.0.0.1:8000/api
```

### Authentication

| Method | Endpoint | Description | Access |
|---|---|---|---|
| POST | `/register` | Registar utilizador | Public |
| POST | `/login` | Autenticar utilizador | Public |

### Users

| Method | Endpoint | Description | Access |
|---|---|---|---|
| GET | `/profile/{id}` | Consultar perfil de utilizador | Protected |

### Posts

| Method | Endpoint | Description | Access |
|---|---|---|---|
| GET | `/posts` | Listar publicações | Protected |
| GET | `/posts/{id}` | Consultar publicação | Protected |
| POST | `/posts` | Criar publicação | Protected |
| PUT | `/posts/{id}` | Atualizar publicação | Protected |
| DELETE | `/posts/{id}` | Eliminar publicação | Protected |

### Comments

| Method | Endpoint | Description | Access |
|---|---|---|---|
| POST | `/comments` | Criar comentário | Protected |
| PUT | `/comments/{id}` | Atualizar comentário | Protected |
| DELETE | `/comments/{id}` | Eliminar comentário | Protected |

### Likes

| Method | Endpoint | Description | Access |
|---|---|---|---|
| POST | `/likes` | Adicionar gosto | Protected |

### Companies

| Method | Endpoint | Description | Access |
|---|---|---|---|
| GET | `/companies` | Listar empresas | Protected |
| GET | `/companies/{id}` | Consultar empresa | Protected |
| POST | `/companies` | Criar empresa | Protected |
| PUT | `/companies/{id}` | Atualizar empresa | Protected |
| DELETE | `/companies/{id}` | Eliminar empresa | Protected |

### Global Search

| Method | Endpoint | Description | Access |
|---|---|---|---|
| GET | `/search?query=Laravel` | Pesquisar em vários recursos | Protected |

A pesquisa global permite encontrar resultados nas seguintes entidades:

- Users
- Posts
- Likes
- Comments
- Companies

## ⚙️ Installation

Clone o repositório:

```bash
git clone YOUR_REPOSITORY_URL
```

Entre na pasta do projeto:

```bash
cd YOUR_PROJECT
```

Instale as dependências:

```bash
composer install
```

Configure o ambiente:

```bash
cp .env.example .env
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

Configure as credenciais da base de dados no ficheiro `.env`.

Execute as migrations:

```bash
php artisan migrate
```

Inicie o servidor:

```bash
php artisan serve
```

A API estará disponível em:

```text
http://127.0.0.1:8000/api
```

## 🧪 API Testing

Os endpoints podem ser testados através de ferramentas como:

- Postman
- Insomnia
- Thunder Client

Utilize os métodos HTTP correspondentes e envie os dados no formato JSON quando necessário.

## 📚 API Documentation

A documentação da API também disponibiliza uma interface visual para consultar os endpoints, métodos HTTP, descrições e informações sobre autenticação e segurança.

## 👨‍💻 Developer

**Tomás Custódio**

PHP & Laravel Developer | Full-Stack Web Developer

Angola 🇦🇴

---

*Built with Laravel and PHP.*