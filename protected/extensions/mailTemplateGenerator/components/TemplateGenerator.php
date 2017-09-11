<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\mailTemplateGenerator\components;

use CDbCriteria, Arr, Yii, GlobalConfig, CFileHelper, CController;
use DaoProduct, DaoOrder, DaoProductImage;

Yii::import('frontend.share.components.dao.DaoOrder');

class TemplateGenerator
{
  public function generateTemplate($userId)
  {
    $productIdList = $this->getOrderProductsIdList($userId);

    if( $products = $this->getGetProductsForTemplates($productIdList) )
      $this->createTemplate($userId, $products);
  }

  protected function getOrderProductsIdList($userId)
  {
    $daoOrder = new DaoOrder();
    $orders = Arr::indexBy($daoOrder->getOrderListByAttribute(['user_id' => $userId]), 'id');
    $orderProducts = $daoOrder->getOrderProductsByAttributes(['order_id' => array_keys($orders)], false, 'id');
    $orderProductsHistory = $daoOrder->getOrderProductHistoriesByAttributes(['order_product_id' => array_keys($orderProducts), 'type' => 'Product']);
    $productIdList = array_keys(Arr::indexBy($orderProductsHistory, 'id'));

    return $productIdList;
  }

  protected function getGetProductsForTemplates($productIdList)
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('id', $productIdList);
    $criteria->compare('visible', 1);
    $criteria->compare('dump', '>=0');

    $daoProduct = new DaoProduct();
    if( !$orderProducts = $daoProduct->getProductsByCriteria($criteria, false, 'id') )
      return null;

    $templateProductIdList = array_rand($orderProducts, min(count($orderProducts), 6));

    if( !is_array($templateProductIdList) )
      $templateProductIdList = [$templateProductIdList];

    $products = Arr::extract($orderProducts, $templateProductIdList);

    if( !empty($products) )
    {
      $daoProductImages = new DaoProductImage();
      $imageData = $daoProductImages->getImagesByAttributes(['parent' => array_keys($products), 'type' => 'main'], false, 'parent');

      foreach($imageData as $id => $item)
      {
        if( isset($products[$id]) )
        {
          $products[$id]['image'] = 'f/product/'.$item['name'];
        }
      }
    }

    return $products;
  }

  protected function createTemplate($userId, $products)
  {
    $templatePath = Yii::getPathOfAlias('frontend.views.email.template.productsTemplates').'.php';
    $productTemplatePath = Yii::getPathOfAlias('frontend.views.email.template.oneProduct').'.php';
    $productRowTemplatePath = Yii::getPathOfAlias('frontend.views.email.template.rowProducts').'.php';

    $data = [
      'host' => 'https://kupimvamvino.ru',
      'partsProducts' => array_chunk($products, 3),
      'productTemplatePath' => $productTemplatePath,
      'productRowTemplatePath' => $productRowTemplatePath
    ];

    $controller = new CController(__CLASS__);
    $html = $controller->renderInternal($templatePath, $data, true);

    $path = GlobalConfig::instance()->rootPath.'/f/mailTemplates';
    if( !file_exists($path) )
      CFileHelper::createDirectory($path);

    file_put_contents($path.'/'.$userId.'.template.html', $html);
  }
}