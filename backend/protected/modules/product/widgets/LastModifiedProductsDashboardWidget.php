<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2019 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace backend\product\widgets;

use backend\dashboard\IDashboardWidget;

class LastModifiedProductsDashboardWidget implements IDashboardWidget
{
  private $products = [];

  private $productImages = [];

  public function init()
  {
    $criteria = new \CDbCriteria();
    $criteria->order = 'last_modified DESC';
    $criteria->limit = 5;
    $daoProduct = new \DaoProduct();
    $daoProductImage = new \DaoProductImage();
    $this->products = $daoProduct->getProductsByCriteria($criteria, false, 'id');
    $this->productImages = \Arr::indexBy($daoProductImage->getImagesByAttributes(['parent' => array_keys($this->products), 'type' => 'main']), 'parent', \Arr::REPLACE_INDEX_TYPE);
  }

  public function render()
  {
    $this->init();
    echo $this->createHtml();
  }

  public function createHtml()
  {
    $products = $this->renderProducts();

    return '<div class="box box-product">
            <div class="box-header with-border">
              <h3 class="box-title">Последние измененные товары</h3>

              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
              </div>
            </div>
            '.$products.'
            <div class="box-footer text-center">
              <a href="/backend/product/product" class="uppercase">Смотреть все продукты</a>
            </div>
            <!-- /.box-footer -->
          </div>';
  }

  public function isVisible()
  {
    return true;
  }

  protected function renderProducts()
  {
    $items = [];

    foreach($this->products as $product)
    {
      $items[] = $this->renderProduct($product);
    }

    $items = implode("\n", $items);

    return '<!-- /.box-header -->
            <div class="box-body">
              <ul class="products-list product-list-in-box">
                '.$items.'
              </ul>
            </div>
            <!-- /.box-body -->';
  }

  protected function renderProduct($product)
  {
    $image = isset($this->productImages[$product['id']]) ? \Yii::app()->request->hostInfo.'/f/product/'.$this->productImages[$product['id']]['name'] : '';
    $image = '<img src="'.$image.'" alt="">';

    return '    <li class="item">
                  <div class="product-img">'.$image.'</div>
                  <div class="product-info">
                    <a href="/backend/product/product/update/'.$product['id'].'" class="product-title">'.$product['name'].'
                      <span class="label label-info pull-right bg-light-blue">'.$product['price'].'</span></a>
                    <span class="product-description"></span>
                  </div>
                </li>
                <!-- /.item -->';
  }
}