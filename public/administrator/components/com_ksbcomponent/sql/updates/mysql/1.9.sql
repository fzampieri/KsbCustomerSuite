ALTER TABLE `#__ksb_user_access_requests`
    ADD `auth0_user_id` VARCHAR(128) NULL AFTER `national_sales_manager_email`,
    ADD `auth0_tenant` VARCHAR(128) NULL AFTER `auth0_user_id`; 