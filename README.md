# Salonaria Express

[![PHP 8.4 — sintaxe](https://github.com/domgaga79/salonaria/actions/workflows/php-lint.yml/badge.svg)](https://github.com/domgaga79/salonaria/actions/workflows/php-lint.yml)

**Site do projeto:** [salonaria.bacuridigital.com](https://salonaria.bacuridigital.com) · [Catálogo Bacuri Digital](https://github.com/domgaga79/bacuri-sistemas)

> **Escopo deste repositório:** importação inicial parcial do código-fonte. A estrutura SQL foi extraída sem dados de produção; credenciais, dados pessoais e dependências adicionais não acompanham a publicação. A instalação completa ainda precisa ser validada.

Sistema Bacuri Digital para controle de salão, barbearia, esmalteria, estética e serviços de beleza.

## Stack

- PHP 8+
- MySQL/MariaDB
- HTML, CSS e JavaScript puro
- Layout mobile-first

## Instalação no ambiente de teste

[Guia detalhado de instalação e homologação](docs/INSTALACAO.md) (banco vazio, configuração local, administrador fictício e checklist).

1. Prepare um ambiente PHP e MySQL/MariaDB compatível com os requisitos do projeto.
2. Crie um banco vazio exclusivamente para teste e revise [database/schema.sql](database/schema.sql) antes de importá-lo. O arquivo contém estrutura selecionada; ajustes e dados iniciais podem ser necessários.
3. Copie `app/config.example.php` para `app/config.php` e configure as credenciais localmente. Não comite o arquivo de configuração real.
4. Configure a raiz pública conforme a estrutura da aplicação e valide autenticação, permissões e os módulos antes de qualquer implantação.
5. Crie os usuários iniciais por um procedimento administrativo seguro; não reutilize credenciais de demonstração.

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

## Validação automatizada

O GitHub Actions verifica a sintaxe dos arquivos PHP versionados com PHP 8.4. Essa checagem não executa a aplicação, não acessa banco de dados e não realiza deploy. A instalação e os fluxos de negócio precisam de homologação separada.

O [workflow de schema MariaDB](https://github.com/domgaga79/salonaria/actions/workflows/schema-check.yml) verifica a importação das 15 tabelas em banco descartável, sem dados reais, além da ausência de contas iniciais. Consulte o status da execução antes de considerar a estrutura validada.

O [workflow de autenticação HTTP](https://github.com/domgaga79/salonaria/actions/workflows/auth-check.yml) verifica login, CSRF, usuário inativo, renovação de sessão, painel e logout em PHP e MariaDB descartáveis. Não realiza deploy nem substitui a homologação dos módulos.

## Acesso fácil à demonstração

No ambiente de teste isolado, defina a variável `BACURI_DEMO=1` para exibir e preencher automaticamente o acesso de exemplo. O usuário deve existir no banco de demonstração; essa opção não cria contas nem muda senhas. Os dados de exemplo não devem ser usados em produção. Sem a variável, os campos ficam vazios.

O workflow de autenticação permite gerar novas capturas pela opção **Run workflow**, usando um banco descartável e uma conta fictícia.

## Telas do sistema

Capturas reais geradas em homologação isolada, com registros inteiramente fictícios. O login de demonstração é preenchido automaticamente somente quando o modo de teste está habilitado.

### Painel principal

![Painel principal — salonaria](docs/screenshots/dashboard.jpg)

### Cadastro e gestão de clientes

![Cadastro e gestão de clientes — salonaria](docs/screenshots/clientes.jpg)

### Catálogo de serviços

![Catálogo de serviços — salonaria](docs/screenshots/servicos.jpg)

### Agenda de atendimentos

![Agenda de atendimentos — salonaria](docs/screenshots/agenda.jpg)

### Gestão de atendimentos

![Gestão de atendimentos — salonaria](docs/screenshots/atendimentos.jpg)

### Acesso de demonstração

![Acesso de demonstração — salonaria](docs/screenshots/login.jpg)

[Execução que gerou as capturas](https://github.com/domgaga79/salonaria/actions/runs/50483243431).

[Execução das telas operacionais](https://github.com/domgaga79/salonaria/actions/runs/50483927648).


<!-- BACURI-COPYRIGHT-BEGIN -->

## Direitos autorais e licenciamento

**Copyright (c) 2026 Bacuri Digital - Iuri Abreu Garcia.**

Todos os direitos reservados sobre o codigo
proprietario de titularidade de seus autores.

O uso comercial do codigo proprietario depende
de autorizacao expressa ou licenciamento.

Consulte [Direitos autorais](COPYRIGHT.md).

Licencas de terceiros e direitos anteriormente
concedidos permanecem respeitados.

**Contratacao e demonstracoes:**
https://bacuridigital.com

<!-- BACURI-COPYRIGHT-END -->
