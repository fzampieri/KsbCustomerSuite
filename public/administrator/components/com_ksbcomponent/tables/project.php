<?php
/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtprocessor
 *
 * @copyright   Copyright (C) 2022 - KSB, Inc.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */
// No direct access
use Joomla\CMS\Table\Table;

defined('_JEXEC') or die('Restricted access');

/**
 * Hello Table class
 *
 * @since  0.0.1
 */
class KsbComponentTableProject extends Table
{
    function __construct(&$db)
    {
        parent::__construct('#__ksb_project', 'id', $db);
    }

    private function allIdsAreUnique(array $objects): bool {
        $ids = array_map(fn($obj) => $obj->id, $objects);
        return count($ids) === count(array_unique($ids));
    }

    private function noOrphanItems(array $items): bool {
        $itemsIds = array_map(fn($item) => $item->id, $items);
        foreach ($items as $item) {
            if (isset($item->parentId) && !in_array($item->parentId, $itemsIds)) {
                return false;
            }
        }
        return true;
    }

    function store($updateNulls = false) {
        if (isset($this->items)) {
            $itemsArray = json_decode($this->items);
            if (!$this->allIdsAreUnique($itemsArray)) {
                throw new Exception("Duplicate ids found in items list");
            }
            if (!$this->noOrphanItems($itemsArray)) {
                throw new Exception("Item referencing nonexistent parentId. " . json_encode($itemsArray));
            }
            foreach ($itemsArray as $item) {
                if (isset($item->children)) {
                    throw new Exception("Field 'children' not allowed");
                }

                if (!isset($item->id)) {
                    throw new Exception("All items must have an id");
                }
                if (isset($item->netEach) && !is_int($item->netEach) && !is_float($item->netEach)) {
                    throw new Exception("netEach must be a number");
                }
                if (isset($item->quantity) && !is_int($item->quantity) && !is_float($item->quantity)) {
                    throw new Exception("quantity must be a number. Got {$item->quantity}");
                }
            }
        }
        return parent::store($updateNulls);
    }
}