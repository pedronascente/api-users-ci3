# 🚀 CI3 API REST com JWT, Swagger e Docker

API REST construída com **CodeIgniter 3**, autenticação **JWT**, documentação **Swagger (OpenAPI 3.0)** e ambiente **Docker (Nginx + PHP 8 + MySQL)**.

Projeto pensado para **estudo, base corporativa e APIs em produção**, seguindo boas práticas de backend.

---

## 📌 Tecnologias Utilizadas

* PHP 8.x (FPM)
* CodeIgniter 3
* JWT (JSON Web Token)
* Swagger UI (OpenAPI 3.0)
* Docker & Docker Compose
* Nginx
* MySQL 8
* Postman (para testes)

---

## 📂 Estrutura do Projeto

```text
ci3-api/
├── scr/
│   └── application/
│   │   ├── config/
│   │   ├── controllers/
│   │   ├── hooks/
│   │   ├── libraries/
│   │   ├── models/
│   │   └── swagger/
│   │       └── openapi.json
│   └── public/
│        └── swagger/
│           └── index.html
├── docker/
│   ├── nginx/
│   │   └── default.conf
│   │── php/
│   │    └── Dockerfile
│   └── mysql/
│        └── init.sql
├── docker-compose.yml
├── index.php
└── README.md

```


## ⚙️ Pré-requisitos

Antes de começar, você precisa ter instalado:

* Docker
* Docker Compose
* Git

---

## 🚀 Subindo o Projeto

Clone o repositório:

```bash
git clone https://github.com/seu-usuario/ci3-api.git
cd ci3-api
```

Suba os containers:

```bash
docker compose up -d --build
```

Aguarde alguns segundos até os serviços ficarem disponíveis.

---

## 🌐 URLs Importantes

| Serviço      | URL                                                                            |
| ------------ | ------------------------------------------------------------------------------ |
| API Base     | [http://localhost](http://localhost)                                           |
| Swagger UI   | [http://localhost/swagger](http://localhost/swagger)                           |
| OpenAPI JSON | [http://localhost/swagger/openapi.json](http://localhost/swagger/openapi.json) |
| MySQL        | localhost:3306                                                                 |

---

## 🔐 Autenticação JWT

A API utiliza autenticação via **Bearer Token (JWT)**.

### Login

```http
POST /auth/login
```

Body (JSON):

```json
{
  "email": "admin@email.com",
  "password": "123456"
}
```

Resposta:

```json
{
  "token": "eyJ0eXAiOiJKV1QiLCJhbGciOi..."
}
```

Use o token em todas as rotas protegidas:

```http
Authorization: Bearer SEU_TOKEN_AQUI
```

---

## 👤 Endpoints Principais

### Auth

* `POST /auth/login`

### Users (Protegido por JWT)

* `GET /users`
* `GET /users/{id}`
* `POST /users`
* `PUT /users/{id}`
* `DELETE /users/{id}`

Todos os endpoints estão documentados no Swagger.

---

## 📘 Documentação Swagger

A documentação interativa está disponível em:

```
http://localhost/swagger
```

Funcionalidades:

* Visualização de todos os endpoints
* Testes diretos pela interface
* Suporte a JWT via botão **Authorize**

---

## 🧪 Testes com Postman

O projeto acompanha uma **collection Postman** pronta para importação:

* Login automático
* Token salvo em variável
* CRUD completo de usuários

Basta importar o arquivo `.postman_collection.json` no Postman.

---

## 🛡️ Segurança Implementada

* Middleware JWT via Hooks do CI3
* Retorno padronizado em JSON (sem HTML)
* Rotas públicas e protegidas
* Nginx configurado sem exposição do `application/`

---

## 🧠 Boas Práticas Aplicadas

* API stateless
* Separação de responsabilidades
* Documentação desacoplada do código
* Docker para padronização de ambiente
* Headers HTTP corretos

---

## 🔧 Customizações Comuns

* Alterar chave JWT: `application/libraries/Jwt.php`
* Alterar banco: `application/config/database.php`
* Adicionar novas rotas: `application/swagger/openapi.json`
* Versionar API: `/v1`, `/v2`

---

## 📌 Próximos Passos (Evoluções)

* Refresh Token
* JWT com `firebase/php-jwt`
* Rate limit no Nginx
* HTTPS com Let's Encrypt
* CI/CD

---

## 📄 Licença

Este projeto é livre para uso educacional e profissional.

---

## 👨‍💻 Autor

Desenvolvido para fins de estudo e base profissional.

---

⭐ Se este projeto te ajudou, considere deixar uma estrela no repositório!
"# api-users-ci3" 
