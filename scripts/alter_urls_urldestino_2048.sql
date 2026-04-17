-- Ajusta tamanho máximo do destino dos links para 2048 caracteres
ALTER TABLE urls
    MODIFY COLUMN urldestino VARCHAR(2048) NOT NULL;
