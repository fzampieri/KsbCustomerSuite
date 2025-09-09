<?php // $file = /var/www/html/plugins/system/md_rsform/element/md_rsform/element.json

return [
  '@import' => $filter->apply('path', './element.php', $file), 
  'name' => 'md_rsform', 
  'title' => 'RSForm Selector', 
  'group' => 'Modern Designs', 
  'icon' => $filter->apply('url', 'images/icon.svg', $file), 
  'iconSmall' => $filter->apply('url', 'images/icon-small.svg', $file), 
  'element' => true, 
  'container' => true, 
  'width' => 500, 
  'templates' => [
    'render' => $filter->apply('path', './templates/template.php', $file), 
    'content' => $filter->apply('path', './templates/content.php', $file)
  ], 
  'defaults' => [
    'rsform' => 'Select an RSForm'
  ], 
  'fields' => [
    'rsform' => [
      'label' => 'RSForm', 
      'description' => 'Select an RSForm', 
      'type' => 'select', 
      'options' => [
        'RSFormPro example (1)' => 1, 
        'RSFormPro Multipage example (2)' => 2, 
        'nto-request (3)' => 3, 
        'Request for Print Materials (4)' => 4, 
        'Request to Borrow Tradeshow Equipment (5)' => 5, 
        'Request for Cost-Sharing of Tradeshow Booth (6)' => 6, 
        'Request for Cost-Sharing of Advertising (7)' => 7, 
        'Failure Report Form (Testing Stage) (8)' => 8, 
        'start-up-form (9)' => 9, 
        'feedback-form (11)' => 11, 
        'Feature Rating (12)' => 12
      ], 
      'attrs' => [
        'id' => 'rsFormId'
      ]
    ], 
    'field1' => [
      'label' => 'Pre-Filled Fields #1', 
      'description' => 'Pre-fill your fields from the syntax and your form will load with the specified values.', 
      'type' => 'checkbox', 
      'source' => true
    ], 
    'fieldName1' => [
      'label' => 'Field Name #1', 
      'description' => 'Field Name is the exact name of your field, case sensitive.', 
      'type' => 'text', 
      'source' => true, 
      'enable' => 'field1', 
      'show' => 'field1'
    ], 
    'fieldValue1' => [
      'label' => 'Field Value #1', 
      'description' => 'Field Value is the desired value you want to pre-fill your Field Name', 
      'type' => 'text', 
      'source' => true, 
      'enable' => 'field1', 
      'show' => 'field1'
    ], 
    'field2' => [
      'label' => 'Pre-Filled Fields #2', 
      'description' => 'Pre-fill your fields from the syntax and your form will load with the specified values.', 
      'type' => 'checkbox', 
      'source' => true
    ], 
    'fieldName2' => [
      'label' => 'Field Name #2', 
      'description' => 'Field Name is the exact name of your field, case sensitive.', 
      'type' => 'text', 
      'source' => true, 
      'enable' => 'field2', 
      'show' => 'field2'
    ], 
    'fieldValue2' => [
      'label' => 'Field Value #2', 
      'description' => 'Field Value is the desired value you want to pre-fill your Field Name', 
      'type' => 'text', 
      'source' => true, 
      'enable' => 'field2', 
      'show' => 'field2'
    ], 
    'field3' => [
      'label' => 'Pre-Filled Fields #3', 
      'description' => 'Pre-fill your fields from the syntax and your form will load with the specified values.', 
      'type' => 'checkbox', 
      'source' => true
    ], 
    'fieldName3' => [
      'label' => 'Field Name #3', 
      'description' => 'Field Name is the exact name of your field, case sensitive.', 
      'type' => 'text', 
      'source' => true, 
      'enable' => 'field3', 
      'show' => 'field3'
    ], 
    'fieldValue3' => [
      'label' => 'Field Value #3', 
      'description' => 'Field Value is the desired value you want to pre-fill your Field Name', 
      'type' => 'text', 
      'source' => true, 
      'enable' => 'field3', 
      'show' => 'field3'
    ], 
    'field4' => [
      'label' => 'Pre-Filled Fields #4', 
      'description' => 'Pre-fill your fields from the syntax and your form will load with the specified values.', 
      'type' => 'checkbox', 
      'source' => true
    ], 
    'fieldName4' => [
      'label' => 'Field Name #4', 
      'description' => 'Field Name is the exact name of your field, case sensitive.', 
      'type' => 'text', 
      'source' => true, 
      'enable' => 'field4', 
      'show' => 'field4'
    ], 
    'fieldValue4' => [
      'label' => 'Field Value #4', 
      'description' => 'Field Value is the desired value you want to pre-fill your Field Name', 
      'type' => 'text', 
      'source' => true, 
      'enable' => 'field4', 
      'show' => 'field4'
    ], 
    'field5' => [
      'label' => 'Pre-Filled Fields #5', 
      'description' => 'Pre-fill your fields from the syntax and your form will load with the specified values.', 
      'type' => 'checkbox', 
      'source' => true
    ], 
    'fieldName5' => [
      'label' => 'Field Name #5', 
      'description' => 'Field Name is the exact name of your field, case sensitive.', 
      'type' => 'text', 
      'source' => true, 
      'enable' => 'field5', 
      'show' => 'field5'
    ], 
    'fieldValue5' => [
      'label' => 'Field Value #5', 
      'description' => 'Field Value is the desired value you want to pre-fill your Field Name', 
      'type' => 'text', 
      'source' => true, 
      'enable' => 'field5', 
      'show' => 'field5'
    ], 
    'field6' => [
      'label' => 'Pre-Filled Fields #6', 
      'description' => 'Pre-fill your fields from the syntax and your form will load with the specified values.', 
      'type' => 'checkbox', 
      'source' => true
    ], 
    'fieldName6' => [
      'label' => 'Field Name #6', 
      'description' => 'Field Name is the exact name of your field, case sensitive.', 
      'type' => 'text', 
      'source' => true, 
      'enable' => 'field6', 
      'show' => 'field6'
    ], 
    'fieldValue6' => [
      'label' => 'Field Value #6', 
      'description' => 'Field Value is the desired value you want to pre-fill your Field Name', 
      'type' => 'text', 
      'source' => true, 
      'enable' => 'field6', 
      'show' => 'field6'
    ], 
    'style' => [
      'type' => 'select', 
      'label' => 'Style', 
      'description' => 'Select a panel style.', 
      'options' => [
        'None' => '', 
        'Card Default' => 'card-default', 
        'Card Primary' => 'card-primary', 
        'Card Secondary' => 'card-secondary', 
        'Card Hover' => 'card-hover'
      ]
    ], 
    'position' => $config->get('builder.position'), 
    'position_left' => $config->get('builder.position_left'), 
    'position_right' => $config->get('builder.position_right'), 
    'position_top' => $config->get('builder.position_top'), 
    'position_bottom' => $config->get('builder.position_bottom'), 
    'position_z_index' => $config->get('builder.position_z_index'), 
    'margin' => $config->get('builder.margin'), 
    'margin_remove_top' => $config->get('builder.margin_remove_top'), 
    'margin_remove_bottom' => $config->get('builder.margin_remove_bottom'), 
    'maxwidth' => $config->get('builder.maxwidth'), 
    'maxwidth_breakpoint' => $config->get('builder.maxwidth_breakpoint'), 
    'block_align' => $config->get('builder.block_align'), 
    'block_align_breakpoint' => $config->get('builder.block_align_breakpoint'), 
    'block_align_fallback' => $config->get('builder.block_align_fallback'), 
    'text_align' => $config->get('builder.text_align'), 
    'text_align_breakpoint' => $config->get('builder.text_align_breakpoint'), 
    'text_align_fallback' => $config->get('builder.text_align_fallback'), 
    'animation' => $config->get('builder.animation'), 
    '_parallax_button' => $config->get('builder._parallax_button'), 
    'visibility' => $config->get('builder.visibility'), 
    'name' => $config->get('builder.name'), 
    'status' => $config->get('builder.status'), 
    'source' => $config->get('builder.source'), 
    'id' => $config->get('builder.id'), 
    'class' => $config->get('builder.cls'), 
    'attributes' => $config->get('builder.attrs'), 
    'css' => [
      'label' => 'CSS', 
      'description' => 'Enter your own custom CSS. The following selectors will be prefixed automatically for this element: <code>.el-element</code>, <code>.el-item</code>, <code>.el-content</code>', 
      'type' => 'editor', 
      'editor' => 'code', 
      'mode' => 'css', 
      'attrs' => [
        'debounce' => 500
      ]
    ]
  ], 
  'fieldset' => [
    'default' => [
      'type' => 'tabs', 
      'fields' => [[
          'title' => 'Setup', 
          'fields' => [[
              'label' => 'RSForm Selector', 
              'description' => '<div class="uk-button uk-button-primary uk-float-right uk-margin-small-right" onclick="window.open(\'index.php?option=com_rsform&view=forms&layout=edit&formId=\'+document.querySelector(\'#rsFormId\').value)">Edit Selected Form</div><br><br><p><span class="uk-margin-small-right uk-icon" uk-icon="info"></span>You must install and activate the <a class="uk-button uk-button-link" href="https://www.rsjoomla.com/downloads/download/from-membership/82796.html?path=203%7Cplg_content.zip" target="_blank">RSForm Content Plugin<a/>.</p>', 
              'type' => 'group', 
              'divider' => true, 
              'source' => true, 
              'fields' => ['rsform']
            ], [
              'label' => 'Pre-Filled Fields', 
              'description' => '<br /><div>
		<p><strong>Note:</strong> when pre-filling, depending on the field you need to take into consideration:</p>
		<ul>
			<li>textboxes, textareas - simply add the desired value</li>
			<li>radio, dropdown - the value you add has to actually exist in your field</li>
			<li>checkboxes or multiple dropdowns - besides using existing values, when selecting multiple values, you\'ll have to separately specify their values one at a time as in the above screenshot</li>
		</ul>
	</div>', 
              'type' => 'group', 
              'divider' => true, 
              'fields' => ['field1', 'fieldName1', 'fieldValue1', 'field2', 'fieldName2', 'fieldValue2', 'field3', 'fieldName3', 'fieldValue3', 'field4', 'fieldName4', 'fieldValue4', 'field5', 'fieldName5', 'fieldValue5', 'field6', 'fieldName6', 'fieldValue6']
            ]]
        ], [
          'title' => 'Settings', 
          'fields' => [[
              'label' => 'General', 
              'type' => 'group', 
              'fields' => ['style', 'position', 'position_left', 'position_right', 'position_top', 'position_bottom', 'position_z_index', 'margin', 'margin_remove_top', 'margin_remove_bottom', 'maxwidth', 'maxwidth_breakpoint', 'block_align', 'block_align_breakpoint', 'block_align_fallback', 'text_align', 'text_align_breakpoint', 'text_align_fallback', 'animation', '_parallax_button', 'visibility']
            ]]
        ], $config->get('builder.advanced')]
    ]
  ]
];
