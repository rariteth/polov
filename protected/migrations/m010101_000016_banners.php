<?php
Yii::import('backend.modules.product.modules.text.migrations.*');

class m010101_000016_submodules extends CDbMigration
{
	public function up()
	{
    $this->execute("INSERT INTO `{{banner}}` (`id`, `position`, `location`, `group`, `title`, `url`, `img`, `img_mobile`, `swf_w`, `swf_h`, `code`, `pagelist`, `pagelist_exc`, `new_window`, `visible`) VALUES
(1, 10, 'main_banner', 'full', 'Ротатор 1', '/', '', '', NULL, NULL, '<div style=\"background: #ccc;\">Текст на баннере</div>', '', '', 0, 1),
(2, 10, 'main_banner', 'full', 'Ротатор 2', '/', '', '', NULL, NULL, '<div style=\"background:  #fefefe\">Текст на баннере</div>', '', '', 0, 1)");

    $this->execute("INSERT INTO `{{banner_period}}` (`id`, `banner_id`, `position`, `name`, `date_from`, `date_to`) VALUES
(1, 1, 10, '', '2001-01-01 00:00:01', '2050-12-31 23:59:59'),
(2, 2, 10, '', '2001-01-01 00:00:01', '2050-12-31 23:59:59')");
	}

	public function down()
	{
		echo "m010101_000015_submodules does not support migration down.\n";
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