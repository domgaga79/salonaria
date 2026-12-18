CREATE TABLE IF NOT EXISTS empresas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(160) NOT NULL,
    slug VARCHAR(120) NULL,
    documento VARCHAR(30) NULL,
    telefone VARCHAR(30) NULL,
    email VARCHAR(160) NULL,
    endereco VARCHAR(255) NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_empresas_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT NOT NULL,
    nome VARCHAR(160) NOT NULL,
    email VARCHAR(180) NOT NULL,
    senha_hash VARCHAR(255) NOT NULL,
    perfil ENUM('admin','recepcao','profissional','caixa','estoque') NOT NULL DEFAULT 'recepcao',
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    ultimo_login_em DATETIME NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_usuario_empresa_email (empresa_id, email),
    KEY idx_usuarios_empresa (empresa_id),
    CONSTRAINT fk_usuarios_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT NOT NULL,
    nome VARCHAR(180) NOT NULL,
    telefone VARCHAR(40) NULL,
    data_nascimento DATE NULL,
    observacoes TEXT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_clientes_empresa_nome (empresa_id, nome),
    CONSTRAINT fk_clientes_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS profissionais (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT NOT NULL,
    nome VARCHAR(180) NOT NULL,
    funcao VARCHAR(100) NULL,
    telefone VARCHAR(40) NULL,
    comissao_percentual DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    observacoes TEXT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_profissionais_empresa_nome (empresa_id, nome),
    CONSTRAINT fk_profissionais_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS servicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT NOT NULL,
    nome VARCHAR(180) NOT NULL,
    categoria VARCHAR(100) NULL,
    preco DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    duracao_minutos INT NOT NULL DEFAULT 30,
    comissao_percentual DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_servicos_empresa_nome (empresa_id, nome),
    CONSTRAINT fk_servicos_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT NOT NULL,
    nome VARCHAR(180) NOT NULL,
    categoria VARCHAR(100) NULL,
    preco_venda DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    preco_custo DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    estoque_atual INT NOT NULL DEFAULT 0,
    estoque_minimo INT NOT NULL DEFAULT 0,
    tipo_produto ENUM('venda','uso_interno') NOT NULL DEFAULT 'venda',
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_produtos_empresa_nome (empresa_id, nome),
    CONSTRAINT fk_produtos_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS estoque_movimentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT NOT NULL,
    produto_id INT NOT NULL,
    tipo ENUM('entrada','saida') NOT NULL,
    quantidade INT NOT NULL DEFAULT 0,
    observacao VARCHAR(255) NULL,
    usuario_id INT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_estoque_empresa_produto (empresa_id, produto_id),
    CONSTRAINT fk_estoque_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id),
    CONSTRAINT fk_estoque_produto FOREIGN KEY (produto_id) REFERENCES produtos(id),
    CONSTRAINT fk_estoque_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS agendamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT NOT NULL,
    cliente_id INT NOT NULL,
    profissional_id INT NOT NULL,
    servico_id INT NULL,
    data_agendamento DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fim TIME NULL,
    status ENUM('agendado','confirmado','em_atendimento','finalizado','cancelado','faltou') NOT NULL DEFAULT 'agendado',
    observacoes TEXT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_agenda_empresa_data (empresa_id, data_agendamento),
    KEY idx_agenda_profissional (profissional_id, data_agendamento),
    CONSTRAINT fk_agenda_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id),
    CONSTRAINT fk_agenda_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    CONSTRAINT fk_agenda_profissional FOREIGN KEY (profissional_id) REFERENCES profissionais(id),
    CONSTRAINT fk_agenda_servico FOREIGN KEY (servico_id) REFERENCES servicos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS atendimentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT NOT NULL,
    cliente_id INT NULL,
    profissional_id INT NULL,
    agendamento_id INT NULL,
    status ENUM('em_atendimento','finalizado','cancelado') NOT NULL DEFAULT 'em_atendimento',
    valor_total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    valor_pago DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    forma_pagamento ENUM('dinheiro','pix','debito','credito','misto') NULL,
    observacoes TEXT NULL,
    criado_por INT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    finalizado_em DATETIME NULL,
    atualizado_em DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_atendimentos_empresa_status (empresa_id, status),
    KEY idx_atendimentos_cliente (cliente_id),
    CONSTRAINT fk_atendimentos_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id),
    CONSTRAINT fk_atendimentos_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    CONSTRAINT fk_atendimentos_profissional FOREIGN KEY (profissional_id) REFERENCES profissionais(id),
    CONSTRAINT fk_atendimentos_agendamento FOREIGN KEY (agendamento_id) REFERENCES agendamentos(id),
    CONSTRAINT fk_atendimentos_usuario FOREIGN KEY (criado_por) REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS atendimento_itens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT NOT NULL,
    atendimento_id INT NOT NULL,
    tipo ENUM('servico','produto') NOT NULL,
    item_id INT NOT NULL,
    descricao VARCHAR(180) NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    preco_unit DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    profissional_id INT NULL,
    comissao_percentual DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_atendimento_itens_empresa (empresa_id, atendimento_id),
    CONSTRAINT fk_ai_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id),
    CONSTRAINT fk_ai_atendimento FOREIGN KEY (atendimento_id) REFERENCES atendimentos(id) ON DELETE CASCADE,
    CONSTRAINT fk_ai_profissional FOREIGN KEY (profissional_id) REFERENCES profissionais(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS caixas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT NOT NULL,
    aberto_por INT NOT NULL,
    fechado_por INT NULL,
    status ENUM('aberto','fechado') NOT NULL DEFAULT 'aberto',
    saldo_inicial DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    saldo_final_calculado DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    saldo_final_informado DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    diferenca DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    observacao_abertura TEXT NULL,
    observacao_fechamento TEXT NULL,
    aberto_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fechado_em DATETIME NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_caixas_empresa_status (empresa_id, status),
    CONSTRAINT fk_caixas_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id),
    CONSTRAINT fk_caixas_aberto_por FOREIGN KEY (aberto_por) REFERENCES usuarios(id),
    CONSTRAINT fk_caixas_fechado_por FOREIGN KEY (fechado_por) REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS caixa_movimentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT NOT NULL,
    caixa_id INT NOT NULL,
    tipo ENUM('entrada','saida','sangria','reforco') NOT NULL,
    origem ENUM('manual','venda','saldo_inicial') NOT NULL DEFAULT 'manual',
    atendimento_id INT NULL,
    forma_pagamento ENUM('dinheiro','pix','debito','credito','misto') NULL,
    valor DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    descricao VARCHAR(255) NULL,
    usuario_id INT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_cm_caixa (caixa_id),
    KEY idx_cm_empresa (empresa_id),
    CONSTRAINT fk_cm_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id),
    CONSTRAINT fk_cm_caixa FOREIGN KEY (caixa_id) REFERENCES caixas(id),
    CONSTRAINT fk_cm_atendimento FOREIGN KEY (atendimento_id) REFERENCES atendimentos(id),
    CONSTRAINT fk_cm_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pagamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT NOT NULL,
    atendimento_id INT NOT NULL,
    caixa_id INT NOT NULL,
    forma_pagamento ENUM('dinheiro','pix','debito','credito','misto') NOT NULL,
    valor DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    observacao TEXT NULL,
    usuario_id INT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_pagamentos_empresa_data (empresa_id, criado_em),
    KEY idx_pagamentos_caixa (caixa_id),
    CONSTRAINT fk_pag_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id),
    CONSTRAINT fk_pag_atendimento FOREIGN KEY (atendimento_id) REFERENCES atendimentos(id),
    CONSTRAINT fk_pag_caixa FOREIGN KEY (caixa_id) REFERENCES caixas(id),
    CONSTRAINT fk_pag_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS comissoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT NOT NULL,
    atendimento_id INT NOT NULL,
    atendimento_item_id INT NOT NULL,
    profissional_id INT NOT NULL,
    valor_base DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    percentual DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    valor_comissao DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status ENUM('pendente','paga','cancelada') NOT NULL DEFAULT 'pendente',
    pago_em DATETIME NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_comissoes_empresa_status (empresa_id, status),
    CONSTRAINT fk_com_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id),
    CONSTRAINT fk_com_atendimento FOREIGN KEY (atendimento_id) REFERENCES atendimentos(id),
    CONSTRAINT fk_com_item FOREIGN KEY (atendimento_item_id) REFERENCES atendimento_itens(id),
    CONSTRAINT fk_com_profissional FOREIGN KEY (profissional_id) REFERENCES profissionais(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS logs (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT NOT NULL,
    usuario_id INT NULL,
    acao VARCHAR(100) NOT NULL,
    alvo VARCHAR(100) NULL,
    alvo_id INT NULL,
    descricao TEXT NULL,
    ip VARCHAR(80) NULL,
    user_agent VARCHAR(255) NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_logs_empresa_data (empresa_id, criado_em),
    CONSTRAINT fk_logs_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id),
    CONSTRAINT fk_logs_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

