#!/usr/bin/env bash
# scripts/install.sh — Instalação automatizada do Mail360
# Uso: bash scripts/install.sh

set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

echo "=== Mail360 — Instalação Automatizada ==="

# 1. Verificar PHP
if ! command -v php >/dev/null 2>&1; then
  echo "Erro: PHP não encontrado. Instale PHP 8.3+ com as extensões pdo_mysql, openssl, zip e curl."
  exit 1
fi
PHP_VER=$(php -r 'echo PHP_MAJOR_VERSION.".".PHP_MINOR_VERSION;')
echo "PHP $PHP_VER detectado."

# 2. Baixar PHPMailer completo se necessário
LIB_DIR="$ROOT/lib/PHPMailer"
if [[ ! -f "$LIB_DIR/PHPMailer.php" ]] || [[ $(stat -c%s "$LIB_DIR/PHPMailer.php" 2>/dev/null || echo 0) -lt 100000 ]]; then
  echo "Baixando PHPMailer v6.9.3..."
  TMP=$(mktemp -d)
  curl -fsSL -o "$TMP/phpmailer.zip" https://github.com/PHPMailer/PHPMailer/archive/refs/tags/v6.9.3.zip
  unzip -qo "$TMP/phpmailer.zip" -d "$TMP"
  mkdir -p "$LIB_DIR"
  cp "$TMP/PHPMailer-6.9.3/src/"*.php "$LIB_DIR/"
  rm -rf "$TMP"
  echo "PHPMailer instalado em lib/PHPMailer/"
else
  echo "PHPMailer já presente."
fi

# 3. Config
if [[ ! -f config.php ]]; then
  cp config.example.php config.php
  echo "config.php criado a partir do example."
  echo "IMPORTANTE: Edite config.php e preencha:"
  echo "  - database (host, database, username, password)"
  echo "  - encryption_key (gere com: openssl rand -base64 32)"
  echo "  - platform_smtp (já pré-configurado para Gmail)"
  echo "    Para Gmail use uma App Password: https://myaccount.google.com/apppasswords"
else
  echo "config.php já existe."
fi

# 4. Instruções de banco
echo ""
echo "=== Próximos passos manuais ==="
echo "1. Crie o banco:"
echo "   mysql -u root -p -e \"CREATE DATABASE mailling CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\""
echo ""
echo "2. Execute as migrations na ordem:"
echo "   for f in migrations/*.sql; do mysql -u root -p mailling < \"\$f\"; done"
echo ""
echo "3. Crie o super-admin:"
echo "   ADMIN_PASSWORD='sua-senha-forte' php scripts/create-super-admin.php"
echo ""
echo "4. Inicie o servidor de desenvolvimento:"
echo "   php -S localhost:8000"
echo ""
echo "5. Configure o cron do worker:"
echo "   * * * * * php $ROOT/cron/worker.php"
echo ""
echo "Instalação base concluída. Configure o config.php e o banco para começar a usar."
