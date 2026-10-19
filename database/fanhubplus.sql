
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `admin_activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admin_activity_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` bigint(20) unsigned NOT NULL,
  `action` varchar(100) NOT NULL,
  `target_type` varchar(100) DEFAULT NULL,
  `target_id` bigint(20) unsigned DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `admin_activity_logs_admin_id_created_at_index` (`admin_id`,`created_at`),
  KEY `admin_activity_logs_action_index` (`action`),
  CONSTRAINT `admin_activity_logs_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `admin_activity_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `admin_activity_logs` ENABLE KEYS */;
DROP TABLE IF EXISTS `analytics_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `analytics_events` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `event_type` varchar(50) NOT NULL,
  `profile_id` bigint(20) unsigned DEFAULT NULL,
  `session_id` varchar(64) DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `url` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `analytics_events_profile_id_foreign` (`profile_id`),
  KEY `analytics_events_event_type_index` (`event_type`),
  KEY `analytics_events_created_at_index` (`created_at`),
  KEY `analytics_events_event_type_created_at_index` (`event_type`,`created_at`),
  KEY `analytics_events_session_id_index` (`session_id`),
  CONSTRAINT `analytics_events_profile_id_foreign` FOREIGN KEY (`profile_id`) REFERENCES `profiles` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `analytics_events` DISABLE KEYS */;
/*!40000 ALTER TABLE `analytics_events` ENABLE KEYS */;
DROP TABLE IF EXISTS `articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `articles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `body` longtext NOT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `read_time_minutes` smallint(5) unsigned NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_slug_unique` (`slug`),
  KEY `articles_user_id_foreign` (`user_id`),
  KEY `articles_status_is_featured_index` (`status`,`is_featured`),
  KEY `articles_published_at_index` (`published_at`),
  KEY `articles_category_id_foreign` (`category_id`),
  CONSTRAINT `articles_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `articles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `articles` DISABLE KEYS */;
/*!40000 ALTER TABLE `articles` ENABLE KEYS */;
DROP TABLE IF EXISTS `audio_favorites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `audio_favorites` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `content_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `audio_favorites_user_id_content_id_unique` (`user_id`,`content_id`),
  KEY `audio_favorites_content_id_foreign` (`content_id`),
  CONSTRAINT `audio_favorites_content_id_foreign` FOREIGN KEY (`content_id`) REFERENCES `contents` (`id`) ON DELETE CASCADE,
  CONSTRAINT `audio_favorites_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `audio_favorites` DISABLE KEYS */;
/*!40000 ALTER TABLE `audio_favorites` ENABLE KEYS */;
DROP TABLE IF EXISTS `audio_playlist_content`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `audio_playlist_content` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `audio_playlist_id` bigint(20) unsigned NOT NULL,
  `content_id` bigint(20) unsigned NOT NULL,
  `position` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `audio_playlist_content_audio_playlist_id_content_id_unique` (`audio_playlist_id`,`content_id`),
  KEY `audio_playlist_content_content_id_foreign` (`content_id`),
  CONSTRAINT `audio_playlist_content_audio_playlist_id_foreign` FOREIGN KEY (`audio_playlist_id`) REFERENCES `audio_playlists` (`id`) ON DELETE CASCADE,
  CONSTRAINT `audio_playlist_content_content_id_foreign` FOREIGN KEY (`content_id`) REFERENCES `contents` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `audio_playlist_content` DISABLE KEYS */;
/*!40000 ALTER TABLE `audio_playlist_content` ENABLE KEYS */;
DROP TABLE IF EXISTS `audio_playlists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `audio_playlists` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `cover_path` varchar(255) DEFAULT NULL,
  `is_public` tinyint(1) NOT NULL DEFAULT 1,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `audio_playlists_slug_unique` (`slug`),
  KEY `audio_playlists_user_id_foreign` (`user_id`),
  KEY `audio_playlists_is_public_index` (`is_public`),
  KEY `audio_playlists_is_featured_index` (`is_featured`),
  CONSTRAINT `audio_playlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `audio_playlists` DISABLE KEYS */;
/*!40000 ALTER TABLE `audio_playlists` ENABLE KEYS */;
DROP TABLE IF EXISTS `audio_recently_played`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `audio_recently_played` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `content_id` bigint(20) unsigned NOT NULL,
  `play_count` int(10) unsigned NOT NULL DEFAULT 1,
  `last_played_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `audio_recently_played_user_id_content_id_unique` (`user_id`,`content_id`),
  KEY `audio_recently_played_content_id_foreign` (`content_id`),
  KEY `audio_recently_played_last_played_at_index` (`last_played_at`),
  CONSTRAINT `audio_recently_played_content_id_foreign` FOREIGN KEY (`content_id`) REFERENCES `contents` (`id`) ON DELETE CASCADE,
  CONSTRAINT `audio_recently_played_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `audio_recently_played` DISABLE KEYS */;
/*!40000 ALTER TABLE `audio_recently_played` ENABLE KEYS */;
DROP TABLE IF EXISTS `bookmarks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bookmarks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `content_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bookmarks_user_id_content_id_unique` (`user_id`,`content_id`),
  KEY `bookmarks_content_id_foreign` (`content_id`),
  CONSTRAINT `bookmarks_content_id_foreign` FOREIGN KEY (`content_id`) REFERENCES `contents` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bookmarks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `bookmarks` DISABLE KEYS */;
/*!40000 ALTER TABLE `bookmarks` ENABLE KEYS */;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `icon_svg` text DEFAULT NULL,
  `color` varchar(7) NOT NULL DEFAULT '#8b5cf6',
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Anime','anime','Anime fandom content and community.','active','2026-10-19 14:17:24','2026-10-19 14:17:24','<svg viewBox=\"0 0 24 24\" aria-hidden=\"true\" data-icon=\"play-circle\"></svg>','#ec4899',1),(2,'TV Series','tv-series','TV Series fandom content and community.','active','2026-10-19 14:17:24','2026-10-19 14:17:24','<svg viewBox=\"0 0 24 24\" aria-hidden=\"true\" data-icon=\"tv\"></svg>','#8b5cf6',2),(3,'Movies','movies','Movies fandom content and community.','active','2026-10-19 14:17:24','2026-10-19 14:17:24','<svg viewBox=\"0 0 24 24\" aria-hidden=\"true\" data-icon=\"film\"></svg>','#06b6d4',3),(4,'Manga','manga','Manga fandom content and community.','active','2026-10-19 14:17:24','2026-10-19 14:17:24','<svg viewBox=\"0 0 24 24\" aria-hidden=\"true\" data-icon=\"book-open\"></svg>','#f59e0b',4),(5,'Comics','comics','Comics fandom content and community.','active','2026-10-19 14:17:24','2026-10-19 14:17:24','<svg viewBox=\"0 0 24 24\" aria-hidden=\"true\" data-icon=\"zap\"></svg>','#10b981',5),(6,'Gaming','gaming','Gaming fandom content and community.','active','2026-10-19 14:17:24','2026-10-19 14:17:24','<svg viewBox=\"0 0 24 24\" aria-hidden=\"true\" data-icon=\"gamepad\"></svg>','#6366f1',6),(7,'Cosplay','cosplay','Cosplay fandom content and community.','active','2026-10-19 14:17:24','2026-10-19 14:17:24','<svg viewBox=\"0 0 24 24\" aria-hidden=\"true\" data-icon=\"user-circle\"></svg>','#f43f5e',7),(8,'Events','events','Events fandom content and community.','active','2026-10-19 14:17:24','2026-10-19 14:17:24','<svg viewBox=\"0 0 24 24\" aria-hidden=\"true\" data-icon=\"calendar\"></svg>','#a855f7',8);
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
DROP TABLE IF EXISTS `characters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `characters` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `content_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `alias` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `role` enum('protagonist','antagonist','supporting','other') NOT NULL DEFAULT 'other',
  `order_index` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `characters_content_id_index` (`content_id`),
  CONSTRAINT `characters_content_id_foreign` FOREIGN KEY (`content_id`) REFERENCES `contents` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `characters` DISABLE KEYS */;
/*!40000 ALTER TABLE `characters` ENABLE KEYS */;
DROP TABLE IF EXISTS `chat_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `chat_messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `chat_session_id` bigint(20) unsigned NOT NULL,
  `sender` enum('user','bot') NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `tokens_used` int(10) unsigned DEFAULT NULL,
  `feedback` tinyint(4) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `chat_messages_chat_session_id_foreign` (`chat_session_id`),
  CONSTRAINT `chat_messages_chat_session_id_foreign` FOREIGN KEY (`chat_session_id`) REFERENCES `chat_sessions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `chat_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `chat_messages` ENABLE KEYS */;
DROP TABLE IF EXISTS `chat_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `chat_sessions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `session_id` varchar(64) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `profile_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `chat_sessions_session_id_unique` (`session_id`),
  KEY `chat_sessions_user_id_foreign` (`user_id`),
  KEY `chat_sessions_profile_id_foreign` (`profile_id`),
  CONSTRAINT `chat_sessions_profile_id_foreign` FOREIGN KEY (`profile_id`) REFERENCES `profiles` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chat_sessions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `chat_sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `chat_sessions` ENABLE KEYS */;
