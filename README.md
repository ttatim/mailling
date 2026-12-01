# Mail360

Micro SaaS de e-mail marketing em PHP 8.3 puro, sem framework e sem Composer.

## Principais características

- Envio via **PHPMailer** usando o SMTP da plataforma (ou `mail()` como fallback).
- O usuário configura apenas o **e-mail remetente**, nome de exibição e limites — sem precisar informar host, porta, usuário ou senha SMTP.
- Limites configuráveis por hora e por minuto.
- Importação de listas via TXT, CSV, XLSX, DOCX, PDF etc. As listas ficam no banco e são **privadas por usuário**.
- Interface modernizada.
- Fila de envio com rate limiting, opt-out, billing e administração.

## Instalação

1. Copie `config.example.php` para `config.php` e preencha:
   - Credenciais do banco.
   - `platform_smtp` (host, porta, usuário e senha do SMTP da plataforma). Se deixar `host` vazio, usa `mail()`.
   - `encryption_key`.
2. Crie o banco MySQL 8 com charset `utf8mb4`.
3. Execute as migrations em ordem:
   ```bash
   mysql -u USUARIO -p BANCO < migrations/001_initial_schema.sql
   mysql -u USUARIO -p BANCO < migrations/002_admin_billing.sql
   # ... demais
   mysql -u USUARIO -p BANCO < migrations/006_remove_user_smtp.sql
   ```
4. Crie o super-admin: `ADMIN_PASSWORD='sua-senha' php scripts/create-super-admin.php`
5. Configure o cron: `* * * * * php /caminho/cron/worker.php`

## Estrutura

- `app/` — Controllers, Services, Models, Views
- `lib/PHPMailer/` — Biblioteca PHPMailer (incluída)
- `migrations/` — Schema
- `cron/worker.php` — Processador de filas

Os contatos são sempre filtrados por `user_id`. Outros usuários não têm acesso às listas importadas.
