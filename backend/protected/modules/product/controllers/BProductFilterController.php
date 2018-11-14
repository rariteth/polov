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
  public $position = 500;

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

  public function actionHelper()
  {
    $type = Yii::app()->request->getParam('type');
    $parameter = Yii::app()->request->getParam('parameter');

    $attrHelper = new FilterAttributesHelper();
    echo $attrHelper->getData($type, $parameter);
  }
}
