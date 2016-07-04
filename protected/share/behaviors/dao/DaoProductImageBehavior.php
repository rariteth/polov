<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class DaoProductImageBehavior extends AbstractDaoBehavior
{
  const PRODUCT_IMAGE_TABLE = '{{product_img}}';

  /**
   * @param $attributes
   * @param bool $useCache
   *
   * @return array
   */
  public function getImageByAttributes($attributes, $useCache = false)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getOneRecord(self::PRODUCT_IMAGE_TABLE, $criteria, $useCache);
  }


  /**
   * @param $attributes
   * @param bool $useCache
   * @param null $indexBy
   *
   * @return array
   */
  public function getImagesByAttributes($attributes, $useCache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->indexData($this->getAllRecords(self::PRODUCT_IMAGE_TABLE, $criteria, $useCache), $indexBy);
  }

  /**
   * @param $data
   * @param $id
   *
   * @return int
   * @throws CDbException
   */
  public function updateImage($data, $id)
  {
    $criteria = $this->createCriteriaByAttributes(array('id' => $id));

    return $this->updateData(self::PRODUCT_IMAGE_TABLE, $data, $criteria);
  }

  /**
   * @param $data
   *
   * @return mixed
   */
  public function insertImage($data)
  {
    return $this->insertData(self::PRODUCT_IMAGE_TABLE, $data);
  }
}