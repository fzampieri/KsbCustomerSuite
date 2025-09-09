CREATE TABLE IF NOT EXISTS `#__ksb_project`
(
    `id`        int(11)        NOT NULL PRIMARY KEY AUTO_INCREMENT,
    project_name VARCHAR(255),
    estimated_order_date DATE,
    application_type VARCHAR(64),
    existing_brand VARCHAR(64),
    project_type VARCHAR(64),
    end_user_name VARCHAR(64),
    project_phase VARCHAR(64),
    items json
);

CREATE TABLE IF NOT EXISTS `#__ksb_api_token`
(
    `id`        int(11)        NOT NULL PRIMARY KEY AUTO_INCREMENT,
    `api_name` VARCHAR(64)  NOT NULL UNIQUE,
    `token`    VARCHAR(255) NOT NULL,
    `expiry`   DATETIME     NOT NULL
);

ALTER TABLE `#__ksb_project` ADD `project_xml` LONGTEXT;
