INSERT IGNORE INTO `#__rsform_component_types` (`ComponentTypeId`, `ComponentTypeName`) VALUES (2787, 'rsfpsignature');

DELETE FROM `#__rsform_component_type_fields` WHERE `ComponentTypeId` = 2787;

INSERT IGNORE INTO `#__rsform_component_type_fields` (`ComponentTypeId`, `FieldName`, `FieldType`, `FieldValues`, `Ordering`) VALUES
(2787, 'NAME', 'textbox', '', 0),
(2787, 'CAPTION', 'textbox', '', 1),
(2787, 'ADDITIONALATTRIBUTES', 'textarea', '', 2),
(2787, 'DESCRIPTION', 'textarea', '', 3),
(2787, 'REQUIRED', 'select',  'NO\r\nYES', 4),
(2787, 'VALIDATIONMESSAGE', 'textarea', 'INVALIDINPUT', 5),
(2787, 'COMPONENTTYPE', 'hidden', '2787', 6);