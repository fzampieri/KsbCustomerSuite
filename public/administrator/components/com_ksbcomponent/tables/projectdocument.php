<?php
/**
 * @package     Joomla.Administrator
 * @subpackage  com_ksbcomponent
 *
 * @copyright   Copyright (C) 2022 - KSB, Inc.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */
// No direct access
use Joomla\CMS\Table\Table;

defined('_JEXEC') or die('Restricted access');

/**
 * ProjectDocument Table class
 *
 * @since  1.11.0
 */
class KsbComponentTableProjectDocument extends Table
{
    function __construct(&$db)
    {
        parent::__construct('#__ksb_project_document', 'id', $db);
    }

    function store($updateNulls = false) {
        // Validate document_type
        $allowedTypes = ['rnc', 'general', 'testing', 'data_sheet', 'order_confirmation', 'spec_sheet'];
        if (!in_array($this->document_type, $allowedTypes)) {
            throw new Exception("Invalid document_type. Must be one of: " . implode(', ', $allowedTypes));
        }

        // Validate required fields
        if (empty($this->file_path)) {
            throw new Exception("file_path is required");
        }
        if (empty($this->original_filename)) {
            throw new Exception("original_filename is required");
        }
        if (empty($this->project_id)) {
            throw new Exception("project_id is required");
        }
        if (empty($this->uploader_id)) {
            throw new Exception("uploader_id is required");
        }
        if (empty($this->size) || $this->size <= 0) {
            throw new Exception("size must be a positive number");
        }

        return parent::store($updateNulls);
    }
}