DROP TABLE IF EXISTS `content_comment_reactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `content_comment_reactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `comment_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `reaction` varchar(10) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `content_comment_reactions_comment_id_user_id_unique` (`comment_id`,`user_id`),
  KEY `content_comment_reactions_user_id_foreign` (`user_id`),
  KEY `content_comment_reactions_comment_id_reaction_index` (`comment_id`,`reaction`),
  CONSTRAINT `content_comment_reactions_comment_id_foreign` FOREIGN KEY (`comment_id`) REFERENCES `content_comments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `content_comment_reactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `content_comment_reactions` DISABLE KEYS */;
/*!40000 ALTER TABLE `content_comment_reactions` ENABLE KEYS */;
DROP TABLE IF EXISTS `content_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `content_comments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `content_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `parent_id` bigint(20) unsigned DEFAULT NULL,
  `body` text NOT NULL,
  `edited_at` timestamp NULL DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'approved',
  `admin_reply` text DEFAULT NULL,
  `admin_reaction` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `content_comments_content_id_status_created_at_index` (`content_id`,`status`,`created_at`),
  KEY `content_comments_status_index` (`status`),
  KEY `content_comments_parent_id_foreign` (`parent_id`),
  KEY `content_comments_user_id_foreign` (`user_id`),
  CONSTRAINT `content_comments_content_id_foreign` FOREIGN KEY (`content_id`) REFERENCES `contents` (`id`) ON DELETE CASCADE,
  CONSTRAINT `content_comments_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `content_comments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `content_comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `content_comments` DISABLE KEYS */;
/*!40000 ALTER TABLE `content_comments` ENABLE KEYS */;
DROP TABLE IF EXISTS `content_notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `content_notes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `content_id` bigint(20) unsigned NOT NULL,
  `note` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `timestamp_seconds` int(10) unsigned DEFAULT NULL,
  `is_spoiler` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `content_notes_user_id_content_id_unique` (`user_id`,`content_id`),
  KEY `content_notes_content_id_foreign` (`content_id`),
  CONSTRAINT `content_notes_content_id_foreign` FOREIGN KEY (`content_id`) REFERENCES `contents` (`id`) ON DELETE CASCADE,
  CONSTRAINT `content_notes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `content_notes` DISABLE KEYS */;
