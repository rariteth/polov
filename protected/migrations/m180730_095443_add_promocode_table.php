<?php

class m180730_095443_add_promocode_table extends CDbMigration
{
  protected $table = '{{promo_code_request}}';

  public function safeUp()
  {
    $sql = "
    CREATE TABLE {$this->table} (`id` int(10) unsigned NOT NULL AUTO_INCREMENT,
    `name` varchar(255) NOT NULL,
    `phone` varchar(255) NOT NULL,
    `email` varchar(255) NOT NULL,
    `content` text NOT NULL ,
    PRIMARY KEY (`id`)) ENGINE  = InnoDB DEFAULT CHARSET=utf8";
    $this->execute($sql);

    $this->insert('{{notification}}', [
      'index' => 'PromoCodeRequestBackend',
      'name' => 'Запрос промокода',
      'email' => '',
      'subject' => 'Запрос промокода на сайте {projectName}',
      'view' => 'promoCodeRequestBackend',
      'message' => '',
      'visible' => 0,
    ]);
  }

  public function safeDown()
  {
    $sql = "DELETE FROM {{notification}} WHERE `index` = 'PromoCodeRequestBackend'";
    $this->execute($sql);

    $sql = "DROP TABLE IF EXISTS {$this->table}";
    $this->execute($sql);
  }
}