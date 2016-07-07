<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */

/**
 * Class ProductController
 * @mixin ProductTextBehavior
 * @mixin ProductFilterBehavior
 * @mixin ProductSortingBehavior
 */
class ProductController extends FController
{
  public $pageSize = 24;

  private $partitionMenu = array();

  public function behaviors()
  {
    return CMap::mergeArray(parent::behaviors(), array(
      'productTextBehavior' => array('class' => 'backend.modules.product.modules.text.frontend.ProductTextBehavior'),
      'productFilterBehavior' => array('class' => 'ProductFilterBehavior'),
      'productSortingBehavior' => array(
        'class' => 'ProductSortingBehavior',
        'defaultSorting' => 'default',
        'pageSizeRange' => array(24, 48, 96)
      ),
      'tableListToggleBehavior' => array('class' => 'TableListToggleBehavior'),
    ));
  }

  public function getPartitionMenu()
  {
    return $this->partitionMenu;
  }

  public function actionCategories()
  {
    $this->breadcrumbs = array('Производители');

    $categories = ProductCategory::model()->findAll();

    $this->render('categories', array('categories' => $categories));
  }

  public function actionCategory($category)
  {
    /**
     * @var ProductCategory $model
     */
    $model = ProductCategory::model()->findByAttributes(array('url' => $category));

    if( !$model )
      throw new CHttpException(404, 'Страница не найдена');

    $this->breadcrumbs = array(
      'Производители' => $this->createUrl('product/categories'),
      $model->name,
    );
    $this->tableListToggleBehavior->setRoute(['section' => 'brand']);

    $criteria = new CDbCriteria();
    $criteria->compare('a.category_id', $model->id);

    $this->renderPage(array($model), $criteria);
  }

  public function actionPartition($partition)
  {
    /**
     * @var ProductPartition $model
     */
    $model = ProductPartition::model()->findByAttributes(array('url' => $partition));

    if( !$model )
      throw new CHttpException(404, 'Страница не найдена');

    $this->partitionMenu = $this->getMenuBuilder()->getPartitionMenu($model->id);

    $this->breadcrumbs = array(
      $model->name,
    );

    $types = ProductType::model()->findAll();
    $criteria = new CDbCriteria();

    $productList = new ProductList($criteria);
    $dataProvider = new CArrayDataProvider(array_slice($productList->getDataProvider()->getData(), 0, 5));

    $this->render('content', array(
      'model' => $model,
      'dataProvider' => $dataProvider,
    ));
  }

  public function actionSection($section)
  {
    /**
     * @var ProductSection $model
     */
    $model = ProductSection::model()->findByAttributes(array('url' => $section));

    if( !$model )
      throw new CHttpException(404, 'Страница не найдена');

    $this->partitionMenu = $this->getMenuBuilder()->getPartitionMenu($model->partition->id);

    $this->breadcrumbs = array(
      $model->partition->name => array('product/partition', 'partition' => $model->partition->url),
      $model->name,
    );

    $criteria = new CDbCriteria();
    $criteria->compare('a.section_id', $model->id);
    $dataProviderList = new DataProviderList('ProductType', $criteria, 5);

    $this->render('section/section', array(
      'model' => $model,
      'dataProviderList' => $dataProviderList,
      'types' => Arr::get($this->partitionMenu[$model->id], 'items'),
    ));
  }

  public function actionType($type)
  {
    /**
     * @var ProductType $model
     */
    $model = ProductType::model()->findByAttributes(array('url' => $type));

    if( !$model )
      throw new CHttpException(404, 'Страница не найдена');

    $this->partitionMenu = $this->getMenuBuilder()->getPartitionMenu($model->section->partition->id);

    $this->breadcrumbs = array(
      $model->section->partition->name => array('product/partition', 'partition' => $model->section->partition->url),
      $model->section->name => array('product/section', 'section' => $model->section->url),
      $model->name,
    );

    $criteria = new CDbCriteria();
    $criteria->compare('a.type_id', $model->id);

    $this->renderPage(array($model), $criteria);
  }

  public function actionOne($url)
  {
    /**
     * @var Product $model
     */
    $model = Product::model()->visible()->findByAttributes(array('url' => $url));

    if( !$model )
      throw new CHttpException(404, 'Страница не найдена');

    $this->partitionMenu = $this->getMenuBuilder()->getPartitionMenu($model->section->partition->id);

    $this->breadcrumbs = array(
      $model->section->name => array('product/section', 'section' => $model->section->url),
      $model->name,
    );

    $data = array(
      'model' => $model,
      'similarDataProvider' => $model->getSimilarProducts(4),
      'relatedDataProvider' => $model->getRelatedProducts(4),
    );

    if( Yii::app()->request->isAjaxRequest )
      $this->renderPartial('_details', array('data' => $model));
    else
      $this->render('one/product', $data);
  }

  public function isFirstPage()
  {
    $page = Yii::app()->request->getParam('page');
    return $page === null || $page == 1;
  }

  public function actionAddThroughPopup()
  {
    $model = Product::model()->findByPk(Yii::app()->request->getPost('id'));

    if( !Yii::app()->request->isAjaxRequest || !$model )
      throw new CHttpException(404, 'Страница не найдена');

    $this->renderPartial('one/_offers_popup', array('model' => $model, 'popup' => true));
  }

  private function renderPage(array $models, CDbCriteria $criteria)
  {
    Yii::app()->meta->addModels($models);

    $this->tableListToggleBehavior->setRouteByModels($models);

    $productList = new ProductList($criteria, $this->getSorting(), true, $this->getFilter());
    $productList->autoloadOffers = true;

    $dataProvider = $productList->getDataProvider();

    $this->getFilter()->setSelectedModels($models);

    $data = array(
      'model' => Arr::reset($models),
      'dataProvider' => $dataProvider,
      'filter' => $this->getFilter(),
      'banners' => Banner::model()->active()->getByCurrentUrlAll('catalog'),
      'left_banners' => Banner::model()->active()->getByLocationAll('catalog_left'),
    );

    if( Yii::app()->request->isAjaxRequest )
    {
      $this->renderPartial('content', $data);
    }
    else
    {
      $this->render('content', $data);
    }
  }
}