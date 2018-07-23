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

  private $daoProductImage;

  private $daoAssignment;

  public function __construct()
  {
    $this->dao = new DaoProduct();
    $this->daoAssignment = new DaoAssignment();
    $this->daoProductImage = new DaoProductImage();
  }

  /**
   * @param Product[] $products
   */
  public function setCompanionsByProducts($products)
  {
    $this->setRelated($products, 'companion', function (Product $product, $relatedData){
      $product->relatedData()->setCompanions($relatedData);
    });
  }

  private function setRelated($products, $associatioGroup, $callback)
  {
    $productIdList = $this->createProductIdList($products);

    $tagList = [];
    foreach($this->getCommonAssociationByProductIdList($productIdList, $associatioGroup) as $commonAssociation)
    {
      $tagList[$commonAssociation->pk] = $commonAssociation->tag;
    }

    $groupedTagList = [];
    $relatedProductIdList = [];
    foreach($this->getCommonAssociationByTagList($tagList, $associatioGroup) as $commonAssociation)
    {
      $groupedTagList[$commonAssociation->tag][$commonAssociation->pk] = $commonAssociation->pk;
      $relatedProductIdList[$commonAssociation->pk] = $commonAssociation->pk;
    }

    $fullRelatedDataList = $this->getListByProductIdList($relatedProductIdList);

    foreach($products as $product)
    {
      $relatedData = [];
      if( $tag = Arr::get($tagList, $product->id) )
      {
        foreach($groupedTagList[$tag] as $productId)
        {
          // Исключаем из списка текущий товар
          if( $product->id == $productId )
            continue;

          $relatedData[$productId] = $fullRelatedDataList[$productId];
        }
      }

      call_user_func_array($callback, [$product, $relatedData]);
    }
  }

  /**
   * @param $relatedProductIdList
   *
   * @return array
   */
  private function getListByProductIdList($relatedProductIdList)
  {
    $productData = [];

    $images = $this->daoProductImage->getImagesByAttributes(['parent' => $relatedProductIdList, 'type' => 'main'], false, 'parent');

    foreach($this->dao->getProductsByAttributes(['id' => $relatedProductIdList]) as $data)
    {
      $product = new \argilla\order\domains\Product();

      $product->setId($data['id']);
      $product->setName($data['name']);
      $product->setUrl(Yii::app()->createUrl('product/one', ['url' => $data['url']]));
      $product->setPrice($data['price']);

      if( $image = Arr::get($images, $data['id'], ['name' => ''])['name'] )
        $product->setImage('f/product/big_'.$image);

      $product->setArticul($data['articul']);

      $productData[$product->getId()] = $product;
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