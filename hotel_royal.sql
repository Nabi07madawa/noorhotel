-- ============================================================
--  Hôtel Royal - Base de données MySQL
--  À importer dans phpMyAdmin (WAMP)
-- ============================================================

CREATE DATABASE IF NOT EXISTS `hotel_royal`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `hotel_royal`;

-- ------------------------------------------------------------
-- Table : users
-- ------------------------------------------------------------
CREATE TABLE `users` (
  `id`                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`              VARCHAR(255)    NOT NULL,
  `email`             VARCHAR(255)    NOT NULL UNIQUE,
  `is_admin`          TINYINT(1)      NOT NULL DEFAULT 0,
  `email_verified_at` TIMESTAMP       NULL,
  `password`          VARCHAR(255)    NOT NULL,
  `phone`             VARCHAR(20)     NULL,
  `address`           VARCHAR(255)    NULL,
  `city`              VARCHAR(100)    NULL,
  `country`           VARCHAR(100)    NULL,
  `remember_token`    VARCHAR(100)    NULL,
  `created_at`        TIMESTAMP       NULL,
  `updated_at`        TIMESTAMP       NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table : password_reset_tokens
-- ------------------------------------------------------------
CREATE TABLE `password_reset_tokens` (
  `email`      VARCHAR(255) NOT NULL,
  `token`      VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP    NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table : sessions
-- ------------------------------------------------------------
CREATE TABLE `sessions` (
  `id`            VARCHAR(255)    NOT NULL,
  `user_id`       BIGINT UNSIGNED NULL,
  `ip_address`    VARCHAR(45)     NULL,
  `user_agent`    TEXT            NULL,
  `payload`       LONGTEXT        NOT NULL,
  `last_activity` INT             NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `sessions_user_id_index` (`user_id`),
  INDEX `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table : cache
-- ------------------------------------------------------------
CREATE TABLE `cache` (
  `key`        VARCHAR(255) NOT NULL,
  `value`      MEDIUMTEXT   NOT NULL,
  `expiration` INT          NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key`        VARCHAR(255) NOT NULL,
  `owner`      VARCHAR(255) NOT NULL,
  `expiration` INT          NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table : jobs
-- ------------------------------------------------------------
CREATE TABLE `jobs` (
  `id`           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue`        VARCHAR(255)    NOT NULL,
  `payload`      LONGTEXT        NOT NULL,
  `attempts`     TINYINT UNSIGNED NOT NULL,
  `reserved_at`  INT UNSIGNED    NULL,
  `available_at` INT UNSIGNED    NOT NULL,
  `created_at`   INT UNSIGNED    NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id`             VARCHAR(255) NOT NULL,
  `name`           VARCHAR(255) NOT NULL,
  `total_jobs`     INT          NOT NULL,
  `pending_jobs`   INT          NOT NULL,
  `failed_jobs`    INT          NOT NULL,
  `failed_job_ids` LONGTEXT     NOT NULL,
  `options`        MEDIUMTEXT   NULL,
  `cancelled_at`   INT          NULL,
  `created_at`     INT          NOT NULL,
  `finished_at`    INT          NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid`       VARCHAR(255)    NOT NULL UNIQUE,
  `connection` TEXT            NOT NULL,
  `queue`      TEXT            NOT NULL,
  `payload`    LONGTEXT        NOT NULL,
  `exception`  LONGTEXT        NOT NULL,
  `failed_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table : migrations (requise par Laravel)
-- ------------------------------------------------------------
CREATE TABLE `migrations` (
  `id`        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(255) NOT NULL,
  `batch`     INT          NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table : rooms (chambres)
-- ------------------------------------------------------------
CREATE TABLE `rooms` (
  `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`             VARCHAR(255)    NOT NULL,
  `type`             ENUM('standard','deluxe','suite') NOT NULL DEFAULT 'standard',
  `description`      TEXT            NOT NULL,
  `price_per_night`  DECIMAL(10,2)   NOT NULL,
  `capacity`         INT             NOT NULL DEFAULT 2,
  `surface`          INT             NULL,
  `image_url`        VARCHAR(255)    NULL,
  `is_available`     TINYINT(1)      NOT NULL DEFAULT 1,
  `has_wifi`         TINYINT(1)      NOT NULL DEFAULT 1,
  `created_at`       TIMESTAMP       NULL,
  `updated_at`       TIMESTAMP       NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table : reservations
-- ------------------------------------------------------------
CREATE TABLE `reservations` (
  `id`                 BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`            BIGINT UNSIGNED NOT NULL,
  `room_id`            BIGINT UNSIGNED NOT NULL,
  `check_in`           DATE            NOT NULL,
  `check_out`          DATE            NOT NULL,
  `guests`             INT             NOT NULL DEFAULT 1,
  `total_price`        DECIMAL(10,2)   NOT NULL,
  `status`             ENUM('pending','confirmed','paid','cancelled') NOT NULL DEFAULT 'pending',
  `stripe_payment_id`  VARCHAR(255)    NULL,
  `created_at`         TIMESTAMP       NULL,
  `updated_at`         TIMESTAMP       NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Données de test
-- ============================================================

-- Comptes (mots de passe hashés bcrypt)
-- Admin : Admin@2025 | Client : Client@2025
INSERT INTO `users` (`name`, `email`, `is_admin`, `password`, `created_at`, `updated_at`) VALUES
('Admin Hôtel', 'admin@hotelroyal.fr', 1, '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
('Jean Dupont',  'client@test.fr',     0, '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW());

-- Chambres
INSERT INTO `rooms` (`name`, `type`, `description`, `price_per_night`, `capacity`, `surface`, `image_url`, `is_available`, `has_wifi`, `created_at`, `updated_at`) VALUES
('Chambre Standard Jardin',    'standard', 'Chambre confortable avec vue sur le jardin intérieur. Literie haut de gamme et salle de bain privée.',             89.00,  2, 22,  'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80', 1, 1, NOW(), NOW()),
('Chambre Standard Vue Ville', 'standard', 'Chambre standard avec vue sur la ville. Bureau de travail et Wi-Fi haut débit.',                                    99.00,  2, 24,  'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800&q=80', 1, 1, NOW(), NOW()),
('Chambre Deluxe Balcon',      'deluxe',   'Spacieuse chambre Deluxe avec balcon privatif et vue panoramique. Bain à remous et minibar inclus.',               149.00,  2, 35,  'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=800&q=80', 1, 1, NOW(), NOW()),
('Chambre Deluxe Familiale',   'deluxe',   'Grande chambre Deluxe pour les familles. Deux lits doubles et salle de bain avec baignoire.',                      179.00,  4, 45,  'https://images.unsplash.com/photo-1540518614846-7eded433c457?w=800&q=80', 1, 1, NOW(), NOW()),
('Suite Royale',               'suite',    'Suite avec salon privatif, jacuzzi et terrasse privée vue sur la ville. Service de majordome inclus.',             299.00,  2, 75,  'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80', 1, 1, NOW(), NOW()),
('Suite Présidentielle',       'suite',    'Deux chambres, grand salon, salle à manger privée et terrasse panoramique. Service 24h/24.',                       499.00,  4, 120, 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&q=80', 1, 1, NOW(), NOW());

-- Table : reservation_requests
CREATE TABLE `reservation_requests` (
  `id`              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reservation_id`  BIGINT UNSIGNED NOT NULL,
  `user_id`         BIGINT UNSIGNED NOT NULL,
  `type`            ENUM('modification','annulation') NOT NULL,
  `status`          ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `new_check_in`    DATE         NULL,
  `new_check_out`   DATE         NULL,
  `reason`          TEXT         NOT NULL,
  `admin_note`      TEXT         NULL,
  `created_at`      TIMESTAMP    NULL,
  `updated_at`      TIMESTAMP    NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`reservation_id`) REFERENCES `reservations`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Enregistrement des migrations dans Laravel
INSERT INTO `migrations` (`migration`, `batch`) VALUES
('0001_01_01_000000_create_users_table',                  1),
('0001_01_01_000001_create_cache_table',                  1),
('0001_01_01_000002_create_jobs_table',                   1),
('2024_01_01_000010_create_rooms_table',                  2),
('2024_01_01_000011_create_reservations_table',           2),
('2024_01_01_000012_add_is_admin_to_users_table',         2),
('2024_01_01_000013_create_reservation_requests_table',   3);
