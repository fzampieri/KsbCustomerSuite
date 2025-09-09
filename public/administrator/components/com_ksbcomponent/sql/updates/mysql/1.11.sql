CREATE TABLE IF NOT EXISTS `#__ksb_project_document` (
    `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `file_path` varchar(500) NOT NULL,
    `upload_date` datetime DEFAULT CURRENT_TIMESTAMP,
    `size` bigint(20) NOT NULL,
    `uploader_id` int(11) NOT NULL,
    `original_filename` varchar(255) NOT NULL,
    `project_id` int(11) NOT NULL,
    `item_id` varchar(255) NULL,
    `document_type` enum('rnc', 'general', 'testing', 'data_sheet', 'order_confirmation', 'spec_sheet') NOT NULL DEFAULT 'general',
    INDEX `idx_project_id` (`project_id`),
    INDEX `idx_item_id` (`item_id`),
    INDEX `idx_uploader_id` (`uploader_id`),
    INDEX `idx_document_type` (`document_type`)
);
