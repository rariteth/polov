<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class DBCommand extends AbstractConsoleCommand
{
  protected $tables = [
    'action',
    'action_period',
    'association',
    'banner',
    'banner_period',
    'cackle_comment',
    'cackle_review',
    'callback',
    'contact',
    'contact_field',
    'contact_group',
    'contact_image',
    'contact_textblock',
    'faceted_parameter',
    'faceted_search',
    'filter',
    'fulltext_search',
    'gallery',
    'gallery_image',
    'geoip',
    //'info',
    'info_files',
    'menu',
    'menu_custom_item',
    'menu_custom_item_data',
    'menu_item',
    'migration',
    'news',
    'news_img',
    'news_section',
    'notification',
    'order',
    'order_delivery',
    'order_delivery_type',
    'order_delivery_type_item',
    'order_payment',
    'order_payment_type',
    'order_payment_type_item',
    'order_product',
    'order_product_history',
    'order_product_item',
    'order_promo_code',
    'order_status',
    'order_status_history',
    'platron_payment_type',
    'product',
    'product_assignment',
    'product_assignment_content',
    'product_category',
    'product_category_group',
    'product_collection',
    'product_common_association',
    'product_currency',
    'product_dump',
    'product_feature',
    'product_group',
    'product_img',
    'product_offer',
    'product_offer_param',
    'product_param',
    'product_param_assignment',
    'product_param_name',
    'product_param_variant',
    'product_partition',
    'product_section',
    'product_text',
    'product_tree_assignment',
    'product_type',
    'product_type_menu',
    'product_unit',
    'product_video',
    'product_year',
    'promo_code',
    'promo_code_period',
    'remainder',
    'response',
    'seo_canonical',
    'seo_counters',
    'seo_link',
    'seo_link_block',
    'seo_link_section',
    'seo_meta_mask',
    'seo_meta_route',
    'seo_redirect',
    'seo_sitemap_exclusion',
    'seo_sitemap_route',
    'settings',
    'settings_grid',
    'tag',
    'tag_item',
    'text_block',
    'user',
    'user_profile',
    'user_social',
    'vacancy',
    'vacancy_file',
    'warehouse'
  ];

  public function actionSetAutoincrement($table, $value = 1)
  {
    $this->setAutoincrement($table, $value);
  }

  public function actionClearTable($table)
  {
    Yii::app()->db->schema->commandBuilder->createSqlCommand("SET foreign_key_checks = 0")->execute();
    Yii::app()->db->schema->commandBuilder->createSqlCommand(Yii::app()->db->schema->truncateTable('{{'.$table.'}}'))->execute();
    Yii::app()->db->schema->commandBuilder->createSqlCommand("SET foreign_key_checks = 1")->execute();
    $this->setAutoincrement($table, 1);
  }

  public function actionClearAllTable()
  {
    Yii::app()->db->schema->commandBuilder->createSqlCommand("SET foreign_key_checks = 0")->execute();

    foreach($this->tables as $table)
      Yii::app()->db->schema->commandBuilder->createSqlCommand(Yii::app()->db->schema->truncateTable('{{'.$table.'}}'))->execute();

    Yii::app()->db->schema->commandBuilder->createSqlCommand("SET foreign_key_checks = 1")->execute();
  }

  private function setAutoincrement($table, $value)
  {
    Yii::app()->db->schema->commandBuilder->createSqlCommand("ALTER TABLE `{{".$table."}}` AUTO_INCREMENT = ".intval($value))->execute();
  }
}