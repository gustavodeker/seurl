# Estado Atual

## Como esta agora
- Funcionalidades principais do MVP sem pagamento estao implementadas
- Expansao imediata passa a ser pagamento, hardening e refinamento de UX

## O que ja foi feito
- Acesso completo
- Planos e limites
- Tracking e dashboard
- Admin minimo
- Reenvio de confirmacao
- E-mail local validado no Laragon

## O que falta fazer
- Pagamento
- Webhook
- Upgrade automatico de plano
- Revisao visual e encoding

# Plano de Expansao - Funcionalidades

## Modulos entregues

### 1) Acesso
- Cadastro com e-mail
- Login com e-mail
- Recuperacao de senha por e-mail
- Reenvio de confirmacao
- Controle de plano: anonimo, gratis, premium

### 2) Encurtamento
- URL simples
- URL com data de expiracao
- URL com senha de acesso
- URL com categoria no premium
- URL personalizada no premium

### 3) Acompanhamento
- Data de criacao
- Total de acessos
- Acessos por pais
- Acessos por aplicativo
- Acessos por periodo: dia, semana, mes

### 4) Graficos e metricas
- Graficos de numero de acessos
- Grafico de pico por horario
- Metricas por categoria
- Exportacao CSV

### 5) Manuseio
- Excluir URL
- Trocar categoria
- Editar URL de destino mantendo URL curta
- Gerar QRCode

## Regras por plano ativas

### Anonimo
- Encurtamento simples
- Links simples ilimitados
- Sem acompanhamento

### Conta gratis
- Links simples ilimitados
- Ate 10 links com acompanhamento
- Definir expiracao
- Definir senha de acesso
- Gerar QRCode

### Conta premium
- Links simples ilimitados
- Links com acompanhamento ilimitados
- Definir expiracao
- Definir senha de acesso
- Categorias
- URL personalizada
- Edicao de destino
- Metricas por categoria
- Pico por horario

## Backlog proximo

### Fase 1 - Hardening
- Revisar textos e encoding
- Validar fluxos no navegador
- Melhorar mensagens de erro

### Fase 2 - Pagamento
- Checkout Mercado Pago
- Webhook
- Ativacao automatica de premium

### Fase 3 - Operacao
- Logs administrativos mais ricos
- Auditoria de alteracao de plano
- Refino do painel admin
