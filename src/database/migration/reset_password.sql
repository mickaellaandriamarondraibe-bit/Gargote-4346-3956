CREATE TABLE IF NOT EXISTS "PasswordResetRequest" (
    id_demande INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT COLLATE NOCASE NOT NULL,
    demande_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_password_reset_request_email_date
    ON "PasswordResetRequest" (email, demande_le);