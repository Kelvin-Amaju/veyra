-- database/001_initial_schema.sql
-- MySQL 8.0+ / InnoDB / utf8mb4

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE plans (
  id                  TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name                VARCHAR(40)  NOT NULL,
  slug                VARCHAR(40)  NOT NULL,
  price_kobo          INT UNSIGNED NOT NULL DEFAULT 0,
  daily_alert_limit   SMALLINT UNSIGNED NOT NULL DEFAULT 10,
  monthly_credits     INT UNSIGNED NOT NULL DEFAULT 20,
  features_json       JSON NULL,
  is_active           TINYINT(1) NOT NULL DEFAULT 1,
  created_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_plans_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE users (
  id                        BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  public_id                 CHAR(22) NOT NULL,
  name                      VARCHAR(120) NOT NULL,
  email                     VARCHAR(190) NOT NULL,
  phone                     VARCHAR(20) NULL,
  password_hash             VARCHAR(255) NOT NULL,
  plan_id                   TINYINT UNSIGNED NOT NULL DEFAULT 1,
  flash_credits             INT UNSIGNED NOT NULL DEFAULT 10,
  daily_alert_limit_override SMALLINT UNSIGNED NULL,
  avatar_path               VARCHAR(255) NULL,
  timezone                  VARCHAR(64) NOT NULL DEFAULT 'Africa/Lagos',
  status                    ENUM('active','suspended','deleted') NOT NULL DEFAULT 'active',
  email_verified_at         DATETIME NULL,
  last_login_at             DATETIME NULL,
  last_login_ip             VARBINARY(16) NULL,
  created_at                DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at                DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at                DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_public_id (public_id),
  UNIQUE KEY uq_users_email (email),
  KEY idx_users_plan (plan_id),
  KEY idx_users_status (status),
  CONSTRAINT fk_users_plan FOREIGN KEY (plan_id) REFERENCES plans (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE banks (
  id             SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name           VARCHAR(120) NOT NULL,
  slug           VARCHAR(120) NOT NULL,
  bank_code      VARCHAR(10) NOT NULL,          -- NIBSS/CBN code, e.g. 058
  short_name     VARCHAR(20) NULL,
  logo_path      VARCHAR(255) NULL,
  primary_color  CHAR(7) NOT NULL DEFAULT '#092d62',
  accent_color   CHAR(7) NOT NULL DEFAULT '#ffffff',
  brand_font     VARCHAR(60) NULL,
  is_active      TINYINT(1) NOT NULL DEFAULT 1,
  sort_order     SMALLINT NOT NULL DEFAULT 100,
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_banks_slug (slug),
  UNIQUE KEY uq_banks_code (bank_code),
  KEY idx_banks_active_sort (is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE receipt_templates (
  id                SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  bank_id           SMALLINT UNSIGNED NOT NULL,
  name              VARCHAR(80) NOT NULL,
  layout_file       VARCHAR(190) NOT NULL,      -- app/views/receipts/{file}.php
  version           SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  fields_schema_json JSON NULL,                 -- which fields this skin accepts
  is_active         TINYINT(1) NOT NULL DEFAULT 1,
  created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_tpl_bank_name (bank_id, name),
  CONSTRAINT fk_tpl_bank FOREIGN KEY (bank_id) REFERENCES banks (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE alerts (
  id                  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  public_token        CHAR(22) NOT NULL,
  user_id             BIGINT UNSIGNED NOT NULL,
  template_id         SMALLINT UNSIGNED NOT NULL,
  sender_bank_id      SMALLINT UNSIGNED NOT NULL,
  receiver_bank_id    SMALLINT UNSIGNED NOT NULL,
  sender_name         VARCHAR(120) NOT NULL,
  sender_account      VARCHAR(10) NULL,
  receiver_name       VARCHAR(120) NOT NULL,
  receiver_account    VARCHAR(10) NOT NULL,
  amount              DECIMAL(15,2) UNSIGNED NOT NULL,
  fee                 DECIMAL(15,2) UNSIGNED NOT NULL DEFAULT 0.00,
  balance_after       DECIMAL(15,2) UNSIGNED NULL,
  narration           VARCHAR(160) NULL,
  reference           VARCHAR(40) NOT NULL,
  session_id          VARCHAR(40) NULL,          -- fake "session ID" shown on receipt
  status              ENUM('draft','pending','success','failed','reversed') NOT NULL DEFAULT 'success',
  channel             ENUM('app','sms','ussd','pdf','push') NOT NULL DEFAULT 'app',
  currency            CHAR(3) NOT NULL DEFAULT 'NGN',
  occurred_at         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  meta                JSON NULL,                 -- terminal id, ussd code, qr payload
  rendered_image_path VARCHAR(255) NULL,
  credits_spent       SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  is_favorite         TINYINT(1) NOT NULL DEFAULT 0,
  is_archived         TINYINT(1) NOT NULL DEFAULT 0,
  created_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at          DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_alerts_token (public_token),
  UNIQUE KEY uq_alerts_ref (reference),
  KEY idx_alerts_user_time (user_id, created_at DESC),
  KEY idx_alerts_user_status (user_id, status),
  KEY idx_alerts_template (template_id),
  KEY idx_alerts_sender_bank (sender_bank_id),
  KEY idx_alerts_receiver_bank (receiver_bank_id),
  CONSTRAINT fk_alerts_user     FOREIGN KEY (user_id)          REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_alerts_template FOREIGN KEY (template_id)      REFERENCES receipt_templates (id) ON DELETE RESTRICT,
  CONSTRAINT fk_alerts_sbank    FOREIGN KEY (sender_bank_id)   REFERENCES banks (id) ON DELETE RESTRICT,
  CONSTRAINT fk_alerts_rbank    FOREIGN KEY (receiver_bank_id) REFERENCES banks (id) ON DELETE RESTRICT,
  CONSTRAINT chk_alerts_amount CHECK (amount > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE beneficiaries (
  id             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id        BIGINT UNSIGNED NOT NULL,
  bank_id        SMALLINT UNSIGNED NOT NULL,
  account_number VARCHAR(10) NOT NULL,
  account_name   VARCHAR(120) NOT NULL,
  nickname       VARCHAR(60) NULL,
  use_count      INT UNSIGNED NOT NULL DEFAULT 0,
  last_used_at   DATETIME NULL,
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_beneficiary (user_id, bank_id, account_number),
  KEY idx_beneficiaries_user (user_id, last_used_at DESC),
  CONSTRAINT fk_ben_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_ben_bank FOREIGN KEY (bank_id) REFERENCES banks (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE usage_daily (
  user_id          BIGINT UNSIGNED NOT NULL,
  usage_date       DATE NOT NULL,
  alerts_generated SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (user_id, usage_date),
  CONSTRAINT fk_usage_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE render_jobs (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  alert_id    BIGINT UNSIGNED NOT NULL,
  format      ENUM('png','jpg','pdf') NOT NULL DEFAULT 'png',
  status      ENUM('queued','processing','done','failed') NOT NULL DEFAULT 'queued',
  output_path VARCHAR(255) NULL,
  error       TEXT NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_render_status (status, created_at),
  CONSTRAINT fk_render_alert FOREIGN KEY (alert_id) REFERENCES alerts (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE api_keys (
  id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id      BIGINT UNSIGNED NOT NULL,
  name         VARCHAR(60) NOT NULL,
  key_prefix   CHAR(8) NOT NULL,
  key_hash     CHAR(64) NOT NULL,
  last_used_at DATETIME NULL,
  revoked_at   DATETIME NULL,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_api_hash (key_hash),
  KEY idx_api_prefix (key_prefix),
  CONSTRAINT fk_api_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE sessions (
  id         CHAR(64) NOT NULL,
  user_id    BIGINT UNSIGNED NOT NULL,
  ip_address VARBINARY(16) NULL,
  user_agent VARCHAR(255) NULL,
  expires_at DATETIME NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_sessions_user (user_id),
  KEY idx_sessions_expiry (expires_at),
  CONSTRAINT fk_sessions_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE otp_codes (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id     BIGINT UNSIGNED NOT NULL,
  purpose     ENUM('login','register','reset','pin') NOT NULL,
  code_hash   CHAR(64) NOT NULL,
  attempts    TINYINT UNSIGNED NOT NULL DEFAULT 0,
  expires_at  DATETIME NOT NULL,
  consumed_at DATETIME NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_otp_user_purpose (user_id, purpose, expires_at),
  CONSTRAINT fk_otp_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE notifications (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id    BIGINT UNSIGNED NOT NULL,
  type       VARCHAR(40) NOT NULL,
  title      VARCHAR(120) NOT NULL,
  body       VARCHAR(500) NULL,
  read_at    DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_notif_user (user_id, read_at, created_at DESC),
  CONSTRAINT fk_notif_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE audit_logs (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  actor_id    BIGINT UNSIGNED NULL,
  action      VARCHAR(60) NOT NULL,
  entity_type VARCHAR(40) NULL,
  entity_id   BIGINT UNSIGNED NULL,
  ip_address  VARBINARY(16) NULL,
  meta        JSON NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_audit_actor (actor_id, created_at DESC),
  KEY idx_audit_entity (entity_type, entity_id),
  CONSTRAINT fk_audit_actor FOREIGN KEY (actor_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

SET FOREIGN_KEY_CHECKS = 1;