# Estado Atual

## Como esta agora
- Banco dev ativo: `seurl_dev`
- Migracao sem destrucao aplicada com backup local
- Estrutura atual suporta auth, planos, tracking, admin e dashboard

## O que ja foi feito
- Criadas tabelas novas para auth e logs
- Expandida tabela `urls`
- Expandida tabela `clicks`
- Indices adicionados para consultas de dashboard
- Backfill idempotente executado

## O que falta fazer
- Revisar collation/charset se subir para producao
- Adicionar estrutura de pagamentos quando a fase mudar

# Banco de Dados - Estrutura Atual

## Banco
- Nome: `seurl_dev`
- Conexao: `config/auth.php`
- Charset de conexao: `utf8mb4`

## Tabelas principais

### `usuarios`
- `id`
- `nome`
- `email`
- `senha_hash`
- `email_confirmado_em`
- `nivel`
- `plano`
- `plano_status`
- `plano_origem`
- `plano_inicio`
- `plano_fim`
- `sessao_token`
- `ultimo_login_em`
- `created_at`
- `updated_at`

### `tokens_email`
- `id`
- `usuario_id`
- `tipo`
- `token`
- `expira_em`
- `usado_em`
- `created_at`

### `sessoes_ativas`
- `id`
- `usuario_id`
- `session_id`
- `sessao_token`
- `ip`
- `user_agent`
- `created_at`
- `ultimo_ping_em`
- `encerrada_em`

### `logs_sistema`
- `id`
- `usuario_id`
- `acao`
- `entidade`
- `entidade_id`
- `detalhes`
- `ip`
- `user_agent`
- `created_at`

### `categorias`
- `id`
- `usuario_id`
- `nome`
- `created_at`

### `urls`
- `url`
- `urldestino`
- `tipo`
- `usuario`
- `nome`
- `ip`
- `categoria`
- `pais`
- `estado`
- `cidade`
- `so`
- `dispositivo`
- `navegador`
- `created_at`
- `usuario_id`
- `tracking_ativo`
- `slug_customizada`
- `senha_hash`
- `expira_em`
- `categoria_id`
- `ativo`
- `qr_code_url`
- `updated_at`

### `clicks`
- `id`
- `url`
- `ip`
- `pais`
- `estado`
- `cidade`
- `so`
- `dispositivo`
- `navegador`
- `click_at`
- `referer`
- `user_agent`
- `utm_source`
- `origem_app`
- `categoria_id`
- `usuario_id`

## Tabelas legadas mantidas
- `ban_ip`
- `ban_urldestino`
- `urlanonima`

## Indices relevantes
- `usuarios(email)` unico
- `usuarios(plano, plano_status)`
- `tokens_email(token)` unico
- `categorias(usuario_id, nome)` unico
- `urls(usuario_id)`
- `urls(tracking_ativo)`
- `urls(categoria_id)`
- `urls(created_at)`
- `clicks(url)`
- `clicks(click_at)`
- `clicks(origem_app)`
- `clicks(categoria_id)`
- `clicks(usuario_id)`

## Backups locais gerados
- `backup/20260415-221831-sem-pagamento`
- `backup/20260415-222737-sem-pagamento`

## Script de migracao
- `scripts/migrate_sem_pagamento.py`
