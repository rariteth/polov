<?php

class m161202_113334_addOrderField_operatorId extends CDbMigration
{
	public function up()
	{
		$this->execute("ALTER TABLE {{order}} ADD `operator_id` INTEGER(10) NOT NULL AFTER `user_id`");
	}

	public function down()
	{
		$this->dropColumn('{{order}}', 'operator_id');
		return true;
	}
}