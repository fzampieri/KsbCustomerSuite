CREATE TABLE IF NOT EXISTS `#__miniorange_saml_customer_details` (
`id` int(11) UNSIGNED NOT NULL,
`email` VARCHAR(255)  NOT NULL ,
`password` VARCHAR(255)  NOT NULL ,
`admin_phone` VARCHAR(255)  NOT NULL ,
`customer_key` VARCHAR(255)  NOT NULL ,
`customer_token` VARCHAR(255) NOT NULL,
`api_key` VARCHAR(255)  NOT NULL,
`login_status` BOOLEAN NOT NULL,
`registration_status` VARCHAR(255) NOT NULL,
`status` VARCHAR(255) NOT NULL,
`new_registration`BOOLEAN NOT NULL,
`transaction_id` VARCHAR(255) NOT NULL,
`sml_lk` VARCHAR(255) NOT NULL,
`email_count` int(11),
`sms_count` int(11),
`enable_admin_login` BOOLEAN DEFAULT FALSE,
`enable_redirect` BOOLEAN DEFAULT FALSE,
`enable_page_restriction` BOOLEAN DEFAULT FALSE,
PRIMARY KEY (`id`)
) DEFAULT COLLATE=utf8_general_ci;


CREATE TABLE IF NOT EXISTS `#__miniorange_saml_config` (
`id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
`idp_entity_id` VARCHAR(255)  NOT NULL ,
`saml_request_sign` VARCHAR(255) NOT NULL ,
`single_signon_service_url` VARCHAR(255)  NOT NULL ,
`binding` VARCHAR(255)  NOT NULL ,
`single_logout_url` VARCHAR(1024)  NOT NULL ,
`certificate` VARCHAR(4096)  NOT NULL ,
`enable_email` BOOLEAN NOT NULL,
`username` VARCHAR(255)  NOT NULL,
`email` VARCHAR(255)  NOT NULL,
`first_name` VARCHAR(255)  NOT NULL,
`last_name` VARCHAR(255)  NOT NULL,
`grp` VARCHAR(255)  NOT NULL,
`sp_base_url` VARCHAR(255),
`sp_entity_id` VARCHAR(255),
`user_profile_attributes` text,
`page_restricted_urls` text,
PRIMARY KEY (`id`)
) DEFAULT COLLATE=utf8_general_ci;

CREATE TABLE IF NOT EXISTS `#__miniorange_saml_role_mapping` (
`id` int(11) UNSIGNED NOT NULL,
`default_role` VARCHAR(255)  NOT NULL ,
`mapping_value_default` VARCHAR(255)  NOT NULL ,
`role_mapping_count` int(11) UNSIGNED NOT NULL ,
`mapping_memberof_attribute` VARCHAR(255)  NOT NULL ,
`role_mapping_key_value` VARCHAR(10240) NOT NULL,
`params` VARCHAR(255)  NOT NULL,
`enable_saml_role_mapping` int(11) UNSIGNED NOT NULL ,
`disable_existing_users_role_update` int(11) UNSIGNED NOT NULL ,
PRIMARY KEY (`id`)
) DEFAULT COLLATE=utf8_general_ci;

--CREATE TABLE IF NOT EXISTS `#__miniorange_saml_single_session` (
--`id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
--`user_id` int(11)  NOT NULL ,
--`cookieid` VARCHAR(255)  NOT NULL ,
--`expiry` int(20),
--PRIMARY KEY (`id`)
--) DEFAULT COLLATE=utf8_general_ci;

INSERT IGNORE INTO `#__miniorange_saml_customer_details`(`id`,`login_status`) values (1,0) ;
INSERT IGNORE INTO `#__miniorange_saml_config`(`id`,`enable_email`) values (1,true);
INSERT IGNORE INTO `#__miniorange_saml_role_mapping`(`id`,`mapping_value_default`) values (1,'memberOf');
