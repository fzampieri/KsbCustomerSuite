CREATE TABLE IF NOT EXISTS `#__miniorange_saml_customer_details` (
`id` int(11) UNSIGNED NOT NULL,
`email` VARCHAR(64)  NOT NULL ,
`password` VARCHAR(255)  NOT NULL ,
`admin_phone` VARCHAR(24)  NOT NULL ,
`customer_key` VARCHAR(128)  NOT NULL ,
`customer_token` VARCHAR(128) NOT NULL,
`api_key` VARCHAR(128)  NOT NULL,
`licenseExpiry` TIMESTAMP NULL DEFAULT NULL,
`supportExpiry` TIMESTAMP NULL DEFAULT NULL,
`licensePlan` VARCHAR(64) NOT NULL,
`login_status` BOOLEAN NOT NULL,
`registration_status` VARCHAR(16) NOT NULL,
`status` VARCHAR(128) NOT NULL,
`new_registration`BOOLEAN NOT NULL,
`transaction_id` VARCHAR(16) NOT NULL,
`sml_lk` VARCHAR(128) NOT NULL,
`email_count` int(8),
`sms_count` int(8),
`enable_admin_login` BOOLEAN DEFAULT FALSE,
`custom_redirect_url` VARCHAR(512) NOT NULL,
`enable_page_restriction` BOOLEAN DEFAULT FALSE,
`in_cmp` VARCHAR(255) NOT NULL,
`miniorange_fifteen_days_before_lexp` tinyint default 0,
`miniorange_five_days_before_lexp` tinyint default 0,
`miniorange_after_lexp` tinyint default 0,
`miniorange_after_five_days_lexp` tinyint default 0,
`miniorange_lexp_notification_sent` tinyint default 0,
`auto_sync_enable`  VARCHAR(16) NOT NULL,
`metadata_url`  VARCHAR(255) NOT NULL,
`metadata_check_timestamp`  VARCHAR(255) NOT NULL,
`mdata_sync_interval`  VARCHAR(16) NOT NULL,
`enable_restrict_ips` int(1) NOT NULL,
`auotredirect_restrict_ips` text,
`trists` TEXT NOT NULL,
`usrlmt` int(11) NOT NULL,
`auto_send_email_time` TEXT,
PRIMARY KEY (`id`)
) DEFAULT COLLATE=utf8_general_ci;

CREATE TABLE IF NOT EXISTS `#__miniorange_saml_proxy_setup` (
`id` INT(11) UNSIGNED NOT NULL ,
`password` VARCHAR(255) NOT NULL ,
`proxy_host_name` VARCHAR(255) NOT NULL ,
`port_number` VARCHAR(32) NOT NULL ,
`username` VARCHAR(64) NOT NULL ,
PRIMARY KEY (`id`)
) DEFAULT COLLATE=utf8_general_ci;

CREATE TABLE IF NOT EXISTS `#__miniorange_saml_idp_attributes` (
`id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
`attributes` VARCHAR(4048) NOT NULL,
PRIMARY KEY (`id`)
) DEFAULT COLLATE=utf8_general_ci;

CREATE TABLE IF NOT EXISTS `#__miniorange_saml_config` (
`id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
`idp_entity_id` VARCHAR(255)  NOT NULL ,
`saml_request_sign` VARCHAR(32) NOT NULL,
`single_signon_service_url` VARCHAR(255)  NOT NULL ,
`binding` VARCHAR(32)  NOT NULL ,
`single_logout_url` VARCHAR(156)  NOT NULL ,
`name_id_format` VARCHAR(156) NOT NULL ,
`certificate` VARCHAR(4096)  NOT NULL ,
`enable_email` BOOLEAN NOT NULL,
`disable_update_existing_users_attribute` int(11) UNSIGNED NOT NULL ,
`username` VARCHAR(128)  NOT NULL,
`email` VARCHAR(128)  NOT NULL,
`first_name` VARCHAR(128)  NOT NULL,
`last_name` VARCHAR(128)  NOT NULL,
`grp` VARCHAR(255)  NOT NULL,
`sp_base_url` VARCHAR(255),
`sp_entity_id` VARCHAR(255),
`default_relay_state` VARCHAR(255),
`user_profile_attributes` text,
`page_restricted_urls` text,
`custom_auto_redirect_url` VARCHAR(4096),
`organization_name` VARCHAR(100) ,
`organization_display_name` VARCHAR(100) ,
`organization_url` VARCHAR(100),
`tech_per_name` VARCHAR(100) ,
`tech_email_add` VARCHAR(100) ,
`support_per_name` VARCHAR(100),
`support_email_add` VARCHAR(100),
`enable_manager_login` BOOLEAN DEFAULT FALSE,
`enable_admin_redirect` BOOLEAN DEFAULT FALSE,
`enable_redirect` BOOLEAN DEFAULT FALSE,
`email_error` VARCHAR(355),
`enable_do_not_auto_create_users` BOOLEAN DEFAULT FALSE,
`default_logout_redirect_url` VARCHAR(255),
PRIMARY KEY (`id`)
) DEFAULT COLLATE=utf8_general_ci;

CREATE TABLE IF NOT EXISTS `#__miniorange_saml_role_mapping` (
`id` int(11) UNSIGNED NOT NULL,
--`default_role` VARCHAR(255)  NOT NULL ,
`mapping_value_default` VARCHAR(255)  NOT NULL ,
--`role_mapping_count` int(11) UNSIGNED NOT NULL ,
--`mapping_memberof_attribute` VARCHAR(255)  NOT NULL ,
`role_mapping_key_value` VARCHAR(10240) NOT NULL,
`params` VARCHAR(255)  NOT NULL,
`enable_saml_role_mapping` int(11) UNSIGNED NOT NULL ,
`disable_existing_users_role_update` int(11) UNSIGNED NOT NULL ,
`update_existing_users_role_without_removing_currunt` int(11) UNSIGNED NOT NULL ,
`disable_create_users` int(11) UNSIGNED NOT NULL,
PRIMARY KEY (`id`)
) DEFAULT COLLATE=utf8_general_ci;

--CREATE TABLE IF NOT EXISTS `#__miniorange_saml_single_session` (
--`id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
--`user_id` int(11)  NOT NULL ,
--`cookieid` VARCHAR(255)  NOT NULL ,
--`expiry` int(20),
--PRIMARY KEY (`id`)
--) DEFAULT COLLATE=utf8_general_ci;

INSERT IGNORE INTO `#__miniorange_saml_proxy_setup`(`id`) values (1) ;
INSERT IGNORE INTO `#__miniorange_saml_customer_details`(`id`,`login_status`) values (1,0) ;
INSERT IGNORE INTO `#__miniorange_saml_config`(`id`,`enable_email`,`organization_name`,`organization_display_name`,`organization_url`,`tech_per_name`,`tech_email_add`,`support_per_name`,`support_email_add`,`binding`) values (1,true,'miniOrange','miniOrange','http://miniorange.com','miniOrange','joomlasupport@xecurify.com','miniOrange','joomlasupport@xecurify.com','HTTP-Redirect');
INSERT IGNORE INTO `#__miniorange_saml_role_mapping`(`id`,`mapping_value_default`) values (1,'memberOf');
