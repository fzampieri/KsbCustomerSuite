ALTER TABLE `#__miniorange_saml_role_mapping` ADD COLUMN `update_existing_users_role_without_removing_currunt` int(11) UNSIGNED NOT NULL;
ALTER TABLE `#__miniorange_saml_customer_details` ADD COLUMN `auto_sync_enable` varchar(255)  NOT NULL;
ALTER TABLE `#__miniorange_saml_customer_details` ADD COLUMN `metadata_url` varchar(255)  NOT NULL;
ALTER TABLE `#__miniorange_saml_customer_details` ADD COLUMN `metadata_check_timestamp` varchar(255)  NOT NULL;
ALTER TABLE `#__miniorange_saml_customer_details` ADD COLUMN `mdata_sync_interval` varchar(255)  NOT NULL;
CREATE TABLE `#__miniorange_saml_idp_attributes` (
`id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
`attributes` VARCHAR(4048) NOT NULL,
PRIMARY KEY (`id`)
) DEFAULT COLLATE=utf8_general_ci;
