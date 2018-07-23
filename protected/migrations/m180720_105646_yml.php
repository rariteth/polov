<?php

class m180720_105646_yml extends CDbMigration
{
	// Use safeUp/safeDown to do migration with transaction
	public function safeUp()
	{
	  $this->addColumn('{{product_partition}}', 'is_export_yandex', 'int not null default 1');
	  $this->addColumn('{{product_category}}', 'is_export_yandex', 'int not null default 1');
	  $this->addColumn('{{product_collection}}', 'is_export_yandex', 'int not null default 1');
	  $this->addColumn('{{product_partition}}', 'market_category', 'text not null');
	}

	public function safeDown()
	{
	  $this->dropColumn('{{product_partition}}', 'is_export_yandex');
	  $this->dropColumn('{{product_category}}', 'is_export_yandex');
	  $this->dropColumn('{{product_collection}}', 'is_export_yandex');
	  $this->dropColumn('{{product_partition}}', 'market_category');
	}
}