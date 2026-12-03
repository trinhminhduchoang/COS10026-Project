CREATE DATABASE IF NOT EXISTS edutechies
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE edutechies;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(16) NOT NULL,
    email VARCHAR(254) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('applicant', 'manager') NOT NULL DEFAULT 'applicant',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS jobs (
    job_reference CHAR(5) NOT NULL,
    salary_min DECIMAL(10,2) NOT NULL,
    salary_max DECIMAL(10,2) NOT NULL,
    salary_currency CHAR(3) NOT NULL DEFAULT 'AUD',
    salary_period VARCHAR(20) NOT NULL DEFAULT 'year',
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    PRIMARY KEY (job_reference),
    CONSTRAINT chk_jobs_salary_range CHECK (salary_min <= salary_max)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS job_translations (
    job_reference CHAR(5) NOT NULL,
    locale CHAR(2) NOT NULL,
    title VARCHAR(150) NOT NULL,
    success_heading VARCHAR(150) NOT NULL,
    success_description TEXT NOT NULL,
    summary TEXT NOT NULL,
    reports_to VARCHAR(150) NOT NULL,
    location VARCHAR(200) NOT NULL,
    PRIMARY KEY (job_reference, locale),
    CONSTRAINT fk_job_translations_job
        FOREIGN KEY (job_reference) REFERENCES jobs (job_reference)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS job_responsibilities (
    job_reference CHAR(5) NOT NULL,
    locale CHAR(2) NOT NULL,
    position SMALLINT UNSIGNED NOT NULL,
    description TEXT NOT NULL,
    PRIMARY KEY (job_reference, locale, position),
    CONSTRAINT fk_job_responsibilities_translation
        FOREIGN KEY (job_reference, locale)
        REFERENCES job_translations (job_reference, locale)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS job_requirements (
    job_reference CHAR(5) NOT NULL,
    locale CHAR(2) NOT NULL,
    requirement_type ENUM('essential', 'preferable') NOT NULL,
    position SMALLINT UNSIGNED NOT NULL,
    description TEXT NOT NULL,
    PRIMARY KEY (job_reference, locale, requirement_type, position),
    CONSTRAINT fk_job_requirements_translation
        FOREIGN KEY (job_reference, locale)
        REFERENCES job_translations (job_reference, locale)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS eoi (
    EOInumber BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    job_reference CHAR(5) NOT NULL,
    first_name VARCHAR(20) NOT NULL,
    last_name VARCHAR(20) NOT NULL,
    dob DATE NOT NULL,
    gender ENUM('female', 'male', 'prefer-not-to-say') NOT NULL,
    street VARCHAR(40) NOT NULL,
    suburb VARCHAR(40) NOT NULL,
    state ENUM('VIC', 'NSW', 'QLD', 'NT', 'WA', 'SA', 'TAS', 'ACT') NOT NULL,
    postcode CHAR(4) NOT NULL,
    email VARCHAR(254) NOT NULL,
    phone VARCHAR(12) NOT NULL,
    other_skills TEXT NULL,
    cv_path VARCHAR(255) NULL,
    status ENUM('New', 'Current', 'Final') NOT NULL DEFAULT 'New',
    submitted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (EOInumber),
    KEY idx_eoi_job_reference (job_reference),
    KEY idx_eoi_applicant_name (first_name, last_name),
    KEY idx_eoi_status (status),
    CONSTRAINT fk_eoi_job
        FOREIGN KEY (job_reference) REFERENCES jobs (job_reference)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS skills (
    skill_id SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
    skill_code VARCHAR(40) NOT NULL,
    display_name VARCHAR(100) NOT NULL,
    PRIMARY KEY (skill_id),
    UNIQUE KEY uq_skills_code (skill_code)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS skill_translations (
    skill_id SMALLINT UNSIGNED NOT NULL,
    locale CHAR(2) NOT NULL,
    display_name VARCHAR(100) NOT NULL,
    PRIMARY KEY (skill_id, locale),
    CONSTRAINT fk_skill_translations_skill
        FOREIGN KEY (skill_id) REFERENCES skills (skill_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS eoi_skills (
    EOInumber BIGINT UNSIGNED NOT NULL,
    skill_id SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (EOInumber, skill_id),
    CONSTRAINT fk_eoi_skills_eoi
        FOREIGN KEY (EOInumber) REFERENCES eoi (EOInumber)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_eoi_skills_skill
        FOREIGN KEY (skill_id) REFERENCES skills (skill_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS team_members (
    member_id SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(120) NOT NULL,
    student_id VARCHAR(20) NOT NULL,
    team_role VARCHAR(100) NOT NULL,
    photo_path VARCHAR(255) NOT NULL,
    quote_text TEXT NOT NULL,
    quote_language CHAR(2) NOT NULL,
    quote_translation TEXT NOT NULL,
    dream_job VARCHAR(100) NOT NULL,
    coding_snack VARCHAR(100) NOT NULL,
    hometown VARCHAR(100) NOT NULL,
    PRIMARY KEY (member_id),
    UNIQUE KEY uq_team_members_student_id (student_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS team_member_translations (
    member_id SMALLINT UNSIGNED NOT NULL,
    locale CHAR(2) NOT NULL,
    team_role VARCHAR(100) NOT NULL,
    quote_translation TEXT NOT NULL,
    dream_job VARCHAR(100) NOT NULL,
    coding_snack VARCHAR(100) NOT NULL,
    hometown VARCHAR(100) NOT NULL,
    PRIMARY KEY (member_id, locale),
    CONSTRAINT fk_team_member_translations_member
        FOREIGN KEY (member_id) REFERENCES team_members (member_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS projects (
    project_id SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
    project_number TINYINT UNSIGNED NOT NULL,
    project_name VARCHAR(150) NOT NULL,
    PRIMARY KEY (project_id),
    UNIQUE KEY uq_projects_number (project_number)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS member_contributions (
    member_id SMALLINT UNSIGNED NOT NULL,
    project_id SMALLINT UNSIGNED NOT NULL,
    contribution_title VARCHAR(150) NOT NULL,
    contribution_details TEXT NOT NULL,
    PRIMARY KEY (member_id, project_id),
    CONSTRAINT fk_contributions_member
        FOREIGN KEY (member_id) REFERENCES team_members (member_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_contributions_project
        FOREIGN KEY (project_id) REFERENCES projects (project_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS member_contribution_translations (
    member_id SMALLINT UNSIGNED NOT NULL,
    project_id SMALLINT UNSIGNED NOT NULL,
    locale CHAR(2) NOT NULL,
    contribution_title VARCHAR(150) NOT NULL,
    contribution_details TEXT NOT NULL,
    PRIMARY KEY (member_id, project_id, locale),
    CONSTRAINT fk_contribution_translations_contribution
        FOREIGN KEY (member_id, project_id)
        REFERENCES member_contributions (member_id, project_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;
