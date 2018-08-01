<?php

class m180801_095127_addCategoryShowCheaper extends CDbMigration
{

	public function safeUp()
	{
	  $this->addColumn('{{product_category}}', 'show_cheaper', 'tinyint(1) NOT NULL');
	}

	public function safeDown()
	{
	  $this->dropColumn('{{product_category}}', 'show_cheaper');
	}
}