<?php

class m180815_081954_add_collection_fields extends CDbMigration
{
	public function up()
	{
	  $this->execute("ALTER TABLE  `{{product_collection}}` ADD  `dump` TINYINT( 1 ) NULL DEFAULT  '1' COMMENT  'Товары в наличии'; AFTER  `warehouse_use`");
	  $this->execute("ALTER TABLE  `{{product_collection}}` ADD  `discontinued` TINYINT NOT NULL DEFAULT  '0' COMMENT  'Снято с производства';");
    $this->execute("ALTER TABLE  `{{product_collection}}` ADD  `without_products` TINYINT NOT NULL DEFAULT  '0' COMMENT  'Публикуется коллекция без ссылки (nevhodit)';");
    $this->execute("ALTER TABLE  `{{product_collection}}` ADD  `hide_prices` TINYINT NOT NULL DEFAULT  '0' COMMENT  'Не отображать цены на сайте';");
	}

	public function down()
	{
		echo "m180815_081954_add_collection_fields does not support migration down.\n";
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