CREATE TABLE `entries` (
  `id` int(100) NOT NULL,
  `competition_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `mobile_number` int(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `id_number` varchar(100) NOT NULL,
  `passport_number` varchar(100) NOT NULL,
  `province` varchar(100) NOT NULL,
  `opt_in` int(100) NOT NULL,
  `bp_number` int(100) NOT NULL,
  `timestamp` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `sent` int(100) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
