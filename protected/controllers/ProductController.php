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
 * @mixin TableListToggleBehavior
 */
class ProductController extends FController
{
  public $pageSize = 24;

  /**
   * @var ProductSection используется для сортировки фльтра по брендам
   */
  public $currentSection;

  /**
   * @var ProductPartition используется для построения меню
   */
  private $currentPartition;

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

  public function getCurrentPartition()
  {
    return $this->currentPartition;
  }

  public function actionCategories($partition)
  {
    $model = ProductPartition::model()->findByAttributes(array('url' => $partition));

    if( !$model )
      throw new Http404Exception();

    $this->breadcrumbs = array('Бренды');
    $this->currentPartition = $model->id;

    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $model->id);
    $categories = ProductAssignment::model()->getModels('ProductCategory', $criteria);

    $this->render('categories/categories', array(
      'model' => $model,
      'categories' => ProductCategory::model()->sortByLetters($categories),
    ));
  }

  public function actionCategory($partition, $category)
  {
    /**
     * @var ProductPartition $modelPartition
     * @var ProductCategory $modelCategory
     */
    $modelPartition = ProductPartition::model()->findByAttributes(array('url' => $partition));
    $modelCategory = ProductCategory::model()->findByAttributes(array('url' => $category));

    if( !$modelPartition || !$modelCategory )
      throw new CHttpException(404, 'Страница не найдена');

    $this->currentPartition = $modelPartition->id;
    $this->breadcrumbs = array(
      'Бренды' => $this->createUrl('product/categories'),
      $modelCategory->name,
    );

    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $modelPartition->id);
    $criteria->compare('a.category_id', $modelCategory->id);

    $this->renderPage(array($modelCategory, $modelPartition), $criteria);
  }

  public function actionPartition($partition)
  {
    /**
     * @var ProductPartition $model
     */
    $model = ProductPartition::model()->findByAttributes(array('url' => $partition));

    if( !$model )
      throw new CHttpException(404, 'Страница не найдена');

    $this->breadcrumbs = array(
      $model->name,
    );

    $this->currentPartition = $model->id;
    $banners = Banner::model()->active()->getByCurrentUrlAll('partition');
    $rotator = Banner::model()->active()->getByCurrentUrlAll('partition_rotator');

    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $model->id);
    $criteria->compare('t.main', 1);
    $criteria->limit = 20;
    $categories = ProductAssignment::model()->getModels('ProductCategory', $criteria);

    $this->render('partition/partition', array(
      'model' => $model,
      'banners' => $banners,
      'rotator' => $rotator,
      'categories' => $categories,
    ));
  }

  public function actionSection($partition, $section)
  {
    /**
     * @var ProductPartition $partitionModel
     * @var ProductSection $sectionModel
     */
    $partitionModel = ProductPartition::model()->findByAttributes(array('url' => $partition));
    $sectionModel = ProductSection::model()->findByAttributes(array('url' => $section));

    if( !$sectionModel || !$partitionModel || $sectionModel->partition->id != $partitionModel->id )
      throw new CHttpException(404, 'Страница не найдена');

    $this->currentPartition = $sectionModel->partition->id;

    $this->breadcrumbs = array(
      $sectionModel->partition->name => array('product/partition', 'partition' => $sectionModel->partition->url),
      $sectionModel->name,
    );

    $this->activeUrl = array(
      array('product/partition', 'partition' => $sectionModel->partition->url),
      array('product/section', 'partition' => $sectionModel->partition->url, 'section' => $sectionModel->url),
    );

    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $partitionModel->id);
    $criteria->compare('a.section_id', $sectionModel->id);
    $dataProviderList = new DataProviderList('ProductType', $criteria, 5);
    $types = ProductAssignment::model()->getModels('ProductType', $criteria);

    $productList = new ProductList($criteria, $this->getSorting(), true, $this->getFilter());
    $productList->getDataProvider();

    $this->render('section/section', array(
      'model' => $sectionModel,
      'dataProviderList' => $dataProviderList,
      'types' => $types,
      'tags' => Product::model()->getTagGroupedByType(),
      'banners' => Banner::model()->active()->getByCurrentUrlAll('catalog'),
    ));
  }

  public function actionType($partition, $type)
  {
    /**
     * @var ProductPartition $partitionModel
     * @var ProductType $typeModel
     */
    $partitionModel = ProductPartition::model()->findByAttributes(array('url' => $partition));
    $typeModel = ProductType::model()->findByAttributes(array('url' => $type));

    if( !$typeModel || !$partitionModel || $partitionModel->id != $typeModel->section->partition->id )
      throw new CHttpException(404, 'Страница не найдена');

    $this->currentPartition = $partitionModel->id;
    $this->currentSection = $typeModel->section;

    $this->breadcrumbs = array(
      $partitionModel->name => array('product/partition', 'partition' => $partitionModel->url),
      $typeModel->section->name => array('product/section', 'partition' => $partitionModel->url, 'section' => $typeModel->section->url),
      $typeModel->name,
    );

    $this->activeUrl = array(
      array('product/partition', 'partition' => $partitionModel->url),
      array('product/type', 'partition' => $partitionModel->url, 'type' => $typeModel->url),
    );

    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $partitionModel->id);
    $criteria->compare('a.type_id', $typeModel->id);

    $this->renderPage(array($typeModel), $criteria);
  }

  public function actionAction($partition, $action)
  {
    $partitionModel = ProductPartition::model()->findByAttributes(array('url' => $partition));
    $actionModel = Action::model()->findByAttributes(array('url' => $action));

    $this->currentPartition = $partitionModel->id;

    $this->breadcrumbs = array(
      $partitionModel->name => array('product/partition', 'partition' => $partitionModel->url),
      'Акции' => array('action/partition', 'partition' => $partitionModel->url),
      $actionModel->name,
    );

    $this->activeUrl = array(
      array('product/partition', 'partition' => $partitionModel->url),
    );

    $criteria = $actionModel->getActionCriteria(null);
    $this->renderPage(array($actionModel), $criteria);
  }

  public function actionVip()
  {
    $partitionModel = ProductPartition::model()->findByPk(ProductPartition::BIKE_ID);
    $this->currentPartition = $partitionModel->id;

    $this->breadcrumbs = array(
      $partitionModel->name => array('product/partition', 'partition' => $partitionModel->url),
      'Преимиальные велосипеды',
    );

    $this->activeUrl = array(
      array('product/partition', 'partition' => $partitionModel->url),
    );

    $criteria = new CDbCriteria();
    $criteria->compare('a.section_id', ProductSection::BIKES_ID);
    $criteria->compare('price', '>115000');

    $this->renderPage(array($partitionModel), $criteria);
  }

  public function actionTag($id)
  {
    Yii::import('backend.modules.tag.models.Tag');
    $model = Tag::model()->findByPk($id);

    if( !$model )
      throw new CHttpException(404, 'Страница не найдена');

    $productIds = Product::model()->getTagProductIds($model->id);
    $criteria = new CDbCriteria();
    $criteria->addInCondition('t.id', $productIds);

    $this->renderPage(array($model), $criteria);
  }

  public function actionOne($partition, $section, $type, $url)
  {
    /**
     * @var Product $model
     */
    $model = Product::model()->visible()->findByAttributes(array('url' => $url));
    $modelPartition = ProductPartition::model()->findByAttributes(array('url' => $partition));
    $modelSection = ProductSection::model()->findByAttributes(array('url' => $section));
    $modelType = ProductType::model()->findByAttributes(array('url' => $type));

    if( !$model->validateUrl($modelPartition, $modelSection, $modelType) )
      throw new CHttpException(404, 'Страница не найдена');

    $this->currentPartition = $model->section->partition->id;

    $this->breadcrumbs = array(
      $modelPartition->name => array('product/partition', 'partition' => $modelPartition->url),
      $modelSection->name => array('product/section', 'partition' => $modelPartition->url, 'section' => $modelSection->url),
      $modelType->name => array('product/type', 'partition' => $modelPartition->url, 'type' => $modelType->url),
      $model->name,
    );

    $this->activeUrl = array(
      array('product/partition', 'partition' => $modelPartition->url),
      array('product/type', 'partition' => $modelPartition->url, 'type' => $modelType->url),
    );

    $data = array(
      'model' => $model,
      'similarDataProvider' => $model->getSimilarProducts(5),
      'relatedDataProvider' => $model->getRelatedProducts(5),
      'documents' => $model->getImages('document'),
      'reviews' => $model->reviews,
      'services' => $model->getServices()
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

  public function getShowCase($partitionId)
  {
    $criteria = new CDbCriteria(array('limit' => 10));
    $criteria->compare('a.partition_id', $partitionId);
    $criteria->compare('t.popular', 1);

    $showcase = new Showcase($criteria);

    $showcase->createTabByCondition('Распродажа', 't.discount', 1);
    $showcase->createTabByCondition('Новинки', 't.novelty', 1);
    $showcase->createTabByCondition('Хиты продаж<span class="not-mobile">. Самое популярное</span>', 't.spec', 1);

    return $showcase;
  }

  private function renderPage(array $models, CDbCriteria $criteria)
  {
    Yii::app()->meta->addModels($models);

    $productList  = new ProductList($criteria, $this->getSorting(), true, $this->getFilter());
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