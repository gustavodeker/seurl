import json
from pathlib import Path
from datetime import datetime
import pymysql

DB = {
    'host': '191.252.38.111',
    'port': 3333,
    'user': 'externo',
    'password': 'Sistema@123',
    'database': 'seurl_dev',
    'charset': 'utf8mb4',
    'autocommit': False,
    'cursorclass': pymysql.cursors.DictCursor,
}

TABLES_TO_BACKUP = ['ban_ip', 'ban_urldestino', 'clicks', 'urlanonima', 'urls']

USERS_TABLE_SQL = """
CREATE TABLE IF NOT EXISTS usuarios (
    id CHAR(36) NOT NULL,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    senha_hash VARCHAR(255) NOT NULL,
    email_confirmado_em DATETIME NULL,
    nivel VARCHAR(20) NOT NULL DEFAULT 'cliente',
    plano VARCHAR(20) NOT NULL DEFAULT 'gratis',
    plano_status VARCHAR(20) NOT NULL DEFAULT 'ativo',
    plano_origem VARCHAR(20) NOT NULL DEFAULT 'manual',
    plano_inicio DATETIME NULL,
    plano_fim DATETIME NULL,
    sessao_token VARCHAR(64) NULL,
    ultimo_login_em DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_usuarios_email (email),
    KEY idx_usuarios_plano (plano, plano_status),
    KEY idx_usuarios_nivel (nivel)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
"""

TOKENS_TABLE_SQL = """
CREATE TABLE IF NOT EXISTS tokens_email (
    id BIGINT NOT NULL AUTO_INCREMENT,
    usuario_id CHAR(36) NOT NULL,
    tipo VARCHAR(20) NOT NULL,
    token VARCHAR(64) NOT NULL,
    expira_em DATETIME NOT NULL,
    usado_em DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_tokens_email_token (token),
    KEY idx_tokens_email_usuario (usuario_id, tipo, expira_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
"""

CATEGORIAS_TABLE_SQL = """
CREATE TABLE IF NOT EXISTS categorias (
    id CHAR(36) NOT NULL,
    usuario_id CHAR(36) NOT NULL,
    nome VARCHAR(120) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_categorias_usuario_nome (usuario_id, nome),
    KEY idx_categorias_usuario (usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
"""

LOGS_TABLE_SQL = """
CREATE TABLE IF NOT EXISTS logs_sistema (
    id BIGINT NOT NULL AUTO_INCREMENT,
    usuario_id CHAR(36) NULL,
    acao VARCHAR(80) NOT NULL,
    entidade VARCHAR(80) NOT NULL,
    entidade_id VARCHAR(120) NULL,
    detalhes TEXT NULL,
    ip VARCHAR(64) NULL,
    user_agent VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_logs_sistema_usuario (usuario_id, created_at),
    KEY idx_logs_sistema_entidade (entidade, entidade_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
"""

SESSIONS_TABLE_SQL = """
CREATE TABLE IF NOT EXISTS sessoes_ativas (
    id BIGINT NOT NULL AUTO_INCREMENT,
    usuario_id CHAR(36) NOT NULL,
    session_id VARCHAR(128) NOT NULL,
    sessao_token VARCHAR(64) NOT NULL,
    ip VARCHAR(64) NULL,
    user_agent VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ultimo_ping_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    encerrada_em DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_sessoes_ativas_session_id (session_id),
    KEY idx_sessoes_ativas_usuario (usuario_id, encerrada_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
"""

URLS_COLUMNS = [
    ("usuario_id", "ALTER TABLE urls ADD COLUMN usuario_id CHAR(36) NULL AFTER usuario"),
    ("tracking_ativo", "ALTER TABLE urls ADD COLUMN tracking_ativo TINYINT(1) NOT NULL DEFAULT 1 AFTER usuario_id"),
    ("slug_customizada", "ALTER TABLE urls ADD COLUMN slug_customizada TINYINT(1) NOT NULL DEFAULT 0 AFTER tracking_ativo"),
    ("senha_hash", "ALTER TABLE urls ADD COLUMN senha_hash VARCHAR(255) NULL AFTER slug_customizada"),
    ("expira_em", "ALTER TABLE urls ADD COLUMN expira_em DATETIME NULL AFTER senha_hash"),
    ("categoria_id", "ALTER TABLE urls ADD COLUMN categoria_id CHAR(36) NULL AFTER categoria"),
    ("ativo", "ALTER TABLE urls ADD COLUMN ativo TINYINT(1) NOT NULL DEFAULT 1 AFTER categoria_id"),
    ("qr_code_url", "ALTER TABLE urls ADD COLUMN qr_code_url VARCHAR(255) NULL AFTER ativo"),
    ("updated_at", "ALTER TABLE urls ADD COLUMN updated_at DATETIME NULL AFTER created_at"),
]

CLICKS_COLUMNS = [
    ("referer", "ALTER TABLE clicks ADD COLUMN referer VARCHAR(255) NULL AFTER navegador"),
    ("user_agent", "ALTER TABLE clicks ADD COLUMN user_agent VARCHAR(255) NULL AFTER referer"),
    ("utm_source", "ALTER TABLE clicks ADD COLUMN utm_source VARCHAR(120) NULL AFTER user_agent"),
    ("origem_app", "ALTER TABLE clicks ADD COLUMN origem_app VARCHAR(40) NOT NULL DEFAULT 'outros' AFTER utm_source"),
    ("categoria_id", "ALTER TABLE clicks ADD COLUMN categoria_id CHAR(36) NULL AFTER origem_app"),
    ("usuario_id", "ALTER TABLE clicks ADD COLUMN usuario_id CHAR(36) NULL AFTER categoria_id"),
]

