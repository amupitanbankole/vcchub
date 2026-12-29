CREATE DATABASE IF NOT EXISTS vcchub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vcchub;

CREATE TABLE users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  public_id CHAR(26) NOT NULL UNIQUE,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(160) NULL,
  country_code CHAR(2) NULL,
  status ENUM('pending','active','suspended','closed') NOT NULL DEFAULT 'pending',
  email_verified_at DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE kyc_cases (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  provider VARCHAR(60) NOT NULL,
  provider_reference VARCHAR(190) NULL,
  status ENUM('not_started','pending','approved','rejected','expired') NOT NULL DEFAULT 'not_started',
  country_code CHAR(2) NULL,
  reviewed_at DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_kyc_user FOREIGN KEY (user_id) REFERENCES users(id),
  INDEX idx_kyc_status (status)
) ENGINE=InnoDB;

CREATE TABLE wallets (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  asset CHAR(5) NOT NULL DEFAULT 'USD',
  available_balance DECIMAL(20,8) NOT NULL DEFAULT 0,
  pending_balance DECIMAL(20,8) NOT NULL DEFAULT 0,
  status ENUM('active','frozen','closed') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_user_asset (user_id, asset),
  CONSTRAINT fk_wallet_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE ledger_transactions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reference VARCHAR(100) NOT NULL UNIQUE,
  transaction_type VARCHAR(40) NOT NULL,
  status ENUM('pending','posted','reversed','failed') NOT NULL DEFAULT 'pending',
  description VARCHAR(255) NULL,
  idempotency_key VARCHAR(150) NOT NULL UNIQUE,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  posted_at DATETIME NULL
) ENGINE=InnoDB;

CREATE TABLE ledger_entries (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ledger_transaction_id BIGINT UNSIGNED NOT NULL,
  wallet_id BIGINT UNSIGNED NOT NULL,
  entry_side ENUM('debit','credit') NOT NULL,
  amount DECIMAL(20,8) NOT NULL,
  asset CHAR(5) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_entry_tx FOREIGN KEY (ledger_transaction_id) REFERENCES ledger_transactions(id),
  CONSTRAINT fk_entry_wallet FOREIGN KEY (wallet_id) REFERENCES wallets(id),
  INDEX idx_entry_wallet (wallet_id, created_at)
) ENGINE=InnoDB;

CREATE TABLE deposits (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  provider VARCHAR(60) NOT NULL,
  provider_reference VARCHAR(190) NULL,
  network VARCHAR(30) NULL,
  asset VARCHAR(12) NOT NULL DEFAULT 'USDT',
  amount DECIMAL(20,8) NOT NULL,
  status ENUM('created','detected','confirming','settled','rejected','refunded') NOT NULL DEFAULT 'created',
  ledger_transaction_id BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  settled_at DATETIME NULL,
  CONSTRAINT fk_deposit_user FOREIGN KEY (user_id) REFERENCES users(id),
  CONSTRAINT fk_deposit_ledger FOREIGN KEY (ledger_transaction_id) REFERENCES ledger_transactions(id),
  UNIQUE KEY uq_deposit_provider_ref (provider, provider_reference)
) ENGINE=InnoDB;

CREATE TABLE cards (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  issuer VARCHAR(60) NOT NULL,
  provider_card_id VARCHAR(190) NOT NULL,
  provider_cardholder_id VARCHAR(190) NULL,
  card_type ENUM('virtual','physical') NOT NULL DEFAULT 'virtual',
  brand VARCHAR(30) NULL,
  last4 CHAR(4) NULL,
  currency CHAR(3) NOT NULL DEFAULT 'USD',
  status ENUM('requested','pending','active','frozen','terminated','declined') NOT NULL DEFAULT 'requested',
  spending_limit DECIMAL(20,2) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_card_user FOREIGN KEY (user_id) REFERENCES users(id),
  UNIQUE KEY uq_issuer_card (issuer, provider_card_id),
  INDEX idx_cards_user_status (user_id, status)
) ENGINE=InnoDB;

CREATE TABLE card_transactions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  card_id BIGINT UNSIGNED NOT NULL,
  provider_transaction_id VARCHAR(190) NOT NULL,
  amount DECIMAL(20,8) NOT NULL,
  currency CHAR(3) NOT NULL,
  merchant_name VARCHAR(190) NULL,
  status ENUM('authorised','cleared','reversed','declined') NOT NULL,
  occurred_at DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_card_tx_card FOREIGN KEY (card_id) REFERENCES cards(id),
  UNIQUE KEY uq_provider_card_tx (provider_transaction_id)
) ENGINE=InnoDB;

CREATE TABLE webhook_events (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  provider VARCHAR(60) NOT NULL,
  event_id VARCHAR(190) NOT NULL,
  event_type VARCHAR(100) NOT NULL,
  signature_verified TINYINT(1) NOT NULL DEFAULT 0,
  processing_status ENUM('received','processed','failed','ignored') NOT NULL DEFAULT 'received',
  received_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  processed_at DATETIME NULL,
  UNIQUE KEY uq_provider_event (provider, event_id)
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  actor_user_id BIGINT UNSIGNED NULL,
  action VARCHAR(100) NOT NULL,
  entity_type VARCHAR(60) NULL,
  entity_reference VARCHAR(190) NULL,
  ip_address VARCHAR(45) NULL,
  metadata JSON NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_audit_created (created_at),
  CONSTRAINT fk_audit_actor FOREIGN KEY (actor_user_id) REFERENCES users(id)
) ENGINE=InnoDB;
