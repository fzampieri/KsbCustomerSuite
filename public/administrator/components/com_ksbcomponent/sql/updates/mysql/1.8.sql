CREATE TABLE IF NOT EXISTS `#__ksb_user_access_requests`
(
    `id`                        int(11)        NOT NULL PRIMARY KEY AUTO_INCREMENT,
    `first_name`                VARCHAR(64)    NOT NULL,
    `last_name`                 VARCHAR(64)    NOT NULL,
    `email`                     VARCHAR(128)   NOT NULL UNIQUE,
    `address`                   VARCHAR(255)   NOT NULL,
    `city`                      VARCHAR(64)    NOT NULL,
    `zip_code`                  VARCHAR(20)    NOT NULL,
    `state`                     VARCHAR(64)    NOT NULL,
    `county`                    VARCHAR(64)    NOT NULL,
    `telephone`                 VARCHAR(32)    NOT NULL,
    `region`                    VARCHAR(64)    NOT NULL,
    `application_type`          VARCHAR(64)    NOT NULL,
    `company_type`              VARCHAR(64)    NOT NULL,
    `regional_manager_email`    VARCHAR(128)   NOT NULL,
    `national_sales_manager_email` VARCHAR(128) NOT NULL,
    `approval_status`           VARCHAR(16)    NOT NULL DEFAULT 'pending',
    `approval_date`             DATETIME       NULL,
    `access_level`              VARCHAR(64)    NULL,
    `created_at`                DATETIME       DEFAULT CURRENT_TIMESTAMP,
    `updated_at`                DATETIME       DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE = InnoDB; 