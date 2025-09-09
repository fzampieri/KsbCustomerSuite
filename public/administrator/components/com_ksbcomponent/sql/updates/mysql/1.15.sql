-- Add delay fields to ksb_project table
ALTER TABLE `#__ksb_project`
    ADD COLUMN `delay_reason` VARCHAR(50) NULL DEFAULT NULL COMMENT 'Reason for project delay',
    ADD COLUMN `delay_notes` TEXT NULL DEFAULT NULL COMMENT 'Additional notes about the delay';
