<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BSimilarController extends BController
{
  public $name = 'Похожие';

  public $enabled = true;

  public $modelClass = 'BSimilar';

  public $position = 300;

  /**
   * @throws BTestRedirectException
   * @throws CException
   */
  public function actionReindex()
  {
    Yii::app()->attachEventHandler('onEndRequest', function ($event) {
      ViewHelper::showFlash('Обновление похожих товаров началось и может занять несколько минут');
      Utils::finishRequest();
      Utils::longLife(15);
      Utils::useDummyLogger();

      $esIndexer = new \argilla\elasticSearch\ElasticSearchIndexer(1000);
      $esIndexer->reindexSimilar();
    });

    $this->redirect('/backend/product/elastic/similar');
  }
}