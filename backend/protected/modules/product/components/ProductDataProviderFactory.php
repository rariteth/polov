<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ProductDataProviderFactory
{
  protected $paramNameIdList;

  /**
   * @param BProduct $product
   *
   * @return BActiveDataProvider
   * @throws CException
   */
  public function create(BProduct $product)
  {
    $dataProvider = $product->search();
    $dataProvider->relations = [];
    $dataProvider->assignmentFields = ['section', 'category', 'type', 'partition'];
    $this->paramNameIdList = CHtml::listData(BGridSettings::model()->visible()->parameter()->findAll(), 'name', 'name');

    $dataProvider->attachEventHandler('onAfterFetchData', [$this, 'setFetchData']);
    $dataProvider->attachEventHandler('onAfterFetchData', [$this, 'setParameters']);
    $dataProvider->attachEventHandler('onAfterFetchData', [$this, 'setPreviewImages']);

    return $dataProvider;
  }

  public function setFetchData(CEvent $event)
  {
    /**
     * @var BProduct $model
     */
    //$model = $event->sender->model;
  }

  public function setParameters(CEvent $event)
  {
    $daoParam = new DaoParameter;

    /** @var BActiveDataProvider $dataProvider */
    $dataProvider = $event->sender;
    $productIdList = $dataProvider->getKeys();
    $paramNameList = $this->paramNameIdList;

    if( empty($paramNameList) || empty($productIdList) )
      return;

    $parameters = $daoParam->getParametersByAttributes(['param_id' => $paramNameList, 'product_id' => $productIdList]);
    $variantData = [];
    $parameterData = [];
    foreach($parameters as $parameter)
    {
      $parameterData[$parameter['product_id']][$parameter['param_id']] = $parameter['value'];
      $variantData[$parameter['variant_id']][$parameter['id']] = $parameter['product_id'];
    }

    $variants = $daoParam->getVariantsByAttributes(['id' => array_keys($variantData)]);
    foreach($variants as $variant)
    {
      foreach($variantData[$variant['id']] as $parameterId => $productId)
      {
        $parameterData[$productId][$variant['param_id']][] = $variant['name'];
      }
    }

    /** @var BProduct $product */
    foreach($dataProvider->getData() as $product)
    {
      if( $parameters = Arr::get($parameterData, $product->id) )
      {
        $product->parameterList = $parameters;
      }
    }
  }

  public function setPreviewImages(CEvent $event)
  {
    /** @var BActiveDataProvider $dataProvider */
    $dataProvider = $event->sender;
    if( !isset($dataProvider->model->validAttributes) )
      return;

    $dao = new DaoProductImage();
    $data = $dao->getImagesByAttributes(['parent' => $dataProvider->getKeys(), 'type' => 'main']);
    $previewImageList = [];
    $path = Yii::app()->getModule('product')->getUploadUrl();
    foreach($data as $datum)
    {
      $previewImageList[$datum['parent']] = $path.$datum['name'];
    }

    foreach($dataProvider->getData() as $product)
    {
      /** @var BProduct $product  */
      if($image = Arr::get($previewImageList, $product->id))
        $product->previewImage = $image;
    }
  }
}