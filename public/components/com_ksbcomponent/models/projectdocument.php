<?php
/**
 * @package    KsbComponent
 *
 * @author     grant <your@email.com>
 * @copyright  A copyright
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @link       http://your.url.com
 */

use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\CMS\Table\Table;

defined('_JEXEC') or die;

/**
 * ProjectDocument model.
 *
 * @package   KsbComponent
 * @since     1.11.0
 */
class KsbComponentModelProjectDocument extends BaseDatabaseModel {
    /**
     * @var Table
     */
    private Table $projectDocumentTable;

    public function __construct($config = array()) {
        parent::__construct($config);
        $this->projectDocumentTable = $this->_createTable("ProjectDocument", "KsbComponentTable");
    }

    /**
     * Create a new project document record
     * 
     * @param array $data Document data
     * @return bool True on success
     * @throws Exception On error
     */
    public function createProjectDocument($data) {
        $this->projectDocumentTable->bind($data);
        $result = $this->projectDocumentTable->store();
        
        if (!$result) {
            throw new Exception("Failed to create project document: " . $this->projectDocumentTable->getError());
        }
        
        return true;
    }

    /**
     * Get project documents by project ID
     * 
     * @param int $projectId
     * @return array Array of project documents
     */
    public function getProjectDocuments($projectId) {
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        
        $query->select('*')
              ->from($db->quoteName('#__ksb_project_document'))
              ->where($db->quoteName('project_id') . ' = ' . $db->quote($projectId))
              ->order('upload_date DESC');
        
        $db->setQuery($query);
        return $db->loadObjectList();
    }

    /**
     * Get a specific project document by ID
     * 
     * @param int $id Document ID
     * @return object|null Project document object or null if not found
     */
    public function getProjectDocument($id) {
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        
        $query->select('*')
              ->from($db->quoteName('#__ksb_project_document'))
              ->where($db->quoteName('id') . ' = ' . $db->quote($id));
        
        $db->setQuery($query);
        return $db->loadObject();
    }

    /**
     * Delete project documents by project ID
     * 
     * @param int $projectId
     * @return bool True on success
     */
    public function deleteProjectDocuments($projectId) {
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        
        $query->delete($db->quoteName('#__ksb_project_document'))
              ->where($db->quoteName('project_id') . ' = ' . $db->quote($projectId));
        
        $db->setQuery($query);
        return $db->execute();
    }

    /**
     * Delete a specific project document
     * 
     * @param int $id Document ID
     * @return bool True on success
     */
    public function deleteProjectDocument($id) {
        $this->projectDocumentTable->load($id);
        return $this->projectDocumentTable->delete($id);
    }
}
