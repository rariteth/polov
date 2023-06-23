<?php

namespace backend\modules\product\modules\feature\components;

use Arr;
use CDbCriteria;
use Feature;
use Yii;
Yii::import('backend.modules.product.modules.feature.frontend.Feature');

class FeatureService
{
  public function setFeatureForDataProvider(\CActiveDataProvider $dataProvider)
  {
    $this->setFeatures($dataProvider);
  }

  public function setFeatureForArray(array $products)
  {
    $this->setFeatures(new \CArrayDataProvider($products));
  }

  protected function setFeatures(\CDataProvider $dataProvider)
  {
    $productsIdList = $dataProvider->getKeys();

    $criteria = new CDbCriteria();
    $criteria->addInCondition('src_id', $productsIdList);
    $criteria->addColumnCondition([
      'dst' => 'BFeature',
      'src' => 'BProduct'
    ]);
    $daoAssociation = new \DaoAssociation();
    $data = $daoAssociation->getAssociationsByCriteria($criteria);

    $featuresIdGroupedByProductId = [];
    $featuresIdList = [];
    foreach($data as $datum)
    {
      $featuresIdGroupedByProductId[$datum['src_id']][$datum['dst_id']] = $datum['dst_id'];
      $featuresIdList[$datum['dst_id']] = $datum['dst_id'];
    }

    // вытаскиваем особенности через коллекции
    $collectionIdGroupedByProductId = [];
    $collectionIdList = [];
    /** @var \Product $product */
    foreach($dataProvider->getData() as $product)
    {
      if(!$product->collection)
        continue;

      $collectionIdList[$product->collection->id] = $product->collection->id;
      $collectionIdGroupedByProductId[$product->id][$product->collection->id] = $product->collection->id;
    }

    $featuresIdGroupedByCollectionId = [];
    if($collectionIdList)
    {
      $criteriaCollections = new CDbCriteria();
      $criteriaCollections->addInCondition('src_id', $collectionIdList);
      $criteriaCollections->addColumnCondition([
        'dst' => 'BFeature',
        'src' => 'BProductCollection'
      ]);
      $collectionFeaturesData = $daoAssociation->getAssociationsByCriteria($criteriaCollections);

      foreach($collectionFeaturesData as $datum)
      {
        $featuresIdGroupedByCollectionId[$datum['src_id']][$datum['dst_id']] = $datum['dst_id'];
        $featuresIdList[$datum['dst_id']] = $datum['dst_id'];
      }
    }
  
    //костыляь с подарками (связать иконки); - подарки выбираем  всегда,  потом чистим, если нужны #74795
    $featuresIdList[] = Feature::GIFT_ID;
    //костыляь с подарками (связать иконки); - подарки выбираем  всегда,  потом чистим, если нужны #74795
    
    $features = Arr::indexBy(Feature::model()->findAllByPk($featuresIdList), 'id');

    foreach($dataProvider->getData() as $product)
    {
      $productFeaturesIdList = [];
      /** @var \Product $product */
      if( isset($featuresIdGroupedByProductId[$product->id]) )
      {
        $productFeaturesIdList = $featuresIdGroupedByProductId[$product->id];
      }

      if( isset($collectionIdGroupedByProductId[$product->id]) )
      {
        foreach($collectionIdGroupedByProductId[$product->id] as $collectionId)
        {
          $productFeaturesIdList = array_merge($productFeaturesIdList, Arr::get($featuresIdGroupedByCollectionId, $collectionId, []));
        }
      }
      //костыляь с подарками (связать иконки); - подарки выбираем  всегда,  потом чистим, если нужны #74795
      $productFeaturesIdList[] = Feature::GIFT_ID;
      //костыляь с подарками (связать иконки); - подарки выбираем  всегда,  потом чистим, если нужны #74795
      
      $product->setFeatures(Arr::extract($features, $productFeaturesIdList));
    }
  }
}