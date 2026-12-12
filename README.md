# Alugueres Construção Civil Lda.

Plataforma Web em Laravel  para aluguer de equipamento e veículos de construção (Programação Web 2026/27, Universidade dos Açores — Grupo 3).

## Funcionalidades

- **Catálogo público:** pesquisa por palavra-chave, filtros por categoria, armazém e período de disponibilidade, ordenação, detalhe técnico e períodos indisponíveis.
- **Fluxo completo de aluguer (cliente):** carrinho por PIN, gestão de obras próprias, checkout com cálculo automático de descontos (10% ≥ 7 dias; 25% ≥ 28 dias) e transporte (Haversine), pagamento simulado pré-preenchido com validação, cancelamento, prolongamento, pedidos de assistência técnica (atribuição automática de técnicos mais próximos, incluído no contrato) e devolução.
- **Painel de cliente & administração:** gráficos interativos em **Chart.js** (utilização mensal em dias-equipamento, despesa/receita mensal, top categorias), médias semanais/mensais/anuais, lista pesquisável de clientes, entrega/devolução/cancelamento, **alteração forçada** com motivo obrigatório e histórico de auditoria (`admin_action_history`).
- **Gestão de inventário & acessos:** CRUD completo de equipamentos, especificações, categorias, locais, técnicos, indisponibilidades e administradores com perfis `full`, `partial` e `read_only`.
- **API RESTful (`/api/v1`):** autenticação por tokens pessoais **Laravel Sanctum** com CRUD e ciclo de vida de alugueres 

## Requisitos e Instalação

- PHP 8.2+ (com `pdo_mysql` e `pdo_sqlite`), Composer 2, Node.js 20+, MySQL (XAMPP).

```bash
cd ProjectoProgramacaoWeb
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
```

Configure a base de dados MySQL em `.env` (`DB_DATABASE=aluguer_equipamentos`) e execute:

```bash
php artisan migrate:fresh --seed
```

Para iniciar localmente:

```bash
php artisan serve
```

Para ativar automaticamente reservas cuja data de início chegou (`rentals:activate-due`), execute também o agendador em desenvolvimento:

```bash
php artisan schedule:work
```

## Testes

```bash
cd ProjectoProgramacaoWeb
php artisan test
```

## Contas de Demonstração

Palavra-passe de todas as contas demo: **`password`**

| Conta | E-mail | Perfil |
|---|---|---|
| Cliente (com histórico) | `client@client.com` | Cliente |
| Administrador Total | `admin@admin.com` | Admin (`full`) |
| Gestor Operacional | `partial@partial.com` | Admin (`partial`) |
| Auditor Só Leitura | `readonly@readonly.com` | Admin (`read_only`) |


