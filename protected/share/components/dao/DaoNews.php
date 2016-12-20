<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.AbstractDao');
/**
 * Class DaoNews
 */
class DaoNews extends AbstractDao
{
  const NEWS_TABLE = '{{news}}';

  const NEWS_SECTION_TABLE = '{{news_section}}';

  public function insertNews(array $data)
  {
    return $this->insertData(self::NEWS_TABLE, $data);
  }

  public function getSectionByAttributes($attributes, $useCache = false)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getOneRecord(self::NEWS_SECTION_TABLE, $criteria, $useCache);
  }

  public function insertSection(array $data)
  {
    return $this->insertData(self::NEWS_SECTION_TABLE, $data);
  }
}