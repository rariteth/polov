<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\similar\controllers;
use argilla\elasticSearch\similar\models\BSimilar;
use Yii;
use BController, ViewHelper, Utils;

class BSimilarController extends BController implements \BackendMenuInterface
{
  public $name = 'Похожие';

  public $enabled = false;

  public $modelClass = BSimilar::class;

  public $position = 300;

  public function initMenu()
  {
    \Yii::app()->menu->getMenuBuilder()->addThirdLevelElement('content', 'product', [
      'id' => 'similar',
      'label' => $this->name,
      'url' => '/backend/elasticSearch/similar',
      'active' => false,
      'position' => 150,
      'icon' => ' fa-list-alt'
    ]);
  }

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

    $this->redirect('/backend/elasticSearch/similar');
  }
}