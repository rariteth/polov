<?php
namespace argilla\modules\productExportImport\service;

use DaoAssociation;
use Yii;

class ClearCatalogService
{
  public function clearWithoutImages()
  {
      Yii::app()->db->schema->commandBuilder->createSqlCommand('SET foreign_key_checks = 0')->execute();

      $clearTable = new \argilla\core\db\ClearTable();
      $clearTable->setTablesList([
        '{{product}}',
        '{{product_assignment}}',
        '{{product_param}}',
        '{{product_param_variant}}',
        '{{product_tree_assignment}}',
        '{{product_partition}}',
        '{{product_type}}',
        '{{product_country}}',
        '{{product_category}}',
        '{{product_collection}}',
        '{{product_section}}',
        '{{product_param_name}}',
        '{{product_offer_param}}',
        '{{product_offer}}',
        '{{association}}',
        '{{product_common_association}}',
        '{{product_img}}',
      ]);
      $clearTable->clear();

      $dao = new DaoAssociation();
      $dao->deleteAssociationByAttributes(['dst' => 'BProduct']);
      $dao->deleteAssociationByAttributes(['src' => 'BProduct']);

      Yii::app()->db->schema->commandBuilder->createSqlCommand('SET foreign_key_checks = 1')->execute();
  }
}