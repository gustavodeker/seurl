# Estado Atual

## Como esta agora
- Projeto em PHP procedural com entrada unica em `index.php`
- Ambiente dev ativo em `http://localhost`
- Banco dev ativo: `seurl_dev`
- Envio de e-mail funcionando no Laragon via Resend com `cURL`
- Planos ativos sem pagamento: `anonimo`, `gratis`, `premium`

## O que ja foi feito
- Migracao idempotente aplicada no banco sem perda de dados
- Criadas tabelas: `usuarios`, `tokens_email`, `categorias`, `logs_sistema`, `sessoes_ativas`
- `urls` e `clicks` expandidas para planos, tracking e filtros
- Cadastro com confirmacao de e-mail
- Login por e-mail/senha
- Recuperacao de senha por token
- Sessao unica por usuario
- Links simples, com tracking, expiração e senha
- QR Code por URL remota
- Slug personalizada no premium
- Categorias no premium
- Dashboard com filtros e CSV
- Redirect com tracking por `utm_source`, `referer` e `user-agent`
- Admin para trocar plano e reenviar confirmacao
- Reenvio publico de confirmacao
- E-mail validado no Laragon com PHP `8.1.10` via `cURL`

## O que falta fazer
- Ajustar documentacao para refletir 100% do estado atual
- Revisar textos com caracteres quebrados em alguns arquivos PHP
- Validar fluxo completo no navegador apos cada ajuste visual
- Preparar fase com pagamento quando liberar

# Plano de Execucao - Sem Pagamento

## Parametros atuais
- `APP_ENV`: `dev`
- Base URL dev: `http://localhost`
- Runtime validado no dev: `PHP 8.1.10` Laragon
- Banco: `MariaDB`
- Web local: Apache via Laragon
- Timezone: `America/Sao_Paulo`
- Dependencias: sem Composer e sem libs externas
- Cache: sem cache

## E-mail atual
- Provider: Resend
- Remetente ativo: `Seurl <no-reply@dataleave.com.br>`
- Dominio do remetente: validado
- Confirmacao de cadastro: obrigatoria
- Implementacao HTTP: `cURL`

## Escopo entregue
- Cadastro com confirmacao de e-mail
- Login por e-mail/senha
- Recuperacao de senha
- Sessao unica
- Controle de plano e limite free
- Link simples e rastreavel
- Expiracao e senha por link
- Slug personalizada premium
- Categorias premium
- Redirect com tracking
- Dashboard com filtros e CSV
- Excluir link, trocar categoria e editar destino premium
- Admin minimo com alteracao manual de plano

## Regras de plano ativas
- Anonimo:
- links simples ilimitados
- sem acompanhamento
- Gratis:
- links simples ilimitados
- ate 10 links com acompanhamento
- expiracao
- senha no link
- qrcode
- Premium:
- links com acompanhamento ilimitados
- categorias
- url personalizada
- editar destino mantendo slug
- metricas por categoria
- grafico de picos por horario

## Etapas

### Etapa 1 - Base de acesso
- Status: concluida
- Cadastro com confirmacao
- Login
- Reset de senha
- Sessao unica
- Logs em banco

### Etapa 2 - Controle de plano e limites
- Status: concluida
- Campos de plano em `usuarios`
- Matriz de permissao por plano
- Limite free de 10 links rastreaveis

### Etapa 3 - Encurtamento completo
- Status: concluida
- Link simples
- Link com expiracao
- Link com senha
- Slug personalizada premium
- Categorias premium

### Etapa 4 - Redirect e tracking
- Status: concluida
- Validacao de expiracao
- Validacao de senha no redirect
- Registro de clique para links rastreaveis
- Classificacao de origem por `utm_source`, `referer` e `user-agent`

### Etapa 5 - Dashboard e metricas
- Status: concluida
- Total de acessos
- Acessos por pais
- Acessos por app
- Acessos por dia, semana e mes
- Grafico de pico por horario
- Metricas por categoria premium
- Exportacao CSV

### Etapa 6 - Manuseio de links
- Status: concluida
- Excluir
- Trocar categoria
- Editar destino mantendo slug no premium
- Gerar QR Code

### Etapa 7 - Admin minimo
- Status: concluida
- Rota: `index.php?page=admin`
- Arquivo: `web/admin/admin.php`
- Funcoes:
- listar usuarios
- alterar plano
- ativar/desativar plano
- reenviar confirmacao
- consultar logs

## Fora do escopo agora
- Mercado Pago
- Webhook de pagamento
- Renovacao automatica

## Proxima fase
- Integrar pagamento
- Ativar upgrade por webhook
- Revisar UX e textos
