<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.news
 */
namespace argilla\modules\news;

use Yii, BModule;

Yii::import('backend.components.BModule');

class NewsModule extends BModule
{
  public $defaultController = \argilla\modules\news\backend\controllers\BNewsController::class;

  public $name = 'Новости';

  public $controllerMap = [
    'news' => \argilla\modules\news\backend\controllers\BNewsController::class,
    'newsSection' => \argilla\modules\news\backend\controllers\BNewsSectionController::class,
  ];

  public function preinit()
  {
    parent::preinit();

    if( Yii::app() instanceof \FApplication )
      Yii::app()->controllerMap['news'] = \argilla\modules\news\controllers\NewsController::class;
  }

  public function getThumbsSettings()
  {
    return [
      'news' => [
        'origin' => [4500, 4500],
        'big' => [1928, 1215],
        'pre' => [518, 328],
      ],
    ];
  }

  protected function getExtraDirectoriesToImport()
  {
    return array(
      'backend.modules.product.models.*',
    );
  }
}