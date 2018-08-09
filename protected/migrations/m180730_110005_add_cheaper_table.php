<?php

class m180730_110005_add_cheaper_table extends CDbMigration
{
  protected $table = '{{buy_cheaper_request}}';

  public function safeUp()
  {
    $sql = "
    CREATE TABLE {$this->table} (`id` int(10) unsigned NOT NULL AUTO_INCREMENT,
    `phone` varchar(255) NOT NULL,
    `articul` varchar(255) NOT NULL,
    `content` text NOT NULL ,
    PRIMARY KEY (`id`)) ENGINE  = InnoDB DEFAULT CHARSET=utf8";
    $this->execute($sql);

    $this->insert('{{notification}}', [
      'index' => 'BuyCheaperRequestBackend',
      'name' => 'Нашли дешевле',
      'email' => '',
      'subject' => 'Нашли дешевле на сайте {projectName}',
      'view' => 'buyCheaperRequestBackend',
      'message' => '',
      'visible' => 0,
    ]);

    echo PHP_EOL . PHP_EOL . '!!! Настройте админский доступ!' . PHP_EOL . PHP_EOL;
  }

  public function safeDown()
  {
    $sql = "DELETE FROM {{notification}} WHERE `index` = 'BuyCheaperRequestBackend'";
    $this->execute($sql);

    $sql = "DROP TABLE IF EXISTS {$this->table}";
    $this->execute($sql);
  }
}