# Mail360

Micro SaaS de e-mail marketing em PHP 8.3 puro, sem framework e sem Composer.

## Principais características

- Envio via **PHPMailer** usando o SMTP da plataforma (Gmail por padrão).
- O usuário configura apenas o **e-mail remetente**, nome de exibição e limites — sem precisar informar host, porta, usuário ou senha SMTP.
- Limites configuráveis por hora e por minuto.
- Importação de listas via TXT, CSV, XLSX, DOCX, PDF etc. As listas ficam no banco e são **privadas por usuário**.
- Interface modernizada.
- Fila de envio com rate limiting, opt-out, billing e administração.

## Instalação rápida

```bash
bash scripts/install.sh
```

O script:
- Verifica o PHP
- Baixa automaticamente o PHPMailer completo se necessário
- Cria o `config.php` a partir do example (já pré-configurado para Gmail)

Depois:

1. Edite `config.php`:
   - Credenciais do banco
   - `encryption_key` (gere com `openssl rand -base64 32`)
   - `platform_smtp.username` e `platform_smtp.password` com seu Gmail e **App Password**
     (https://myaccount.google.com/apppasswords)
2. Crie o banco e rode as migrations:
   ```bash
   mysql -u root -p -e "CREATE DATABASE mailling CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   for f in migrations/*.sql; do mysql -u root -p mailling < "$f"; done
   ```
3. Crie o super-admin:
   ```bash
   ADMIN_PASSWORD='sua-senha' php scripts/create-super-admin.php
   ```
4. Inicie:
   ```bash
   php -S localhost:8000
   ```
5. Cron do worker:
   ```bash
   * * * * * php /caminho/cron/worker.php
   ```

## Estrutura

- `app/` — Controllers, Services, Models, Views
- `lib/PHPMailer/` — Biblioteca PHPMailer (baixada pelo install.sh)
- `migrations/` — Schema
- `cron/worker.php` — Processador de filas
- `scripts/install.sh` — Instalação automatizada

Os contatos são sempre filtrados por `user_id`. Outros usuários não têm acesso às listas importadas.
