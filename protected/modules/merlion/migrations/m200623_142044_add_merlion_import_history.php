<?php

class m200623_142044_add_merlion_import_history extends CDbMigration
{
  public function up()
  {
    $this->execute("CREATE TABLE `merlion_import` (
      `id` varchar(255) NOT NULL,
      `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      `update_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      `json_data` mediumtext NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");

    $this->execute("ALTER TABLE `merlion_import` ADD PRIMARY KEY (`id`)");
  }

  public function down()
  {
    echo "m200623_142044_add_merlion_import_history does not support migration down.\n";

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