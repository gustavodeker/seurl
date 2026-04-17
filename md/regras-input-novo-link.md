# Regras de Input - Novo Link

Data de atualização: 2026-04-17

## Objetivo
Centralizar as validações de criação de link nas camadas de front-end, back-end e banco.

## Regras por campo

### `tipo_link`
- Valores permitidos:
  - `anonimo`
  - `sem_acompanhamento`
  - `com_acompanhamento`
- Front-end: `<select>` apenas com as 3 opções.
- Back-end: rejeita qualquer valor fora da lista.
- Banco: trigger `trg_urls_validate_insert/update` bloqueia `urls.tipo` fora da lista.

### `urldestino`
- Deve ser URL válida.
- Tamanho máximo: `2048` caracteres.
- Front-end: `maxlength="2048"` nos inputs de criação/edição.
- Back-end: valida URL + limite de tamanho.
- Banco:
  - `urls.urldestino` em `VARCHAR(2048)`.
  - trigger valida tamanho mínimo/máximo.

### `slug` (`urls.url`)
- Regra: apenas letras, números, traço (`-`) e underscore (`_`).
- Faixa: `3` a `40` caracteres.
- Front-end: `pattern="[A-Za-z0-9_-]{3,40}"`, `minlength="3"`, `maxlength="40"`.
- Back-end: `validate_slug()` com regex.
- Banco:
  - `urls.url` em `VARCHAR(40)`.
  - trigger valida regex.

### `senha_link`
- Opcional.
- Quando preenchida: somente alfanumérica, entre `4` e `20` caracteres.
- Front-end: `pattern="[A-Za-z0-9]{4,20}"`, `minlength="4"`, `maxlength="20"`.
- Back-end: validação alfanumérica e faixa de tamanho.
- Banco: não persiste a senha em texto puro (apenas `senha_hash`), validação aplicada no back-end.

### `expira_em`
- Opcional.
- Formato aceito: padrão do `datetime-local` (`YYYY-MM-DDTHH:MM`).
- Mínimo: `3` minutos a partir do momento atual.
- Front-end:
  - `type="datetime-local"`
  - `min` dinâmico com `agora + 3 min`
  - `step="60"`
- Back-end:
  - valida regex/formato
  - valida data parseável
  - valida mínimo de 3 minutos
- Banco: trigger bloqueia inserts/updates com valor abaixo do mínimo.

### `categoria`
- Aceita:
  - categoria existente (`categoria_id`)
  - nova categoria (`categoria_nova`)
- Para `categoria_nova`:
  - somente alfanumérica
  - entre `4` e `20` caracteres
- Front-end: `pattern="[A-Za-z0-9]{4,20}"`, `minlength="4"`, `maxlength="20"`.
- Back-end: valida faixa + regex antes de criar.
- Banco:
  - `categorias.nome` em `VARCHAR(20)`
  - triggers em `categorias` validam regex/tamanho.

### `gerar_qrcode`
- Valores aceitos: `0` (Não) e `1` (Sim).
- Front-end: `<select>` com somente as duas opções.
- Back-end: rejeita valores fora de `0|1`.
- Banco: não há coluna booleana específica; regra aplicada no back-end.

## Script SQL aplicado
- `scripts/regras_input_novo_link.sql`

Esse script:
- ajusta tipos/tamanhos de colunas
- normaliza valores legados
- cria triggers de validação para `urls` e `categorias`