/*!40000 ALTER TABLE `content_notes` ENABLE KEYS */;
DROP TABLE IF EXISTS `content_tag`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `content_tag` (
  `content_id` bigint(20) unsigned NOT NULL,
  `tag_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`content_id`,`tag_id`),
  KEY `content_tag_tag_id_foreign` (`tag_id`),
  CONSTRAINT `content_tag_content_id_foreign` FOREIGN KEY (`content_id`) REFERENCES `contents` (`id`) ON DELETE CASCADE,
  CONSTRAINT `content_tag_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `content_tag` DISABLE KEYS */;
/*!40000 ALTER TABLE `content_tag` ENABLE KEYS */;
DROP TABLE IF EXISTS `contents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `category_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `body` longtext NOT NULL,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `genre` varchar(255) DEFAULT NULL,
  `year` smallint(5) unsigned DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `views_count` int(10) unsigned NOT NULL DEFAULT 0,
  `thumbnail` varchar(255) DEFAULT NULL,
  `trailer_url` varchar(255) DEFAULT NULL,
  `video_path` varchar(255) DEFAULT NULL,
  `audio_path` varchar(255) DEFAULT NULL,
  `audio_url` text DEFAULT NULL,
  `audio_artist` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `release_date` date DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `hero_caption` varchar(500) DEFAULT NULL,
  `audio_featured` tinyint(1) NOT NULL DEFAULT 0,
  `audio_mood` varchar(80) DEFAULT NULL,
  `audio_age_rating` varchar(24) NOT NULL DEFAULT 'all_ages',
  `kids_safe` tinyint(1) NOT NULL DEFAULT 0,
  `lyrics_text` longtext DEFAULT NULL,
  `lyrics_source_url` varchar(2048) DEFAULT NULL,
  `lyrics_licensed` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `contents_slug_unique` (`slug`),
  KEY `contents_user_id_foreign` (`user_id`),
  KEY `contents_category_id_index` (`category_id`),
  KEY `contents_genre_index` (`genre`),
  KEY `contents_year_index` (`year`),
  KEY `contents_type_index` (`type`),
  KEY `contents_views_count_index` (`views_count`),
  KEY `contents_status_index` (`status`),
  KEY `contents_is_featured_index` (`is_featured`),
  KEY `contents_audio_featured_index` (`audio_featured`),
  KEY `contents_audio_mood_index` (`audio_mood`),
  KEY `contents_audio_age_rating_index` (`audio_age_rating`),
  KEY `contents_kids_safe_index` (`kids_safe`),
  CONSTRAINT `contents_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  CONSTRAINT `contents_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=83 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `contents` DISABLE KEYS */;
INSERT INTO `contents` VALUES (1,1,6,'Elden Ring Shadow of the Erdtree — Review','elden-ring-shadow-of-the-erdtree-review','FromSoftware\'s massive DLC expansion delivers some of the most challenging and rewarding content in the Soulsborne series. A must-play for fans.','published','RPG',2024,'game',7200,'catalog-artwork/content/1-elden-ring-shadow-of-the-erdtree-review.svg',NULL,NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(2,1,6,'Black Myth: Wukong — First Impressions','black-myth-wukong-first-impressions','China\'s first AAA game takes the gaming world by storm. Stunning visuals, fluid combat, and a rich mythology-based story make this a landmark release.','published','Action',2024,'game',8900,'catalog-artwork/content/2-black-myth-wukong-first-impressions.svg',NULL,NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(3,1,6,'Civilization VII — What\'s New?','civilization-vii-whats-new','Firaxis reinvents the Civilization formula with a new Age system, completely overhauled diplomacy, and a fresh approach to city building.','published','Strategy',2025,'game',3400,'catalog-artwork/content/3-civilization-vii-whats-new.svg',NULL,NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(4,1,6,'League of Legends Worlds 2024 Recap','league-of-legends-worlds-2024-recap','T1 and Bilibili Gaming clashed in an epic Worlds final. We break down every game, the standout performances, and what it means for the competitive scene.','published','Esports',2024,'other',4600,'catalog-artwork/content/4-league-of-legends-worlds-2024-recap.svg',NULL,NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(5,1,1,'Demon Slayer — Infinity Castle Arc Preview','demon-slayer-infinity-castle-arc-preview','The most anticipated arc in Demon Slayer history is finally here. We preview the Infinity Castle movie trilogy and what fans can expect.','published','Shonen',2025,'anime',11200,'catalog-artwork/content/5-demon-slayer-infinity-castle-arc-preview.svg',NULL,NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(6,1,1,'Jujutsu Kaisen Season 3 — Culling Game Begins','jujutsu-kaisen-season-3-culling-game-begins','The Culling Game arc brings the most complex and brutal battles in JJK history. Gege Akutami\'s storytelling reaches new heights of chaos and emotion.','published','Shonen',2025,'anime',9800,'catalog-artwork/content/6-jujutsu-kaisen-season-3-culling-game-begins.svg',NULL,NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(7,1,1,'Vinland Saga Season 2 — A Masterclass in Character Growth','vinland-saga-season-2-a-masterclass-in-character-growth','Thorfinn\'s journey from revenge-driven warrior to pacifist is one of the greatest character arcs in anime history. Season 2 is unmissable.','published','Seinen',2023,'anime',4400,'catalog-artwork/content/7-vinland-saga-season-2-a-masterclass-in-character-growth.svg',NULL,NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(8,1,1,'Frieren: Beyond Journey\'s End — Why Everyone Is Talking About It','frieren-beyond-journeys-end-why-everyone-is-talking-about-it','Frieren defies isekai conventions with its meditative pace, stunning animation, and deeply moving exploration of memory, mortality, and connection.','published','Isekai',2024,'anime',6700,'catalog-artwork/content/8-frieren-beyond-journeys-end-why-everyone-is-talking-about-it.svg',NULL,NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(9,1,1,'Demon Slayer — Infinity Castle Preview','demon-slayer-infinity-castle-preview','A curated Adventure feature for Anime fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Adventure',2026,'anime',0,'https://img.youtube.com/vi/x7uLutVRBfI/hqdefault.jpg','https://www.youtube.com/watch?v=x7uLutVRBfI',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(10,1,1,'Jujutsu Kaisen — Culling Game Trailer','jujutsu-kaisen-culling-game-trailer','A curated Adventure feature for Anime fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Adventure',2026,'anime',0,'https://img.youtube.com/vi/MePL_vS-G9Q/hqdefault.jpg','https://www.youtube.com/watch?v=MePL_vS-G9Q',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(11,1,1,'Vinland Saga — Season Two Trailer','vinland-saga-season-two-trailer','A curated Adventure feature for Anime fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Adventure',2026,'anime',0,'https://img.youtube.com/vi/Ph50sNkApVM/hqdefault.jpg','https://www.youtube.com/watch?v=Ph50sNkApVM',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(12,1,1,'Frieren — Beyond Journey’s End Preview','frieren-beyond-journeys-end-preview','A curated Adventure feature for Anime fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Adventure',2026,'anime',0,'https://img.youtube.com/vi/tR8YH0G67Rk/hqdefault.jpg','https://www.youtube.com/watch?v=tR8YH0G67Rk',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(13,1,1,'New Saga — Official Anime Trailer','new-saga-official-anime-trailer','A curated Adventure feature for Anime fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Adventure',2026,'anime',0,'https://img.youtube.com/vi/BaomnapVQ-0/hqdefault.jpg','https://www.youtube.com/watch?v=BaomnapVQ-0',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(14,1,1,'Chainsaw Man: Reze Arc — Official Anime Film Trailer','chainsaw-man-reze-arc-official-anime-film-trailer','A curated Adventure feature for Anime fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Adventure',2026,'anime',0,'https://img.youtube.com/vi/LjAgmxL5xkw/hqdefault.jpg','https://www.youtube.com/watch?v=LjAgmxL5xkw',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(15,1,1,'My Hero Academia: Final Season — Official Trailer','my-hero-academia-final-season-official-trailer','A curated Adventure feature for Anime fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Adventure',2026,'anime',0,'https://img.youtube.com/vi/fXbY97v2k4s/hqdefault.jpg','https://www.youtube.com/watch?v=fXbY97v2k4s',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(16,1,1,'Attack on Titan: The Final Chapters — Special Trailer','attack-on-titan-the-final-chapters-special-trailer','A curated Adventure feature for Anime fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Adventure',2026,'anime',0,'https://img.youtube.com/vi/M_OauHnAFc8/hqdefault.jpg','https://www.youtube.com/watch?v=M_OauHnAFc8',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(17,1,1,'Crunchyroll Spring 2026 — Anime Season Preview','crunchyroll-spring-2026-anime-season-preview','A curated Adventure feature for Anime fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Adventure',2026,'anime',0,'https://img.youtube.com/vi/7Wc6ugY3meg/hqdefault.jpg','https://www.youtube.com/watch?v=7Wc6ugY3meg',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(18,1,1,'Gachiakuta — Official Trailer','gachiakuta-official-trailer','A curated Adventure feature for Anime fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Adventure',2026,'anime',0,'https://img.youtube.com/vi/3UkmWacjR7Q/hqdefault.jpg','https://www.youtube.com/watch?v=3UkmWacjR7Q',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(19,1,5,'Marvel Ultimate Endgame — Comic Event Trailer','marvel-ultimate-endgame-comic-event-trailer','A curated Superhero feature for Comics fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Superhero',2026,'other',0,'https://img.youtube.com/vi/j1YHKBraABA/hqdefault.jpg','https://www.youtube.com/watch?v=j1YHKBraABA',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(20,1,5,'The Ultimates #1 — Marvel Comics Trailer','the-ultimates-1-marvel-comics-trailer','A curated Superhero feature for Comics fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Superhero',2026,'other',0,'https://img.youtube.com/vi/jXvLMDSk8LY/hqdefault.jpg','https://www.youtube.com/watch?v=jXvLMDSk8LY',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(21,1,5,'Ultimate Spider-Man — Official Marvel Comics Trailer','ultimate-spider-man-official-marvel-comics-trailer','A curated Superhero feature for Comics fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Superhero',2026,'other',0,'https://img.youtube.com/vi/jKuLR5KCiY0/hqdefault.jpg','https://www.youtube.com/watch?v=jKuLR5KCiY0',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(22,1,5,'Ultimate Black Panther #1 — Official Marvel Comics Trailer','ultimate-black-panther-1-official-marvel-comics-trailer','A curated Superhero feature for Comics fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Superhero',2026,'other',0,'https://img.youtube.com/vi/3PJA_uXj_Zk/hqdefault.jpg','https://www.youtube.com/watch?v=3PJA_uXj_Zk',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(23,1,5,'Ultimate Invasion #1 — Official Marvel Comics Trailer','ultimate-invasion-1-official-marvel-comics-trailer','A curated Superhero feature for Comics fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Superhero',2026,'other',0,'https://img.youtube.com/vi/dagPKfcYHn4/hqdefault.jpg','https://www.youtube.com/watch?v=dagPKfcYHn4',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(24,1,4,'Jujutsu Kaisen Modulo — Manga Promotional Video','jujutsu-kaisen-modulo-manga-promotional-video','A curated Manga Preview feature for Manga fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Manga Preview',2026,'anime',0,'https://d28hgpri8am2if.cloudfront.net/book_images/onix/cvr9781974771455/jujutsu-kaisen-modulo-vol-1-9781974771455_hr.jpg','https://www.youtube.com/watch?v=plJgNCcUS_I',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(25,1,4,'Sword of the Demon Hunter: Kijin Gentosho — Manga Promotional Video','sword-of-the-demon-hunter-kijin-gentosho-manga-promotional-video','A curated Manga Preview feature for Manga fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Manga Preview',2026,'anime',0,'https://images3.penguinrandomhouse.com/smedia/9781685793333','https://www.youtube.com/watch?v=l-0oLbHzfWw',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(26,1,4,'Assassin’s Creed Dynasty — Official Manga Trailer','assassins-creed-dynasty-official-manga-trailer','A curated Manga Preview feature for Manga fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Manga Preview',2026,'anime',0,'https://img.youtube.com/vi/tFSwg8Qv2sg/hqdefault.jpg','https://www.youtube.com/watch?v=tFSwg8Qv2sg',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(27,1,4,'Kingdom — Official Manga Trailer','kingdom-official-manga-trailer','A curated Manga Preview feature for Manga fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Manga Preview',2026,'anime',0,'https://img.youtube.com/vi/dfOe-VRQijY/hqdefault.jpg','https://www.youtube.com/watch?v=dfOe-VRQijY',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(28,1,4,'Hunter x Hunter — Official Manga Trailer','hunter-x-hunter-official-manga-trailer','A curated Manga Preview feature for Manga fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Manga Preview',2026,'anime',0,'https://img.youtube.com/vi/ZeXQulzYbqE/hqdefault.jpg','https://www.youtube.com/watch?v=ZeXQulzYbqE',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(29,1,4,'Chainsaw Man, Vol. 12 — Official Manga Trailer','chainsaw-man-vol-12-official-manga-trailer','A curated Manga Preview feature for Manga fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Manga Preview',2026,'anime',0,'https://img.youtube.com/vi/__F7YFMYxAY/hqdefault.jpg','https://www.youtube.com/watch?v=__F7YFMYxAY',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(30,1,4,'Chainsaw Man, Vol. 1 — Official Manga Trailer','chainsaw-man-vol-1-official-manga-trailer','A curated Manga Preview feature for Manga fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Manga Preview',2026,'anime',0,'https://img.youtube.com/vi/tVG_sBhNcr0/hqdefault.jpg','https://www.youtube.com/watch?v=tVG_sBhNcr0',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(31,1,4,'Spy x Family, Vol. 1 — Official Manga Trailer','spy-x-family-vol-1-official-manga-trailer','A curated Manga Preview feature for Manga fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Manga Preview',2026,'anime',0,'https://img.youtube.com/vi/g1F16L66Y_Q/hqdefault.jpg','https://www.youtube.com/watch?v=g1F16L66Y_Q',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(32,1,4,'Dandadan, Vol. 1 — Official Manga Trailer','dandadan-vol-1-official-manga-trailer','A curated Manga Preview feature for Manga fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Manga Preview',2026,'anime',0,'https://img.youtube.com/vi/tRJIGlh1ILY/hqdefault.jpg','https://www.youtube.com/watch?v=tRJIGlh1ILY',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(33,1,4,'Death Note Short Stories — Official Manga Trailer','death-note-short-stories-official-manga-trailer','A curated Manga Preview feature for Manga fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Manga Preview',2026,'anime',0,'https://img.youtube.com/vi/Rax3IuHnF4M/hqdefault.jpg','https://www.youtube.com/watch?v=Rax3IuHnF4M',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(34,1,3,'Avengers: Doomsday — Official Teaser','avengers-doomsday-official-teaser','A curated Fantasy & Action feature for Movies fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Fantasy & Action',2026,'movie',0,'https://img.youtube.com/vi/399Ez7WHK5s/hqdefault.jpg','https://www.youtube.com/watch?v=399Ez7WHK5s',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(35,1,3,'Avengers: Endgame — Official Trailer','avengers-endgame-official-trailer','A curated Fantasy & Action feature for Movies fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Fantasy & Action',2026,'movie',0,'https://img.youtube.com/vi/TcMBFSGVi1c/hqdefault.jpg','https://www.youtube.com/watch?v=TcMBFSGVi1c',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(36,1,3,'Avengers: Infinity War — Official Trailer','avengers-infinity-war-official-trailer','A curated Fantasy & Action feature for Movies fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Fantasy & Action',2026,'movie',0,'https://img.youtube.com/vi/6ZfuNTqbHE8/hqdefault.jpg','https://www.youtube.com/watch?v=6ZfuNTqbHE8',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(37,1,3,'The Marvels — Official Trailer','the-marvels-official-trailer','A curated Fantasy & Action feature for Movies fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Fantasy & Action',2026,'movie',0,'https://img.youtube.com/vi/1myF4CtgoLw/hqdefault.jpg','https://www.youtube.com/watch?v=1myF4CtgoLw',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(38,1,3,'Spider-Man: No Way Home — Official Trailer','spider-man-no-way-home-official-trailer','A curated Fantasy & Action feature for Movies fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Fantasy & Action',2026,'movie',0,'https://img.youtube.com/vi/JfVOs4VSpmA/hqdefault.jpg','https://www.youtube.com/watch?v=JfVOs4VSpmA',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(39,1,3,'Dune: Part Two — Official Trailer','dune-part-two-official-trailer','A curated Fantasy & Action feature for Movies fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Fantasy & Action',2026,'movie',0,'https://img.youtube.com/vi/Way9Dexny3w/hqdefault.jpg','https://www.youtube.com/watch?v=Way9Dexny3w',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(40,1,3,'Barbie — Official Trailer','barbie-official-trailer','A curated Fantasy & Action feature for Movies fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Fantasy & Action',2026,'movie',0,'https://img.youtube.com/vi/pBk4NYhWNMM/hqdefault.jpg','https://www.youtube.com/watch?v=pBk4NYhWNMM',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(41,1,3,'Deadpool & Wolverine — Official Trailer','deadpool-wolverine-official-trailer','A curated Fantasy & Action feature for Movies fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Fantasy & Action',2026,'movie',0,'https://img.youtube.com/vi/73_1biulkYk/hqdefault.jpg','https://www.youtube.com/watch?v=73_1biulkYk',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(42,1,3,'The Batman — Official Trailer','the-batman-official-trailer','A curated Fantasy & Action feature for Movies fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Fantasy & Action',2026,'movie',0,'https://img.youtube.com/vi/mqqft2x_Aa4/hqdefault.jpg','https://www.youtube.com/watch?v=mqqft2x_Aa4',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(43,1,2,'The Eternaut — Official Series Trailer','the-eternaut-official-series-trailer','A curated Drama & Fantasy feature for TV Series fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Drama & Fantasy',2026,'series',0,'https://img.youtube.com/vi/TqT4fDQQqCc/hqdefault.jpg','https://www.youtube.com/watch?v=TqT4fDQQqCc',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(44,1,2,'YOU — Official Series Trailer','you-official-series-trailer','A curated Drama & Fantasy feature for TV Series fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Drama & Fantasy',2026,'series',0,'https://img.youtube.com/vi/v99ooSjCVhg/hqdefault.jpg','https://www.youtube.com/watch?v=v99ooSjCVhg',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(45,1,2,'Superestar — Official Series Trailer','superestar-official-series-trailer','A curated Drama & Fantasy feature for TV Series fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Drama & Fantasy',2026,'series',0,'https://pics.filmaffinity.com/superestar-231903360-large.jpg','https://www.youtube.com/watch?v=h75xrfq-SBE',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(46,1,2,'Olympo — Official Series Trailer','olympo-official-series-trailer','A curated Drama & Fantasy feature for TV Series fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Drama & Fantasy',2026,'series',0,'https://static.tvmaze.com/uploads/images/original_untouched/572/1431039.jpg','https://www.youtube.com/watch?v=bqDwi4i8NRo',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(47,1,2,'Roosters — Official Series Trailer','roosters-official-series-trailer','A curated Drama & Fantasy feature for TV Series fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Drama & Fantasy',2026,'series',0,'https://img.youtube.com/vi/eOREb9wDcvk/hqdefault.jpg','https://www.youtube.com/watch?v=eOREb9wDcvk',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(48,1,2,'Wednesday — Official Series Trailer','wednesday-official-series-trailer','A curated Drama & Fantasy feature for TV Series fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Drama & Fantasy',2026,'series',0,'https://img.youtube.com/vi/Di310WS8zLk/hqdefault.jpg','https://www.youtube.com/watch?v=Di310WS8zLk',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(49,1,2,'The Last of Us — Official Series Trailer','the-last-of-us-official-series-trailer','A curated Drama & Fantasy feature for TV Series fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Drama & Fantasy',2026,'series',0,'https://img.youtube.com/vi/uLtkt8BonwM/hqdefault.jpg','https://www.youtube.com/watch?v=uLtkt8BonwM',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(50,1,2,'House of the Dragon — Official Series Trailer','house-of-the-dragon-official-series-trailer','A curated Drama & Fantasy feature for TV Series fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Drama & Fantasy',2026,'series',0,'https://img.youtube.com/vi/DotnJ7tTA34/hqdefault.jpg','https://www.youtube.com/watch?v=DotnJ7tTA34',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(51,1,2,'Arcane: Season Two — Official Trailer','arcane-season-two-official-trailer','A curated Drama & Fantasy feature for TV Series fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Drama & Fantasy',2026,'series',0,'https://img.youtube.com/vi/hsffPST-x1k/hqdefault.jpg','https://www.youtube.com/watch?v=hsffPST-x1k',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(52,1,2,'Severance: Season Two — Official Trailer','severance-season-two-official-trailer','A curated Drama & Fantasy feature for TV Series fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Drama & Fantasy',2026,'series',0,'https://img.youtube.com/vi/_UXKlYvLGJY/hqdefault.jpg','https://www.youtube.com/watch?v=_UXKlYvLGJY',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(53,1,6,'Elden Ring — Shadow of the Erdtree Gameplay','elden-ring-shadow-of-the-erdtree-gameplay','A curated Gaming feature for Gaming fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Gaming',2026,'game',0,'https://img.youtube.com/vi/JugxpebuS_E/hqdefault.jpg','https://www.youtube.com/watch?v=JugxpebuS_E',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(54,1,6,'Black Myth: Wukong — First Gameplay','black-myth-wukong-first-gameplay','A curated Gaming feature for Gaming fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Gaming',2026,'game',0,'https://img.youtube.com/vi/7eS7schhJ8k/hqdefault.jpg','https://www.youtube.com/watch?v=7eS7schhJ8k',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(55,1,6,'Civilization VII — Gameplay Overview','civilization-vii-gameplay-overview','A curated Gaming feature for Gaming fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Gaming',2026,'game',0,'https://img.youtube.com/vi/kK_JrrP9m2U/hqdefault.jpg','https://www.youtube.com/watch?v=kK_JrrP9m2U',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(56,1,6,'League of Legends Worlds — Championship Highlights','league-of-legends-worlds-championship-highlights','A curated Gaming feature for Gaming fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Gaming',2026,'game',0,'https://img.youtube.com/vi/rZHrffKAc6k/hqdefault.jpg','https://www.youtube.com/watch?v=rZHrffKAc6k',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(57,1,6,'Elden Ring Nightreign — Reveal Gameplay Trailer','elden-ring-nightreign-reveal-gameplay-trailer','A curated Gaming feature for Gaming fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Gaming',2026,'game',0,'https://img.youtube.com/vi/Djtsw5k_DNc/hqdefault.jpg','https://www.youtube.com/watch?v=Djtsw5k_DNc',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(58,1,6,'Grand Theft Auto VI — Official Trailer 2','grand-theft-auto-vi-official-trailer-2','A curated Gaming feature for Gaming fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Gaming',2026,'game',0,'https://img.youtube.com/vi/VQRLujxTm3c/hqdefault.jpg','https://www.youtube.com/watch?v=VQRLujxTm3c',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(59,1,6,'The Legend of Zelda: Tears of the Kingdom — Official Trailer','the-legend-of-zelda-tears-of-the-kingdom-official-trailer','A curated Gaming feature for Gaming fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Gaming',2026,'game',0,'https://img.youtube.com/vi/2SNF4M_v7wc/hqdefault.jpg','https://www.youtube.com/watch?v=2SNF4M_v7wc',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(60,1,6,'Super Mario Bros. Wonder — Official Overview','super-mario-bros-wonder-official-overview','A curated Gaming feature for Gaming fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Gaming',2026,'game',0,'https://img.youtube.com/vi/G0m_uNaSres/hqdefault.jpg','https://www.youtube.com/watch?v=G0m_uNaSres',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(61,1,6,'Elden Ring — Official Launch Trailer','elden-ring-official-launch-trailer','A curated Gaming feature for Gaming fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Gaming',2026,'game',0,'https://img.youtube.com/vi/AKXiKBnzpBQ/hqdefault.jpg','https://www.youtube.com/watch?v=AKXiKBnzpBQ',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(62,1,6,'Cyberpunk 2077 — Official Cinematic Trailer','cyberpunk-2077-official-cinematic-trailer','A curated Gaming feature for Gaming fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Gaming',2026,'game',0,'https://img.youtube.com/vi/8X2kIfS6fb8/hqdefault.jpg','https://www.youtube.com/watch?v=8X2kIfS6fb8',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(63,1,7,'Odin Makes — War Machine Cosplay Helmet','odin-makes-war-machine-cosplay-helmet','A curated Male Cosplay Builds feature for Cosplay fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Male Cosplay Builds',2026,'other',0,'https://img.youtube.com/vi/WuheOkYkzlw/hqdefault.jpg','https://www.youtube.com/watch?v=WuheOkYkzlw',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(64,1,7,'Odin Makes — Gundam Cosplay Helmet Build','odin-makes-gundam-cosplay-helmet-build','A curated Male Cosplay Builds feature for Cosplay fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Male Cosplay Builds',2026,'other',0,'https://img.youtube.com/vi/gO3yICj9gvY/hqdefault.jpg','https://www.youtube.com/watch?v=gO3yICj9gvY',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(65,1,7,'Odin Makes — Full Gundam Cosplay Body Armor','odin-makes-full-gundam-cosplay-body-armor','A curated Male Cosplay Builds feature for Cosplay fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Male Cosplay Builds',2026,'other',0,'https://img.youtube.com/vi/_6iaDJ9lFV8/hqdefault.jpg','https://www.youtube.com/watch?v=_6iaDJ9lFV8',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(66,1,7,'Odin Makes — Full Gundam Suit Cosplay Build','odin-makes-full-gundam-suit-cosplay-build','A curated Male Cosplay Builds feature for Cosplay fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Male Cosplay Builds',2026,'other',0,'https://img.youtube.com/vi/zXpVTeJNJZA/hqdefault.jpg','https://www.youtube.com/watch?v=zXpVTeJNJZA',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(67,1,7,'Odin Makes — Lando Calrissian Cosplay Helmet','odin-makes-lando-calrissian-cosplay-helmet','A curated Male Cosplay Builds feature for Cosplay fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Male Cosplay Builds',2026,'other',0,'https://img.youtube.com/vi/PzmPViZbrHQ/hqdefault.jpg','https://www.youtube.com/watch?v=PzmPViZbrHQ',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(68,1,7,'Odin Makes — Mechagodzilla Cosplay Hands','odin-makes-mechagodzilla-cosplay-hands','A curated Male Cosplay Builds feature for Cosplay fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Male Cosplay Builds',2026,'other',0,'https://img.youtube.com/vi/5f_o0Hih-0o/hqdefault.jpg','https://www.youtube.com/watch?v=5f_o0Hih-0o',NULL,NULL,NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(69,1,7,'Odin Makes — Infinity Gauntlet Cosplay Prop','odin-makes-infinity-gauntlet-cosplay-prop','A curated Male Cosplay Builds feature for Cosplay fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Male Cosplay Builds',2026,'other',0,'https://img.youtube.com/vi/lwmzq81ezic/hqdefault.jpg','https://www.youtube.com/watch?v=lwmzq81ezic',NULL,NULL,NULL,NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(70,1,7,'Odin Makes — Thor Mjolnir Cosplay Prop','odin-makes-thor-mjolnir-cosplay-prop','A curated Male Cosplay Builds feature for Cosplay fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Male Cosplay Builds',2026,'other',0,'https://img.youtube.com/vi/4JcNl1PeY0M/hqdefault.jpg','https://www.youtube.com/watch?v=4JcNl1PeY0M',NULL,NULL,NULL,NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(71,1,7,'Odin Makes — Black Panther Cosplay Mask','odin-makes-black-panther-cosplay-mask','A curated Male Cosplay Builds feature for Cosplay fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Male Cosplay Builds',2026,'other',0,'https://img.youtube.com/vi/y3FK9TB1UM8/hqdefault.jpg','https://www.youtube.com/watch?v=y3FK9TB1UM8',NULL,NULL,NULL,NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(72,1,7,'Odin Makes — Mechagodzilla Cosplay Arms','odin-makes-mechagodzilla-cosplay-arms','A curated Male Cosplay Builds feature for Cosplay fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Male Cosplay Builds',2026,'other',0,'https://img.youtube.com/vi/Q-pZeePU9i0/hqdefault.jpg','https://www.youtube.com/watch?v=Q-pZeePU9i0',NULL,NULL,NULL,NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(73,1,8,'Netflix Tudum 2025 — Global Fan Event Highlights','netflix-tudum-2025-global-fan-event-highlights','A curated Fandom Events feature for Events fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Fandom Events',2026,'other',0,'https://img.youtube.com/vi/lcCx2oLavbc/hqdefault.jpg','https://www.youtube.com/watch?v=lcCx2oLavbc',NULL,NULL,NULL,NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(74,1,8,'Netflix Tudum 2025 — Official Event Trailer','netflix-tudum-2025-official-event-trailer','A curated Fandom Events feature for Events fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Fandom Events',2026,'other',0,'https://img.youtube.com/vi/jdgVdMolHlo/hqdefault.jpg','https://www.youtube.com/watch?v=jdgVdMolHlo',NULL,NULL,NULL,NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(75,1,8,'Anime Expo — Zenless Zone Zero Stage Highlights','anime-expo-zenless-zone-zero-stage-highlights','A curated Fandom Events feature for Events fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Fandom Events',2026,'other',0,'https://img.youtube.com/vi/p6Mq6Fx0uds/hqdefault.jpg','https://www.youtube.com/watch?v=p6Mq6Fx0uds',NULL,NULL,NULL,NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(76,1,8,'PAX West — Convention Highlights','pax-west-convention-highlights','A curated Fandom Events feature for Events fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Fandom Events',2026,'other',0,'https://img.youtube.com/vi/msqLAWgNXWo/hqdefault.jpg','https://www.youtube.com/watch?v=msqLAWgNXWo',NULL,NULL,NULL,NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(77,1,8,'Jump Festa — Official Event Broadcast','jump-festa-official-event-broadcast','A curated Fandom Events feature for Events fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Fandom Events',2026,'other',0,'https://img.youtube.com/vi/D0lHvj8pNxs/hqdefault.jpg','https://www.youtube.com/watch?v=D0lHvj8pNxs',NULL,NULL,NULL,NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(78,1,8,'Gamescom Opening Night Live 2025 — Full Showcase','gamescom-opening-night-live-2025-full-showcase','A curated Fandom Events feature for Events fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Fandom Events',2026,'other',0,'https://img.youtube.com/vi/HVC_dBNUZGc/hqdefault.jpg','https://www.youtube.com/watch?v=HVC_dBNUZGc',NULL,NULL,NULL,NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(79,1,8,'AnimeJapan Kickoff 2025 — Stage Preview','animejapan-kickoff-2025-stage-preview','A curated Fandom Events feature for Events fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Fandom Events',2026,'other',0,'https://img.youtube.com/vi/fqTpYnPLLzg/hqdefault.jpg','https://www.youtube.com/watch?v=fqTpYnPLLzg',NULL,NULL,NULL,NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(80,1,8,'AnimeJapan 2025 — Bandai Namco Stage','animejapan-2025-bandai-namco-stage','A curated Fandom Events feature for Events fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Fandom Events',2026,'other',0,'https://img.youtube.com/vi/Ff0wywnfG5o/hqdefault.jpg','https://www.youtube.com/watch?v=Ff0wywnfG5o',NULL,NULL,NULL,NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(81,1,8,'AnimeJapan 2025 — Isekai Channel Stage','animejapan-2025-isekai-channel-stage','A curated Fandom Events feature for Events fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Fandom Events',2026,'other',0,'https://img.youtube.com/vi/aX_vzFv0Wm8/hqdefault.jpg','https://www.youtube.com/watch?v=aX_vzFv0Wm8',NULL,NULL,NULL,NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0),(82,1,8,'AnimeJapan 2025 — Gunpla Special Stage','animejapan-2025-gunpla-special-stage','A curated Fandom Events feature for Events fans. Open the video to watch the full trailer or feature; its poster is generated from the exact same video so the artwork stays in sync.','published','Fandom Events',2026,'other',0,'https://img.youtube.com/vi/fkPJTWf55Zk/hqdefault.jpg','https://www.youtube.com/watch?v=fkPJTWf55Zk',NULL,NULL,NULL,NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL,NULL,0,NULL,0,NULL,'all_ages',0,NULL,NULL,0);
/*!40000 ALTER TABLE `contents` ENABLE KEYS */;
DROP TABLE IF EXISTS `daily_stats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `daily_stats` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `metric` varchar(80) NOT NULL,
  `value` bigint(20) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `daily_stats_date_metric_unique` (`date`,`metric`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `daily_stats` DISABLE KEYS */;
/*!40000 ALTER TABLE `daily_stats` ENABLE KEYS */;
DROP TABLE IF EXISTS `event_rsvps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `event_rsvps` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `status` enum('going','interested') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `event_rsvps_event_id_user_id_unique` (`event_id`,`user_id`),
  KEY `event_rsvps_user_id_foreign` (`user_id`),
  KEY `event_rsvps_event_id_status_index` (`event_id`,`status`),
  CONSTRAINT `event_rsvps_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  CONSTRAINT `event_rsvps_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `event_rsvps` DISABLE KEYS */;
/*!40000 ALTER TABLE `event_rsvps` ENABLE KEYS */;
DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `events` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `content_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `venue_name` varchar(255) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(255) NOT NULL,
  `country` varchar(100) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `start_datetime` datetime NOT NULL,
  `end_datetime` datetime DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `ticket_link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `events_slug_unique` (`slug`),
  KEY `events_user_id_foreign` (`user_id`),
  KEY `events_content_id_foreign` (`content_id`),
  KEY `events_city_index` (`city`),
  KEY `events_start_datetime_index` (`start_datetime`),
  KEY `events_category_id_index` (`category_id`),
  KEY `events_country_index` (`country`),
  CONSTRAINT `events_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `events_content_id_foreign` FOREIGN KEY (`content_id`) REFERENCES `contents` (`id`) ON DELETE SET NULL,
  CONSTRAINT `events_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `events` DISABLE KEYS */;
INSERT INTO `events` VALUES (1,1,6,NULL,'FanHub Karachi Community Night','fanhub-karachi-community-night','A Karachi anime and gaming community meetup for fans, creators, and live entertainment.','Karachi Arts Council','M.R. Kiyani Road','Karachi','Pakistan',24.8607000,67.0011000,'2026-11-06 18:00:00','2026-11-06 22:00:00','catalog-artwork/event/1-fanhub-karachi-community-night.svg',NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL),(2,1,1,NULL,'Dubai Fan Expo','dubai-fan-expo','A weekend celebrating anime, gaming, film, and fan culture.','Dubai World Trade Centre','Sheikh Zayed Road','Dubai','United Arab Emirates',25.2285000,55.2867000,'2026-11-28 10:00:00','2026-11-29 20:00:00','catalog-artwork/event/2-dubai-fan-expo.svg',NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL),(3,1,1,NULL,'Karachi Anime & Cosplay Meetup','karachi-anime-cosplay-meetup','A friendly FanHub+ community meetup for anime fans, cosplayers, and artists. Come in cosplay or bring your sketchbook and meet local creators.','Arts Council of Pakistan Karachi','M.R. Kiyani Road','Karachi','Pakistan',24.8584000,67.0276000,'2026-11-02 16:00:00','2026-11-02 20:00:00','catalog-artwork/event/3-karachi-anime-cosplay-meetup.svg',NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL),(4,1,6,NULL,'Lahore Gaming Community Cup','lahore-gaming-community-cup','A casual local gaming meetup with friendly tournament brackets, free play, and time to connect with other players. All skill levels are welcome.','Expo Centre Lahore','1-A Abdul Haque Road, Johar Town','Lahore','Pakistan',31.4680000,74.2650000,'2026-11-16 11:00:00','2026-11-16 19:00:00','catalog-artwork/event/4-lahore-gaming-community-cup.svg',NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL),(5,1,1,NULL,'Islamabad Fan Art & Creator Meetup','islamabad-fan-art-creator-meetup','Meet fellow fans and independent creators for an afternoon of fan art, creative demos, and community conversation.','Pakistan National Council of the Arts','F-5/1, Islamabad','Islamabad','Pakistan',33.7215000,73.0770000,'2026-11-30 15:00:00','2026-11-30 19:00:00','catalog-artwork/event/5-islamabad-fan-art-creator-meetup.svg',NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL),(6,1,1,NULL,'Tokyo Anime Festival 2025','tokyo-anime-festival-2025','The largest anime convention in Asia, featuring exclusive premieres, cosplay contests, and guest panels.','Tokyo Big Sight','3-11-1 Ariake, Koto City','Tokyo','Japan',35.6298000,139.7956000,'2026-11-18 10:00:00','2026-11-20 20:00:00','catalog-artwork/event/6-tokyo-anime-festival-2025.svg','https://example.com/tickets/tokyo-anime-fest','2026-10-19 14:17:25','2026-10-19 14:17:25',NULL),(7,1,NULL,NULL,'Coachella Valley Music & Arts Festival','coachella-valley-music-arts-festival','Iconic outdoor music festival in the California desert. Three days of music, art, and culture.','Empire Polo Club','81800 Avenue 51','Indio','United States',33.6823000,-116.2380000,'2026-12-03 12:00:00','2026-12-05 23:59:00','catalog-artwork/event/7-coachella-valley-music-arts-festival.svg','https://example.com/tickets/coachella','2026-10-19 14:17:25','2026-10-19 14:17:25',NULL),(8,1,6,NULL,'EVO 2025 — Fighting Game Championship','evo-2025-fighting-game-championship','The world\'s premier fighting game tournament. Street Fighter, Tekken, Mortal Kombat and more.','Mandalay Bay Convention Center','3950 S Las Vegas Blvd','Las Vegas','United States',36.0916000,-115.1760000,'2026-12-18 09:00:00','2026-12-20 22:00:00','catalog-artwork/event/8-evo-2025-fighting-game-championship.svg','https://example.com/tickets/evo-2025','2026-10-19 14:17:25','2026-10-19 14:17:25',NULL),(9,1,NULL,NULL,'London Film Festival — Opening Night','london-film-festival-opening-night','BFI London Film Festival opening gala screening with red carpet and Q&A.','Royal Festival Hall','Belvedere Rd, South Bank','London','United Kingdom',51.5045000,-0.1160000,'2026-11-08 19:30:00','2026-11-08 23:00:00','catalog-artwork/event/9-london-film-festival-opening-night.svg','https://example.com/tickets/lff','2026-10-19 14:17:25','2026-10-19 14:17:25',NULL),(10,1,6,NULL,'Gamescom 2025','gamescom-2025','Europe\'s largest gaming trade show. Hands-on demos, world premieres, and cosplay.','Koelnmesse','Messeplatz 1','Cologne','Germany',50.9463000,6.9820000,'2027-01-17 09:00:00','2027-01-21 18:00:00','catalog-artwork/event/10-gamescom-2025.svg','https://example.com/tickets/gamescom','2026-10-19 14:17:25','2026-10-19 14:17:25',NULL),(11,1,NULL,NULL,'Glastonbury Festival 2025','glastonbury-festival-2025','The world-famous performing arts festival on Worthy Farm, Somerset.','Worthy Farm','Pilton, Shepton Mallet','Somerset','United Kingdom',51.1537000,-2.5897000,'2026-12-13 11:00:00','2026-12-17 23:59:00','catalog-artwork/event/11-glastonbury-festival-2025.svg',NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL),(12,1,1,NULL,'Anime Expo 2024 — Los Angeles','anime-expo-2024-los-angeles','North America\'s largest anime convention. Panels, screenings, and exclusive merchandise.','Los Angeles Convention Center','1201 S Figueroa St','Los Angeles','United States',34.0407000,-118.2698000,'2026-08-20 10:00:00','2026-08-23 20:00:00','catalog-artwork/event/12-anime-expo-2024-los-angeles.svg',NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL),(13,1,6,NULL,'The Game Awards 2024','the-game-awards-2024','Annual celebration of the best in video games, with world premiere announcements.','Peacock Theater','1111 S Figueroa St','Los Angeles','United States',34.0430000,-118.2673000,'2026-09-19 20:00:00','2026-09-19 23:30:00','catalog-artwork/event/13-the-game-awards-2024.svg',NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL);
/*!40000 ALTER TABLE `events` ENABLE KEYS */;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
DROP TABLE IF EXISTS `faqs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `faqs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `question` varchar(500) NOT NULL,
  `answer` text NOT NULL,
  `keywords` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`keywords`)),
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `faqs_is_published_index` (`is_published`),
  KEY `faqs_sort_order_index` (`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `faqs` DISABLE KEYS */;
INSERT INTO `faqs` VALUES (1,'How do I create an account?','Click \"Join Free\" on the homepage or visit /register. Fill in your name, email, and password to get started!','[\"register\",\"sign up\",\"account\",\"join\",\"create account\"]',1,1,'2026-10-19 14:17:25','2026-10-19 14:17:25'),(2,'How do I reset my password?','Click \"Forgot your password?\" on the login page and enter your email. You\'ll receive a reset link within a few minutes.','[\"password\",\"reset\",\"forgot\",\"lost password\",\"change password\"]',1,2,'2026-10-19 14:17:25','2026-10-19 14:17:25'),(3,'How do I edit my profile?','Go to Dashboard → click your name → Profile. You can update your display name, avatar, and bio from there.','[\"profile\",\"edit\",\"avatar\",\"bio\",\"username\",\"settings\"]',1,3,'2026-10-19 14:17:25','2026-10-19 14:17:25'),(4,'How do I submit content?','Go to Dashboard → My Content → Create. You can add fan fiction, art, videos, and more. Make sure you\'re logged in first.','[\"submit\",\"upload\",\"post\",\"add content\",\"create content\",\"share\"]',1,4,'2026-10-19 14:17:25','2026-10-19 14:17:25'),(5,'How do I bookmark content?','Click the bookmark icon on any content card or detail page. View all your bookmarks under Dashboard → Bookmarks.','[\"bookmark\",\"save\",\"favourite\",\"favorite\",\"watchlist\"]',1,5,'2026-10-19 14:17:25','2026-10-19 14:17:25'),(6,'How do I rate content?','Open any content page and use the star rating widget. You must be logged in to leave a rating.','[\"rate\",\"rating\",\"stars\",\"review\",\"score\"]',1,6,'2026-10-19 14:17:25','2026-10-19 14:17:25'),(7,'What content categories are available?','FanHub+ supports Anime, Manga, Movies, TV Shows, Games, Books, and more. Browse all categories on the Explore page.','[\"categories\",\"types\",\"genre\",\"anime\",\"manga\",\"movies\",\"games\"]',1,7,'2026-10-19 14:17:25','2026-10-19 14:17:25'),(8,'How do I report inappropriate content?','Use the \"Report\" option on any content page, or submit a report via the Feedback form with category \"Report\".','[\"report\",\"inappropriate\",\"abuse\",\"flag\",\"offensive\",\"spam\"]',1,8,'2026-10-19 14:17:25','2026-10-19 14:17:25'),(9,'How do I track my feedback submission?','Visit /feedback/status and enter your reference code (shown after submission) or your email address to see the current status.','[\"track\",\"feedback\",\"status\",\"reference\",\"check feedback\"]',1,9,'2026-10-19 14:17:25','2026-10-19 14:17:25'),(10,'How do I contact support?','Use the Feedback form at /feedback to reach our team. Select \"General\" for general enquiries or \"Bug\" to report an issue.','[\"contact\",\"support\",\"help\",\"email\",\"admin\"]',1,10,'2026-10-19 14:17:25','2026-10-19 14:17:25'),(11,'How do I RSVP to an event?','Open any event page and click \"Going\" or \"Interested\". You must be logged in. You can change your RSVP at any time from the same page.','[\"rsvp\",\"event\",\"attend\",\"going\",\"interested\",\"register event\"]',1,11,'2026-10-19 14:17:25','2026-10-19 14:17:25'),(12,'How do I add an event to my calendar?','On any event detail page, click \"Add to Calendar\" to download an .ics file compatible with Google Calendar, Outlook, and Apple Calendar.','[\"calendar\",\"ics\",\"download\",\"google calendar\",\"export event\"]',1,12,'2026-10-19 14:17:25','2026-10-19 14:17:25'),(13,'What is My List and how do I use it?','My List is your personal content queue. Click the \"+\" icon on any content card to add it. Access your list from your fandom profile page.','[\"my list\",\"watchlist\",\"list\",\"add to list\",\"saved content\",\"queue\"]',1,13,'2026-10-19 14:17:25','2026-10-19 14:17:25'),(14,'What are fandom profiles and how do I create one?','Fandom profiles let you keep separate watch histories and lists for different fandoms. Go to /profiles to create or switch between profiles.','[\"fandom profile\",\"profile\",\"create profile\",\"switch profile\",\"multiple profiles\"]',1,14,'2026-10-19 14:17:25','2026-10-19 14:17:25'),(15,'How do I browse merchandise?','Visit /merchandise to browse all available fan merchandise. You can filter by tag or search by name. Click any item for full details.','[\"merchandise\",\"merch\",\"shop\",\"buy\",\"store\",\"products\"]',1,15,'2026-10-19 14:17:25','2026-10-19 14:17:25');
/*!40000 ALTER TABLE `faqs` ENABLE KEYS */;
DROP TABLE IF EXISTS `feedback`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `feedback` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `submitter_deleted_at` timestamp NULL DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `reference_code` varchar(12) DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'general',
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `related_type` varchar(255) DEFAULT NULL,
  `related_id` bigint(20) unsigned DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'new',
  `admin_notes` text DEFAULT NULL,
  `admin_reaction` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `channel` varchar(20) NOT NULL DEFAULT 'feedback',
  `topic` varchar(40) DEFAULT NULL,
  `context_url` varchar(2048) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `feedback_reference_code_unique` (`reference_code`),
  KEY `feedback_user_id_foreign` (`user_id`),
  KEY `feedback_related_type_related_id_index` (`related_type`,`related_id`),
  KEY `feedback_type_index` (`type`),
  KEY `feedback_status_index` (`status`),
  CONSTRAINT `feedback_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `feedback` DISABLE KEYS */;
/*!40000 ALTER TABLE `feedback` ENABLE KEYS */;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
DROP TABLE IF EXISTS `merchandise`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `merchandise` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `category_id` bigint(20) unsigned NOT NULL,
  `content_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `item_type` varchar(24) NOT NULL DEFAULT 'physical',
  `price` decimal(10,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'USD',
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `views_count` int(10) unsigned NOT NULL DEFAULT 0,
  `external_purchase_link` varchar(255) DEFAULT NULL,
  `whatsapp_number` varchar(32) DEFAULT NULL,
  `instagram_url` varchar(500) DEFAULT NULL,
  `facebook_url` varchar(500) DEFAULT NULL,
  `linkedin_url` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `merchandise_slug_unique` (`slug`),
  KEY `merchandise_user_id_foreign` (`user_id`),
  KEY `merchandise_content_id_foreign` (`content_id`),
  KEY `merchandise_category_id_index` (`category_id`),
  KEY `merchandise_status_index` (`status`),
  KEY `merchandise_views_count_index` (`views_count`),
  CONSTRAINT `merchandise_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  CONSTRAINT `merchandise_content_id_foreign` FOREIGN KEY (`content_id`) REFERENCES `contents` (`id`) ON DELETE SET NULL,
  CONSTRAINT `merchandise_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `merchandise` DISABLE KEYS */;
INSERT INTO `merchandise` VALUES (1,1,1,NULL,'Akira Kaneda Jacket — Replica','akira-kaneda-jacket-replica','High-quality replica of the iconic red jacket from Akira. Embroidered patches, genuine leather feel.','physical',149.99,'USD','catalog-artwork/merchandise/1-akira-kaneda-jacket-replica.svg','active',0,NULL,NULL,NULL,NULL,NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL),(2,1,6,NULL,'Cyberpunk 2077 Night City Poster Set','cyberpunk-2077-night-city-poster-set','Set of 4 high-resolution art prints from Night City. 18×24 inches, matte finish.','physical',39.99,'USD','catalog-artwork/merchandise/2-cyberpunk-2077-night-city-poster-set.svg','active',0,NULL,NULL,NULL,NULL,NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL),(3,1,6,NULL,'Elden Ring Tarnished Enamel Pin Set','elden-ring-tarnished-enamel-pin-set','Set of 6 hard enamel pins featuring iconic symbols from the Lands Between.','physical',24.99,'USD','catalog-artwork/merchandise/3-elden-ring-tarnished-enamel-pin-set.svg','active',0,NULL,NULL,NULL,NULL,NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL),(4,1,1,NULL,'Ghost in the Shell Section 9 Badge','ghost-in-the-shell-section-9-badge','Official-style Section 9 badge prop replica. Metal construction with display case.','physical',59.00,'USD','catalog-artwork/merchandise/4-ghost-in-the-shell-section-9-badge.svg','active',0,NULL,NULL,NULL,NULL,NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL),(5,1,6,NULL,'The Last of Us Part II Ellie Tattoo Sleeve','the-last-of-us-part-ii-ellie-tattoo-sleeve','Temporary tattoo sleeve replicating Ellie\'s iconic arm tattoo. Waterproof, lasts 7 days.','physical',12.99,'USD','catalog-artwork/merchandise/5-the-last-of-us-part-ii-ellie-tattoo-sleeve.svg','active',0,NULL,NULL,NULL,NULL,NULL,'2026-10-19 14:17:25','2026-10-19 14:17:25',NULL);
/*!40000 ALTER TABLE `merchandise` ENABLE KEYS */;
DROP TABLE IF EXISTS `merchandise_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `merchandise_images` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `merchandise_id` bigint(20) unsigned NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `merchandise_images_merchandise_id_sort_order_index` (`merchandise_id`,`sort_order`),
  CONSTRAINT `merchandise_images_merchandise_id_foreign` FOREIGN KEY (`merchandise_id`) REFERENCES `merchandise` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `merchandise_images` DISABLE KEYS */;
/*!40000 ALTER TABLE `merchandise_images` ENABLE KEYS */;
DROP TABLE IF EXISTS `merchandise_tag_pivot`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `merchandise_tag_pivot` (
  `merchandise_id` bigint(20) unsigned NOT NULL,
  `tag_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`merchandise_id`,`tag_id`),
  KEY `merchandise_tag_pivot_tag_id_foreign` (`tag_id`),
  CONSTRAINT `merchandise_tag_pivot_merchandise_id_foreign` FOREIGN KEY (`merchandise_id`) REFERENCES `merchandise` (`id`) ON DELETE CASCADE,
  CONSTRAINT `merchandise_tag_pivot_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `merchandise_tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `merchandise_tag_pivot` DISABLE KEYS */;
INSERT INTO `merchandise_tag_pivot` VALUES (1,1),(1,3),(3,2),(4,1);
/*!40000 ALTER TABLE `merchandise_tag_pivot` ENABLE KEYS */;
DROP TABLE IF EXISTS `merchandise_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `merchandise_tags` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `merchandise_tags_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `merchandise_tags` DISABLE KEYS */;
INSERT INTO `merchandise_tags` VALUES (1,'Limited Edition','limited-edition','2026-10-19 14:17:25','2026-10-19 14:17:25'),(2,'Pre-Order','pre-order','2026-10-19 14:17:25','2026-10-19 14:17:25'),(3,'Collectible','collectible','2026-10-19 14:17:25','2026-10-19 14:17:25');
/*!40000 ALTER TABLE `merchandise_tags` ENABLE KEYS */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=74 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2024_01_01_000010_create_categories_table',1),(5,'2024_01_01_000020_create_contents_table',1),(6,'2026_09_24_194700_add_phase2_fields_to_contents_table',1),(7,'2026_09_24_200044_create_bookmarks_table',1),(8,'2026_09_24_200044_create_content_notes_table',1),(9,'2026_09_24_200045_create_characters_table',1),(10,'2026_09_24_200045_create_ratings_table',1),(11,'2026_09_24_200046_create_articles_table',1),(12,'2026_09_24_200047_create_timeline_events_table',1),(13,'2026_09_25_000001_create_merchandise_tags_table',1),(14,'2026_09_25_000002_create_merchandise_table',1),(15,'2026_09_25_000003_create_merchandise_images_table',1),(16,'2026_09_25_000004_create_merchandise_tag_pivot_table',1),(17,'2026_09_25_000005_create_events_table',1),(18,'2026_09_25_112033_change_keywords_to_json_in_faqs_table',1),(19,'2026_09_26_000001_add_banned_at_to_users_table',1),(20,'2026_09_26_000002_create_feedback_table',1),(21,'2026_09_26_000003_create_faqs_table',1),(22,'2026_09_26_000004_add_soft_deletes_to_users_table',1),(23,'2026_09_27_000001_add_reference_code_to_feedback_table',1),(24,'2026_09_27_000002_create_chat_tables',1),(25,'2026_09_28_000001_create_profiles_table',1),(26,'2026_09_28_000002_add_trailer_url_to_contents_table',1),(27,'2026_09_28_000003_create_watch_progress_table',1),(28,'2026_09_28_000004_create_my_list_table',1),(29,'2026_09_28_000005_add_profile_id_to_ratings_table',1),(30,'2026_09_29_000001_create_event_rsvps_table',1),(31,'2026_09_30_000001_create_analytics_events_table',1),(32,'2026_10_01_000001_expand_faq_question_length',1),(33,'2026_10_02_000001_add_role_to_users_table',1),(34,'2026_10_02_000002_create_site_settings_table',1),(35,'2026_10_02_000003_create_admin_activity_logs_table',1),(36,'2026_10_03_000001_add_discovery_fields_to_categories_table',1),(37,'2026_10_03_000002_create_resources_table',1),(38,'2026_10_03_000003_create_daily_stats_table',1),(39,'2026_10_03_000004_add_rating_review_and_article_read_time',1),(40,'2026_10_03_000005_create_tags_tables',1),(41,'2026_10_03_000006_expand_profiles_table',1),(42,'2026_10_03_000007_expand_content_notes_table',1),(43,'2026_10_03_000008_expand_chat_sessions_and_messages',1),(44,'2026_10_04_000001_add_password_changed_at_to_users_table',1),(45,'2026_10_04_000002_normalize_legacy_timestamps_to_pakistan_time',1),(46,'2026_10_05_000001_add_release_date_to_contents_table',1),(47,'2026_10_05_000002_add_category_id_to_articles_table',1),(48,'2026_10_06_000001_add_country_to_events_table',1),(49,'2026_10_07_000001_add_moderation_fields_to_ratings_table',1),(50,'2026_10_07_000002_add_admin_reply_and_reaction_to_ratings',1),(51,'2026_10_07_000003_add_admin_reaction_to_feedback_table',1),(52,'2026_10_08_000001_add_seller_channels_to_merchandise_table',1),(53,'2026_10_12_000001_add_super_admin_role_to_users',1),(54,'2026_10_12_000001_create_notifications_table',1),(55,'2026_10_12_000002_add_audio_path_to_contents_table',1),(56,'2026_10_12_000003_add_audio_url_to_contents_table',1),(57,'2026_10_12_000004_add_audio_artist_to_contents_table',1),(58,'2026_10_12_000005_add_homepage_presentation_to_contents_table',1),(59,'2026_10_12_000006_add_video_upload_to_contents_table',1),(60,'2026_10_12_000007_upgrade_audio_library',1),(61,'2026_10_16_000001_add_channel_and_topic_to_feedback_table',1),(62,'2026_10_17_000001_create_content_comments_table',1),(63,'2026_10_17_000002_add_threads_to_content_comments_table',1),(64,'2026_10_17_000003_add_edited_at_to_content_comments_table',1),(65,'2026_10_17_000004_create_search_histories_table',1),(66,'2026_10_17_000005_repair_users_id_auto_increment',1),(67,'2026_10_17_000006_repair_bigint_primary_ids_auto_increment',1),(68,'2026_10_17_000007_repair_missing_bigint_id_generators',1),(69,'2026_10_17_000008_create_content_comment_reactions_table',1),(70,'2026_10_19_000001_add_phone_to_users_and_create_security_questions',1),(71,'2026_10_19_000002_preserve_comments_when_user_is_deleted',1),(72,'2026_10_19_000003_add_submitter_deleted_at_to_feedback',1),(73,'2026_10_19_000004_add_linkedin_url_to_merchandise',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
DROP TABLE IF EXISTS `my_list`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `my_list` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `profile_id` bigint(20) unsigned NOT NULL,
  `content_id` bigint(20) unsigned NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `my_list_profile_id_content_id_unique` (`profile_id`,`content_id`),
  KEY `my_list_content_id_foreign` (`content_id`),
  KEY `my_list_profile_id_index` (`profile_id`),
  CONSTRAINT `my_list_content_id_foreign` FOREIGN KEY (`content_id`) REFERENCES `contents` (`id`) ON DELETE CASCADE,
  CONSTRAINT `my_list_profile_id_foreign` FOREIGN KEY (`profile_id`) REFERENCES `profiles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `my_list` DISABLE KEYS */;
/*!40000 ALTER TABLE `my_list` ENABLE KEYS */;
DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) unsigned NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`),
  KEY `notifications_owner_read_idx` (`notifiable_type`,`notifiable_id`,`read_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
DROP TABLE IF EXISTS `profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `profiles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `name` varchar(50) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `is_kid` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `avatar_url` varchar(255) DEFAULT NULL,
  `fandom_tags` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`fandom_tags`)),
  `is_kids` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `profiles_user_id_index` (`user_id`),
  CONSTRAINT `profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `profiles` DISABLE KEYS */;
/*!40000 ALTER TABLE `profiles` ENABLE KEYS */;
DROP TABLE IF EXISTS `ratings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ratings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `profile_id` bigint(20) unsigned DEFAULT NULL,
  `content_id` bigint(20) unsigned NOT NULL,
  `rating` tinyint(3) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `review` text DEFAULT NULL,
  `review_status` varchar(20) DEFAULT NULL,
  `review_moderation_note` text DEFAULT NULL,
  `admin_reply` text DEFAULT NULL,
  `admin_reaction` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ratings_user_id_content_id_unique` (`user_id`,`content_id`),
  KEY `ratings_content_id_index` (`content_id`),
  KEY `ratings_profile_id_foreign` (`profile_id`),
  KEY `ratings_review_status_index` (`review_status`),
  CONSTRAINT `ratings_content_id_foreign` FOREIGN KEY (`content_id`) REFERENCES `contents` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ratings_profile_id_foreign` FOREIGN KEY (`profile_id`) REFERENCES `profiles` (`id`) ON DELETE SET NULL,
  CONSTRAINT `ratings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `ratings` DISABLE KEYS */;
/*!40000 ALTER TABLE `ratings` ENABLE KEYS */;
DROP TABLE IF EXISTS `resources`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `resources` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `content_id` bigint(20) unsigned DEFAULT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `type` enum('wallpaper','fanart','fanfic','subtitle','theme','audio') NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_size_kb` int(10) unsigned NOT NULL,
  `thumbnail_path` varchar(255) DEFAULT NULL,
  `download_count` bigint(20) unsigned NOT NULL DEFAULT 0,
  `license` varchar(100) DEFAULT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `moderation_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `resources_slug_unique` (`slug`),
  KEY `resources_user_id_foreign` (`user_id`),
  KEY `resources_content_id_is_approved_index` (`content_id`,`is_approved`),
  KEY `resources_is_approved_index` (`is_approved`),
  CONSTRAINT `resources_content_id_foreign` FOREIGN KEY (`content_id`) REFERENCES `contents` (`id`) ON DELETE SET NULL,
  CONSTRAINT `resources_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `resources` DISABLE KEYS */;
/*!40000 ALTER TABLE `resources` ENABLE KEYS */;
DROP TABLE IF EXISTS `search_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `search_histories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `query` varchar(80) NOT NULL,
  `normalized_query` varchar(80) NOT NULL,
  `last_searched_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `search_histories_user_id_normalized_query_unique` (`user_id`,`normalized_query`),
  KEY `search_histories_user_id_last_searched_at_index` (`user_id`,`last_searched_at`),
  CONSTRAINT `search_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `search_histories` DISABLE KEYS */;
/*!40000 ALTER TABLE `search_histories` ENABLE KEYS */;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
DROP TABLE IF EXISTS `site_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `site_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(100) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `site_settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `site_settings` DISABLE KEYS */;
/*!40000 ALTER TABLE `site_settings` ENABLE KEYS */;
DROP TABLE IF EXISTS `tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tags` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `color` varchar(7) NOT NULL DEFAULT '#8b5cf6',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tags_name_unique` (`name`),
  UNIQUE KEY `tags_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `tags` DISABLE KEYS */;
/*!40000 ALTER TABLE `tags` ENABLE KEYS */;
DROP TABLE IF EXISTS `timeline_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `timeline_events` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `content_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `order_index` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `timeline_events_content_id_order_index_index` (`content_id`,`order_index`),
  CONSTRAINT `timeline_events_content_id_foreign` FOREIGN KEY (`content_id`) REFERENCES `contents` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `timeline_events` DISABLE KEYS */;
/*!40000 ALTER TABLE `timeline_events` ENABLE KEYS */;
DROP TABLE IF EXISTS `user_security_questions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_security_questions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `question_key` varchar(40) NOT NULL,
  `answer_hash` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_security_questions_user_id_question_key_unique` (`user_id`,`question_key`),
  CONSTRAINT `user_security_questions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `user_security_questions` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_security_questions` ENABLE KEYS */;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(25) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `password_changed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `role` enum('user','organizer','admin','super_admin') NOT NULL DEFAULT 'user',
  `banned_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_phone_unique` (`phone`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin','shayandeveloper01@gmail.com',NULL,'2026-10-19 14:17:24','$2y$12$J8ORpDx7mDT4tRGXFc84hevDKAfXT7gCCx3.BJCvGUu3tOcFW/1dC','2026-10-19 14:17:24',NULL,NULL,1,'super_admin',NULL,NULL,'2026-10-19 14:17:24','2026-10-19 14:17:24');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
DROP TABLE IF EXISTS `watch_progress`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `watch_progress` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `profile_id` bigint(20) unsigned NOT NULL,
  `content_id` bigint(20) unsigned NOT NULL,
  `progress_pct` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `watch_progress_profile_id_content_id_unique` (`profile_id`,`content_id`),
  KEY `watch_progress_content_id_foreign` (`content_id`),
  KEY `watch_progress_profile_id_updated_at_index` (`profile_id`,`updated_at`),
  CONSTRAINT `watch_progress_content_id_foreign` FOREIGN KEY (`content_id`) REFERENCES `contents` (`id`) ON DELETE CASCADE,
  CONSTRAINT `watch_progress_profile_id_foreign` FOREIGN KEY (`profile_id`) REFERENCES `profiles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `watch_progress` DISABLE KEYS */;
/*!40000 ALTER TABLE `watch_progress` ENABLE KEYS */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

