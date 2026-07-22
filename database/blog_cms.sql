CREATE TABLE IF NOT EXISTS `cms_users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('administrator','marketer') NOT NULL DEFAULT 'marketer',
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `failed_attempts` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `locked_until` DATETIME NULL,
  `last_login_at` DATETIME NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `uq_cms_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `blog_posts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(220) NOT NULL,
  `category` VARCHAR(120) NOT NULL DEFAULT 'Business & Compliance',
  `slug` VARCHAR(220) NOT NULL,
  `excerpt` TEXT NULL,
  `content_html` LONGTEXT NOT NULL,
  `toc_text` LONGTEXT NULL,
  `faq_json` LONGTEXT NULL,
  `cover_image` VARCHAR(500) NULL,
  `og_image` VARCHAR(500) NULL,
  `image_alt` VARCHAR(255) NULL,
  `author_name` VARCHAR(120) NOT NULL,
  `seo_title` VARCHAR(255) NULL,
  `seo_description` VARCHAR(320) NULL,
  `seo_keywords` TEXT NULL,
  `status` ENUM('draft','scheduled','published','trash') NOT NULL DEFAULT 'draft',
  `publish_at` DATETIME NULL,
  `first_published_at` DATETIME NULL,
  `preview_token` CHAR(64) NOT NULL,
  `legacy_layout` TINYINT(1) NOT NULL DEFAULT 0,
  `created_by` INT UNSIGNED NOT NULL,
  `updated_by` INT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `uq_blog_posts_slug` (`slug`),
  KEY `idx_blog_public` (`status`,`publish_at`),
  CONSTRAINT `fk_blog_created_by` FOREIGN KEY (`created_by`) REFERENCES `cms_users` (`id`),
  CONSTRAINT `fk_blog_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `cms_users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `blog_media` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `file_name` VARCHAR(255) NOT NULL,
  `original_name` VARCHAR(255) NOT NULL,
  `relative_path` VARCHAR(500) NOT NULL,
  `mime_type` VARCHAR(80) NOT NULL,
  `file_size` INT UNSIGNED NOT NULL,
  `alt_text` VARCHAR(255) NULL,
  `uploaded_by` INT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`), KEY `idx_media_created` (`created_at`),
  CONSTRAINT `fk_media_user` FOREIGN KEY (`uploaded_by`) REFERENCES `cms_users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `blog_post_revisions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `post_id` INT UNSIGNED NOT NULL,
  `snapshot_json` LONGTEXT NOT NULL,
  `created_by` INT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`), KEY `idx_revision_post` (`post_id`,`created_at`),
  CONSTRAINT `fk_revision_post` FOREIGN KEY (`post_id`) REFERENCES `blog_posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_revision_user` FOREIGN KEY (`created_by`) REFERENCES `cms_users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
