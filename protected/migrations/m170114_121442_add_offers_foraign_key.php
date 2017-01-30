<?php

class m170114_121442_add_offers_foraign_key extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE `{{product_offer_param}}` ADD FOREIGN KEY (`param_id`) REFERENCES `{{product_param_name}}` ( `id` ) ON DELETE CASCADE ON UPDATE CASCADE");
    $this->execute("set foreign_key_checks=0");
    $this->execute("ALTER TABLE  `{{product_offer}}` ADD FOREIGN KEY (  `product_id` ) REFERENCES `{{product}}` (`id` ) ON DELETE CASCADE ON UPDATE CASCADE");
    $this->execute("set foreign_key_checks=1");
	}

	public function down()
	{
		echo "m170114_121442_add_offers_foraign_key does not support migration down.\n";
		return false;
	}

	/*
	// Use safeUp/safeDown to do migration with transaction
	public function safeUp()
	{
	}

	public function safeDown()
	{
	}
	*/
}