# Arquitetura e Funcionalidades do Sistema

## Visão geral

O sistema é uma aplicação web em Laravel organizada por camadas (HTTP, domínio/aplicação e persistência), com foco em regras financeiras consistentes para operações de carteira.

## Funcionalidades implementadas

### 1) Identidade e acesso

- Cadastro de usuário com:
  - nome
  - e-mail único
  - CPF único com validação algorítmica interna
  - data de nascimento válida
  - senha com confirmação
- Login e logout
- Rotas protegidas por middleware `auth` e `guest`

### 2) Carteira digital

- Cada usuário possui uma carteira (`wallets`) com saldo (`balance_cents`)
- Operações:
  - depósito
  - transferência para outro usuário por e-mail
  - estorno de depósito
  - estorno de transferência
- Extrato recente em tela

### 3) Regras financeiras

- Saldo armazenado em inteiro (centavos) para evitar inconsistências com float
- Transferência valida saldo suficiente do remetente
- Depósito adiciona valor ao saldo atual mesmo se estiver negativo
- Estorno cria lançamentos contábeis de reversão (não apaga histórico)
- Estorno de transferência exige que o destinatário ainda tenha saldo para devolver o valor

## Arquitetura usada

## 1) Arquitetura em camadas

- **Camada HTTP**: Controllers + Form Requests (`app/Http/...`)
- **Camada de aplicação/domínio**: `WalletService` com as regras de negócio críticas
- **Camada de dados**: Eloquent Models + migrations

### Por que essa abordagem

- separa validação de entrada (Form Request) de regra de negócio (Service)
- reduz acoplamento do controller
- melhora legibilidade e testabilidade

## 2) Padrão de transação financeira (ledger simplificado)

Em vez de sobrescrever histórico, o sistema registra cada movimento em `wallet_transactions`.

Campos importantes:

- `direction`: crédito/débito
- `type`: depósito, envio, recebimento, estorno
- `amount_cents`
- `balance_after_cents`
- `batch_id`: liga os dois lados da mesma transferência
- `reversal_of_id`, `reversed_at`, `reversed_by_id`: rastreabilidade de estornos

### Por que essa abordagem

- auditabilidade
- rastreamento de causa e efeito
- facilidade para investigação de inconsistências
- evita perda de histórico

## 3) Consistência transacional e concorrência

As operações críticas usam:

- `DB::transaction(...)`
- `lockForUpdate()`

Nas transferências, os dois registros de carteira são travados em ordem determinística de ID para reduzir risco de deadlock.

### Por que essa abordagem

- garante atomicidade (ou tudo confirma, ou tudo desfaz)
- evita corrida de atualização de saldo
- essencial para integridade financeira

## 4) Modelagem de dinheiro

O sistema usa `balance_cents` e `amount_cents` (`int`) e helper de formatação/conversão (`App\Support\Money`).

### Por que essa abordagem

- evita erros de arredondamento de `float`
- padrão amplamente usado em sistemas financeiros

## Principais componentes

## Controllers

- `Guest\RegisterController`
- `Guest\LoginController`
- `App\DashboardController`
- `App\WalletController`

## Requests

- `Guest\StoreRegisterRequest`
- `Wallet\StoreDepositRequest`
- `Wallet\StoreTransferRequest`
- `Wallet\ReverseTransactionRequest`

## Services

- `WalletService`: coordena depósito, transferência e estorno

## Models

- `User`
- `Wallet`
- `WalletTransaction`

## Banco de dados

### Tabelas principais

- `users`
- `wallets`
- `wallet_transactions`

### Relações

- `users 1:1 wallets`
- `wallets 1:N wallet_transactions`

## Decisões técnicas e justificativas

- **Form Request para validação de entrada**: centraliza regras e mensagens.
- **Service para regra financeira**: evita duplicação e controla fluxo transacional.
- **Ledger de transações**: favorece auditoria e reversibilidade.
- **Estorno por lançamento inverso**: mantém histórico íntegro.
- **Testes de feature**: validam o comportamento de ponta a ponta (rotas + regras).
- **Docker Compose**: ambiente local consistente e reprodutível.

## Cobertura de testes atual

Os testes de feature cobrem:

- autenticação e fluxo de cadastro
- validações de CPF e cadastro
- carteira:
  - depósito
  - depósito sobre saldo negativo
  - transferência com e sem saldo
  - estorno permitido e negado
  - estorno de transferência com e sem saldo no destinatário

