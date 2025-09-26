<?php

use argilla\core\jsonLd\AggregateOffer;
use argilla\core\jsonLd\Jsonld;
use argilla\filter\components\FilterAfterApplyEvent;
use argilla\filter\components\FilterApplyEvent;
use argilla\modules\review\components\ReviewService;

Yii::import('frontend.models.product.components.HeaderManager');

/**
 * Class ProductController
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
  
  private $varProxy;
  
  public function behaviors()
  {
    return CMap::mergeArray(parent::behaviors(), array(
      'productTextBehavior' => array('class' => 'backend.modules.product.modules.text.frontend.ProductTextBehavior'),
      'productSortingBehavior' => array(
        'class' => 'ProductSortingBehavior',
        'defaultSorting' => 'default',
      ),
      'paginationBehavior' => [
        'class' => 'PaginationBehavior',
        //'pageSizeRange' => [23, 47, 95, /*PaginationBehavior::IAS => ['label' => 'Все', 'size' => 47]*/], //PaginationBehavior::IAS => ['label' => 'Все', 'size' => 47]
        //'defaultIndex' => 1
        'pageSizeRange' => [PaginationBehavior::IAS => ['label' => 'Все', 'size' => 30]],
        'defaultIndex' => PaginationBehavior::IAS
      ],
      'tableListToggleBehavior' => array('class' => 'TableListToggleBehavior'),
      'productGroupBehavior' => array('class' => 'backend.modules.product.modules.group.frontend.ProductGroupBehavior'),
      'assignmentContentBehavior' => array('class' => 'backend.modules.product.modules.assignmentContent.frontend.AssignmentContentBehavior'),
      //'assignmentContent' => 'ProductAssignmentContentBehavior',
      'formBehavior' => array('class' => 'FormBehavior'),
      'sampleRequestFormBehavior' => array('class' => 'SampleRequestFormBehavior'),
    ));
  }
  
  public function actionCategories()
  {
    $this->breadcrumbs = array('Бренды');
    
    $criteria = new CDbCriteria();
    $criteria->compare('p.archive', 0);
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
    
    $this->breadcrumbs = [$modelCategory->name];
    
    $this->render('category', [
      'menu' => $this->getMenuBuilder()->getPartitionMenuByCategory($modelCategory->id),
      'header' => 'Бренд: '.$modelCategory->name,
      'category' => $modelCategory,
    ]);
  }
  
  public function actionPartition($partition)
  {
    /**
     * @var ProductPartition $partitionModel
     */

    if(!empty($this->curcity['url'])) return $this->redirect($this->curcity['url'].Yii::app()->request->url);

    $partitionModel = ProductPartition::model()->findByUrl($partition);
    
    $this->breadcrumbs = array(
      $partitionModel->name
    );
    
    $this->activeUrl = array(
      array('product/partition', 'partition' => $partitionModel->url),
    );
    
    //Yii::app()->filter->changeStorageType('session');
    $filter = Yii::app()->filter->createByGroups(['partition']);
    
    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $partitionModel->id);
    
    $data = [
      'filterMenu' => Arr::get($this->getMenuBuilder()->getCatalogMenu()[$partitionModel->id], 'items', []),
      'linckOnlineHelper' => $partitionModel->id == ProductPartition::FLOOR_ID,
    ];
    $this->renderPage([$partitionModel], $criteria, $data, $filter);
  }

  public function actionPartitionRegions($city, $partition)
  {
    /**
     * @var ProductPartition $partitionModel
     */

    if(trim($this->curcity['url'], '/') != $city){
      $cityname = Contact::model()->findByAttributes(['url' => $city]);
      if($cityname) Yii::app()->location->setLocationByAddress($cityname->name);
      else throw new CHttpException(404, 'Страница не найдена');
    }

    $partitionModel = ProductPartition::model()->findByUrl($partition);

    $this->breadcrumbs = array(
      $partitionModel->name
    );
    
    $this->activeUrl = array(
      array('product/partitionregions', 'partition' => $partitionModel->url),
    );
    
    //Yii::app()->filter->changeStorageType('session');
    $filter = Yii::app()->filter->createByGroups(['partition']);
    
    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $partitionModel->id);
    
    $data = [
      'filterMenu' => Arr::get($this->getMenuBuilder()->getCatalogMenu()[$partitionModel->id], 'items', []),
      'linckOnlineHelper' => $partitionModel->id == ProductPartition::FLOOR_ID,
    ];
    $this->renderPage([$partitionModel], $criteria, $data, $filter);
  }
  
  public function actionSection($section)
  {
    /**
     * @var ProductSection $sectionModel
     */
    //if(!empty($this->curcity['url'])) return $this->redirect($this->curcity['url'].Yii::app()->request->url);

    $sectionModel = ProductSection::model()->findByUrl($section);
    
    $this->breadcrumbs = [];
    if( $sectionModel->partition )
      $this->breadcrumbs[$sectionModel->partition->name] = ['product/partition', 'partition' => $sectionModel->partition->url];
    
    $this->breadcrumbs[] = $sectionModel->name;
    
    $filter = Yii::app()->filter->createCommon();
    $this->breadcrumbsExtend($filter);
    
    $this->activeUrl = array(
      array('product/section', 'section' => $sectionModel->url),
    );
    
    //Yii::app()->filter->changeStorageType('session');
    
    $data = [
      'linckOnlineHelper' => $sectionModel->partition->id == ProductPartition::FLOOR_ID,
    ];
    
    $criteria = new CDbCriteria();
    $criteria->compare('a.section_id', $sectionModel->id);
	  $criteria->join = " JOIN `product_city` ON t.id = `product_city`.`product` ";
    $this->renderPage([$sectionModel], $criteria, $data, $filter);
  }

  public function actionSectionRegions($city, $section)
  {
    /**
     * @var ProductSection $sectionModel
     */
    if(trim($this->curcity['url'], '/') != $city){
      $cityname = Contact::model()->findByAttributes(['url' => $city]);
      if($cityname) Yii::app()->location->setLocationByAddress($cityname->name);
      else throw new CHttpException(404, 'Страница не найдена');
    }
    
    $sectionModel = ProductSection::model()->findByUrl($section);
    
    $this->breadcrumbs = [];
    if( $sectionModel->partition )
      $this->breadcrumbs[$sectionModel->partition->name] = ['product/partition', 'partition' => $sectionModel->partition->url];
    
    $this->breadcrumbs[] = $sectionModel->name;
    
    $filter = Yii::app()->filter->createCommon();
    $this->breadcrumbsExtend($filter);
    
    $this->activeUrl = array(
      array('product/section', 'section' => $sectionModel->url),
    );
    
    //Yii::app()->filter->changeStorageType('session');
    
    $data = [
      'linckOnlineHelper' => $sectionModel->partition->id == ProductPartition::FLOOR_ID,
    ];
    
    $criteria = new CDbCriteria();
    $criteria->compare('a.section_id', $sectionModel->id);
    $this->renderPage([$sectionModel], $criteria, $data, $filter);
  }
  
  public function actionType($type)
  {
    /**
     * @var ProductType $typeModel
     */
    $typeModel = ProductType::model()->findByUrl($type);
    
    $this->breadcrumbs = [];
    
    if( !empty($typeModel->section->partition) )
      $this->breadcrumbs[$typeModel->section->partition->name] = ['product/partition', 'partition' => $typeModel->section->partition->url];
    
    $this->breadcrumbs[$typeModel->section->name] = ['product/section', 'section' => $typeModel->section->url];
    $this->breadcrumbs[] = $typeModel->name;
    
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
      $typeModel->section->partition->name => ['product/partition', 'partition' => $typeModel->section->partition->url],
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
    if(!empty($this->curcity['url'])) return $this->redirect($this->curcity['url'].Yii::app()->request->url);
    
    Yii::import('backend.modules.tag.models.Tag');
    $model = Tag::model()->findByAttributes(['url' => $url]);
    
    if( !$model )
      throw new CHttpException(404, 'Страница не найдена');
    
    $this->breadcrumbs = [$model->header ? $model->header : $model->name];
    
    $productIds = Product::model()->getTagProductIds($model->id);
    $criteria = new CDbCriteria();
    $criteria->addInCondition('t.id', $productIds);
    
    $this->activeUrl = [$this->getCurrentUrl()];
    
    Yii::app()->filter->changeStorageType('session');
    $filter = $model->isSmallFilter() ? Yii::app()->filter->createByGroups(['tag']) : Yii::app()->filter->createCommon();
    
    /*    if( !$filter->getState()->isEmpty() )
        {
          Yii::app()->meta->noindex();
        }*/
    
    $this->renderPage([$model], $criteria, [], $filter);
  }

  public function actionTagRegions($city, $url)
  {
    if(trim($this->curcity['url'], '/') != $city){
      $cityname = Contact::model()->findByAttributes(['url' => $city]);
      if($cityname) Yii::app()->location->setLocationByAddress($cityname->name);
      else throw new CHttpException(404, 'Страница не найдена');
    }

    Yii::import('backend.modules.tag.models.Tag');
    $model = Tag::model()->findByAttributes(['url' => $url]);
    
    if( !$model )
      throw new CHttpException(404, 'Страница не найдена');
    
    $this->breadcrumbs = [$model->header ? $model->header : $model->name];
    
    $productIds = Product::model()->getTagProductIds($model->id);
    $criteria = new CDbCriteria();
    $criteria->addInCondition('t.id', $productIds);
    
    $this->activeUrl = [$this->getCurrentUrl()];
    
    Yii::app()->filter->changeStorageType('session');
    $filter = $model->isSmallFilter() ? Yii::app()->filter->createByGroups(['tag']) : Yii::app()->filter->createCommon();
    
    /*    if( !$filter->getState()->isEmpty() )
        {
          Yii::app()->meta->noindex();
        }*/
    
    $this->renderPage([$model], $criteria, [], $filter);
  }
  
  public function actionIcon($icon)
  {
    $icons = [
      'novelties' => [
        'breadcrumbs' => 'Новинки',
        'condition' => 't.novelty = 1',
        'header' => 'Новинки'
      ],
      'discounts' => [
        'breadcrumbs' => 'Скидки',
        'condition' => 't.discounts = 1',
        'header' => 'Скидки'
      ],
      'leaders' => [
        'breadcrumbs' => 'Лидеры продаж',
        'condition' => 't.spec = 1',
        'header' => 'Лидеры продаж'
      ],
      'recommend' => [
        'breadcrumbs' => 'Рекомендуемое',
        'condition' => 't.recommendable = 1',
        'header' => 'Рекомендуемое'
      ],
    ];
    
    if( !($data = Arr::get($icons, $icon)) )
      throw new Http404Exception();
    
    $this->breadcrumbs = [$data['breadcrumbs']];
    
    $criteria = new CDbCriteria();
    $criteria->addCondition($data['condition']);
    
    $filter = Yii::app()->filter->createByGroups(['simple']);
    
    $headerManager = new HeaderManager();
    $headerManager->setTemplate($data['header']);
    
    $this->renderPage([], $criteria, [], $filter, $headerManager);
  }

  public function actionIconRegions($city, $icon)
  {
    $icons = [
      'novelties' => [
        'breadcrumbs' => 'Новинки',
        'condition' => 't.novelty = 1',
        'header' => 'Новинки'
      ],
      'discounts' => [
        'breadcrumbs' => 'Скидки',
        'condition' => 't.discounts = 1',
        'header' => 'Скидки'
      ],
      'leaders' => [
        'breadcrumbs' => 'Лидеры продаж',
        'condition' => 't.spec = 1',
        'header' => 'Лидеры продаж'
      ],
      'recommend' => [
        'breadcrumbs' => 'Рекомендуемое',
        'condition' => 't.recommendable = 1',
        'header' => 'Рекомендуемое'
      ],
    ];
    
    if( !($data = Arr::get($icons, $icon)) )
      throw new Http404Exception();
    
    $this->breadcrumbs = [$data['breadcrumbs']];
    
    $criteria = new CDbCriteria();
    $criteria->addCondition($data['condition']);
    
    $filter = Yii::app()->filter->createByGroups(['simple']);
    
    $headerManager = new HeaderManager();
    $headerManager->setTemplate($data['header']);
    
    $this->renderPage([], $criteria, [], $filter, $headerManager);
  }
  
  /**
   * @param $url
   *
   * @throws CException
   * @throws CHttpException
   */
  public function actionOne($url, $offerId = null)
  {
    /**
     * @var Product $productModel
     */
    $productModel = Product::model()->resetScope()->allProducts()->findByUrl($url);
    
    if($offerId = Yii::app()->request->getParam('offer', $offerId))
      $productModel->setPresetOfferById($offerId);
    else
      $productModel->setPresetOffer($productModel->getSomeOffer());
  
    // для архивных моделей
    if( !empty($productModel->archive) )
    {
      $this->pageArchive = true;
      $this->breadcrumbs['Архив'] = $this->createUrl('product/archive');
      $this->breadcrumbs[] = $productModel->name;
    }else{
      $this->breadcrumbs = [
        $productModel->partition->name => ['product/partition', 'partition' => $productModel->partition->url]
      ];
  
      if( !empty($productModel->section) )
      {
        $this->breadcrumbs[$productModel->section->name] = ['product/section', 'section' => $productModel->section->url];
      }
  
      if( isset($productModel->type) )
        $this->breadcrumbs[$productModel->type->name] = ['product/type', 'type' => $productModel->type->url];
  
      $this->breadcrumbs[] = $productModel->name;
    }
    
    if( isset($productModel->type) )
      $this->breadcrumbs[$productModel->type->name] = ['product/type', 'type' => $productModel->type->url];
    
    $publicationCriteria = new CDbCriteria();
    $publicationCriteria->compare('visible', '1');
    $publicationCriteria->order = 'date DESC';
    $publicationsDataProvider = new FArrayDataProvider($productModel->getAssociationWithMe(\argilla\modules\news\models\News::class)->getModels($publicationCriteria), ['pagination' => false]);
    
    $viewedIdList = \argilla\modules\viewCounter\ViewedPage::getInstance()->rememberAndGet($productModel, 12, 'products');
    $viewedProductsDataProvider = ProductListFactory::getInstance()->createOrderedProductListByIdList($viewedIdList)->getDataProvider();
    
    $productModel->setFeatureForMy();
    
    $relatedByExpense = new \site\components\RelatedByExpense();
    $reviewService = new ReviewService();
    $data = array(
      'model' => $productModel,
      'publicationsDataProvider' => $publicationsDataProvider,
      'similarDataProvider' => $productModel->getSimilarProducts(12, 't.dump DESC'),
      'relatedDataProvider' => $productModel->getRelatedProducts(12),
      'viewedProductsDataProvider' => $viewedProductsDataProvider,
      'giftsDataProvider' => \argilla\modules\gift\components\GiftManager::getInstance()->getGiftsDataProviderByProductId($productModel->id),
      'showRelatedByExpose' => $relatedByExpense->hasRelatedInBasket($productModel),
      //'reviewsForm' => $reviewService->createForm($productModel),
      'reviewsFormUrl' => $reviewService->createFromPostUrl(),
      'reviewsDataProvider' => $reviewService->getDataProvider($productModel)
      // 'relatedGroupList' => $productModel->getGroupedRelatedProducts(),
    );
    
    if( Yii::app()->request->isAjaxRequest )
    {
      $this->renderPartial('one/details', array('model' => $productModel));
    }
    else
    {
      Jsonld::register(
        (new argilla\core\jsonLd\Product())
          ->setName($productModel->getHeader())
          ->addImage(Yii::app()->request->hostInfo.$productModel->getImage()->big)
          ->setDescription($productModel->content ? $productModel->content : $productModel->notice)
          ->setBrand(!empty($productModel->category) ? $productModel->category->name : null)
          ->addOffer(
            (new argilla\core\jsonLd\Offer())
              ->setUrl($this->getCurrentAbsoluteUrl())
              ->setPrice($productModel->getPrice())
              ->setAvailability($productModel->isAvailable() ? \argilla\core\jsonLd\Offer::AVAILABLE : \argilla\core\jsonLd\Offer::NOT_AVAILABLE)
              ->setPriceValidUntil((new DateTime())->add(new DateInterval('P60D'))) // текущая дата + 60 дней
              ->setItemCondition(\argilla\core\jsonLd\Offer::ITEM_CONDITION)
              ->setSeller(env('JSON_LD_SELLER', 'ПоловЪ'))
          )
      );
  
      if( $this->pageArchive )
        $this->render('one/productArchive', $data);
      else
        $this->render('one/product', $data);
    }
  }


  public function actionOneRegions($city, $url, $offerId = null)
  {
    /**
     * @var Product $productModel
     */
    if(trim($this->curcity['url'], '/') != $city){
      $cityname = Contact::model()->findByAttributes(['url' => $city]);
      if($cityname) Yii::app()->location->setLocationByAddress($cityname->name);
      else throw new CHttpException(404, 'Страница не найдена');
    }
    
    $productModel = Product::model()->resetScope()->allProducts()->findByUrl($url);
    
    if($offerId = Yii::app()->request->getParam('offer', $offerId))
      $productModel->setPresetOfferById($offerId);
    else
      $productModel->setPresetOffer($productModel->getSomeOffer());
  
    // для архивных моделей
    if( !empty($productModel->archive) )
    {
      $this->pageArchive = true;
      $this->breadcrumbs['Архив'] = $this->createUrl('product/archive');
      $this->breadcrumbs[] = $productModel->name;
    }else{
      $this->breadcrumbs = [
        $productModel->partition->name => ['product/partition', 'partition' => $productModel->partition->url]
      ];
  
      if( !empty($productModel->section) )
      {
        $this->breadcrumbs[$productModel->section->name] = ['product/section', 'section' => $productModel->section->url];
      }
  
      if( isset($productModel->type) )
        $this->breadcrumbs[$productModel->type->name] = ['product/type', 'type' => $productModel->type->url];
  
      $this->breadcrumbs[] = $productModel->name;
    }
    
    if( isset($productModel->type) )
      $this->breadcrumbs[$productModel->type->name] = ['product/type', 'type' => $productModel->type->url];
    
    $publicationCriteria = new CDbCriteria();
    $publicationCriteria->compare('visible', '1');
    $publicationCriteria->order = 'date DESC';
    $publicationsDataProvider = new FArrayDataProvider($productModel->getAssociationWithMe(\argilla\modules\news\models\News::class)->getModels($publicationCriteria), ['pagination' => false]);
    
    $viewedIdList = \argilla\modules\viewCounter\ViewedPage::getInstance()->rememberAndGet($productModel, 12, 'products');
    $viewedProductsDataProvider = ProductListFactory::getInstance()->createOrderedProductListByIdList($viewedIdList)->getDataProvider();
    
    $productModel->setFeatureForMy();
    
    $relatedByExpense = new \site\components\RelatedByExpense();
    $reviewService = new ReviewService();
    $data = array(
      'model' => $productModel,
      'publicationsDataProvider' => $publicationsDataProvider,
      'similarDataProvider' => $productModel->getSimilarProducts(12, 't.dump DESC'),
      'relatedDataProvider' => $productModel->getRelatedProducts(12),
      'viewedProductsDataProvider' => $viewedProductsDataProvider,
      'giftsDataProvider' => \argilla\modules\gift\components\GiftManager::getInstance()->getGiftsDataProviderByProductId($productModel->id),
      'showRelatedByExpose' => $relatedByExpense->hasRelatedInBasket($productModel),
      //'reviewsForm' => $reviewService->createForm($productModel),
      'reviewsFormUrl' => $reviewService->createFromPostUrl(),
      'reviewsDataProvider' => $reviewService->getDataProvider($productModel)
      // 'relatedGroupList' => $productModel->getGroupedRelatedProducts(),
    );
    
    if( Yii::app()->request->isAjaxRequest )
    {
      $this->renderPartial('one/details', array('model' => $productModel));
    }
    else
    {
      Jsonld::register(
        (new argilla\core\jsonLd\Product())
          ->setName($productModel->getHeader())
          ->addImage(Yii::app()->request->hostInfo.$productModel->getImage()->big)
          ->setDescription($productModel->content ? $productModel->content : $productModel->notice)
          ->setBrand(!empty($productModel->category) ? $productModel->category->name : null)
          ->addOffer(
            (new argilla\core\jsonLd\Offer())
              ->setUrl($this->getCurrentAbsoluteUrl())
              ->setPrice($productModel->getPrice())
              ->setAvailability($productModel->isAvailable() ? \argilla\core\jsonLd\Offer::AVAILABLE : \argilla\core\jsonLd\Offer::NOT_AVAILABLE)
              ->setPriceValidUntil((new DateTime())->add(new DateInterval('P60D'))) // текущая дата + 60 дней
              ->setItemCondition(\argilla\core\jsonLd\Offer::ITEM_CONDITION)
              ->setSeller(env('JSON_LD_SELLER', 'ПоловЪ'))
          )
      );
  
      if( $this->pageArchive )
        $this->render('one/productArchive', $data);
      else
        $this->render('one/product', $data);
    }
  }
  
  public function actionArchive()
  {
    $model = new stdClass();
    $model->name = 'Архив';
    $this->pageArchive = true;
    
    $this->breadcrumbs = array(
      $model->name,
    );
    
    $this->activeUrl = array(
      array('product/archive'),
    );
    
    Product::model()->resetScope()->archive();
    
    $criteria = new CDbCriteria();
    Yii::app()->filter->changeStorageType('session');
    $filter = Yii::app()->filter->createByGroups(['archive']);
    
    $this->renderPage([$model], $criteria, [], $filter);
  }
  
  public function isFirstPage()
  {
    return (int)Yii::app()->request->getParam('page', 1) === 1;
  }
  
  public function actionRelatedProducts()
  {
    $model = Product::model()->findByPk(Yii::app()->request->getParam('id'));
    
    if( !Yii::app()->request->isAjaxRequest || !$model )
      throw new CHttpException(404, 'Страница не найдена');
    
    $hasProductInBasket = null;
    foreach($this->basket->getCollection() as $item)
    {
      $product = $item instanceof ProductOffer ? $item->product : $item;
      if( $product->id == $model->id )
      {
        $hasProductInBasket = $item;
        break;
      }
    }
    
    if( empty($hasProductInBasket) )
      throw new CHttpException(404, 'Страница не найдена');
    
    $relatedByExpense = new site\components\RelatedByExpense();
    $relatedDataProvider = $relatedByExpense->getRelatedProductsByModel($model);
    
    $this->renderPartial('product/_related_products_data', [
      'model' => $model,
      'dataProvider' => $relatedDataProvider,
    ]);
  }
  
  public function actionRelatedProductsNews($url)
  {
    $model = \argilla\modules\news\models\News::model()->findByUrl($url);
    
    if( !$model )
      throw new CHttpException(404, 'Страница не найдена');
    
    $this->breadcrumbs = [$model->name];
    
    $productIds = $model->getAssociationForMe('Product')->getKeys();
    $criteria = new CDbCriteria();
    $criteria->addInCondition('t.id', $productIds);
    
    $this->activeUrl = [$this->getCurrentUrl()];
    
    Yii::app()->filter->changeStorageType('session');
    
    $model->name = 'Товары из статьи "'.$model->name.'"';
    
    $this->renderPage([$model], $criteria, []);
  }
  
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
  
  protected function setVarProxy($vars)
  {
    $this->varProxy = $vars;
  }
  
  /**
   * @return mixed
   */
  public function getVarProxy()
  {
    return $this->varProxy;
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
  private function renderPage(array $models, CDbCriteria $criteria, $renderData = [], $filter = null, $headerManager = null)
  {
    if( is_null($filter) )
      $filter = Yii::app()->filter->createCommon();
    
    $this->setCurrentSection($models);
  
    // для архивных страниц
    if( $this->pageArchive )
      $criteria->compare('t.archive', 1);
    else
      $criteria->compare('t.archive', 0);
    
    //$filter->setSelectedModels($models);
    
    //$menuAssignmentManager = new \argilla\modules\menuAssignment\components\MenuAssignmentManager();
    //$menuAssignment = $menuAssignmentManager->getMenu($models);
    $menuAssignment = [];
    
    if( is_null($headerManager) )
    {
      $headerManager = new HeaderManager();
      $headerManager->setModels($models);
    }
    
    $headerManager->setFilter($filter);
    
    $model = Arr::reset($models);
    
    if( Yii::app()->controller->route != 'product/icon' ) // На этих страницах падает
    {
      $filter->getEmitter()->addListener(FilterApplyEvent::class, function (FilterApplyEvent $event) use ($headerManager, $model, $filter) {
        $minMaxPriceCriteria = clone $event->getCriteria();
        $minMaxPriceCriteria->order = null;
        $minMaxPriceCriteria->select = 'MAX(t.price) AS max_price, MIN(t.price) AS min_price';
        ProductAssignment::model()->addAssignmentCondition($minMaxPriceCriteria);
        $daoProduct = new DaoProduct();
        $priceData = Arr::reset($daoProduct->getProductsByCriteria($minMaxPriceCriteria));
        Yii::app()->meta->registerVar('maxprice', PriceHelper::price($priceData['max_price']));
        Yii::app()->meta->registerVar('minprice', PriceHelper::price($priceData['min_price']));
        
        $offerAggregate = new AggregateOffer();
        $offerAggregate->setHighPrice(intval($priceData['max_price']));
        $offerAggregate->setLowPrice(intval($priceData['min_price']));
        //$offerAggregate->setOfferCount($filter->getAmount()); Пока полво не известно
        $offerAggregate->setAvailability(AggregateOffer::AVAILABLE);
        $offerAggregate->setItemCondition(AggregateOffer::ITEM_CONDITION);
        $offerAggregate->setSeller(env('JSON_LD_SELLER', 'ПоловЪ'));
        
        $content = null;
        if( !empty($model->content) )
          $content = $model->content;
        if( empty($content) && !empty($model->notice) )
          $content = $model->notice;
        Jsonld::register(
          (new argilla\core\jsonLd\Product())
            ->setName($headerManager->createHeader())
            ->setDescription($content)
            ->addAggregateOffer($offerAggregate)
        );
      });
    }

    $productList = ProductListFactory::getInstance()->createProductListForProductController($criteria, $this->getSorting(), $filter, $this->isTable());
	  $products = $productList->getDataProvider()->getData();
	  $arProducts = [];
	  /**
	   * @var $productItem Product
	   */
	  foreach($products as $productItem)
	  {
		  $productId = $productItem->getAttribute('id');
		  if(ViewHelper::isProductActiveByCurrentCity($productId, $this->curcity['id']))
		  {
			  $arProducts[] = $productItem;
		  }
	  }
	  $productList->getDataProvider()->setData($arProducts);
	  /*$productIds = Yii::app()->db->commandBuilder->createSqlCommand("SELECT `product_assignment`.`product_id` FROM `product_assignment` WHERE `section_id` = {$this->currentSection->getAttribute('id')};")->queryAll();
		$productIds = array_column($productIds, 'product_id');
		$ids = '';
		foreach ($productIds as $index => $id)
		{
			$ids .= "{$id}";
			$array = array_keys($productIds);
			if(array_pop($array) != $index)
			{
				$ids .= ', ';
			}
		}
	  $productIds = Yii::app()->db->commandBuilder->createSqlCommand("SELECT `product`.`id` FROM `product` WHERE `id` IN({$ids}) AND `visible` = 1;")->queryAll();
	  $productIds = array_column($productIds, 'id');
	  $ids = '';
	  foreach ($productIds as $index => $id)
	  {
		  $ids .= "{$id}";
		  $array = array_keys($productIds);
		  if(array_pop($array) != $index)
		  {
			  $ids .= ', ';
		  }
	  }
	  $productsWithCities = Yii::app()->db->commandBuilder->createSqlCommand("SELECT `product_city`.`city`, `product_city`.`product` FROM `product_city` WHERE `product` IN({$ids});")->queryAll();
	  $newProductIds = [];
	  foreach ($productIds as $index => $id)
	  {
		  foreach ($productsWithCities as $city)
		  {
			  if($city['product'] == $id)
			  {
				  $newProductIds[$id]['cities'][] = $city['city'];
			  }
		  }
	  }
		$count = 0;
	foreach ($productIds as $id)
	  {
			if(isset($newProductIds[$id]))
			{
				if(in_array($this->curcity['id'], $newProductIds[$id]['cities']))
				{
					$count++;
				}
			}else
			{
				$count++;
			}
	  }
	  $productList->getDataProvider()->getPagination()->setItemCount($count);*/
	$dataProvider = $productList->getDataProvider();
    
    if( $dataProvider->totalItemCount <= 3 )
      Yii::app()->meta->setNoindex(true);
    
    $data = CMap::mergeArray($renderData, [
      'headerManager' => $headerManager,
      'model' => $model,
      'models' => $models,
      'dataProvider' => $dataProvider,
      'filter' => $filter,
      'productListBanner' => Banner::model()->active()->getByCurrentUrl('catalog'),
      'topBanner' => Banner::model()->active()->getByCurrentUrl('catalog_top'),
      'productListFilterBanner' => Banner::model()->active()->getByCurrentUrlAll('catalog_filter'),
      'menuAssignment' => $menuAssignment,
    ]);
    
    $this->setVarProxy($data);
    if( Yii::app()->request->isAjaxRequest )
    {
      $this->renderPartial('content', $data, false, false, true);
    }
    else
    {
      $this->setNoindex($filter);
      
      $this->render('content', $data);
    }
  }
  
  protected function breadcrumbsExtend(\argilla\filter\components\Filter $filter)
  {
    $filter->getEmitter()->addListener(FilterAfterApplyEvent::class, function (FilterAfterApplyEvent $event) use ($filter) {
      $selectedItems = $filter->getSelectedItems(false);
      $count = count($selectedItems);
      if( $count && isset($this->breadcrumbs[0]) && $count <= 2 )
      {
        $label = Arr::cut($this->breadcrumbs, 0);
        $this->breadcrumbs[$label] = Yii::app()->request->getUrl();
      }
      
      if( $count && $count <= 2 )
      {
        $groutedByElementSelectedItems = [];
        array_walk($selectedItems, function ($item) use (&$groutedByElementSelectedItems) {
          $groutedByElementSelectedItems[$item->parent->id][$item->id] = $item;
        });
        
        $urlParams = Yii::app()->request->getUrlParams();
        
        // Сортируем как url
        $sortedSelectedItems = [];
        foreach($urlParams as $elementId => $items)
        {
          foreach($items as $itemId)
          {
            if( isset($groutedByElementSelectedItems[$elementId][$itemId]) )
              $sortedSelectedItems[] = $groutedByElementSelectedItems[$elementId][$itemId];
          }
        }
        
        array_walk($sortedSelectedItems, function (\argilla\filter\components\elements\items\FilterElementItem $item) use ($sortedSelectedItems) {
          $label = $item->getParent()->label.': '.$item->getLabel();
          //$label = $item->getLabel();
          $lastElement = end($sortedSelectedItems);
          if( $lastElement->parent->id.$lastElement->id == $item->parent->id.$item->id )
            $this->breadcrumbs[] = $label;
          else
            $this->breadcrumbs[$label] = [Yii::app()->request->getFilterUrl([$item->getParent()->id => $item->id])];
        });
      }
    });
  }
  
  public function setNoindex($filter)
  {
    if( !$filter )
      return;
    
    $filterElementsData = [];
    foreach($filter->elements()->filter()->onlyMultipleItems()->getAll() as $element)
    {
      if( $element instanceof \argilla\filter\components\elements\url\FilterElementUrlParameter )
      {
        if( !empty($element->selected) && count(($items = CHtml::listData($element->getItems(), 'id', 'id'))) == 1 && empty((array_diff($element->selected, $items))) )
          Yii::app()->meta->setNoindex(1);
      }
    }
  }
}
