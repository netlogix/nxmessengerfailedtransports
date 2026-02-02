# Define table and fields since it has no TCA
CREATE TABLE `sys_messenger_messages_failed` (
    id int(11) unsigned NOT NULL auto_increment,
    body longtext NOT NULL,
    headers longtext NOT NULL,
    queue_name varchar(190) NOT NULL,
    created_at datetime NOT NULL,
    available_at datetime NOT NULL,
    delivered_at datetime DEFAULT NULL,
    PRIMARY KEY (id),
    KEY queue_name (queue_name),
    KEY available_at (available_at),
    KEY delivered_at (delivered_at)
) ENGINE = InnoDB;
