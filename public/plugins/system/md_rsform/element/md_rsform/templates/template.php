<?php
/**
 * @package   RSForm Selector for YOOtheme Pro
 * @author    Modern Designs https://moderndesigns.studio
 * @copyright Copyright (C) Modern Designs
 * @license   GNU General Public License version 3, or later
 */

// no direct access
defined('_JEXEC') or die('Restricted access');

$el = $this->el('div', [

    'class' => [
        'uk-panel {@!style}',
        'uk-card uk-card-body uk-{style}',
        'tm-child-list [tm-child-list-{list_style}] [uk-link-{link_style}] {@is_list}',
    ],

]);

?>

<?= $el($props, $attrs) ?>
<div>
	<?php
	if (isset($props['rsform'])) {
		$output = "{rsform {$props['rsform']}";
		$firstFieldAdded = false;

		for ($i = 1; $i <= 6; $i++) {
			$fieldName = "fieldName{$i}";
			$fieldValue = "fieldValue{$i}";

			if (!empty($props[$fieldName]) && !empty($props[$fieldValue])) {
				if ($firstFieldAdded) {
					$output .= " ";
				}
				$output .= " {$props[$fieldName]}=\"{$props[$fieldValue]}\"";
				$firstFieldAdded = true;
			}
		}

		$output .= "}";
		echo $output;
	}
	?>
</div>
</div>

