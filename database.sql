CREATE DATABASE IF NOT EXISTS chisomo_site CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE chisomo_site;

CREATE TABLE IF NOT EXISTS messages (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100) NOT NULL,
  topic      VARCHAR(80)  NOT NULL,
  contact    VARCHAR(100) NOT NULL DEFAULT '',
  message    TEXT         NOT NULL,
  ip_address VARCHAR(45)  NULL,
  is_read    TINYINT(1)   NOT NULL DEFAULT 0,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS gallery_items (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category   ENUM('events','media','engineering','community') NOT NULL,
  caption    VARCHAR(150) NOT NULL,
  image_path VARCHAR(255) NULL,          -- e.g. images/wedding.jpg ; NULL shows a placeholder
  sort_order INT NOT NULL DEFAULT 0,
  is_active  TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

INSERT INTO gallery_items (category, caption, sort_order) VALUES
('events','Wedding hosting',1),('events','Corporate event',2),('events','Brand launch',3),('events','Graduation ceremony',4),
('media','On air, radio',5),('media','TV hosting',6),('media','Voice-over session',7),
('engineering','Jenda-Mzimba Road',8),('engineering','Mzengeleza Spring Catchment',9),('engineering','Site supervision',10),
('community','Wheelchair donation',11),('community','Markets clean-up 2025',12),('community','Tree planting',13);
