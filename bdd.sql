-- Gestion ddes comptes utilisateurs


CREATE TABLE `user` (
    `id_user` int(11) PRIMARY KEY NOT NULL AUTO_INCREMENT,
    `lastname` varchar(255) NOT NULL,
    `firstname` varchar(255) NOT NULL,
    `mail` varchar(255) NOT NULL,
    `password` varchar(255) NOT NULL,
    `salt` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `teacher` (
    `id_teacher` int(11) PRIMARY KEY NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `administrator` (
    `id_administrator` int(11) PRIMARY KEY NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



-- Tickets --
CREATE TABLE `reporting_type` (
    `id_type` int(11) PRIMARY KEY NOT NULL AUTO_INCREMENT,
    `label_type` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `ticket` (
  `id_ticket` int(11) PRIMARY KEY NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `id_type` int(11) NOT NULL,
  `classroom` varchar(255) NOT NULL,
  `reporting_date` date NOT NULL,
  `closing_date` date,
  `remark` varchar(1000),
  `priority` boolean DEFAULT false,
  `resolved` boolean DEFAULT false
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



ALTER TABLE `teacher`
    ADD CONSTRAINT `fk1_id_user` FOREIGN KEY (`id_teacher`) REFERENCES `user` (`id_user`);

ALTER TABLE `administrator`
    ADD CONSTRAINT `fk1_id_user2` FOREIGN KEY (`id_administrator`) REFERENCES `user` (`id_user`);

ALTER TABLE `ticket`
    ADD CONSTRAINT `fk1_id_type` FOREIGN KEY (`id_type`) REFERENCES `reporting_type` (`id_type`),
    ADD CONSTRAINT `fk2_id_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`);
