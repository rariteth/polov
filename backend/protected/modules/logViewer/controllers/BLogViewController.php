<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.helpers.ImportHelper');

class BLogViewController extends BController
{
  public $enabled = true;

  public $name = 'Просмотр логов';

  public $settings = [
    [
      'name' => 'Frontend',
      'path' => 'protected/runtime',
      'file' => 'application.log',
      'limit' => 200
    ],
    [
      'name' => 'Backend',
      'path' => 'backend/protected/runtime',
      'file' => 'application.log'
    ],
    [
      'name' => 'Импорт цены/остатков',
      'path' => 'protected/runtime',
      'file' => 'price_and_remainder_import.log',
      'limit' => 300
    ],
    /*    [
          'name' => 'Прогрев кэша',
          'path' => 'protected/runtime',
          'file' => 'heat_up_cache.log',
        ],*/
    [
      'name' => 'Индексатор фильтра',
      'path' => 'protected/runtime',
      'file' => 'indexer.log',
    ],
    [
      'name' => 'RetailCrm',
      'path' => 'protected/runtime',
      'file' => 'retail_crm.log',
    ],
    [
      'name' => 'SBRF',
      'path' => 'protected/runtime',
      'file' => 'sbrf.log',
    ],
    [
      'name' => 'Обмен заказами',
      'path' => 'protected/runtime',
      'file' => 'export_orders.log',
    ],
    [
      'name' => 'Api',
      'path' => 'protected/runtime/api',
      'file' => 'api.log',
    ],
    [
      'name' => 'Импорт продуктов',
      'path' => 'protected/runtime/import',
      'file' => 'import_product.log',
    ],
    [
    'name' => 'Импорт колекций',
    'path' => 'protected/runtime/import',
    'file' => 'import_collection.log',
  ]
    /*    [
          'name' => 'Авторегистрация',
          'path' => 'protected/runtime',
          'file' => 'autoregistration.log',
        ],*/
  ];

  public function actionIndex($index = 0)
  {
    $index = intval($index);
    $logViewer = $this->createLogger($index);

    $this->render('index', [
      'index' => $index,
      'navigation' => $this->getNavigation($index),
      'dataLog' => $logViewer->getLog()
    ]);
  }

  public function actionClear($index = 0)
  {
    $index = intval($index);
    $logViewer = $this->createLogger($index);
    $logViewer->removeLog();

    Yii::app()->request->redirect(Yii::app()->createUrl('logViewer/logView', ['index' => $index]));
  }

  protected function getNavigation($currentIndex)
  {
    $tabs = [];
    foreach($this->settings as $index => $item)
    {
      $tabs[] = [
        'label' => $item['name'],
        'url' => Yii::app()->createUrl('logViewer/logView', ['index' => $index]),
        'active' => $index === $currentIndex
      ];
    }

    $tabs[] = [
      'label' => CHtml::link('<i class="fa fa-refresh"></i>', $this->createUrl('clear', ['index' => $currentIndex]), [
        'onClick' => 'if( !confirm(\'Вы действительно хотите очистить лог \"'.$this->settings[$currentIndex]['name'].'\"\') ) return false;',
        'title' => 'Очистить',
      ]),
      'encodeLabel' => false,
      'itemOptions' => ['class' => 'pull-right'],
    ];

    return ['items' => $tabs, 'type' => 'tabs'];
  }

  protected function createLogger($index)
  {
    $settings = Arr::get($this->settings, $index);

    return new BLogViewer($settings);
  }
}