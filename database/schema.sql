-- LTJ Construction – database schema (MySQL / MariaDB)
-- Tables use the ltj_ prefix so they do not clash with older tables in the same database.
-- Applied automatically by backend/bootstrap.php; safe to run repeatedly.

CREATE TABLE IF NOT EXISTS ltj_enquiries (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(80)  NOT NULL,
  mobile      VARCHAR(16)  NOT NULL,
  email       VARCHAR(120) NULL,
  location    VARCHAR(120) NOT NULL,
  type        VARCHAR(30)  NOT NULL,
  area        VARCHAR(10)  NULL,
  budget      VARCHAR(10)  NULL,
  message     TEXT         NULL,
  lang        CHAR(2)      NOT NULL DEFAULT 'en',
  status      ENUM('new','contacted','closed') NOT NULL DEFAULT 'new',
  ip          VARCHAR(45)  NULL,
  created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_status (status),
  INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ltj_settings (
  skey    VARCHAR(40) PRIMARY KEY,
  svalue  JSON NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ltj_projects (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name_en      VARCHAR(150) NOT NULL,
  name_ta      VARCHAR(200) NULL,
  location_en  VARCHAR(120) NOT NULL,
  location_ta  VARCHAR(160) NULL,
  type_en      VARCHAR(80)  NOT NULL,
  type_ta      VARCHAR(120) NULL,
  category     ENUM('residential','commercial','villa','renovation') NOT NULL DEFAULT 'residential',
  status       ENUM('completed','ongoing') NOT NULL DEFAULT 'ongoing',
  area         VARCHAR(40)  NULL,
  floors       TINYINT UNSIGNED NOT NULL DEFAULT 1,
  desc_en      TEXT NULL,
  desc_ta      TEXT NULL,
  published    TINYINT(1) NOT NULL DEFAULT 1,
  sort_order   INT NOT NULL DEFAULT 0,
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ltj_project_images (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  project_id  INT UNSIGNED NOT NULL,
  path        VARCHAR(255) NOT NULL,
  sort_order  INT NOT NULL DEFAULT 0,
  FOREIGN KEY (project_id) REFERENCES ltj_projects(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ltj_login_attempts (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ip            VARCHAR(45) NOT NULL,
  attempted_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_ip_time (ip, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Editable website content (services, process, FAQs, testimonials)
CREATE TABLE IF NOT EXISTS ltj_content (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  collection  VARCHAR(30) NOT NULL,
  data        JSON NOT NULL,
  published   TINYINT(1) NOT NULL DEFAULT 1,
  sort_order  INT NOT NULL DEFAULT 0,
  updated_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_collection (collection, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- v2: enquiry pipeline stages + internal notes
ALTER TABLE ltj_enquiries MODIFY status VARCHAR(20) NOT NULL DEFAULT 'new';
ALTER TABLE ltj_enquiries ADD COLUMN IF NOT EXISTS notes TEXT NULL;
ALTER TABLE ltj_enquiries ADD COLUMN IF NOT EXISTS updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP;

-- v3: newsletter sign-ups (footer form)
CREATE TABLE IF NOT EXISTS ltj_subscribers (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email       VARCHAR(120) NOT NULL UNIQUE,
  lang        CHAR(2) NOT NULL DEFAULT 'en',
  ip          VARCHAR(45) NOT NULL,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- v4: project completion year
ALTER TABLE ltj_projects ADD COLUMN IF NOT EXISTS year SMALLINT UNSIGNED NULL;
