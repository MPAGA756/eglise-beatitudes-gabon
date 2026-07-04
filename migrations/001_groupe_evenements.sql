-- ============================================================
--  MIGRATION : Événements de groupe (Réalités d'Alliance)
--  À exécuter une fois sur la base "beatitudes" (phpMyAdmin,
--  ligne de commande mysql, ou interface Aiven en production)
-- ============================================================

-- La table groupes_priere est actuellement en MyISAM, qui ne supporte
-- pas les clés étrangères. On la convertit en InnoDB (plus robuste,
-- gère les transactions) avant de créer la table liée.
ALTER TABLE `groupes_priere` ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `groupe_evenements` (
  `id` int NOT NULL AUTO_INCREMENT,
  `groupe_id` int NOT NULL,
  `titre` varchar(255) NOT NULL,
  `date_evenement` date NOT NULL,
  `lieu` varchar(255) DEFAULT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL,
  `date_ajout` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_groupe_id` (`groupe_id`),
  CONSTRAINT `fk_groupe_evenements_groupe`
    FOREIGN KEY (`groupe_id`) REFERENCES `groupes_priere` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

