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
 * @mixin PaginationBehavior
 * @mixin WaitIncomingFormBehavior
 * @mixin BuyCheaperFormBehavior
 * @property ProductAssignmentContentBehavior $assignmentContent
 */
class ProductController extends FController
{
  /**
   * @var ProductSection используется для сортировки фльтра по брендам
   */
  public $currentSection;

  /**
   * @var ProductType используется для в филтрах для выботки коллекций только из выбранного типа
   */
  public $currentType;

  public $productIcons = array(
    'novinka' => array('label' => 'Новинки', 'condition' => 'novelty'),
    'akciya' => array('label' => 'Акция', 'condition' => 'action'),
    'hit-prodazh' => array('label' => 'Хиты продаж', 'condition' => 'hit'),
    'rasprodazha' => array('label' => 'Тотальная распродажа', 'condition' => 'sale'),
    'specialnaya-tsena' => array('label' => 'Специальная цена', 'condition' => 'special_price'),
    'podarok' => array('label' => 'Подарок', 'condition' => 'gift'),
  );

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
      ),
      'paginationBehavior' => array(
        'class' => 'PaginationBehavior',
        'pageSizeRange' => [24, 48, 96, PaginationBehavior::IAS => ['label' => 'Все', 'size' => 96]],
        'defaultIndex' => 1
      ),
      'tableListToggleBehavior' => array('class' => 'TableListToggleBehavior'),
      'waitIncomingFormBehavior' => array('class' => 'WaitIncomingFormBehavior'),
      'productGroupBehavior' => array('class' => 'backend.modules.product.modules.group.frontend.ProductGroupBehavior'),
      'buyCheaperFormBehavior' => array('class' => 'BuyCheaperFormBehavior'),
      'assignmentContent' => 'ProductAssignmentContentBehavior',
    ));
  }

  public function getCurrentPartition()
  {
    return !empty($this->currentPartition) ? $this->currentPartition : $this->asa('controller')->getCurrentPartition();
  }

  public function actionCategories($partition)
  {
    $model = ProductPartition::model()->findByUrl($partition);

    $this->breadcrumbs = array('Бренды');
    $this->currentPartition = $model->id;

    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $model->id);
    $criteria->compare('p.dump', 1);
    $categories = ProductAssignment::model()->getModels('ProductCategory', $criteria);

    $popularCriteria = new CDbCriteria();
    $popularCriteria->compare('a.partition_id', $model->id);
    $popularCriteria->compare('t.popular', 1);
    $popularCriteria->compare('p.dump', 1);
    $popularCategories = ProductAssignment::model()->getModels('ProductCategory', $popularCriteria);

    $this->render('categories/categories', array(
      'model' => $model,
      'categories' => ProductCategory::model()->sortByLetters($categories),
      'popularCategories' => $popularCategories,
    ));
  }

  public function actionCategory($partition, $category)
  {
    /**
     * @var ProductPartition $modelPartition
     * @var ProductCategory $modelCategory
     */
    $modelPartition = ProductPartition::model()->findByUrl($partition);
    $modelCategory = ProductCategory::model()->findByUrl($category);

    $this->currentPartition = $modelPartition->id;
    $this->breadcrumbs = array(
      'Бренды' => $this->createUrl('product/categories', ['partition' => $partition]),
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
    $model = ProductPartition::model()->findByUrl($partition);

    $this->breadcrumbs = array(
      $model->name,
    );

    $this->currentPartition = $model->id;
    $banners = Banner::model()->active()->getByCurrentUrlAll('partition');
    $bannerManager = new BannerManager();
    $bannerManager->fill($banners);
    $rotator = Banner::model()->active()->getByCurrentUrlAll('partition_rotator');

    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $model->id);
    $criteria->compare('t.main', 1);
    $criteria->limit = 20;
    $categories = ProductAssignment::model()->getModels('ProductCategory', $criteria);

    $this->render('partition/partition', array(
      'model' => $model,
      'bannerManager' => $bannerManager,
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
    $partitionModel = ProductPartition::model()->findByUrl($partition);
    $sectionModel = ProductSection::model()->findByUrl($section);

    if( $sectionModel->partition->id != $partitionModel->id )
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

    $tags = Product::model()->getTagBySection($sectionModel->id);
    $catalogTags = Arr::filter($tags, 'catalog_visible', '1');
    $selectionTags = Arr::filter($tags, 'selection_visible', '1');
    $selectionTagsMenu = $this->getMenuBuilder()->createTagMenu($this->productIcons, $partitionModel, $selectionTags);

    if( Yii::app()->request->isAjaxRequest )
    {
      $this->renderSelectionBlock(['selectionTagsMenu' => $selectionTagsMenu]);
      Yii::app()->end();
    }

    $this->render('section/section', array(
      'model' => $sectionModel,
      'typeMenu' => $this->getMenuBuilder()->getTypeMenu($sectionModel->id),
      'showcase' => $this->getShowCase($sectionModel->partition->id, $sectionModel->id),
      'services' => $sectionModel->getAssociationForMe('Product')->getModels(),
      'selectionTagsMenu' => $selectionTagsMenu,
      'catalogTagsMenu' => $this->getMenuBuilder()->createTagMenu($this->productIcons, $partitionModel, $catalogTags)
    ));
  }

  public function actionSelection()
  {
    $criteria = new CDbCriteria();
    $criteria->compare('a.section_id', ProductSection::BIKES_ID);
    $this->setFilter(ProductFilterBehavior::SELECTION_FILTER_KEY);

    if( Yii::app()->request->isPostRequest && Yii::app()->request->getPost(ProductFilterBehavior::SELECTION_FILTER_KEY, ['submit'])['submit'] == 1 )
    {
      Yii::app()->request->redirect($this->getCurrentUrl());
    }

    $model = new stdClass();
    $model->name = 'Подбор велосипеда';

    $this->renderPage([$model], $criteria);
  }

  public function actionTypePopup($typeId)
  {
    $typeModel = ProductType::model()->findByPk($typeId);

    if( !$typeModel )
      throw new Http404Exception();

    $daoProduct = new DaoProduct();

    $criteria = new CDbCriteria();
    $criteria->compare('a.type_id', $typeModel->id);
    $criteria->compare('a.visible', 1);
    $criteria->compare('t.visible', 1);
    $criteria->compare('t.dump', 1);
    $productsAmount = $daoProduct->countProducts($criteria);

    $criteria = new CDbCriteria();
    $criteria->compare('a.type_id', $typeModel->id);
    $criteria->addCondition('t.price_old > 0');
    $criteria->compare('t.dump', '<>'.ProductDump::NOT_AVAILABLE);
    $criteria->limit = 5;
    $productList = new ProductList($criteria, false, false);

    $this->renderPartial('section/type_popup', array(
      'model' => $typeModel,
      'productsAmount' => $productsAmount,
      'collectionMenu' => $this->getMenuBuilder()->getCollectionMenu($typeModel->id),
      'dataProvider' => $productList->getDataProvider()
    ));
  }

  public function actionType($partition, $type)
  {
    /**
     * @var ProductPartition $partitionModel
     * @var ProductType $typeModel
     */
    $partitionModel = ProductPartition::model()->findByUrl($partition);
    $typeModel = ProductType::model()->findByUrl($type);

    if( $partitionModel->id != $typeModel->section->partition->id )
      throw new CHttpException(404, 'Страница не найдена');

    $this->currentPartition = $partitionModel->id;
    $this->currentSection = $typeModel->section;
    $this->currentType = $typeModel;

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

  public function actionSectionCategory($partition, $section, $category)
  {
    /**
     * @var ProductPartition $partitionModel
     * @var ProductSection $sectionModel
     * @var ProductCategory $categoryModel
     */
    $partitionModel = ProductPartition::model()->findByUrl($partition);
    $sectionModel = ProductSection::model()->findByUrl($section);
    $categoryModel = ProductCategory::model()->findByUrl($category);

    if( $partitionModel->id != $sectionModel->partition->id )
      throw new CHttpException(404, 'Страница не найдена');

    $this->currentPartition = $partitionModel->id;
    $this->currentSection = $sectionModel;

    $this->breadcrumbs = array(
      $partitionModel->name => array('product/partition', 'partition' => $partitionModel->url),
      $sectionModel->name => array('product/section', 'partition' => $partitionModel->url, 'section' => $sectionModel->url),
      $categoryModel->name,
    );

    $this->activeUrl = array(
      array('product/partition', 'partition' => $partitionModel->url),
      array('product/section', 'partition' => $partitionModel->url, 'section' => $sectionModel->url),
    );

    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $partitionModel->id);
    $criteria->compare('a.section_id', $sectionModel->id);
    $criteria->compare('a.category_id', $categoryModel->id);

    $this->renderPage(array($categoryModel, $sectionModel, $partitionModel), $criteria);
  }

  public function actionSectionCategoryYear($partition, $section, $category, $year)
  {
    /**
     * @var ProductPartition $partitionModel
     * @var ProductSection $sectionModel
     * @var ProductCategory $categoryModel
     * @var ProductYear $yearModel
     */
    $partitionModel = ProductPartition::model()->findByUrl($partition);
    $sectionModel = ProductSection::model()->findByUrl($section);
    $categoryModel = ProductCategory::model()->findByUrl($category);
    $yearModel = ProductYear::model()->findByUrl($year);

    if( $partitionModel->id != $sectionModel->partition->id )
      throw new CHttpException(404, 'Страница не найдена');

    $this->currentPartition = $partitionModel->id;
    $this->currentSection = $sectionModel;

    $this->breadcrumbs = array(
      $partitionModel->name => array('product/partition', 'partition' => $partitionModel->url),
      $sectionModel->name => array('product/section', 'partition' => $partitionModel->url, 'section' => $sectionModel->url),
      $categoryModel->name => array('product/sectionCategory', 'partition' => $partitionModel->url, 'section' => $sectionModel->url, 'category' => $categoryModel->url),
      $yearModel->name,
    );

    $this->activeUrl = array(
      array('product/partition', 'partition' => $partitionModel->url),
      array('product/section', 'partition' => $partitionModel->url, 'section' => $sectionModel->url),
    );

    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $partitionModel->id);
    $criteria->compare('a.section_id', $sectionModel->id);
    $criteria->compare('a.category_id', $categoryModel->id);
    $criteria->compare('a.year_id', $yearModel->id);

    $this->renderPage(array($yearModel, $categoryModel, $sectionModel), $criteria);
  }

  public function actionTypeCategory($partition, $category, $type)
  {
    /**
     * @var ProductPartition $partitionModel
     * @var ProductType $typeModel
     * @var ProductCategory $categoryModel
     */
    $partitionModel = ProductPartition::model()->findByUrl($partition);
    $typeModel = ProductType::model()->findByUrl($type);
    $categoryModel = ProductCategory::model()->findByUrl($category);

    if( $partitionModel->id != $typeModel->section->partition->id )
      throw new CHttpException(404, 'Страница не найдена');

    $this->currentPartition = $partitionModel->id;
    $this->currentSection = $typeModel->section;

    $this->breadcrumbs = array(
      $partitionModel->name => array('product/partition', 'partition' => $partitionModel->url),
      $typeModel->name => array('product/type', 'partition' => $partitionModel->url, 'type' => $typeModel->url),
      $categoryModel->name,
    );

    $this->activeUrl = array(
      array('product/partition', 'partition' => $partitionModel->url),
      array('product/section', 'partition' => $partitionModel->url, 'section' => $typeModel->section->url),
    );

    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $partitionModel->id);
    $criteria->compare('a.section_id', $typeModel->section->id);
    $criteria->compare('a.type_id', $typeModel->id);
    $criteria->compare('a.category_id', $categoryModel->id);

    $this->renderPage(array($categoryModel, $typeModel), $criteria);
  }

  public function actionCollectionCategory($partition, $category, $collection)
  {
    /**
     * @var ProductPartition $partitionModel
     * @var ProductCollection $collectionModel
     * @var ProductCategory $categoryModel
     */
    $partitionModel = ProductPartition::model()->findByUrl($partition);
    $categoryModel = ProductCategory::model()->findByUrl($category);
    $collectionModel = ProductCollection::model()->findByUrl($collection);

    if( $partitionModel->id != $collectionModel->type->section->partition->id )
      throw new CHttpException(404, 'Страница не найдена');

    $this->currentPartition = $partitionModel->id;
    $this->currentSection = $collectionModel->type->section;

    $this->breadcrumbs = array(
      $partitionModel->name => array('product/partition', 'partition' => $partitionModel->url),
      $collectionModel->type->name => array('product/type', 'partition' => $partitionModel->url, 'type' => $collectionModel->type->url),
      $collectionModel->name => array('product/collection', 'partition' => $partitionModel->url, 'collection' => $collectionModel->url),
      $categoryModel->name,
    );

    $this->activeUrl = array(
      array('product/partition', 'partition' => $partitionModel->url),
      array('product/section', 'partition' => $partitionModel->url, 'section' => $collectionModel->type->section->url),
    );

    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $partitionModel->id);
    $criteria->compare('a.collection_id', $collectionModel->id);
    $criteria->compare('a.category_id', $categoryModel->id);

    $this->renderPage(array($categoryModel, $collectionModel), $criteria);
  }

  public function actionTypeYear($partition, $type, $year)
  {
    /**
     * @var ProductPartition $partitionModel
     * @var ProductType $typeModel
     * @var ProductYear $yearModel
     */
    $partitionModel = ProductPartition::model()->findByUrl($partition);
    $typeModel = ProductType::model()->findByUrl($type);
    $yearModel = ProductYear::model()->findByUrl($year);

    if( $partitionModel->id != $typeModel->section->partition->id )
      throw new CHttpException(404, 'Страница не найдена');

    $this->currentPartition = $partitionModel->id;
    $this->currentSection = $typeModel->section;

    $this->breadcrumbs = array(
      $partitionModel->name => array('product/partition', 'partition' => $partitionModel->url),
      $typeModel->name => array('product/type', 'partition' => $partitionModel->url, 'type' => $typeModel->url),
      $yearModel->name,
    );

    $this->activeUrl = array(
      array('product/partition', 'partition' => $partitionModel->url),
      array('product/section', 'partition' => $partitionModel->url, 'section' => $typeModel->section->url),
    );

    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $partitionModel->id);
    $criteria->compare('a.section_id', $typeModel->section->id);
    $criteria->compare('a.type_id', $typeModel->id);
    $criteria->compare('a.year_id', $yearModel->id);

    $this->renderPage(array($yearModel, $typeModel), $criteria);
  }

  public function actionCollection($partition, $collection)
  {
    /**
     * @var ProductPartition $partitionModel
     * @var ProductCollection $collectionModel
     */
    $partitionModel = ProductPartition::model()->findByUrl($partition);
    $collectionModel = ProductCollection::model()->findByUrl($collection);

    if( $partitionModel->id != $collectionModel->type->section->partition->id )
      throw new CHttpException(404, 'Страница не найдена');

    $this->currentPartition = $partitionModel->id;
    $this->currentSection = $collectionModel->type->section;

    $this->breadcrumbs = array(
      $partitionModel->name => array('product/partition', 'partition' => $partitionModel->url),
      $collectionModel->type->section->name => array('product/section', 'partition' => $partitionModel->url, 'section' => $collectionModel->type->section->url),
      $collectionModel->type->name => array('product/type', 'partition' => $partitionModel->url, 'type' => $collectionModel->type->url),
      $collectionModel->name,
    );

    $this->activeUrl = array(
      array('product/partition', 'partition' => $partitionModel->url),
      array('product/type', 'partition' => $partitionModel->url, 'type' => $collectionModel->type->url),
    );

    $this->getFilter()->removeElement('collection_id');

    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $partitionModel->id);
    $criteria->compare('a.collection_id', $collectionModel->id);

    $this->renderPage(array($collectionModel), $criteria);
  }

  public function actionAction($partition, $action)
  {
    /**
     * @var ProductPartition $partitionModel
     * @var Action $actionModel
     */
    $partitionModel = ProductPartition::model()->findByUrl($partition);
    $actionModel = Action::model()->findByUrl($action);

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

  public function actionVitrine($vitrine)
  {
    /**
     * @var ProductGroup $model
     */
    $group = ProductGroup::model()->findByPk($vitrine);

    if( !$group )
      throw new Http404Exception();

    $criteria = new CDbCriteria();
    $criteria->compare('dump', '<>'.ProductDump::NOT_AVAILABLE);
    $criteria->addInCondition('t.id', $group->getProducts());
    $this->setFilter(ProductFilterBehavior::SELECTION_FILTER_KEY);

    $model = new stdClass();
    $model->name = $group->alt_name;

    $this->renderPage([$model], $criteria);
  }

  public function actionIcon($partition, $icon)
  {
    if( !in_array($icon, array_keys($this->productIcons)) )
      throw new Http404Exception();

    /**
     * @var ProductPartition $partitionModel
     */
    $partitionModel = ProductPartition::model()->findByUrl($partition);
    $this->currentPartition = $partitionModel->id;

    $this->breadcrumbs = array(
      $partitionModel->name => array('product/partition', 'partition' => $partitionModel->url),
      $this->productIcons[$icon]['label'],
    );

    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $partitionModel->id);
    $criteria->compare('t.'.$this->productIcons[$icon]['condition'], 1);

    $this->renderPage(array($partitionModel), $criteria);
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

  public function actionTag($url)
  {
    Yii::import('backend.modules.tag.models.Tag');
    $model = Tag::model()->findByAttributes(['url' => $url]);

    if( !$model )
      throw new CHttpException(404, 'Страница не найдена');

    $productIds = Product::model()->getTagProductIds($model->id);
    $criteria = new CDbCriteria();
    $criteria->addInCondition('t.id', $productIds);

    $this->renderPage(array($model), $criteria);
  }

  public function actionOne($partition, $url)
  {
    /**
     * @var ProductPartition $partitionModel
     * @var Product $productModel
     */
    $partitionModel = ProductPartition::model()->findByUrl($partition);
    $productModel = Product::model()->visible()->findByUrl($url);

    if( $partitionModel->id != $productModel->partition->id )
      throw new CHttpException(404, 'Страница не найдена');

    $this->currentPartition = $productModel->section->partition->id;

    $this->breadcrumbs = array(
      $partitionModel->name => array('product/partition', 'partition' => $partitionModel->url),
      $productModel->section->name => array('product/section', 'partition' => $partitionModel->url, 'section' => $productModel->section->url),
      $productModel->type->name => array('product/type', 'partition' => $partitionModel->url, 'type' => $productModel->type->url),
      $productModel->name,
    );

    $this->activeUrl = array(
      array('product/partition', 'partition' => $partitionModel->url),
      array('product/type', 'partition' => $partitionModel->url, 'type' => $productModel->type->url),
    );

    $data = array(
      'model' => $productModel,
      'similarDataProvider' => $productModel->getSimilarProducts(5),
      'relatedDataProvider' => $productModel->getRelatedProducts(5),
      'documents' => $productModel->getImages('document'),
      'reviews' => $productModel->reviews,
      'services' => $productModel->getServices(),
      'videos' => $productModel->videos,
    );

    $this->setBuyCheaperFormProduct($productModel);

    if( Yii::app()->request->isAjaxRequest )
    {
      if( Yii::app()->request->getPost('action') == 'giftPopup' )
        $this->renderPartial('popup/_gift', array('data' => $productModel));
      else
        $this->renderPartial('popup/_details', array('data' => $productModel));
    }
    else
      $this->render('one/product', $data);
  }

  public function isFirstPage()
  {
    return (int)Yii::app()->request->getParam('page', 1) === 1;
  }

  public function actionAddThroughPopup()
  {
    $model = Product::model()->findByPk(Yii::app()->request->getPost('id'));

    if( !Yii::app()->request->isAjaxRequest || !$model )
      throw new CHttpException(404, 'Страница не найдена');

    $this->renderPartial('one/_offers_popup', array('model' => $model, 'popup' => true));
  }

  public function getShowCase($partitionId, $sectionId)
  {
    /**
     * @var ProductGroup[] $groups
     */
    $groups = ProductGroup::model()->getGroupsByPartitionSection($partitionId, $sectionId);
    $showcase = new Showcase(new CDbCriteria(array('limit' => 10)));

    foreach($groups as $group)
    {
      $ids = $group->getProducts();
      $parameters = array('groupId' => $group->id, 'altName' => $group->alt_name);
      $showcase->createTabByInCondition($group->name, 't.id', $ids, $parameters);
    }

    return $showcase;
  }

  public function renderSelectionBlock(array $data)
  {
    $criteria = new CDbCriteria();
    $criteria->compare('a.section_id', ProductSection::BIKES_ID);
    $selectionProductList = new ProductList($criteria, $this->getSorting(), true, $this->getSelection());
    $selectionProductList->getDataProvider();

    $this->renderPartial('section/_selection', CMap::mergeArray($data, array(
      'selection' => $this->getSelection()
    )));
  }

  private function renderPage(array $models, CDbCriteria $criteria)
  {
    Yii::app()->meta->addModels($models);

    $productList = new ProductList($criteria, $this->getSorting(), true, $this->getFilter());
    $dataProvider = $productList->getDataProvider();
    $this->getFilter()->setSelectedModels($models);

    $data = array(
      'model' => Arr::reset($models),
      'dataProvider' => $dataProvider,
      'filter' => $this->getFilter(),
      'banners' => Banner::model()->active()->getByCurrentUrlAll('catalog'),
      'left_banners' => Banner::model()->active()->getByCurrentUrlAll('catalog_left'),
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