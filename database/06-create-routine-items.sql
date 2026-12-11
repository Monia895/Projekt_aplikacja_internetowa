CREATE TABLE IF NOT EXISTS routine_items (
    id BIGSERIAL PRIMARY KEY,
    user_id BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    product_id BIGINT NOT NULL REFERENCES products(id) ON DELETE CASCADE,
    time_of_day VARCHAR(20) NOT NULL CHECK (time_of_day IN ('morning', 'evening')),
    step_order SMALLINT NOT NULL DEFAULT 1 CHECK (step_order BETWEEN 1 AND 5),
    notes VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS routine_items_user_time_idx
    ON routine_items (user_id, time_of_day, step_order);