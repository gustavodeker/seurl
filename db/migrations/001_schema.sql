-- ============================================================
-- Seurl - Schema completo (MySQL 8 / MariaDB)
-- Substituto do antigo BANCO.txt (estava desatualizado e com
-- sintaxe inválida: "AUTOINCREMENT" em vez de "AUTO_INCREMENT").
--
-- Observacao: o schema real das tabelas evoluiu bastante desde o
-- BANCO.txt original. As definicoes abaixo refletem o schema
-- usado pelo codigo em config/auth.php e nas rotinas ensure_*.
-- ============================================================

SET NAMES utf8mb4;

-- ------------------------------------------------------------
-- Usuarios
-- id: UUID gerado em PHP (uuid_v4) - VARCHAR(36)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS usuarios (
    id VARCHAR(36) NOT NULL,
    nome VARCHAR(50) NOT NULL,
    email VARCHAR(190) NOT NULL,
    senha_hash VARCHAR(255) NOT NULL,
    email_confirmado_em DATETIME NULL,
    sessao_token VARCHAR(64) NULL,
    ultimo_login_em DATETIME NULL,
    nivel VARCHAR(20) NOT NULL DEFAULT 'cliente',
    plano VARCHAR(20) NOT NULL DEFAULT 'gratis',
    plano_status VARCHAR(20) NOT NULL DEFAULT 'ativo',
    plano_origem VARCHAR(30) NULL,
    plano_inicio DATETIME NULL,
    plano_fim DATETIME NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uk_usuarios_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- URLS encurtadas
-- url: slug gerado (6 chars) ou personalizado (3 a 40 chars)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS urls (
    url VARCHAR(40) NOT NULL,
    urldestino VARCHAR(2048) NOT NULL,
    tipo VARCHAR(50) NOT NULL,
    usuario INT NOT NULL DEFAULT 0,
    nome VARCHAR(50) NOT NULL,
    ip VARCHAR(50) NULL,
    categoria VARCHAR(50) NOT NULL DEFAULT 'Sem categoria',
    pais VARCHAR(50) NOT NULL DEFAULT 'Desconhecido',
    estado VARCHAR(50) NOT NULL DEFAULT 'Desconhecido',
    cidade VARCHAR(50) NOT NULL DEFAULT 'Desconhecido',
    so VARCHAR(50) NOT NULL DEFAULT 'Desconhecido',
    dispositivo VARCHAR(50) NOT NULL DEFAULT 'Desconhecido',
    navegador VARCHAR(50) NOT NULL DEFAULT 'Desconhecido',
    created_at DATETIME NOT NULL,
    usuario_id VARCHAR(36) NULL,
    tracking_ativo TINYINT(1) NOT NULL DEFAULT 0,
    slug_customizada TINYINT(1) NOT NULL DEFAULT 0,
    senha_hash VARCHAR(255) NULL,
    expira_em DATETIME NULL,
    categoria_id VARCHAR(36) NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    qr_code_url VARCHAR(255) NULL,
    updated_at DATETIME NULL,
    PRIMARY KEY (url),
    KEY idx_urls_usuario (usuario_id),
    KEY idx_urls_tracking (tracking_ativo, ativo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- Clicks / rastreamento
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS clicks (
    id INT(11) NOT NULL AUTO_INCREMENT,
    url VARCHAR(40) NOT NULL,
    ip VARCHAR(50) NULL,
    pais VARCHAR(50) NOT NULL DEFAULT 'Desconhecido',
    estado VARCHAR(50) NOT NULL DEFAULT 'Desconhecido',
    cidade VARCHAR(50) NOT NULL DEFAULT 'Desconhecido',
    so VARCHAR(50) NOT NULL DEFAULT 'Desconhecido',
    dispositivo VARCHAR(50) NOT NULL DEFAULT 'Desconhecido',
    navegador VARCHAR(50) NOT NULL DEFAULT 'Desconhecido',
    click_at DATETIME NOT NULL,
    referer VARCHAR(255) NULL,
    user_agent VARCHAR(255) NULL,
    utm_source VARCHAR(190) NULL,
    origem_app VARCHAR(50) NULL DEFAULT 'outros',
    categoria_id VARCHAR(36) NULL,
    usuario_id VARCHAR(36) NULL,
    PRIMARY KEY (id),
    KEY idx_clicks_url (url),
    KEY idx_clicks_usuario (usuario_id),
    KEY idx_clicks_click_at (click_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- Categorias (por usuario)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categorias (
    id VARCHAR(36) NOT NULL,
    usuario_id VARCHAR(36) NOT NULL,
    nome VARCHAR(20) NOT NULL,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_categorias_usuario (usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- Banimentos
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS ban_ip (
    id INT(11) NOT NULL AUTO_INCREMENT,
    ip VARCHAR(50) NULL,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS ban_urldestino (
    id INT(11) NOT NULL AUTO_INCREMENT,
    urldestino VARCHAR(2048) NULL,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- Logs de auditoria
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS logs_sistema (
    id INT(11) NOT NULL AUTO_INCREMENT,
    usuario_id VARCHAR(36) NULL,
    acao VARCHAR(60) NULL,
    entidade VARCHAR(60) NULL,
    entidade_id VARCHAR(60) NULL,
    detalhes TEXT NULL,
    ip VARCHAR(50) NULL,
    user_agent VARCHAR(255) NULL,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_logs_created (created_at),
    KEY idx_logs_usuario (usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- Tokens de e-mail (confirmacao / recuperacao)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS tokens_email (
    id INT(11) NOT NULL AUTO_INCREMENT,
    usuario_id VARCHAR(36) NOT NULL,
    tipo VARCHAR(30) NOT NULL,
    token VARCHAR(128) NOT NULL,
    expira_em DATETIME NOT NULL,
    created_at DATETIME NOT NULL,
    usado_em DATETIME NULL,
    PRIMARY KEY (id),
    KEY idx_tokens_usuario (usuario_id, tipo),
    KEY idx_tokens_token (token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- Sessoes ativas
-- session_id: session_id() do PHP (chave unica para ON DUPLICATE)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS sessoes_ativas (
    session_id VARCHAR(128) NOT NULL,
    usuario_id VARCHAR(36) NOT NULL,
    sessao_token VARCHAR(64) NOT NULL,
    ip VARCHAR(50) NULL,
    user_agent VARCHAR(255) NULL,
    created_at DATETIME NOT NULL,
    ultimo_ping_em DATETIME NULL,
    encerrada_em DATETIME NULL,
    PRIMARY KEY (session_id),
    KEY idx_sessoes_usuario (usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- Pagamentos (Mercado Pago)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS pagamentos (
    id INT NOT NULL AUTO_INCREMENT,
    usuario_id VARCHAR(36) NOT NULL,
    mp_payment_id BIGINT NULL,
    mp_subscription_id VARCHAR(100) NULL,
    valor_centavos INT NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'pending',
    meio_pagamento VARCHAR(30) NULL,
    criado_em DATETIME NOT NULL,
    atualizado_em DATETIME NULL,
    PRIMARY KEY (id),
    KEY idx_pagamentos_usuario (usuario_id),
    KEY idx_pagamentos_mp_payment (mp_payment_id),
    KEY idx_pagamentos_mp_subscription (mp_subscription_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- Assinaturas (Mercado Pago - preapproval)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS assinaturas (
    id INT NOT NULL AUTO_INCREMENT,
    usuario_id VARCHAR(36) NOT NULL,
    mp_preapproval_id VARCHAR(100) NOT NULL,
    payer_email VARCHAR(190) NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'pending',
    data_inicio DATE NULL,
    data_fim DATE NULL,
    criado_em DATETIME NOT NULL,
    atualizado_em DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uk_assinaturas_usuario (usuario_id),
    UNIQUE KEY uk_assinaturas_mp_preapproval (mp_preapproval_id),
    KEY idx_assinaturas_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- Planos: matriz de funcoes / limites / precos (configuraveis)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS plano_funcoes (
    plano VARCHAR(20) NOT NULL,
    funcao VARCHAR(60) NOT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    updated_at DATETIME NULL,
    PRIMARY KEY (plano, funcao)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS plano_limites (
    plano VARCHAR(20) NOT NULL,
    chave VARCHAR(60) NOT NULL,
    valor INT NOT NULL DEFAULT 0,
    updated_at DATETIME NULL,
    PRIMARY KEY (plano, chave)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS plano_precos (
    plano VARCHAR(20) NOT NULL,
    valor_centavos INT NOT NULL,
    updated_at DATETIME NULL,
    PRIMARY KEY (plano)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;