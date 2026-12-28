# Annapurna Agro

PHP and MySQL website for Annapurna Agro Industries.

## Setup

1. Create the `annapurna_agro` database and import `database/annapurna.sql`.
2. Generate a unique admin password hash with PHP:

   ```powershell
   php -r "echo password_hash('CHOOSE_A_UNIQUE_PASSWORD', PASSWORD_DEFAULT), PHP_EOL;"
   ```

3. Insert an administrator using the generated hash:

   ```sql
   INSERT INTO admins (username, password_hash, full_name)
   VALUES ('admin', 'PASTE_GENERATED_HASH_HERE', 'Administrator');
   ```

4. Configure the web server's environment variables:

   - Database: `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`
   - Email: `SMTP_HOST`, `SMTP_PORT`, `SMTP_USER`, `SMTP_PASS`,
     `SMTP_FROM`, `SMTP_FROM_NAME`, `ALERT_EMAIL_TO`

Do not commit real credentials or generated files from `admin/email-alerts/`.
