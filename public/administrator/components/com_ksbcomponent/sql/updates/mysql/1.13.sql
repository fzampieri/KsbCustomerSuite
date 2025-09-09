-- Rename sales_person column to regional_manager in #__ksb_project table
ALTER TABLE `#__ksb_project` CHANGE `sales_person` `regional_manager` varchar(128);
