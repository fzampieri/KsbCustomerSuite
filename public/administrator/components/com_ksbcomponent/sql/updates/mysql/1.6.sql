ALTER TABLE `#__ksb_project`
    ADD `project_value` numeric(10,2) DEFAULT '0',
    ADD `expiry` DATETIME DEFAULT (CURRENT_TIMESTAMP + INTERVAL 90 DAY),
    ADD `project_lead_time_weeks` int(11);

