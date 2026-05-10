-- ============================================================
--  RESUME GENERATOR — DATABASE SCHEMA
--  Run this in phpMyAdmin or MySQL CLI:
--  mysql -u root -p < db.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS resume_generator
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE resume_generator;

-- ── RESUMES (master record) ──────────────────────────────────
CREATE TABLE IF NOT EXISTS resumes (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  title         VARCHAR(120)  NOT NULL DEFAULT 'My Resume',
  template      VARCHAR(40)   NOT NULL DEFAULT 'modern',
  -- Personal
  full_name     VARCHAR(120)  NOT NULL,
  job_title     VARCHAR(120)  DEFAULT '',
  email         VARCHAR(120)  DEFAULT '',
  phone         VARCHAR(40)   DEFAULT '',
  location      VARCHAR(120)  DEFAULT '',
  website       VARCHAR(200)  DEFAULT '',
  linkedin      VARCHAR(200)  DEFAULT '',
  github        VARCHAR(200)  DEFAULT '',
  dob           DATE          DEFAULT NULL,
  summary       TEXT,
  -- Meta
  created_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
  updated_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── EDUCATION ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS education (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  resume_id     INT NOT NULL,
  institution   VARCHAR(200) NOT NULL,
  degree        VARCHAR(200) DEFAULT '',
  field         VARCHAR(200) DEFAULT '',
  start_date    VARCHAR(30)  DEFAULT '',
  end_date      VARCHAR(30)  DEFAULT '',
  gpa           VARCHAR(20)  DEFAULT '',
  achievements  TEXT,
  sort_order    INT DEFAULT 0,
  FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── WORK EXPERIENCE ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS experience (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  resume_id     INT NOT NULL,
  job_title     VARCHAR(200) NOT NULL,
  company       VARCHAR(200) NOT NULL,
  location      VARCHAR(120) DEFAULT '',
  start_date    VARCHAR(30)  DEFAULT '',
  end_date      VARCHAR(30)  DEFAULT '',
  is_current    TINYINT(1)   DEFAULT 0,
  description   TEXT,
  sort_order    INT DEFAULT 0,
  FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── SKILLS ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS skills (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  resume_id     INT NOT NULL,
  category      VARCHAR(100) NOT NULL,
  skill_list    TEXT,
  sort_order    INT DEFAULT 0,
  FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── PROJECTS ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS projects (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  resume_id     INT NOT NULL,
  title         VARCHAR(200) NOT NULL,
  tech_stack    VARCHAR(300) DEFAULT '',
  url           VARCHAR(300) DEFAULT '',
  start_date    VARCHAR(30)  DEFAULT '',
  end_date      VARCHAR(30)  DEFAULT '',
  description   TEXT,
  sort_order    INT DEFAULT 0,
  FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── CERTIFICATIONS ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS certifications (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  resume_id     INT NOT NULL,
  cert_name     VARCHAR(200) NOT NULL,
  issuer        VARCHAR(200) DEFAULT '',
  issue_date    VARCHAR(30)  DEFAULT '',
  expiry_date   VARCHAR(30)  DEFAULT '',
  credential_id VARCHAR(200) DEFAULT '',
  sort_order    INT DEFAULT 0,
  FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── LANGUAGES ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS languages (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  resume_id     INT NOT NULL,
  language      VARCHAR(100) NOT NULL,
  proficiency   VARCHAR(50)  DEFAULT 'Intermediate',
  sort_order    INT DEFAULT 0,
  FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── PUBLICATIONS ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS publications (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  resume_id     INT NOT NULL,
  pub_title     VARCHAR(300) NOT NULL,
  authors       VARCHAR(300) DEFAULT '',
  pub_date      VARCHAR(30)  DEFAULT '',
  publisher     VARCHAR(200) DEFAULT '',
  url           VARCHAR(300) DEFAULT '',
  sort_order    INT DEFAULT 0,
  FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── AWARDS ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS awards (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  resume_id     INT NOT NULL,
  award_title   VARCHAR(200) NOT NULL,
  issuer        VARCHAR(200) DEFAULT '',
  award_date    VARCHAR(30)  DEFAULT '',
  description   TEXT,
  sort_order    INT DEFAULT 0,
  FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── VOLUNTEERING ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS volunteering (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  resume_id     INT NOT NULL,
  role          VARCHAR(200) NOT NULL,
  organisation  VARCHAR(200) DEFAULT '',
  location      VARCHAR(120) DEFAULT '',
  start_date    VARCHAR(30)  DEFAULT '',
  end_date      VARCHAR(30)  DEFAULT '',
  is_current    TINYINT(1)   DEFAULT 0,
  description   TEXT,
  sort_order    INT DEFAULT 0,
  FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
) ENGINE=InnoDB;
