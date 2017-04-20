<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.DaoProduct');

class RelatedProductManager
{
  /**
   * @var DaoProduct
   */
  private $dao;

  private $daoAssignment;

  private $volumes;

  public function __construct()
  {
    $this->dao = new DaoProduct();
    $this->daoAssignment = new DaoAssignment();
    $this->volumes = ProductVolume::listData();
  }

  /**
   * @param Product[] $products
   */
  public function setVolumesByProducts($products)
  {
    $productIdList = $this->createProductIdList($products);

    $tagList = [];
    foreach($this->getCommonAssociationByProductIdList($productIdList, 'volume_association') as $commonAssociation)
    {
      $tagList[$commonAssociation->pk] = $commonAssociation->tag;
    }

    $groupedTagList = [];
    $relatedProductIdList = [];
    foreach($this->getCommonAssociationByTagList($tagList, 'volume_association') as $commonAssociation)
    {
      $groupedTagList[$commonAssociation->tag][$commonAssociation->pk] = $commonAssociation->pk;
      $relatedProductIdList[$commonAssociation->pk] = $commonAssociation->pk;
    }

    $relatedData = $this->getVolumesByProductIdList($relatedProductIdList);

    foreach($products as $product)
    {
      $volumes = [];
      if( $tag = Arr::get($tagList, $product->id) )
      {
        foreach($groupedTagList[$tag] as $productId)
        {
          $volumes[$productId] = $relatedData[$productId];
        }
      }

      $product->getRelatedData()->setVolumes($volumes);
    }
  }

  /**
   * @param Product $product
   *
   * @return array
   */
  public function getYears(Product $product)
  {
    $productData = [];
    $yearKeys = $product->getCommonAssociation('year_association', true)->getKeys();

    $criteria = new CDbCriteria();
    $criteria->select = 'product_id, year_id';
    $criteria->distinct = true;
    $criteria->addInCondition('product_id', $yearKeys);

    $yearIdList = [];
    $productYear = [];
    foreach($this->daoAssignment->getAssignmentsRaw($criteria) as $data)
    {
      $yearIdList[] = $data['year_id'];
      $productYear[$data['product_id']] = $data['year_id'];
    }

    $years = [];
    foreach($this->daoAssignment->getStructureElements('{{product_year}}', ['id' => $yearIdList]) as $year)
    {
      $years[$year['id']] = $year['name'];
    }

    foreach($this->dao->getProductsByAttributes(['id' => $yearKeys]) as $data)
    {
      $productData[$data['id']] = [
        'id' => $data['id'],
        'label' => Arr::get($years, $productYear[$data['id']]),
        'price' => $data['price'],
        'dump' => $data['dump'],
        'url' => Yii::app()->createUrl('product/one', ['url' => $data['url']])
      ];
    }

    return $productData;
  }

  /**
   * @param $relatedProductIdList
   *
   * @return array
   */
  private function getVolumesByProductIdList($relatedProductIdList)
  {
    $productData = [];

    foreach($this->dao->getProductsByAttributes(['id' => $relatedProductIdList]) as $data)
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

  /**
   * @param $productIdList
   * @param $associationGroup
   *
   * @return CommonAssociation[]
   */
  private function getCommonAssociationByProductIdList($productIdList, $associationGroup)
  {
    $criteria = new CDbCriteria();
    $criteria->compare('association_group', $associationGroup);
    $criteria->addInCondition('pk', $productIdList);

    return CommonAssociation::model()->findAll($criteria);
  }

  /**
   * @param $tagList
   * @param $associationGroup
   *
   * @return CommonAssociation[]
   */
  private function getCommonAssociationByTagList($tagList, $associationGroup)
  {
    $criteria = new CDbCriteria();
    $criteria->compare('association_group', $associationGroup);
    $criteria->addInCondition('tag', $tagList);

    return CommonAssociation::model()->findAll($criteria);
  }

  /**
   * @param Product[] $products
   *
   * @return array
   */
  private function createProductIdList($products)
  {
    $productIdList = [];
    foreach($products as $product)
    {
      $productIdList[] = $product->id;
    }

    return $productIdList;
  }
}