INDEXES = {
    'urls': {
        'idx_urls_usuario_id': 'ALTER TABLE urls ADD INDEX idx_urls_usuario_id (usuario_id)',
        'idx_urls_tracking_ativo': 'ALTER TABLE urls ADD INDEX idx_urls_tracking_ativo (tracking_ativo)',
        'idx_urls_categoria_id': 'ALTER TABLE urls ADD INDEX idx_urls_categoria_id (categoria_id)',
        'idx_urls_created_at': 'ALTER TABLE urls ADD INDEX idx_urls_created_at (created_at)',
    },
    'clicks': {
        'idx_clicks_url': 'ALTER TABLE clicks ADD INDEX idx_clicks_url (url)',
        'idx_clicks_click_at': 'ALTER TABLE clicks ADD INDEX idx_clicks_click_at (click_at)',
        'idx_clicks_origem_app': 'ALTER TABLE clicks ADD INDEX idx_clicks_origem_app (origem_app)',
        'idx_clicks_categoria_id': 'ALTER TABLE clicks ADD INDEX idx_clicks_categoria_id (categoria_id)',
        'idx_clicks_usuario_id': 'ALTER TABLE clicks ADD INDEX idx_clicks_usuario_id (usuario_id)',
    }
}


def export_row_sql(table, row):
    columns = ', '.join(f"`{key}`" for key in row.keys())
    values = []
    for value in row.values():
        if value is None:
            values.append('NULL')
        elif isinstance(value, (int, float)):
            values.append(str(value))
        else:
            escaped = str(value).replace('\\', '\\\\').replace("'", "\\'")
            values.append(f"'{escaped}'")
    return f"INSERT INTO `{table}` ({columns}) VALUES ({', '.join(values)});"


def column_exists(cur, table, column):
    cur.execute(
        "SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = %s AND COLUMN_NAME = %s",
        (table, column),
    )
    return cur.fetchone() is not None


def index_exists(cur, table, index_name):
    cur.execute(
        "SELECT 1 FROM INFORMATION_SCHEMA.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = %s AND INDEX_NAME = %s",
        (table, index_name),
    )
    return cur.fetchone() is not None


def table_count(cur, table):
    cur.execute(f"SELECT COUNT(*) AS total FROM `{table}`")
    return cur.fetchone()['total']


def backup_database(cur, backup_dir):
    counts = {}
    for table in TABLES_TO_BACKUP:
        cur.execute(f"SHOW CREATE TABLE `{table}`")
        create_sql = cur.fetchone()['Create Table']
        counts[table] = table_count(cur, table)
        table_file = backup_dir / f"{table}.sql"
        with table_file.open('w', encoding='utf-8') as handle:
            handle.write(f"DROP TABLE IF EXISTS `{table}`;\n")
            handle.write(create_sql + ";\n")
            cur.execute(f"SELECT * FROM `{table}`")
            rows = cur.fetchall()
            for row in rows:
                handle.write(export_row_sql(table, row) + "\n")
    (backup_dir / 'counts-before.json').write_text(json.dumps(counts, indent=2, ensure_ascii=False), encoding='utf-8')
    return counts


def main():
    backup_root = Path('backup')
    backup_root.mkdir(exist_ok=True)
    stamp = datetime.now().strftime('%Y%m%d-%H%M%S')
    backup_dir = backup_root / f'{stamp}-sem-pagamento'
    backup_dir.mkdir(exist_ok=True)

    conn = pymysql.connect(**DB)
    try:
        with conn.cursor() as cur:
            before = backup_database(cur, backup_dir)

            for statement in [USERS_TABLE_SQL, TOKENS_TABLE_SQL, CATEGORIAS_TABLE_SQL, LOGS_TABLE_SQL, SESSIONS_TABLE_SQL]:
                cur.execute(statement)

            for column, statement in URLS_COLUMNS:
                if not column_exists(cur, 'urls', column):
                    cur.execute(statement)

            for column, statement in CLICKS_COLUMNS:
                if not column_exists(cur, 'clicks', column):
                    cur.execute(statement)

            for table, indexes in INDEXES.items():
                for name, statement in indexes.items():
                    if not index_exists(cur, table, name):
                        cur.execute(statement)

            cur.execute("UPDATE urls SET tracking_ativo = 1 WHERE tracking_ativo IS NULL")
            cur.execute("UPDATE urls SET slug_customizada = 0 WHERE slug_customizada IS NULL")
            cur.execute("UPDATE urls SET ativo = 1 WHERE ativo IS NULL")
            cur.execute("UPDATE urls SET updated_at = created_at WHERE updated_at IS NULL")
            cur.execute("UPDATE clicks SET origem_app = 'outros' WHERE origem_app IS NULL OR origem_app = ''")

        conn.commit()

        with conn.cursor() as cur:
            after = {table: table_count(cur, table) for table in TABLES_TO_BACKUP + ['usuarios', 'tokens_email', 'categorias', 'logs_sistema', 'sessoes_ativas']}
        (backup_dir / 'counts-after.json').write_text(json.dumps(after, indent=2, ensure_ascii=False), encoding='utf-8')
        print(json.dumps({'backup_dir': str(backup_dir), 'before': before, 'after': after}, ensure_ascii=False, indent=2))
    except Exception:
        conn.rollback()
        raise
    finally:
        conn.close()

if __name__ == '__main__':
    main()
