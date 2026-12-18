# API de Vendas em Laravel

API REST simples para cadastro de vendas (nome do item e valor), com as operações de listar, consultar, criar, atualizar e remover.

![PHP](https://img.shields.io/badge/PHP-7.3%2B%20%7C%208.0-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-8-FF2D20?logo=laravel&logoColor=white)
![Licença](https://img.shields.io/badge/licen%C3%A7a-MIT-green)

> Contexto: projeto desenvolvido em 2021 no 3º semestre de Análise e Desenvolvimento de Sistemas (Unimar), como primeiro contato com APIs em Laravel. Projeto de estudo mantido como registro de aprendizado.

## Sobre

O objetivo da atividade era construir uma API que expusesse os quatro verbos HTTP básicos (GET, POST, PUT e DELETE) sobre um único recurso. O recurso escolhido foi `vendas`, com os campos `nome` e `valor`.

A listagem geral não devolve os registros completos: ela retorna apenas os nomes dos itens vendidos e o somatório dos valores (`total_value`), calculado direto no banco com `sum()`. A consulta por id, a criação e a atualização retornam o registro inteiro.

As rotas usam *route model binding* do Laravel, então um id inexistente devolve 404 automaticamente.

## Funcionalidades

- Listar os itens vendidos com o valor total das vendas
- Consultar uma venda pelo id
- Cadastrar uma venda
- Atualizar nome e/ou valor de uma venda
- Remover uma venda

## Endpoints

| Método | Rota | Descrição | Resposta |
|---|---|---|---|
| GET | `/api/vendas` | Nomes dos itens e valor total | `200` |
| GET | `/api/vendas/{id}` | Uma venda | `200` / `404` |
| POST | `/api/vendas` | Cria uma venda (`nome`, `valor`) | `201` |
| PUT | `/api/vendas/{id}` | Atualiza `nome` e/ou `valor` | `200` / `404` |
| DELETE | `/api/vendas/{id}` | Remove a venda | `204` / `404` |

Exemplo:

```bash
curl -X POST http://localhost:8000/api/vendas \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"nome": "Notebook", "valor": 3500.5}'

curl http://localhost:8000/api/vendas
# {"itens":["Notebook","Mouse"],"total_value":"3600.4"}
```

## Demonstração

Resposta de `GET /api/vendas` e `GET /api/vendas/1` com alguns registros cadastrados:

![GET /api/vendas](docs/screenshots/01-get-vendas.png)
![GET /api/vendas/1](docs/screenshots/02-get-venda-por-id.png)

## Tecnologias

| Camada | Tecnologia |
|---|---|
| Linguagem | PHP 7.3+ / 8.0 |
| Framework | Laravel 8 |
| ORM | Eloquent |
| Banco de dados | MySQL (padrão do `.env.example`) ou SQLite |
| Testes | PHPUnit 9 |

## Estrutura do projeto

```
app/
├── Http/Controllers/API/vendascontroller.php   # regras dos endpoints
└── Models/vendas.php                           # model Eloquent (nome, valor)
database/migrations/
└── 2021_09_30_225933_create_vendas_table.php   # tabela vendas
routes/api.php                                  # rotas /api/vendas
```

## Como executar

### Pré-requisitos

- PHP 7.3 a 8.0 com as extensões padrão do Laravel 8 (pdo_mysql ou pdo_sqlite)
- Composer 2
- MySQL 5.7+ (ou SQLite, para testar rápido)

### Instalação

```bash
composer install
cp .env.example .env
php artisan key:generate
```

### Variáveis de ambiente

As variáveis estão no [.env.example](.env.example). Com MySQL, crie o banco `vendas` e ajuste `DB_USERNAME`/`DB_PASSWORD`.

Para rodar sem MySQL, use SQLite:

```bash
touch database/database.sqlite
# no .env:
# DB_CONNECTION=sqlite
# DB_DATABASE=/caminho/absoluto/para/database/database.sqlite
```

### Rodando

```bash
php artisan migrate
php artisan serve
```

A API fica em `http://localhost:8000/api/vendas`.

Sem PHP instalado, dá para usar Docker (com o `.env` configurado para SQLite, já que a imagem `php:8.0-cli` não traz o driver `pdo_mysql`; use `/app/database/database.sqlite` como `DB_DATABASE`):

```bash
docker run --rm -v "$PWD":/app -w /app composer:2 composer install --ignore-platform-reqs
docker run --rm -it -p 8000:8000 -v "$PWD":/app -w /app php:8.0-cli \
  sh -c "php artisan migrate --force && php artisan serve --host=0.0.0.0"
```

### Testes

```bash
php artisan test
```

## Autor

**Eduardo Lázaro** — [GitHub](https://github.com/EduardoLazaroo) · [LinkedIn](https://www.linkedin.com/in/eduardo-lazaro666/)

## Licença

Distribuído sob a licença MIT. Veja [LICENSE](LICENSE).
