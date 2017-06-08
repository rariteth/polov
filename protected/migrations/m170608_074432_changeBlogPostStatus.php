<?php

class m170608_074432_changeBlogPostStatus extends CDbMigration
{
	// Use safeUp/safeDown to do migration with transaction
	public function safeUp()
	{
		$this->update('{{blog_post}}', ['visible' => 10], 'visible = 1');
	}

	public function safeDown()
	{
	}
}