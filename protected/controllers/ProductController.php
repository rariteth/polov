<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */
Yii::import('frontend.models.product.components.HeaderManager');
Yii::import('frontend.models.product.components.CollectionsService');
Yii::import('frontend.models.product.components.StatisticService');
/**
 * Class ProductController
 * @mixin ProductTextBehavior
 * @mixin ProductSortingBehavior
 * @mixin TableListToggleBehavior
 * @mixin PaginationBehavior
 * @mixin AssignmentContentBehavior
 * @mixin SpecialFilterBehavior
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
        'pageSizeRange' => [50, 75, 100, /*PaginationBehavior::IAS => ['label' => 'Все', 'size' => 45]*/],
        'defaultIndex' => 0,
      ),
      'tableListToggleBehavior' => array('class' => 'TableListToggleBehavior'),
      'productGroupBehavior' => array('class' => 'backend.modules.product.modules.group.frontend.ProductGroupBehavior'),
      'assignmentContentBehavior' => array('class' => 'backend.modules.product.modules.assignmentContent.frontend.AssignmentContentBehavior'),
      //'assignmentContent' => 'ProductAssignmentContentBehavior',
      'specialFilterBehavior' => array('class' => 'SpecialFilterBehavior'),
    ));
  }
  
  public function actionCatalog()
  {
    $model = new StdClass();
    $model->name = 'Каталог обоев для стен';
  
    $this->breadcrumbs = array(
      $model->name
    );
  
    $this->activeUrl = array(
      array('product/catalog'),
    );
    
    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', ProductPartition::OBOI_ID);
  
    $filter = Yii::app()->filter->createByGroups(['catalog']);
  
    $productList = ProductListFactory::getInstance()->createProductListForProductController($criteria, null, $filter, false);
    $productList->getDataProvider();
  
    $elements = $filter->elements()->filter()->onlyMultipleItems()->getAll();
    
    $this->render('catalog', ['elements'=> $elements]);
  }
  
  /**
   * @throws CException
   */
  public function actionCategories()
  {
    $this->breadcrumbs = array('Фабрики');
    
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
  
  /**
   * @param $category
   *
   * @throws CException
   * @throws CHttpException
   */
  public function actionCategory($category)
  {
    /** @var ProductCategory $modelCategory */
    $modelCategory = ProductCategory::model()->findByUrl($category);
    
    $this->breadcrumbs = array(
      'Фабрики' => $this->createUrl('product/categories'),
    );
    
    $criteria = new CDbCriteria();
    $criteria->compare('a.category_id', $modelCategory->id);
    
    //$filter = Yii::app()->filter->createByGroups(['category']);
    $this->renderPage([$modelCategory], $criteria);
  }
  
  /**
   * @param $category
   *
   * @throws CException
   * @throws CHttpException
   */
  public function actionCollectionCategory($category, $collection)
  {
    /** @var ProductCategory $modelCategory */
    $modelCategory = ProductCategory::model()->findByUrl($category);
    /** @var ProductCollection $modelCollection */
    $modelCollection = ProductCollection::model()->findByUrl($collection);
    
    if( !$modelCategory || !$modelCollection || !$modelCollection->isShowUrl() )
      throw new CHttpException(404, 'Страница не найдена');
    
    $this->breadcrumbs = array(
      'Фабрики' => $this->createUrl('product/categories'),
      $modelCategory->name => ['product/category', 'category' => $modelCategory->url],
      $modelCollection->name,
    );
    
    $criteria = new CDbCriteria();
    $criteria->compare('a.category_id', $modelCategory->id);
    $criteria->compare('a.collection_id', $modelCollection->id);
    
    //$filter = Yii::app()->filter->createByGroups(['category']);
    $this->renderPage([$modelCollection, $modelCategory], $criteria);
  }
  
  /**
   * @param $partition
   *
   * @throws CException
   * @throws CHttpException
   */
  public function actionPartition($partition)
  {
    /**
     * @var ProductPartition $partitionModel
     */
    $partitionModel = ProductPartition::model()->findByUrl($partition);
    
    if( !$partitionModel )
      throw new CHttpException(404, 'Страница не найдена');
    
    $this->breadcrumbs = array(
      $partitionModel->name
    );
    
    $this->activeUrl = array(
      array('product/partition', 'partition' => $partitionModel->url),
    );
    
    
    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $partitionModel->id);
    $this->renderPage([$partitionModel], $criteria);
  }
  
  /**
   * @param $partition
   * @param $country
   *
   * @throws CException
   * @throws CHttpException
   */
  public function actionPartitionCountry($partition, $country)
  {
    /**
     * @var ProductPartition $partitionModel
     * @var ProductCountry $countryModel
     */
    $partitionModel = ProductPartition::model()->findByUrl($partition);
    $countryModel = ProductCountry::model()->findByUrl($country);
    
    if( !$partitionModel || !$countryModel )
      throw new CHttpException(404, 'Страница не найдена');
    
    $this->breadcrumbs = [
      $partitionModel->name => ['product/partition', 'partition' => $partitionModel->url],
      $countryModel->name,
    ];
    
    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $partitionModel->id);
    $criteria->compare('a.country_id', $countryModel->id);
    
    $this->renderPage([$countryModel, $partitionModel], $criteria);
  }
  
  /**
   * @param $url
   *
   * @throws CException
   * @throws CHttpException
   */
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
  
  public function actionCollections()
  {
    $partitionId = ProductPartition::OBOI_ID;
    
    $service = CollectionsService::getInstance($partitionId);
    if( !$service->checkFilter() )
    {
      throw new CHttpException(404, 'Страница не найдена');
    }
    
    $this->breadcrumbs = [
      'Все коллекции обоев',
    ];
    
    //$partitionsCriteria = new CDbCriteria();
    //$partitionsCriteria->index = 'id';
    
    $data = array(
      'service' => $service,
      'statistic' => StatisticService::getInstance(),
      'partitionId' => $partitionId,
    );
    
    $this->render('collections', $data);
  }
  
  /**
   * @param $url
   *
   * @throws CException
   * @throws CHttpException
   */
  public function actionOne($partition, $category, $collection, $url)
  {
    /**
     * @var Product $productModel
     */
    $productModel = Product::model()->visible()->findByUrl($url);
    
    if(
      !$productModel
      || $productModel->partition->url != $partition
      || $productModel->category->url != $category
      || $productModel->collection->url != $collection
    )
    {
      throw new CHttpException(404, 'Страница не найдена');
    }
    
    $this->breadcrumbs = [
      $productModel->partition->name => ['product/partition', 'partition' => $productModel->partition->url],
      //$productModel->country->name => ['product/partitionCountry', 'partition' => $productModel->partition->url, 'country' => $productModel->country->url],
      $productModel->country->name => $productModel->country->getUrl(false, $productModel->partition),
      $productModel->category->name => $productModel->category->getUrl(false, $productModel->partition),
    ];
    
    if( $productModel->collection && $productModel->collection->isShowUrl() )
      $this->breadcrumbs[$productModel->collection->name] = $productModel->collection->getUrl(false, $productModel->partition);
    
    $this->breadcrumbs[] = $productModel->getHeader();
    
    if( isset($productModel->type) )
      $this->breadcrumbs[$productModel->type->name] = ['product/type', 'type' => $productModel->type->url];
    
    $colors = $productModel->getColors();
    $companions = $productModel->getCompanions();
    
    $excludeSimilar = array_merge(Arr::getColumn($colors, 'id'), Arr::getColumn($companions, 'id'));
    
    $data = array(
      'model' => $productModel,
      'similarDataProvider' => $productModel->getSimilarProducts(30, 't.dump DESC', $excludeSimilar),
      //'relatedDataProvider' => $productModel->getRelatedProducts(12),
      'visitedDataProvider' => new FArrayDataProvider([]),
      'statistic' => StatisticService::getInstance(),
      'colors' => $colors,
      'companions' => $companions,
    );
    
    $this->buyCheaperRequestForm->elements->add('articul', [
      'type' => 'hidden',
      'value' => $productModel->getHeader(),
    ]);
    
    if( !Yii::app()->request->isAjaxRequest )
    {
      /**
       * @var \argilla\collection\components\FVisitedCollection $visitedCollection
       */
      $visitedCollection = $this->getVisited()->getCollection();
      
      if( $myIndex = $visitedCollection->getIndex($productModel) )
        $visitedCollection->remove($myIndex);
      
      $visitedCollection->add($productModel);
      $visitedCollection->sort = 'DESC';
      
      $visitedCriteria = new CDbCriteria();
      $visitedCriteria->compare('t.id', '<>'.$productModel->id);
      $visitedList = $visitedCollection->getList('ProductList', $visitedCriteria);
      $data['visitedDataProvider'] = $visitedList->getDataProvider();
    }
    
    if( Yii::app()->request->isAjaxRequest )
    {
      $this->renderPartial('_product_line', array('data' => $productModel));
    }
    else
    {
      $this->render('one/product', $data);
    }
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
    // /** @var ProductGroup[] $groups */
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
    
    if( Yii::app()->request instanceof FilterHttpRequest )
      $this->getCanonicalUrlManager()->setUrl(Yii::app()->request->getCurrentFilterUrl(true));
    
    $this->setCurrentSection($models);
    
    $productList = ProductListFactory::getInstance()->createProductListForProductController($criteria, $this->getSorting(), $filter, $this->isTable());
    $dataProvider = $productList->getDataProvider();
    
    //$filter->setSelectedModels($models);
    
    $headerManager = new HeaderManager();
    $headerManager->setModels($models);
    $headerManager->setFilter($filter);
    
    $model = $this->chooseModel($models, $filter);

    $data = CMap::mergeArray($renderData, [
      'headerManager' => $headerManager,
      'model' => $model,
      'models' => $models,
      'dataProvider' => $dataProvider,
      'filter' => $filter,
      'banners' => Banner::model()->active()->getByCurrentUrlAll('catalog'),
      'vitrineTextTop' => $this->getVitrineTextTop($model),
      'vitrineTextBottom' => $this->getVitrineTextBottom($model),
      'vitrineBannerFilter' => Banner::model()->getByCurrentUrl('vitrine_filter_banner'),
    ]);
    
    $data = $this->buildRenderDataForFilterElements($data, $filter);
    
    if( Yii::app()->request->isAjaxRequest )
    {
      $this->renderPartial('content', $data);
    }
    else
    {
      $this->render('content', $data);
    }
  }
  
  public function actionRequestPromoCode()
  {
    $this->promoCodeRequestForm->ajaxValidation();
    
    if( !Yii::app()->request->getParam('sourceUrl') )
    {
      echo json_encode([]);
      Yii::app()->end();
    }
    
    if( $this->promoCodeRequestForm->save() )
    {
      $this->promoCodeRequestForm->sendNotificationBackend();
      
      $formMessage = $this->textBlockRegister(
        'Заказать промокод - Заявка принята',
        '<div class="m7">Ваша заявка принята.</div><div>Наш менеджер свяжется с вами в ближайшее время.</div>',
        null
      );
      $this->promoCodeRequestForm->responseSuccess($formMessage);
    }
  }
  
  public function actionRequestBuyCheaper()
  {
    $this->buyCheaperRequestForm->ajaxValidation();
    
    if( $this->buyCheaperRequestForm->save() )
    {
      $this->buyCheaperRequestForm->sendNotificationBackend();
      
      $formMessage = $this->textBlockRegister(
        'Нашли дешевле - Заявка принята',
        '<div class="m7">Ваша заявка принята.</div><div>Наш менеджер свяжется с вами в ближайшее время.</div>',
        null
      );
      $this->buyCheaperRequestForm->responseSuccess($formMessage);
    }
  }
  
  public function actionSale()
  {
    $criteria = Product::getIsSaleCriteria();
    
    $model = new stdClass();
    $model->name = 'Распродажа';
    
    $this->renderPage([$model], $criteria);
  }
  
  public function actionNew()
  {
    $criteria = Product::getIsNewCriteria();
    
    $model = new stdClass();
    $model->name = 'Новинки';
    
    $this->renderPage([$model], $criteria);
  }
  
  public function actionHit()
  {
    $criteria = Product::getIsHitCriteria();
    
    $model = new stdClass();
    $model->name = 'Лидеры продаж';
    
    $this->renderPage([$model], $criteria);
  }

  public function chooseModel($models, \argilla\filter\components\Filter $filter)
  {
    $model = Arr::reset($models);

    $selectedItems = $filter->getSelectedItems(false);

    if( !in_array(count($selectedItems), [1, 2]) )
      return $model;

    // выбрано бренд или коллекция
    if( count($selectedItems) == 1 )
    {
      $element = $filter->elements()->filter()->byIdList(['category_id'])->getOne();
      if( $element && !$element->isSelected() )
      $element = $filter->elements()->filter()->byIdList(['collection_id'])->getOne();

      $selectedItem = Arr::reset($element->getSelectedItems());
      return ProductCategory::model()->findByPk($selectedItem->id);
    }
    else //выбрано коллекция и бренд
    {
      $element = $filter->elements()->filter()->byIdList(['collection_id'])->getOne();
      if( $element && !$element->isSelected() )
        return $model;

      $categoryElement = $filter->elements()->filter()->byIdList(['category_id'])->getOne();
      if( $categoryElement && !$categoryElement->isSelected() )
        return $model;

      if( $element && !$element->isSelected() )
        return $model;

      $selectedItem = Arr::reset($element->getSelectedItems());
      return ProductCollection::model()->findByPk($selectedItem->id);
    }

    return $model;
  }
}