-- Add spec_sheet document type to existing installations
ALTER TABLE `#__ksb_project_document` 
MODIFY COLUMN `document_type` enum('rnc', 'general', 'testing', 'data_sheet', 'order_confirmation', 'spec_sheet') NOT NULL DEFAULT 'general';
