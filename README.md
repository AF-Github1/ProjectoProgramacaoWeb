# Alugueres Construção Civil Lda

Aplicação web em Laravel para aluguer de equipamento e veículos de construção (Programação Web 2026/27, Universidade dos Açores, Grupo 3)

## Requisitos

- PHP 8.2+ (extensões `pdo_mysql` e `pdo_sqlite`)
- Composer 2
- Node.js 20+ (npm)
- MySQL

## Instalação

1. Entrar na pasta do projeto Laravel e instalar dependências:

```bash
cd ProjectoProgramacaoWeb
composer install
npm install
npm run build
```

2. Criar o ficheiro de ambiente a partir do modelo:

```bash
cp .env.example .env
```

Em Windows:

```cmd
copy .env.example .env
```

3. Criar a base de dados `aluguer_equipamentos` no MySQL e confirmar as credenciais (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) em `.env`.

4. Gerar a chave da aplicação, correr as migrations e carregar os dados de demonstração:

```bash
php artisan key:generate
php artisan migrate:fresh --seed
```

## Execução

Iniciar o servidor local:

```bash
php artisan serve
```

A aplicação fica disponível em `http://127.0.0.1:8000`.

Opcionalmente, para correr em desenvolvimento as tarefas agendadas (`rentals:activate-due` e `tickets:release-expired`):

```bash
php artisan schedule:work
```

## Testes

```bash
cd ProjectoProgramacaoWeb
php artisan test
```

## Contas de teste

A palavra-passe de todas as contas de demonstração é `password`.

| Conta | E-mail | Perfil |
| --- | --- | --- |
| Cliente | client@client.com | Cliente |
| Administrador total | admin@admin.com | Admin (`full`) |
| Gestor operacional | partial@partial.com | Admin (`partial`) |
| Auditor só de leitura | readonly@readonly.com | Admin (`read_only`) |
