<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.AbstractDao');

class DaoSeo extends AbstractDao
{
  const SEO_HEADER_TABLE = '{{seo_header}}';

  public function getHeadersByCriteria(CDbCriteria $criteria, $cache = false, $indexBy = null)
  {
    return $this->indexData($this->getAllRecords(self::SEO_HEADER_TABLE, $criteria, $cache), $indexBy);
  }

  public function getHeaderByAttributes($attributes, $cache = false)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getOneRecord(self::SEO_HEADER_TABLE, $criteria, $cache);
  }

  public function insertUpdateHeader($data)
  {
    $command = $this->builder->createSqlCommand("INSERT INTO ".self::SEO_HEADER_TABLE." (parameter, `value`, header, template) VALUES ('{$data['parameter']}', '{$data['value']}', '{$data['header']}', '{$data['template']}') ON DUPLICATE KEY UPDATE header = '{$data['header']}', template = '{$data['template']}'");
    $command->execute();

    $this->clearCache(self::SEO_HEADER_TABLE);
  }
}