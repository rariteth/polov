<?php

class m180827_091426_createIshopMessages1cTable extends CDbMigration
{
    protected $table = 'jos_ishop_messages_1c';

	public function safeUp()
	{
	    $sql = <<<EOT
CREATE TABLE IF NOT EXISTS `{$this->table}` (
  `guid` char(36) NOT NULL,
  `date` datetime NOT NULL,
  `order_guid` char(36) NOT NULL,
  `customer_guid` char(36) NOT NULL,
  `manager_guid` char(36) NOT NULL,
  `detail` text NOT NULL,
  `status` varchar(100) NOT NULL,
  `reciever` tinyint(4) NOT NULL DEFAULT '0',
  `read` varchar(10) NOT NULL DEFAULT '0',
  `userread` tinyint(4) NOT NULL DEFAULT '0',
  `in1c` tinyint(4) NOT NULL DEFAULT '1',
  `type` tinyint(4) NOT NULL DEFAULT '0',
  `manager_photo` varchar(100) NOT NULL,
  `manager_name` varchar(50) NOT NULL,
  `manager_phone` varchar(20) NOT NULL,
  `manager_position` varchar(50) NOT NULL,
  `reload` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Обновить заказ при получении такого сообщения',
  `predeffined_message` tinyint(4) NOT NULL DEFAULT '0',
  PRIMARY KEY (`guid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
EOT;
        $this->execute($sql);
	}

	public function safeDown()
	{
	    $this->dropTable($this->table);
	}
}