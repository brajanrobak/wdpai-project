CREATE TABLE IF NOT EXISTS users (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT users_role_check CHECK (role IN ('user', 'admin'))
);

CREATE UNIQUE INDEX IF NOT EXISTS users_email_unique
    ON users (LOWER(email));

INSERT INTO users (name, email, password_hash, role)
VALUES
    ('Demo User', 'user@foodsaver.local', '$2y$10$Xl8PflInyTDWbids0.5zwubMg1VwqfdRLU3JiXraKP..kYPWsuPCG', 'user'),
    ('Admin User', 'admin@foodsaver.local', '$2y$10$I2MVI9eAweE3Nbhh7Pk6aurx1RZCcW9lX2l.kwx.v5VRjyQE/yebS', 'admin')
ON CONFLICT DO NOTHING;
