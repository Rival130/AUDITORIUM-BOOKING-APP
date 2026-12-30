-- Run once after importing/upgrading auditorium.sql. This migrates the
-- existing tbla_avizu table and keeps legacy announcements in place.

ALTER TABLE `tbla_avizu`
  ADD COLUMN `priority` enum('normal','important','urgent') NOT NULL DEFAULT 'normal' AFTER `user`;

UPDATE `tbla_avizu`
SET
  `priority` = CASE LOWER(TRIM(`status`))
    WHEN 'urgent' THEN 'urgent'
    WHEN 'importante' THEN 'important'
    WHEN 'important' THEN 'important'
    WHEN 'urgente' THEN 'urgent'
    ELSE 'normal'
  END,
  `status` = CASE
    WHEN LOWER(TRIM(`status`)) = 'draft' THEN 'draft'
    WHEN LOWER(TRIM(`status`)) = 'archived' THEN 'archived'
    WHEN LOWER(TRIM(`status`)) IN ('published', 'publicado', 'importante', 'important', 'normal', 'urgente', 'urgent') THEN 'published'
    ELSE 'draft'
  END;

UPDATE `tbla_avizu`
SET `status` = 'draft'
WHERE LOWER(`deskrisaun_avizu`) REGEXP 'mysqli_sql_exception|stack trace:|fatal error:';
