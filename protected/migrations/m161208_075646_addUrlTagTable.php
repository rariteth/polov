<?php

class m161208_075646_addUrlTagTable extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE {{tag}} ADD COLUMN `url` VARCHAR (255) NOT NULL AFTER  `name`");
	}

	public function down()
	{
		$this->dropColumn('{{tag}}', 'url');
	}
}