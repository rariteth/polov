<?php

class m010101_000010_create_sitemap_menu extends CDbMigration
{
  public function up()
  {
    $this->execute("INSERT INTO `{{menu}}` (`name`, `sysname`, `url`, `visible`) VALUES ('Верхнее меню', 'top', '', 1)");
    $this->execute("INSERT INTO `{{menu}}` (`name`, `sysname`, `url`, `visible`) VALUES ('Нижнее меню', 'bottom', '', 1)");
    $this->execute("INSERT INTO `{{menu}}` (`name`, `sysname`, `url`, `visible`) VALUES ('Карта сайта', 'site_map', '', 1)");

    $this->execute("INSERT INTO `{{menu_custom_item}}` (`id`, `name`, `url`, `visible`) VALUES
      (1, 'О компании', '/', 1),
      (2, 'Доставка', '/', 1),
      (3, 'Оплата', '/', 1);");

    $this->execute("INSERT INTO `{{menu_item}}` (`id`, `menu_id`, `item_id`, `type`, `frontend_model`, `position`, `img`, `css_class`) VALUES
      (1, 1, 1, 'BFrontendCustomMenuItem', 'CustomMenuItem', 10, '', ''),
      (2, 1, 2, 'BFrontendCustomMenuItem', 'CustomMenuItem', 10, '', ''),
      (3, 1, 3, 'BFrontendCustomMenuItem', 'CustomMenuItem', 10, '', '');");
  }

  public function down()
  {
    echo "m010101_000010_create_sitemap_menu does not support migration down.\n";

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