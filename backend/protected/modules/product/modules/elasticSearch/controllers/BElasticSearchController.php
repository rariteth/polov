<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BElasticSearchController extends BController
{
  public $name = 'Поиск';

  public $enabled = true;

  public $modelClass = 'BElasticSearch';

  public $position = 350;

  /*  public function actionReindex()
    {
      Yii::app()->attachEventHandler('onEndRequest', function ($event) {
        ViewHelper::showFlash('Обновление похожих товаров началось и может занять несколько минут');
        Utils::finishRequest();
        Utils::longLife(15);
        Utils::useDummyLogger();

        $esIndexer = new \argilla\elasticSearch\ElasticSearchIndexer(1000);
        $esIndexer->reindexSimilar();
      });

      Yii::app()->request->redirect('/backend/product/elastic/similar');
    }*/
}