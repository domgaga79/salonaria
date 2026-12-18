# Salonaria Express

Sistema Bacuri Digital para controle de salão, barbearia, esmalteria, estética e serviços de beleza.

## Stack

- PHP 8+
- MySQL/MariaDB
- HTML, CSS e JavaScript puro
- Layout mobile-first

## Instalação rápida

1. Crie o banco de dados, por exemplo:

```sql
CREATE DATABASE bacuridi_salonaria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Importe o arquivo:

```text
sql/salonaria_schema.sql
```

3. Edite o arquivo:

```text
app/config.php
```

Altere os dados de conexão:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'bacuridi_salonaria');
define('DB_USER', 'seu_usuario');
define('DB_PASS', 'sua_senha');
```

4. Acesse:

```text
/public/login.php
```

Usuário inicial:

```text
E-mail: admin@bacuridigital.com
Senha: 123456
```

Troque a senha após o primeiro acesso.

## Módulos incluídos nesta versão

- Login e permissões
- Dashboard
- Clientes
- Profissionais
- Serviços
- Produtos e estoque básico
- Agenda
- Atendimentos/comanda do cliente
- Pagamento de atendimento
- Abertura de caixa
- Movimentações de caixa
- Fechamento de caixa
- Impressão de fechamento em largura de bobina
- Comissões
- Relatórios básicos
- Logs de ações críticas

## Observação

Esta é uma base funcional inicial para evoluir como produto Bacuri. Ela já está organizada para receber recursos como WhatsApp, planos SaaS, assinatura, agenda pública, lembretes e painel do cliente.
