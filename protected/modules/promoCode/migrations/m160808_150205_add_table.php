<?php
/**
 * bin/yiic migrate up  --migrationPath=frontend.modules.promoCode.migrations
 *
 * Class m160808_150205_add_table
 */
class m160808_150205_add_table extends CDbMigration
{
	public function up()
	{
	  //$this->down();

		$this->execute("CREATE TABLE IF NOT EXISTS `{{order_promo_code}}` (
		  `order_id` int(11) NOT NULL,
		  `promo_code` varchar(255) NOT NULL,
		  KEY `order_id` (`order_id`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

    $this->execute("CREATE TABLE `{{promo_code}}` (
      `id` int(11) NOT NULL,
      `code` varchar(255) NOT NULL,
      `discount` decimal(5,2) NOT NULL,
      `max_product_discount_price` decimal(10,0) DEFAULT NULL,
      `notice` varchar(255) NOT NULL,
      `disposable` tinyint(1) NOT NULL,
      `used` int(11) NOT NULL,
      `active` tinyint(1) NOT NULL,
      `type` int(4) NOT NULL DEFAULT '0'
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");


    $this->execute("ALTER TABLE `{{promo_code}}`
      ADD PRIMARY KEY (`id`),
      ADD KEY `code` (`code`);");

    $this->execute("ALTER TABLE `{{promo_code}}`
        MODIFY `id` int(11) NOT NULL AUTO_INCREMENT");

    $this->execute("CREATE TABLE `{{promo_code_period}}` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `promo_code_id` int(11) NOT NULL,
      `position` int(11) NOT NULL DEFAULT '10',
      `name` varchar(255) NOT NULL,
      `date_from` datetime NOT NULL,
      `date_to` datetime NOT NULL,
      PRIMARY KEY (`id`),
      KEY `postition` (`position`),
      KEY `promo_code_id` (`promo_code_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

    $this->execute("ALTER TABLE `{{promo_code_period}}` ADD CONSTRAINT `promo_code_period_ibfk_1` FOREIGN KEY (`promo_code_id`) REFERENCES `{{promo_code}}` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;");
	}

	public function down()
	{
		$this->dropTable('{{promo_code_period}}');
    $this->dropTable('{{order_promo_code}}');
		$this->dropTable('{{promo_code}}');

		return true;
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