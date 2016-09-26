<?php

class m160923_124751_addYMarketName_ManufacturerWarranty extends CDbMigration
{
	public function safeUp()
	{
		$this->execute("ALTER TABLE {{product_category}} ADD `warranty` SMALLINT(1) NOT NULL DEFAULT 0 COMMENT 'Гарантия производителя' AFTER  `popular`;");

		$this->execute("ALTER TABLE  {{product_section}} ADD  `market_category` TEXT NOT NULL DEFAULT '' COMMENT 'Категория в ЯМаркете' AFTER `notice`;");
		$this->execute("ALTER TABLE  {{product_type}} ADD  `market_category` TEXT NOT NULL DEFAULT '' COMMENT 'Категория в ЯМаркете' AFTER `notice`;");
		$this->execute("ALTER TABLE  {{product_collection}} ADD  `market_category` TEXT NOT NULL DEFAULT '' COMMENT 'Категория в ЯМаркете' AFTER `notice`;");
	}

	public function safeDown()
	{
		$this->dropColumn('{{product_category}}', 'warranty');
		$this->dropColumn('{{product_section}}', 'market_category');
		$this->dropColumn('{{product_type}}', 'market_category');
		$this->dropColumn('{{product_collection}}', 'market_category');
		return true;
	}
}