<?php

use argilla\modules\gift\models\BGift;
use argilla\modules\news\models\BNews;

class ProductGridFactory extends \argilla\core\grid\ImportGridFactory
{
  public static function create(): \argilla\core\grid\abstracts\ImportGridInterface
  {
    $filter = new BFilter();
    $model = $filter->createFilterModel(BProduct::class);
    $productDataProviderFactory = new ProductDataProviderFactory();
    $dataProvider = $productDataProviderFactory->create($model);

    return static::createImportGrid(BProductImportGrid::class, self::getProperties($model, $dataProvider));
  }

  protected static function getProperties($model, $dataProvider)
  {
    $dumpList = BProductDump::listData();

    return [
      'dataProvider' => $dataProvider,
      'filter' => $model,
      'buttonsTemplate' => 'buttons/_form_button_create',
      'columns' => [        [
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
      ],
    ];
  }
}