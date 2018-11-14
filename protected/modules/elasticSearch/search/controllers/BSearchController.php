<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\search\controllers;

use argilla\elasticSearch\search\models\BElasticSearch;
use argilla\elasticSearch\common\ElasticFactory;
use Yii, BController, ViewHelper, Utils;

class BSearchController extends BController implements \BackendMenuInterface
{
  public $name = 'Поиск';

  public $enabled = true;

  public $modelClass = BElasticSearch::class;

  public $position = 350;

  public function initMenu()
  {
    \Yii::app()->menu->getMenuBuilder()->addThirdLevelElement('content', 'product', [
      'id' => 'search',
      'label' => $this->name,
      'url' => '/backend/elasticSearch/search',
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
      ViewHelper::showFlash('Обновление индекса поиска началось и может занять несколько минут');
      Utils::finishRequest();
      Utils::longLife(15);
      Utils::useDummyLogger();

      $esIndexer = ElasticFactory::createIndexer(ElasticFactory::SEARCH_INDEXER);
      $esIndexer->reindex();
    });

    $this->redirect('/backend/elasticSearch/search');
  }
}