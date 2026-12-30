-- Atualizasaun dadus ba versao ne'ebe uza `id_user` iha reserva.

ALTER TABLE `book`
  ADD COLUMN IF NOT EXISTS `id_user` int(11) DEFAULT NULL AFTER `id_event`;

ALTER TABLE `user`
  MODIFY `nivel` enum('admin','normal') NOT NULL DEFAULT 'normal';

CREATE TABLE IF NOT EXISTS `tbla_avizu` (
  `id_avizu` int(11) NOT NULL AUTO_INCREMENT,
  `loron` varchar(50) NOT NULL,
  `titulu_avizu` varchar(500) NOT NULL,
  `deskrisaun_avizu` text NOT NULL,
  `data_publika` date NOT NULL,
  `user` varchar(255) NOT NULL,
  `priority` enum('normal','important','urgent') NOT NULL DEFAULT 'normal',
  `status` varchar(100) NOT NULL,
  PRIMARY KEY (`id_avizu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
