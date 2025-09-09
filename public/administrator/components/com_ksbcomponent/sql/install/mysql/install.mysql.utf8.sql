CREATE TABLE IF NOT EXISTS `#__ksb_inquiry_form`
(
    `inquiry_no`        int(11)        NOT NULL PRIMARY KEY AUTO_INCREMENT,
    `date`              DATE           NOT NULL,
    `company`           VARCHAR(64)    NOT NULL,
    `contact`           VARCHAR(64)    NOT NULL,
    `email`             VARCHAR(64)    NOT NULL,
    `phone`             VARCHAR(64)    NOT NULL,
    `subject`           VARCHAR(64)    NOT NULL,
    `ksb_group`         VARCHAR(64)    NOT NULL,
    `department`        VARCHAR(64)    NOT NULL,
    `notes`             VARCHAR(10000) NULL,
    `responsible_party` VARCHAR(64)    NULL,
    `followup_date`     DATE           NULL,
    `status`            VARCHAR(8)     NOT NULL,
    `resolution_date`   DATE           NOT NULL,
    `cost`              VARCHAR(32)    NULL
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `#__ksb_project`
(
    id                      int auto_increment
        primary key,
    project_name            varchar(255)                             null,
    estimated_order_date    date                                     null,
    application_type        varchar(64)                              null,
    existing_brand          varchar(64)                              null,
    project_type            varchar(64)                              null,
    end_user_name           varchar(64)                              null,
    project_phase           varchar(64)                              null,
    items                   json                                     null,
    project_xml             longtext                                 null,
    status                  varchar(64)                              null,
    creator_id              varchar(64)                              null,
    last_modified_user_id   varchar(64)                              null,
    created_at              datetime       default CURRENT_TIMESTAMP null,
    updated_at              datetime       default CURRENT_TIMESTAMP null on update CURRENT_TIMESTAMP,
    win_probability         varchar(64)                              null,
    is_test_project         tinyint(1)                               null,
    bid_date                date                                     null,
    engineer_name           varchar(128)                             null,
    basis_of_design         tinyint(1)                               null,
    industry_type           varchar(128)                             null,
    sales_person            varchar(128)                             null,
    shipping_address        varchar(128)                             null,
    shipping_city           varchar(128)                             null,
    shipping_state          varchar(64)                              null,
    shipping_zip            varchar(20)                              null,
    shipping_contact_name   varchar(128)                             null,
    shipping_phone          varchar(32)                              null,
    notes                   varchar(8000)                            null,
    project_lead_time_weeks int                                      null,
    project_value           decimal(10, 2) default 0.00              null,
    last_refreshed_date     datetime       default (now())           null
) AUTO_INCREMENT = 100;



CREATE TABLE IF NOT EXISTS `#__ksb_api_token`
(
    `id`        int(11)        NOT NULL PRIMARY KEY AUTO_INCREMENT,
    `api_name` VARCHAR(64)  NOT NULL UNIQUE,
    `token`    VARCHAR(255) NOT NULL,
    `expiry`   DATETIME     NOT NULL
)
