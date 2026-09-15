#!/usr/bin/env bash
set -euo pipefail

# ============================================
# Seurl - Script de Deploy via Git
# Faz push para o GitHub e puxa na VPS
# ============================================

# Lê variáveis do .env se existir
ENV_FILE="$(dirname "$0")/.env"
if [ -f "$ENV_FILE" ]; then
    set -a
    # shellcheck disable=SC1090
    source "$ENV_FILE"
    set +a
fi

VPS_HOST="${VPS_HOST:-191.252.38.111}"
VPS_USER="${VPS_USER:-root}"
VPS_DIR="${VPS_PROJECT_DIR:-/var/www/html/seurl}"
BRANCH="${1:-main}"

echo "=== Deploy Seurl (branch: $BRANCH) ==="

echo "[1/4] Push para origin/$BRANCH..."
git push origin "$BRANCH"

if [ -n "${VPS_PASSWORD:-}" ]; then
    echo "[2/4] Enviando .env para a VPS..."
    # Requer sshpass. Em Mac/Linux: brew install sshpass (Mac) ou apt install sshpass (Linux)
    if command -v sshpass >/dev/null 2>&1; then
        sshpass -p "$VPS_PASSWORD" scp -o StrictHostKeyChecking=no \
            "$ENV_FILE" "$VPS_USER@$VPS_HOST:$VPS_DIR/.env"
    else
        echo "AVISO: sshpass não instalado. Pulando envio do .env."
        echo "Envie manualmente: scp .env $VPS_USER@$VPS_HOST:$VPS_DIR/"
    fi
fi

echo "[3/4] Pull na VPS..."
if command -v sshpass >/dev/null 2>&1 && [ -n "${VPS_PASSWORD:-}" ]; then
    sshpass -p "$VPS_PASSWORD" ssh -o StrictHostKeyChecking=no "$VPS_USER@$VPS_HOST" \
        "cd $VPS_DIR && git pull origin $BRANCH"
else
    echo "AVISO: sshpass não instalado, use ssh manualmente."
fi

echo "[4/4] Deploy concluído!"