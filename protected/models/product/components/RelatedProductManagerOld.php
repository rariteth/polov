<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.DaoProduct');

class RelatedProductManagerOld
{
  /**
   * @var Product
   */
  private $product;

  /**
   * @var DaoProduct
   */
  private $dao;

  private $daoAssignment;

  private $volumes;

  public function __construct(Product $product)
  {
    $this->product = $product;
    $this->dao = new DaoProduct();
    $this->daoAssignment = new DaoAssignment();
    $this->volumes = ProductVolume::listData();
  }

  /**
   * @return array
   */
  public function getYears()
  {
    $productData = [];
    $yearKeys = $this->product->getCommonAssociation('year_association', true)->getKeys();

    $criteria = new CDbCriteria();
    $criteria->select = 'year_id';
    $criteria->addInCondition('product_id', $yearKeys);

    $yearIdList = [];
    foreach($this->daoAssignment->getAssignmentsRaw($criteria) as $data)
    {
      $yearIdList[] = $data['year_id'];
    }

    /*    $years = [];
    foreach($this->daoAssignment->getStructureElements('{{product_year}}', ['id' => $yearIdList]) as $year)
    {
      $year
    }*/

    foreach($this->dao->getProductsByAttributes(['id' => $yearKeys]) as $data)
    {
      $productData[$data['id']] = [
        'id' => $data['id'],
        'label' => $data['name'],
        'price' => $data['price'],
        'dump' => $data['dump'],
        'url' => Yii::app()->createUrl('product/one', ['url' => $data['url']])
      ];
    }

    return $productData;
  }

  /**
   * @return array
   */
  public function getVolumes()
  {
    $productData = [];
    $volumeKeys = $this->product->getCommonAssociation('volume_association', true)->getKeys();
    foreach($this->dao->getProductsByAttributes(['id' => $volumeKeys]) as $data)
    {
      $productData[$data['id']] = [
        'id' => $data['id'],
        'label' => $this->volumes[$data['volume_id']],
        'price' => $data['price'],
        'dump' => $data['dump'],
        'url' => Yii::app()->createUrl('product/one', ['url' => $data['url']])
      ];
    }

    return $productData;
  }
}