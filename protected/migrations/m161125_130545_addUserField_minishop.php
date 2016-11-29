<?php

class m161125_130545_addUserField_minishop extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE {{user}} ADD COLUMN `minishop_operator` tinyint(1) NOT NULL DEFAULT 0 AFTER `type`");
	}

	public function down()
	{
		$this->dropColumn('{{user}}', 'minishop_operator');
		return true;
	}
}