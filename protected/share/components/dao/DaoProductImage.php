<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.AbstractDao');
Yii::import('share.components.ManyRecordInserter');

/**
 * Class DaoProductImage
 */
class DaoProductImage extends AbstractDao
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

  public function deleteByAttributes($attributes)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

     return $this->deleteData(self::PRODUCT_IMAGE_TABLE, $criteria);
  }

  /**
   * @param $attributes
   * @param array $prefixList ('pre', 'big', 'small')
   *
   * @return int
   */
  public function deleteByAttributesWithFiles($attributes, $prefixList = [])
  {
    $images = $this->getImagesByAttributes($attributes);

    $files = [];
    foreach($images as $imageData)
    {
      if( !($image = Arr::get($imageData, 'name')) )
        continue;

      $files[] = ImportHelper::createPath(GlobalConfig::instance()->rootPath, 'f', 'product', $image);
      foreach($prefixList as $prefix)
      {
        if( empty($prefix) )
          continue;

        $files[] = ImportHelper::createPath(GlobalConfig::instance()->rootPath, 'f', 'product', $prefix.'_'.$image);
      }
    }

    foreach($files as $file)
    {
      if( file_exists($file) )
      {
        ImportHelper::delete($file);
      }
    }

    return $this->deleteByAttributes($attributes);
  }

  /**
   * @param int $chunkSize
   *
   * @return ManyRecordInserter
   */
  public function createInsertor($chunkSize = 1000, $mode = ManyRecordInserter::INSET_INTO_MODE)
  {
    return new ManyRecordInserter(self::PRODUCT_IMAGE_TABLE, $chunkSize, $mode);
  }
}