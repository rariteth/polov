<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\similar\controllers;
use Yii;
use BController, ViewHelper, Utils;

class BSimilarController extends BController
{
  public $name = 'Похожие';

  public $enabled = true;

  public $modelClass = 'BSimilar';

  public $position = 300;

  /**
   * @throws \BTestRedirectException
   * @throws \CException
   */
  public function actionReindex()
  {
    Yii::app()->attachEventHandler('onEndRequest', function ($event) {
      ViewHelper::showFlash('Обновление похожих товаров началось и может занять несколько минут');
      Utils::finishRequest();
      Utils::longLife(15);
      Utils::useDummyLogger();

      $esIndexer = \argilla\elasticSearch\common\ElasticFactory::createIndexer(\argilla\elasticSearch\common\ElasticFactory::SIMILAR_INDEXER);
      $esIndexer->reindex();
    });

    $this->redirect('/backend/product/elastic/similar');
  }
}