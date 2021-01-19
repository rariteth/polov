<?php

class m180905_160332_seo_search_synonym extends CDbMigration
{
	public function up()
	{
	  $this->createTable('{{seo_search_synonym}}', [
	    'id' => 'pk',
      'data' => 'mediumtext',
    ]);
	  $this->insert('{{seo_search_synonym}}', ['data' => '']);
	}

	public function down()
	{
		$this->dropTable('{{seo_search_synonym}}');
	}
}