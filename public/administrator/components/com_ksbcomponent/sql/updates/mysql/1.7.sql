ALTER TABLE `#__ksb_project`
    ADD `last_refreshed_date` DATETIME DEFAULT (CURRENT_TIMESTAMP);


ALTER TABLE `#__ksb_project`
    DROP COLUMN `expiry`;

