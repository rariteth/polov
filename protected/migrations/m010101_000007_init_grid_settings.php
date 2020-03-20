<?php

class m010101_000007_init_grid_settings extends CDbMigration
{
	public function up()
	{
    $this->execute("INSERT INTO `{{settings_grid}}` (`id`, `position`, `name`, `header`, `class`, `field_type`, `filter`, `visible`) VALUES (1, 10, 'id', '#', '', 'product', 0, 1);");
    $this->execute("INSERT INTO `{{settings_grid}}` (`id`, `position`, `name`, `header`, `class`, `field_type`, `filter`, `visible`) VALUES (11, 13, 'img', 'Фото', 'OnFlyEditField', '', 0, 1);");
    $this->execute("INSERT INTO `{{settings_grid}}` (`id`, `position`, `name`, `header`, `class`, `field_type`, `filter`, `visible`) VALUES (2, 15, 'position', '', 'OnFlyEditField', 'product', 0, 1);");
    $this->execute("INSERT INTO `{{settings_grid}}` (`id`, `position`, `name`, `header`, `class`, `field_type`, `filter`, `visible`) VALUES (3, 20, 'name', '', 'BEditColumn', 'product', 1, 1);");
    $this->execute("INSERT INTO `{{settings_grid}}` (`id`, `position`, `name`, `header`, `class`, `field_type`, `filter`, `visible`) VALUES (4, 40, 'price', '', 'OnFlyEditField', 'product', 0, 1);");
    $this->execute("INSERT INTO `{{settings_grid}}` (`id`, `position`, `name`, `header`, `class`, `field_type`, `filter`, `visible`) VALUES (5, 30, 'articul', '', 'BEditColumn', 'product', 1, 1);");
    $this->execute("INSERT INTO `{{settings_grid}}` (`id`, `position`, `name`, `header`, `class`, `field_type`, `filter`, `visible`) VALUES (6, 50, 'section_id', 'Раздел', 'BProductAssignmentColumn', 'assignment', 1, 1);");
    $this->execute("INSERT INTO `{{settings_grid}}` (`id`, `position`, `name`, `header`, `class`, `field_type`, `filter`, `visible`) VALUES (7, 70, 'type_id', 'Тип', 'BProductAssignmentColumn', 'assignment', 1, 1);");
    $this->execute("INSERT INTO `{{settings_grid}}` (`id`, `position`, `name`, `header`, `class`, `field_type`, `filter`, `visible`) VALUES (8, 90, 'visible', '', 'JToggleColumn', 'product', 1, 1);");
    $this->execute("INSERT INTO `{{settings_grid}}` (`id`, `position`, `name`, `header`, `class`, `field_type`, `filter`, `visible`) VALUES (9, 80, 'BProduct', 'Продукты', '', '', 0, 1);");
    $this->execute("INSERT INTO `{{settings_grid}}` (`id`, `position`, `name`, `header`, `class`, `field_type`, `filter`, `visible`) VALUES (10, 100, 'dump', 'Наличие', '', 'product', 1, 0);");
	}

	public function down()
	{
		echo "m010101_000007_init_grid_settings does not support migration down.\n";
		return false;
	}
}