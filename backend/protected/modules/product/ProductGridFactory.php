<?php

use argilla\modules\gift\models\BGift;
use argilla\modules\news\models\BNews;

class ProductGridFactory extends \argilla\core\grid\ImportGridFactory
{
  public static function create($modelName): \argilla\core\grid\abstracts\ImportGridInterface
  {
    $filter = new BFilter();
    $model = $filter->createFilterModel($modelName);
    $productDataProviderFactory = new ProductDataProviderFactory();
    $dataProvider = $productDataProviderFactory->create($model);

    return static::createImportGrid(BProductImportGrid::class, self::getProperties($model, $dataProvider));
  }

  protected static function getProperties($model, $dataProvider)
  {
    $dumpList = BProductDump::listData();

    $getPrice = function ($data) {
      $price = PriceHelper::isNotEmpty($data->price) ? $data->price : "";

      if( PriceHelper::isNotEmpty($data->discount_percent) )
        $price .=  " (".$data->discount_percent."%)";
      return $price;
    };

    return [
      'dataProvider' => $dataProvider,
      'filter' => $model,
      'buttonsTemplate' => 'buttons/_form_button_create',
      'columns' => [
        array(
          'name' => 'price',
          'header' => 'Цена (руб)',
          'value' => $getPrice,
          'htmlOptions' => array('class' => 'span3'),
          'class' => 'BConditionDataColumn',
          'columns' => array(
            array('class' => 'BDataColumn'),
            array('class' => 'OnFlyEditField', 'gridUpdate' => true),
          ),
          'condition' => '$data->hasDiscount() || !empty($data->offers) ? 0 : 1;'
        ),
        array(
          'name' => 'price_old',
          'header' => 'Старая цена (руб)',
          'value' => 'PriceHelper::isNotEmpty($data->price_old) ? $data->price_old : ""',
          'filter' => false,
          'htmlOptions' => array('class' => 'span3'),
          'class' => 'BConditionDataColumn',
          'columns' => array(
            array('class' => 'BDataColumn'),
            array('class' => 'OnFlyEditField', 'gridUpdate' => true),
          ),
          'condition' => '$data->hasDiscount() || !empty($data->offers) ? 0 : 1;'
        ),
        [
          'name' => 'img',
          'class' => 'BImageColumn',
          'htmlOptions' => [
            'style' => 'max-width:60px; max-height:60px; text-align: center'
          ]
        ],
        [
          'name' => 'BProduct',
          'header' => 'Продукты',
          'class' => 'BPopupColumn',
          'iframeAction' => 'index',
        ],
        [
          'name' => 'BFeature',
          'header' => 'Особенности',
          'class' => 'BPopupColumn',
          'iframeAction' => '/product/feature/feature',
        ],
        [
          'name' => BNews::class,
          'header' => 'Публикаци',
          'class' => 'BPopupColumn',
          'iframeAction' => '/news/news',
        ],
        [
          'name' => BGift::class,
          'header' => 'Подарки',
          'class' => 'BPopupColumn',
          'iframeAction' => '/product/product',
        ],
        [
          'name' => 'color',
          'widget' => 'commonAssociation.components.BCommonAssociationButton',
          'header' => 'Цвета',
          'class' => 'BPopupColumn',
        ],
        [
          'name' => 'dump',
          'header' => 'Наличие',
          'filter' => $dumpList,
          'value' => function($data) use ($dumpList) { return $dumpList[$data->dump]; }
        ],
        [
          'name' => 'BProductGroup',
          'header' => 'Группы товаров',
          'class' => 'BPopupColumn',
          'parameters' => ['BProductGroup[type]' => 'product'],
          'iframeAction' => '/product/group/productGroup/index',
        ],
      ],
    ];
  }
}