-- Hollard catalog seed: insurance products (covers) and ticket categories.
-- Applied once when tbl_insuarance_category is empty (see const/seed.php).
-- Uses fixed IDs for stable foreign keys. Safe to re-run only via bootstrap guard.

INSERT INTO `tbl_insuarance_category` (`id`, `name`, `status`) VALUES
(1, 'Motor Insurance', 1),
(2, 'Life Assurance', 1),
(3, 'Health Insurance', 1),
(4, 'Property Insurance', 1),
(5, 'Travel Insurance', 1),
(6, 'Business Insurance', 1);

INSERT INTO `tbl_insuarance_sub_category` (`id`, `category`, `name`, `status`) VALUES
(1, 1, 'Third Party', 1),
(2, 1, 'Comprehensive', 1),
(3, 2, 'Term Life', 1),
(4, 2, 'Family Plan', 1),
(5, 3, 'Individual', 1),
(6, 3, 'Family', 1),
(7, 4, 'Home', 1),
(8, 4, 'Business Premises', 1),
(9, 5, 'Domestic', 1),
(10, 5, 'International', 1),
(11, 6, 'Liability', 1),
(12, 6, 'Asset Protection', 1);

INSERT INTO `tbl_insuarance_policy` (`id`, `name`, `category`, `sub_category`, `sum_assured`, `premium`, `tenture`, `status`) VALUES
(1, 'Motor Third Party Cover', 1, 1, 50000, 150, 12, 1),
(2, 'Motor Comprehensive Cover', 1, 2, 200000, 450, 12, 1),
(3, 'Term Life Cover', 2, 3, 100000, 120, 12, 1),
(4, 'Family Life Plan', 2, 4, 250000, 280, 12, 1),
(5, 'Individual Health Plan', 3, 5, 50000, 200, 12, 1),
(6, 'Family Health Plan', 3, 6, 100000, 380, 12, 1),
(7, 'Home Property Cover', 4, 7, 300000, 220, 12, 1),
(8, 'Business Premises Cover', 4, 8, 500000, 550, 12, 1),
(9, 'Domestic Travel Cover', 5, 9, 25000, 80, 6, 1),
(10, 'International Travel Cover', 5, 10, 50000, 180, 6, 1),
(11, 'Business Liability Cover', 6, 11, 200000, 350, 12, 1),
(12, 'Asset Protection Cover', 6, 12, 400000, 480, 12, 1);

INSERT INTO `tbl_ticket_categories` (`id`, `name`, `status`) VALUES
(1, 'Policy Inquiry', 1),
(2, 'Payment and Billing', 1),
(3, 'Claims Enquiry', 1),
(4, 'Technical Support', 1),
(5, 'General Enquiry', 1);
