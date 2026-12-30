-- Atualizasaun dadus ba versao ne'ebe uza `id_user` iha reserva.

ALTER TABLE `book`
  ADD COLUMN IF NOT EXISTS `id_user` int(11) DEFAULT NULL AFTER `id_event`;

ALTER TABLE `user`
  MODIFY `nivel` enum('admin','normal') NOT NULL DEFAULT 'normal';
