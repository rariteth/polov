<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */
Yii::import('frontend.models.product.components.HeaderManager');
/**
 * Class ProductController
 *
 * @mixin ProductTextBehavior
 * @mixin ProductSortingBehavior
 * @mixin TableListToggleBehavior
 * @mixin PaginationBehavior
 * @mixin AssignmentContentBehavior
 */
class ProductController extends FController
{
  /**
   * @var ProductSection|null
   */
  private $currentSection;

  public function behaviors()
  {
    return CMap::mergeArray(parent::behaviors(), array(
      'productTextBehavior' => array('class' => 'backend.modules.product.modules.text.frontend.ProductTextBehavior'),
      'productSortingBehavior' => array(
        'class' => 'ProductSortingBehavior',
        'defaultSorting' => 'default',
      ),
      'paginationBehavior' => array(
        'class' => 'PaginationBehavior',
        'pageSizeRange' => [21, 33, /*PaginationBehavior::IAS => ['label' => 'Все', 'size' => 45]*/],
        'defaultIndex' => 1
      ),
      'tableListToggleBehavior' => array('class' => 'TableListToggleBehavior'),
      'productGroupBehavior' => array('class' => 'backend.modules.product.modules.group.frontend.ProductGroupBehavior'),
      'assignmentContentBehavior' => array('class' => 'backend.modules.product.modules.assignmentContent.frontend.AssignmentContentBehavior'),
      //'assignmentContent' => 'ProductAssignmentContentBehavior',
    ));
  }

  public function actionCategories()
  {
    $this->breadcrumbs = array('Бренды');

    $criteria = new CDbCriteria();
    $categories = ProductAssignment::model()->getModels('ProductCategory', $criteria);

    $popularCriteria = new CDbCriteria();
    $popularCriteria->compare('t.popular', 1);
    $popularCategories = ProductAssignment::model()->getModels('ProductCategory', $popularCriteria);

    $this->render('categories', array(
      'categories' => ProductCategory::model()->sortByLetters($categories),
      'popularCategories' => $popularCategories,
      'menu' => $this->getMenuBuilder()->getCategoryTypeMenu(),
    ));
  }

  public function actionCategory($category)
  {
    /**
     * @var ProductCategory $modelCategory
     */
    $modelCategory = ProductCategory::model()->findByUrl($category);

    $this->breadcrumbs = array(
      'Бренды' => $this->createUrl('product/categories'),
    );

    $criteria = new CDbCriteria();
    $criteria->compare('a.category_id', $modelCategory->id);

    $filter = Yii::app()->filter->createByGroups(['category']);
    $this->renderPage([$modelCategory], $criteria, [], $filter);
  }

  public function actionPartition($partition)
  {
    /**
     * @var ProductPartition $partitionModel
     */
    $partitionModel = ProductPartition::model()->findByUrl($partition);

    $this->breadcrumbs = array(
      $partitionModel->name
    );

    $this->activeUrl = array(
      array('product/partition', 'partition' => $partitionModel->url),
    );

    $productList = ProductListFactory::getInstance()->createPartitionDataProvider(11, $partitionModel->id);

    $banners = Banner::model()->getByCurrentUrlAll('partition_rotator');

    $this->render('partition', [
      'banners' => $banners,
      'partition' => $partitionModel,
      'dataProvider' => $productList->getDataProvider()
    ]);
  }

  public function actionSection($section)
  {
    /**
     * @var ProductSection $sectionModel
     */
    $sectionModel = ProductSection::model()->findByUrl($section);

    $this->breadcrumbs = [
      $sectionModel->partition->name =>  ['product/partition', 'partition' => $sectionModel->partition->url],
      $sectionModel->name
    ];

    $this->activeUrl = array(
      array('product/section', 'section' => $sectionModel->url),
    );

    $criteria = new CDbCriteria();
    $criteria->compare('a.section_id', $sectionModel->id);
    $this->renderPage([$sectionModel], $criteria);
  }

  public function actionType($type)
  {
    /**
     * @var ProductType $typeModel
     */
    $typeModel = ProductType::model()->findByUrl($type);

    $this->breadcrumbs = array(
      $typeModel->section->partition->name =>  ['product/partition', 'partition' => $typeModel->section->partition->url],
      $typeModel->section->name => array('product/section', 'section' => $typeModel->section->url),
      $typeModel->name
    );

    $this->activeUrl = array(
      array('product/type', 'type' => $typeModel->url),
    );

    $criteria = new CDbCriteria();
    $criteria->compare('a.type_id', $typeModel->id);

    $this->renderPage(array($typeModel, $typeModel->section), $criteria);
  }

