<?php
/**
 * @package    RSForm Selector for YOOtheme Pro - System Plugin
 *
 * @author     Modern Designs <josh@joshgilson.com>
 * @copyright  Copyright (C) 2023 Modern Designs. All rights reserved.
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @link       https://moderndesigns.studio
 */

// No direct access to this file
defined('_JEXEC') or die();

use YOOtheme\Builder;
use YOOtheme\Path;

return [

	// Add builder elements
	'extend' => [

		Builder::class => function (Builder $builder) {
			$builder->addTypePath(Path::get('./element/*/element.json'));
		}

	]

];