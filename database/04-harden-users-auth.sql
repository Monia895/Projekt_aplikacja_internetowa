ALTER TABLE users
    RENAME COLUMN password TO password_hash;

CREATE UNIQUE INDEX IF NOT EXISTS users_email_unique
    ON users (LOWER(email));