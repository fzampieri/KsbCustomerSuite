<?php
/**
 * @package    KsbComponent
 *
 * @author     grant <your@email.com>
 * @copyright  A copyright
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @link       http://your.url.com
 */

use Joomla\CMS\Table\Table;

defined('_JEXEC') or die;

/**
 * KsbComponent table.
 *
 * @package   KsbComponent
 * @since     1.0.0
 */
class TableKsbComponent extends Table {
    /**
     * Constructor
     *
     * @param JDatabaseDriver $db Database driver object.
     *
     * @since   1.0.0
     */
    public function __construct(JDatabaseDriver $db) {
        parent::__construct('#__KsbComponent_items', 'item_id', $db);
    }
}