  public function actionTypeCategory($type, $category)
  {
    /**
     * @var ProductType $typeModel
     * @var ProductCategory $categoryModel
     */
    $typeModel = ProductType::model()->findByUrl($type);
    $categoryModel = ProductCategory::model()->findByUrl($category);

    $this->breadcrumbs = array(
      $typeModel->section->partition->name =>  ['product/partition', 'partition' => $typeModel->section->partition->url],
      $typeModel->section->name => array('product/section', 'section' => $typeModel->section->url),
      $typeModel->name => array('product/type', 'type' => $typeModel->url),
      $categoryModel->name,
    );

    $this->activeUrl = array(
      array('product/type', 'type' => $typeModel->url),
    );

    $criteria = new CDbCriteria();
    $criteria->compare('a.type_id', $typeModel->id);
    $criteria->compare('a.category_id', $categoryModel->id);

    $filter = Yii::app()->filter->createByGroups(['category']);
    $this->renderPage(array($typeModel, $typeModel->section, $categoryModel), $criteria, [], $filter);
  }

  public function actionTag($url)
  {
    Yii::import('backend.modules.tag.models.Tag');
    $model = Tag::model()->findByAttributes(['url' => $url]);

    if( !$model )
      throw new CHttpException(404, 'Страница не найдена');

    $this->breadcrumbs = [$model->header];

    $productIds = Product::model()->getTagProductIds($model->id);
    $criteria = new CDbCriteria();
    $criteria->addInCondition('t.id', $productIds);

    $filter = $model->isSmallFilter() ? Yii::app()->filter->createByGroups(['tag']) : null;

    $this->renderPage([$model], $criteria, [], $filter);
  }

  public function actionOne($url)
  {
    /**
     * @var Product $productModel
     */
    $productModel = Product::model()->visible()->findByUrl($url);

    $this->breadcrumbs = [
      $productModel->partition->name => ['product/partition', 'partition' => $productModel->partition->url],
      $productModel->section->name => ['product/section', 'section' => $productModel->section->url],
    ];

    if( isset($productModel->type) )
      $this->breadcrumbs[$productModel->type->name] = ['product/type', 'type' => $productModel->type->url];

    $deliveryService = new \argilla\ext\onTime\DeliveryService();
    $deliveryInformation = $deliveryService->getDeliveryInformation(Yii::app()->location->getCurrentLocation()->getId(), GitinvestHelper::createParcelList([$productModel]));

    $data = array(
      'model' => $productModel,
      'similarDataProvider' => $productModel->getSimilarProducts(12),
      'relatedDataProvider' => $productModel->getRelatedProducts(12),
      'deliveryInformation' => $deliveryInformation
    );

    if( Yii::app()->request->isAjaxRequest )
    {
      $this->renderPartial('_product_line', array('data' => $productModel));
    }
    else
    {
      $this->render('one/product', $data);
    }
  }

  public function actionCatalogMenu()
  {
    $this->renderPartial('/product/_catalog_menu', []);
  }

  public function isFirstPage()
  {
    return (int)Yii::app()->request->getParam('page', 1) === 1;
  }

  /*  public function actionAddThroughPopup()
  {
    $model = Product::model()->findByPk(Yii::app()->request->getPost('id'));

    if( !Yii::app()->request->isAjaxRequest || !$model )
      throw new CHttpException(404, 'Страница не найдена');

    $this->renderPartial('one/_offers_popup', array('model' => $model, 'popup' => true));
  }*/

  public function getShowCase($sectionId)
  {
    /**
     * @var ProductGroup[] $groups
     */
    $groups = ProductGroup::model()->getGroupsByPartitionSection($sectionId);
    $showcase = new Showcase(new CDbCriteria(array('limit' => 10)));

    foreach($groups as $group)
    {
      $ids = $group->getProducts();
      $parameters = array('groupId' => $group->id, 'altName' => $group->alt_name);
      $showcase->createTabByInCondition($group->name, 't.id', $ids, $parameters);
    }

    return $showcase;
  }

  /**
   * @return null|ProductSection
   */
  public function getCurrentSection()
  {
    return $this->currentSection;
  }

  private function setCurrentSection($models)
  {
    if( $productSection = Arr::findClass($models, 'ProductSection') )
    {
      $this->currentSection = $productSection;
    }
    else if( $productType = Arr::findClass($models, 'ProductType') )
    {
      $this->currentSection = $productType->section;
    }
  }

  /**
   * @param array $models
   * @param CDbCriteria $criteria
   * @param array $renderData
   * @param \argilla\filter\components\Filter|null $filter
   *
   * @throws CException
   */
  private function renderPage(array $models, CDbCriteria $criteria, $renderData = [], $filter = null)
  {
    if( is_null($filter) )
      $filter = Yii::app()->filter->createCommon();

    $this->setCurrentSection($models);

    $productList = ProductListFactory::getInstance()->createProductListForProductController($criteria, $this->getSorting(), $filter, $this->isTable());
    $dataProvider = $productList->getDataProvider();

    //$filter->setSelectedModels($models);

    $headerManager = new HeaderManager();
    $headerManager->setModels($models);
    $headerManager->setFilter($filter);

    $data = CMap::mergeArray($renderData, [
      'headerManager' => $headerManager,
      'model' => Arr::reset($models),
      'models' => $models,
      'dataProvider' => $dataProvider,
      'filter' => $filter,
      'banners' => Banner::model()->active()->getByCurrentUrlAll('catalog'),
    ]);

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
