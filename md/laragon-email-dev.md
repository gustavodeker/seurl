# Estado Atual

## Como esta agora
- E-mail em desenvolvimento funcionando no Laragon
- Ambiente validado com `http://localhost`
- Resend operacional via `cURL`

## O que ja foi feito
- Identificado `php.exe` do Laragon
- Validado `curl` e `openssl`
- Validado envio real pelo PHP do Laragon
- Corrigido remetente para `@dataleave.com.br`
- Corrigida implementacao HTTP para usar `cURL`

## O que falta fazer
- Manter `APP_BASE_URL` coerente com o host local usado
- Revalidar se trocar PHP do Laragon
- Ajustar vhost apenas se sair de `localhost`

# Laragon - E-mail em Desenvolvimento

## Objetivo
- Fazer o envio de e-mail funcionar localmente com Resend no Windows usando Laragon.

## Requisitos
- Laragon instalado em `C:\laragon`
- PHP ativo no Laragon
- Extensao `curl` habilitada
- Chave valida do Resend
- Dominio do remetente validado no Resend

## PHP usado no ambiente testado
- `C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe`

## Extensoes e recursos necessarios
- `curl`
- `openssl`
- `mbstring`
- `pdo_mysql`

## Como validar no Laragon
- Menu `Laragon > PHP > Extensions`
- Confirmar que `curl` e `openssl` estao habilitadas
- Reiniciar o Apache/Nginx apos qualquer alteracao

## Configuracao do projeto
Arquivo: `config/auth.php`
- `APP_ENV = 'dev'`
- `APP_BASE_URL = 'http://localhost'`
- `RESEND_API_KEY = 'sua-chave'`
- `RESEND_FROM = 'Seurl <no-reply@dataleave.com.br>'`

## Implementacao usada no projeto
- O envio HTTP para o Resend usa `cURL`
- Nao usar `file_get_contents()` para a chamada da API neste ambiente

## Teste rapido por terminal
```powershell
& 'C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe' 'G:\My Drive\01 - Projetos\Andamento\seurl.com.br\web\scripts\test_resend_local.php'
```

## Resultado esperado
```text
bool(true)
```

## Fluxo de validacao
1. Criar novo cadastro
2. Verificar registro em `usuarios`
3. Verificar token em `tokens_email`
4. Confirmar recebimento do e-mail
5. Se falhar, verificar `logs_sistema` com `falha_envio_email`

## Problemas comuns
- `APP_BASE_URL` incorreto
- Dominio do remetente nao validado no Resend
- `curl` desabilitado no PHP do Laragon
- Servico do Laragon nao reiniciado
- E-mail caiu em spam
