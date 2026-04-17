-- Regras de banco para inputs de novo link
-- 1) Ajustes de tipo/tamanho de colunas
ALTER TABLE urls
    MODIFY COLUMN urldestino VARCHAR(2048) NOT NULL;

ALTER TABLE urls
    MODIFY COLUMN url VARCHAR(40) NOT NULL;

ALTER TABLE categorias
    MODIFY COLUMN nome VARCHAR(20) NOT NULL;

-- 2) Normaliza dados legados de tipo para os 3 valores oficiais
UPDATE urls
SET tipo = 'sem_acompanhamento'
WHERE tipo = 'simples';

UPDATE urls
SET tipo = 'com_acompanhamento'
WHERE tipo = 'rastreavel';

UPDATE urls
SET tipo = 'anonimo'
WHERE usuario_id IS NULL
  AND tipo NOT IN ('anonimo', 'sem_acompanhamento', 'com_acompanhamento');

UPDATE urls
SET tipo = 'com_acompanhamento'
WHERE usuario_id IS NOT NULL
  AND tracking_ativo = 1
  AND tipo NOT IN ('anonimo', 'sem_acompanhamento', 'com_acompanhamento');

UPDATE urls
SET tipo = 'sem_acompanhamento'
WHERE usuario_id IS NOT NULL
  AND tracking_ativo = 0
  AND tipo NOT IN ('anonimo', 'sem_acompanhamento', 'com_acompanhamento');

-- 3) Normaliza categorias legadas fora do padrao alfanumerico
UPDATE categorias
SET nome = 'Videos'
WHERE nome REGEXP '^[A-Za-z0-9]{4,20}$' = 0;

-- 4) Triggers de validacao (insert/update)
DROP TRIGGER IF EXISTS trg_urls_validate_insert;
DROP TRIGGER IF EXISTS trg_urls_validate_update;
DROP TRIGGER IF EXISTS trg_categorias_validate_insert;
DROP TRIGGER IF EXISTS trg_categorias_validate_update;

DELIMITER $$

CREATE TRIGGER trg_urls_validate_insert
BEFORE INSERT ON urls
FOR EACH ROW
BEGIN
    IF NEW.tipo NOT IN ('anonimo', 'sem_acompanhamento', 'com_acompanhamento') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'tipo invalido';
    END IF;

    IF NEW.urldestino IS NULL OR CHAR_LENGTH(NEW.urldestino) = 0 OR CHAR_LENGTH(NEW.urldestino) > 2048 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'urldestino invalido';
    END IF;

    IF NEW.url IS NULL OR NEW.url NOT REGEXP '^[A-Za-z0-9_-]{3,40}$' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'slug invalida';
    END IF;

    IF NEW.expira_em IS NOT NULL AND NEW.expira_em < (NOW() + INTERVAL 3 MINUTE) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'expiracao minima de 3 minutos';
    END IF;
END$$

CREATE TRIGGER trg_urls_validate_update
BEFORE UPDATE ON urls
FOR EACH ROW
BEGIN
    IF NEW.tipo NOT IN ('anonimo', 'sem_acompanhamento', 'com_acompanhamento') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'tipo invalido';
    END IF;

    IF NEW.urldestino IS NULL OR CHAR_LENGTH(NEW.urldestino) = 0 OR CHAR_LENGTH(NEW.urldestino) > 2048 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'urldestino invalido';
    END IF;

    IF NEW.url IS NULL OR NEW.url NOT REGEXP '^[A-Za-z0-9_-]{3,40}$' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'slug invalida';
    END IF;

    IF NEW.expira_em IS NOT NULL AND NEW.expira_em <> OLD.expira_em AND NEW.expira_em < (NOW() + INTERVAL 3 MINUTE) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'expiracao minima de 3 minutos';
    END IF;
END$$

CREATE TRIGGER trg_categorias_validate_insert
BEFORE INSERT ON categorias
FOR EACH ROW
BEGIN
    IF NEW.nome IS NULL OR NEW.nome NOT REGEXP '^[A-Za-z0-9]{4,20}$' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'categoria invalida';
    END IF;
END$$

CREATE TRIGGER trg_categorias_validate_update
BEFORE UPDATE ON categorias
FOR EACH ROW
BEGIN
    IF NEW.nome IS NULL OR NEW.nome NOT REGEXP '^[A-Za-z0-9]{4,20}$' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'categoria invalida';
    END IF;
END$$

DELIMITER ;
