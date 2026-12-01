-- Remove SMTP credentials from user settings; platform handles transport.
-- User only provides from_email, display_name, reply_to and limits.

ALTER TABLE sender_settings
  DROP COLUMN smtp_host,
  DROP COLUMN smtp_port,
  DROP COLUMN smtp_username,
  DROP COLUMN smtp_password_ciphertext,
  DROP COLUMN smtp_security,
  ADD COLUMN minute_limit SMALLINT UNSIGNED NOT NULL DEFAULT 5 AFTER hourly_limit,
  ADD CONSTRAINT chk_sender_minute_limit CHECK (minute_limit BETWEEN 1 AND 30);

-- Note: existing data in dropped columns is discarded. Adjust if needed before applying.
