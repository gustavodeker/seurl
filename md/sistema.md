# Estado Atual

## Como esta agora
- Sistema procedural com auth, links, tracking, dashboard e admin
- Roteamento via `index.php?page=...`
- Redirect amigavel via `.htaccess`
- E-mail operacional em dev com Laragon e Resend

## O que ja foi feito
- Entrada unica consolidada em `index.php`
- Header unico em `web/header.php`
- Rotas de acesso criadas
- Dashboard e exportacao CSV criados
- Admin minimo criado
- Redirect com senha e expiracao implementado

## O que falta fazer
- Revisao de texto e encoding em alguns arquivos antigos
- Possivel separacao futura de helpers por modulo
- Fase de pagamento

# Sistema - Funcionamento

## Stack e entrada
- Entrada unica: `index.php`
- Backend: PHP + PDO MySQL
- Frontend: HTML/CSS/JS + Chart.js
- E-mail: Resend via `cURL`
- Desenvolvimento: Laragon no Windows

## Rotas ativas
- `/?page=home` -> `web/home/home.php`
- `/?page=login` -> `web/acesso/login.php`
- `/?page=cadastro` -> `web/acesso/cadastro.php`
- `/?page=confirmar` -> `web/acesso/confirmar.php`
- `/?page=esqueci` -> `web/acesso/esqueci.php`
- `/?page=reenviar-confirmacao` -> `web/acesso/reenviar_confirmacao.php`
- `/?page=redefinir` -> `web/acesso/redefinir.php`
- `/?page=dashboard` -> `web/dashboard/dashboard.php`
- `/?page=export_csv` -> `web/dashboard/export_csv.php`
- `/?page=admin` -> `web/admin/admin.php`
- `/?page=redirect&c={codigo}` -> `web/home/redirect.php`
- `/?page=blog` -> `web/blog/index.php`
- `/?page=blogpost&post={slug}` -> `web/blog/post.php`

## Rewrite
- `/blog` e `/blog/{slug}` redirecionam para `index.php?page=...`
- `/{codigo}` redireciona para `index.php?page=redirect&c={codigo}`
- `.htaccess` deve ficar na raiz do projeto

## Fluxo de cadastro
1. Formulario recebe nome, e-mail e senha
2. Cria usuario em `usuarios`
3. Gera token em `tokens_email`
4. Envia e-mail de confirmacao via Resend
5. Usuario so autentica apos confirmar

## Fluxo de login
1. Valida e-mail e senha
2. Bloqueia usuario sem confirmacao
3. Gera `sessao_token`
4. Encerra sessao anterior do mesmo usuario
5. Registra sessao em `sessoes_ativas`

## Fluxo de reset
1. Usuario solicita reset por e-mail
2. Gera token de `recuperacao`
3. Envia e-mail
4. Nova senha invalida sessoes ativas anteriores

## Fluxo de encurtamento
1. Anonimo cria apenas link simples
2. Usuario autenticado escolhe simples ou rastreavel
3. Free respeita limite de 10 links rastreaveis
4. Premium acessa slug, categorias e edicao de destino
5. Registro inserido em `urls`

## Fluxo de redirect
1. Busca link ativo em `urls`
2. Valida expiracao
3. Valida senha se existir
4. Registra clique se `tracking_ativo = 1`
5. Redireciona para `urldestino`

## Dashboard
- Filtros por periodo, categoria, app e pais
- Totais de links e cliques
- Series por dia, semana e mes
- Apps monitorados: `whatsapp`, `youtube`, `facebook`, `instagram`, `outros`
- Pico por horario no premium
- Metricas por categoria no premium
- Exportacao CSV

## Admin
- Acesso apenas para `usuarios.nivel = admin`
- Altera plano manualmente
- Ativa/desativa plano
- Reenvia confirmacao de e-mail
- Consulta logs
