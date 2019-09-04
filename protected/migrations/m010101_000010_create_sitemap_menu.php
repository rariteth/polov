<?php

class m010101_000010_create_sitemap_menu extends CDbMigration
{
  public function up()
  {
    $this->execute("INSERT INTO `{{menu}}` (`name`, `sysname`, `url`, `visible`) VALUES ('Верхнее меню', 'top', '', 1)");
    $this->execute("INSERT INTO `{{menu}}` (`name`, `sysname`, `url`, `visible`) VALUES ('Нижнее меню', 'bottom', '', 1)");
    $this->execute("INSERT INTO `{{menu}}` (`name`, `sysname`, `url`, `visible`) VALUES ('Карта сайта', 'site_map', '', 1)");

    $this->execute("INSERT INTO `{{menu_item}}` (`id`, `menu_id`, `item_id`, `type`, `frontend_model`, `position`, `img`, `css_class`) VALUES
        (1, 1, 4, 'BFrontendMenu', 'Menu', 10, '', ''),
        (2, 1, 5, 'BFrontendMenu', 'Menu', 10, '', ''),
        (3, 1, 6, 'BFrontendMenu', 'Menu', 10, '', '')");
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