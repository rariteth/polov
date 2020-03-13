<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.modules.product.components.facet.FilterData');
Yii::import('backend.modules.product.components.filterAttributesHelper.FilterAttributesHelper');

class BProductFilterController extends BController
{
  public $position = 250;

  public $name = 'Фильтр продуктов';

  public $modelClass = 'BFacetParameter';

  /**
   * @throws BTestRedirectException
   * @throws CException
   */
  public function actionReindex()
  {
    Yii::app()->attachEventHandler('onEndRequest', function ($event) {
      ViewHelper::showFlash('Обновление фильтров началось и может занять несколько минут');
      Utils::finishRequest();
      Utils::longLife(15);
      Utils::useDummyLogger();

      $esIndexer = \argilla\elasticSearch\common\ElasticFactory::createIndexer(\argilla\elasticSearch\common\ElasticFactory::FACET_INDEXER);
      $esIndexer->reindex();
    });

    $this->redirect('/backend/product/productFilter/index');
  }

  public function actionFilterItemsEdit($id)
  {
    $interactor = new FilterItemsInteractor();

    try
    {
      $interactor->run($id, Yii::app()->request->getPost('BFacetVariant'));
    }
    catch(Exception $exception)
    {
      Yii::app()->user->setFlash('error', $exception->getMessage());
    }

    $data = $interactor->get();

    $this->render('_items', $data);
  }

  public function actionDeleteRelated()
  {
    if( Yii::app()->request->getPost('relation') != 'items')
    {
      $defaultAction = new BRelatedActionDelete($this, $this->id);
      $defaultAction->run();
    }
    else
    {
      $interactor = new FilterItemsInteractor();
      $interactor->delete(Yii::app()->request->getPost('id'));
    }
  }
}
