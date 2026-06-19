CREATE TABLE IF NOT EXISTS `tbl_modules` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `module_key` varchar(50) NOT NULL,
  `module_name` varchar(100) NOT NULL,
  `icon` varchar(50) DEFAULT 'fa-cube',
  `sort_order` int(3) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `admin_access` tinyint(1) NOT NULL DEFAULT 1,
  `staff_access` tinyint(1) NOT NULL DEFAULT 0,
  `user_access` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `module_key` (`module_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tbl_modules` (`module_key`, `module_name`, `icon`, `sort_order`, `status`, `admin_access`, `staff_access`, `user_access`) VALUES
('dashboard', 'Dashboard', 'fa-location-arrow', 1, 1, 1, 1, 1),
('categories', 'Product Categories', 'fa-folder', 2, 1, 1, 1, 0),
('sub_categories', 'Sub-Categories', 'fa-bookmark', 3, 1, 1, 1, 0),
('ticket_categories', 'Ticket Categories', 'fa-comments', 4, 1, 1, 1, 0),
('policies', 'Insurance Products', 'fa-life-ring', 5, 1, 1, 1, 1),
('staff', 'Staff', 'fa-user-group', 6, 1, 1, 0, 0),
('users', 'Users', 'fa-users', 7, 1, 1, 1, 0),
('applications', 'Policyholders', 'fa-person', 8, 1, 1, 1, 1),
('tickets', 'Support Tickets', 'fa-file-lines', 9, 1, 1, 1, 1),
('reports', 'Reports', 'fa-chart-simple', 10, 1, 1, 0, 0),
('claims', 'Claims', 'fa-file-invoice', 11, 0, 1, 1, 1)
ON DUPLICATE KEY UPDATE module_name = VALUES(module_name);

UPDATE `tbl_organization` SET `currency` = 'GHS', `country` = 'Ghana', `timezone` = 'Africa/Accra' WHERE `currency` IN ('Tsh', 'TZS', 'TSH') OR `country` = '' OR `timezone` = 'Africa/Dar_es_Salaam';
