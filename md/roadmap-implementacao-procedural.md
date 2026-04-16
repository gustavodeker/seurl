# Estado Atual

## Como esta agora
- Roadmap original foi parcialmente executado e precisa ser atualizado para o estado real
- O projeto ja concluiu o MVP sem pagamento

## O que ja foi feito
- Fases 1 a 4 do MVP sem pagamento foram implementadas
- Dashboard e admin foram entregues
- Resend no Laragon foi validado via `cURL`

## O que falta fazer
- Fase de pagamento
- Hardening tecnico
- Ajustes finos de UI e documentacao

# Roadmap Tecnico - Estado Atual

## Premissas vigentes
- Runtime dev validado: PHP `8.1.10` no Laragon
- Banco: MariaDB
- Web local: Apache Laragon
- Dependencias: sem Composer e sem libs externas
- Logs: banco de dados
- Cache: sem cache
- E-mail: Resend via `cURL`
- Auth: e-mail/senha
- Confirmacao de e-mail: obrigatoria
- Recuperacao de senha: token 30 min
- Free: 10 links com acompanhamento
- Timezone: `America/Sao_Paulo`
- Exportacao: CSV
- Arquitetura: `index.php?page=...`

## Fase 1 - Acesso
- Status: concluida
- Cadastro
- Confirmacao de e-mail
- Login
- Recuperacao de senha
- Sessao autenticada
- Sessao unica

## Fase 2 - Conta gratis + acompanhamento
- Status: concluida
- Limite free
- Tracking por usuario
- Dashboard basico
- CSV

## Fase 3 - Recursos free restantes
- Status: concluida
- Expiracao
- Senha por link
- QRCode

## Fase 4 - Premium manual
- Status: concluida
- URL personalizada
- Categorias
- Edicao de destino
- Metricas premium
- Admin para ativacao manual

## Proxima fase recomendada

### Fase 5 - Hardening
- Corrigir encoding de textos antigos
- Revisar UX das telas
- Teste manual completo
- Limpeza de documentacao e inconsistencias

### Fase 6 - Pagamento
- Checkout Mercado Pago
- Webhook
- Sincronizacao de plano com pagamento
- Historico de pagamentos

## Arquivos centrais hoje
- `config/auth.php`
- `index.php`
- `web/home/home.php`
- `web/home/redirect.php`
- `web/dashboard/dashboard.php`
- `web/admin/admin.php`
