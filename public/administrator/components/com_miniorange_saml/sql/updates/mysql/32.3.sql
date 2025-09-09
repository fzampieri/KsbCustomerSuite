ALTER TABLE `#__miniorange_saml_customer_details` DROP COLUMN `enable_redirect`;
ALTER TABLE `#__miniorange_saml_customer_details` DROP COLUMN `email_error`;
ALTER TABLE `#__miniorange_saml_config` ADD COLUMN `enable_redirect` BOOLEAN DEFAULT FALSE;
ALTER TABLE `#__miniorange_saml_config` ADD COLUMN `email_error` VARCHAR(355);
ALTER TABLE `#__miniorange_saml_config` CHANGE `email` `email` VARCHAR(128) NOT NULL;
ALTER TABLE `#__miniorange_saml_config` CHANGE `username` `username` VARCHAR(128)  NOT NULL;
