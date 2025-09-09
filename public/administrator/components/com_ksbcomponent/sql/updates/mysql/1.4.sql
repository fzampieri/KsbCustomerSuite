ALTER TABLE `#__ksb_project`
    ADD `creator_id` varchar(64),
    ADD `last_modified_user_id` varchar(64),
    ADD `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    ADD `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

