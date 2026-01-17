CREATE DATABASE IF NOT EXISTS genshin_db;
USE genshin_db;

CREATE TABLE users
(
    id         INT AUTO_INCREMENT PRIMARY KEY,
    email      VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE characters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(120) UNIQUE,
    vision VARCHAR(50),
    weapon VARCHAR(50),
    nation VARCHAR(50),
    rarity TINYINT,
    description TEXT,
    icon_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE character_builds (
    id INT AUTO_INCREMENT PRIMARY KEY,
    character_id INT NOT NULL,
    user_id INT NOT NULL,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    playstyle VARCHAR(50),
    is_meta BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_build_character
        FOREIGN KEY (character_id)
        REFERENCES characters(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_build_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);

CREATE TABLE character_weapons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    build_id INT NOT NULL,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    rarity TINYINT,
    weapon_type VARCHAR(50),
    priority TINYINT DEFAULT 1,
    note VARCHAR(255),

    CONSTRAINT fk_weapon_build
        FOREIGN KEY (build_id)
        REFERENCES character_builds(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_weapon_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);

CREATE TABLE character_artifacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    build_id INT NOT NULL,
    user_id INT NOT NULL,
    set_name VARCHAR(100) NOT NULL,
    pieces VARCHAR(20),
    sands_main VARCHAR(50),
    goblet_main VARCHAR(50),
    circlet_main VARCHAR(50),
    note VARCHAR(255),

    CONSTRAINT fk_artifact_build
        FOREIGN KEY (build_id)
        REFERENCES character_builds(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_artifact_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);
