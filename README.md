# Wallet

Aplicação Laravel para autenticação de usuários e operações de carteira digital com depósito, transferência entre usuários e estorno de transações.

## Tecnologias

- PHP 8.3+
- Laravel 13
- MySQL 8.4
- Nginx
- Docker Compose (plugin v2+)
- PHPUnit 12

## Dependências

Para executar o projeto com Docker, você precisa ter instalado no host:

- Docker Engine 24+ (ou compatível)
- Docker Compose v2+ (`docker compose`)
- Git

Opcional (para rodar comandos fora do container):

- PHP 8.3+ com extensões `pdo_mysql` e `pdo_sqlite`
- Composer 2+
- Node.js 20+ e npm

## Funcionalidades

- Cadastro e login de usuários
- Cadastro com validação de CPF (algoritmo interno) e data de nascimento
- Tradução de mensagens de validação para português
- Carteira por usuário com saldo em centavos
- Depósito em carteira
- Transferência entre usuários por e-mail
- Regra de saldo para transferência (bloqueia quando insuficiente)
- Depósito sobre saldo negativo (abate o negativo e/ou soma ao positivo)
- Estorno de depósito e transferência, com trilha de auditoria
- Extrato de movimentações da carteira

## Regras de negócio da carteira

- **Saldo em centavos (`balance_cents`)** para evitar erros de ponto flutuante.
- **Transferência só ocorre com saldo suficiente** no remetente.
- **Depósito sempre soma ao saldo atual**, inclusive quando ele está negativo.
- **Estorno de transferência é atômico** e cria lançamentos de reversão para os dois lados.
- **Estorno de transferência exige saldo no destinatário** para devolver o valor.
- **Transações e saldos são atualizados em transação de banco** com `lockForUpdate` para consistência em concorrência.

## Como subir o ambiente com Docker

1. Copie o ambiente:

```bash
cp .env.example .env
```

2. Suba os containers (`app`, `nginx`, `mysql`):

```bash
docker compose up -d --build
```

3. Rode as migrations dentro do container:

```bash
composer migrate:docker
```

4. (Opcional) limpe cache de configuração/rotas/views:

```bash
composer optimize:docker
```

5. Acesse a aplicação:

- App: `http://localhost` (ou porta definida em `APP_PORT`)
- Banco MySQL: porta `3306` (ou valor de `FORWARD_DB_PORT`)

## Scripts úteis (Composer)

- `composer test` - roda testes no host
- `composer test:feature` - apenas feature tests no host
- `composer test:docker` - testes dentro do container `app`
- `composer migrate:docker` - migrations no container
- `composer optimize:docker` - limpa caches Laravel no container

## Testes

O projeto possui testes de feature cobrindo:

- home, login, cadastro e dashboard
- regras de carteira (depósito, transferência, estorno, cenários de erro)

Para rodar no host:

```bash
composer test
```

Para rodar em Docker:

```bash
composer test:docker
```

## Documentação técnica

Veja `docs/ARQUITETURA.md` para detalhes de arquitetura, padrões utilizados e justificativas técnicas.
