<?php

class m180801_104936_updateUserProfile extends CDbMigration
{
  protected $table = '{{user_profile}}';

	public function safeUp()
	{
	  $this->addColumn($this->table, 'payment_notification_type', 'int(2) UNSIGNED NOT NULL');
	  $this->addColumn($this->table, 'delivery_notification_type', 'int(2) UNSIGNED NOT NULL');
	}

	public function safeDown()
	{
      $this->dropColumn($this->table, 'payment_notification_type');
      $this->dropColumn($this->table, 'delivery_notification_type');
	}
}