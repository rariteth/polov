<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */

use argilla\core\jsonLd\Jsonld;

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
        'pageSizeRange' => [PaginationBehavior::IAS => ['label' => 'Все', 'size' => 47]],//[24, 48, 96 /*PaginationBehavior::IAS => ['label' => 'Все', 'size' => 45]*/],
        'defaultIndex' => PaginationBehavior::IAS
      ],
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

    $this->breadcrumbs = [$modelCategory->name];

    $criteria = new CDbCriteria();
    $criteria->compare('a.category_id', $modelCategory->id);

    $filter = Yii::app()->filter->createByGroups(['category']);

    Yii::app()->filter->changeStorageType('session');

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

    //Yii::app()->filter->changeStorageType('session');

    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $partitionModel->id);
    $this->renderPage([$partitionModel], $criteria);
    /*    $productList = ProductListFactory::getInstance()->createPartitionDataProvider(11, $partitionModel->id);

        $banners = Banner::model()->getByCurrentUrlAll('partition_rotator');

        $this->render('partition', [
          'banners' => $banners,
          'partition' => $partitionModel,
          'dataProvider' => $productList->getDataProvider()
        ]);*/
  }

  public function actionSection($section)
  {
    /**
     * @var ProductSection $sectionModel
     */
    $sectionModel = ProductSection::model()->findByUrl($section);

    $this->breadcrumbs = [
      $sectionModel->name
    ];

    $this->activeUrl = array(
      array('product/section', 'section' => $sectionModel->url),
    );

    //Yii::app()->filter->changeStorageType('session');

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
    Yii::import('backend.modules.tag.models.Tag');
    $model = Tag::model()->findByAttributes(['url' => $url]);

    if( !$model )
      throw new CHttpException(404, 'Страница не найдена');

    $this->breadcrumbs = [$model->header];

    $productIds = Product::model()->getTagProductIds($model->id);
    $criteria = new CDbCriteria();
    $criteria->addInCondition('t.id', $productIds);

    Yii::app()->filter->changeStorageType('session');
    $filter = $model->isSmallFilter() ? Yii::app()->filter->createByGroups(['tag']) : Yii::app()->filter->createCommon();

    /*    if( !$filter->getState()->isEmpty() )
        {
          Yii::app()->meta->noindex();
        }*/

    $this->renderPage([$model], $criteria, [], $filter);
  }

  public function actionNovelty()
  {
    $this->breadcrumbs = ['Новинки'];

    $criteria = new CDbCriteria();
    $criteria->addCondition('t.novelty = 1');

    $filter = Yii::app()->filter->createByGroups(['novelty_sale']);

    $headerManager = new HeaderManager();
    $headerManager->setTemplate('Новинки{%declension: бренда | брендов | брендов , {%count:{category}%}%}{category}');

    $this->renderPage([], $criteria, [], $filter, $headerManager);
  }

  public function actionSale()
  {
    $this->breadcrumbs = ['Распродажа'];

    $criteria = new CDbCriteria();
    $criteria->addCondition('t.sale_by_price = 1');

    $filter = Yii::app()->filter->createByGroups(['novelty_sale']);

    $headerManager = new HeaderManager();
    $headerManager->setTemplate('Распродажа товаров {category}');

    $this->renderPage([], $criteria, [], $filter, $headerManager);
  }

  /**
   * @param $url
   *
   * @throws CException
   * @throws CHttpException
   */
  public function actionOne($url)
  {
    /**
     * @var Product $productModel
     */
    $productModel = Product::model()->visible()->findByUrl($url);

    // $this->breadcrumbs = [
    //   $productModel->partition->name => ['product/partition', 'partition' => $productModel->partition->url]
    // ];

    if( !empty($productModel->section) )
    {
      $this->breadcrumbs[$productModel->section->name] = ['product/section', 'section' => $productModel->section->url];
    }

    if( isset($productModel->type) )
      $this->breadcrumbs[$productModel->type->name] = ['product/type', 'type' => $productModel->type->url];

    $this->breadcrumbs[] = $productModel->name;

    if( isset($productModel->type) )
      $this->breadcrumbs[$productModel->type->name] = ['product/type', 'type' => $productModel->type->url];

    // Код нельзя опускать ниже, иначе парамтеры закэширкются без критерии в getSimilarProducts
    $criteria = new CDbCriteria();
    $criteria->addCondition('t.product = 1 OR t.system = 1 OR t.section_list = 1');
    $productModel->getParameters(null, null, $criteria);

    $pickPoint = new argilla\modules\remainder\components\PickpointManager();
    $pickPointList = $pickPoint->getPickpointListByOffers($productModel->getOffers());
    $pickpointFilter = new argilla\modules\remainder\components\filters\PickpointWithoutLocationFilter(Yii::app()->location->getCurrentLocation());
    $pickpointFilter->filter($pickPointList);

    // Исключаем цвет (уже выводятся в карточке)
    $excludeFromRelatedList = array_map(function ($item) {
      return $item['productId'];
    }, $productModel->getColors());

    $data = array(
      'model' => $productModel,
      'similarDataProvider' => $productModel->getSimilarProducts(12, 't.dump DESC', $excludeFromRelatedList),
      // 'relatedDataProvider' => $productModel->getFilteredRelatedHardProducts(),
      // 'relatedGroupList' => $productModel->getGroupedRelatedProducts(),
      'pickpointList' => $pickPointList
    );

    $this->registerSocialShare($productModel->getHeader(), $productModel->getImage(), $productModel->notice);

    if( Yii::app()->request->isAjaxRequest )
    {
      $this->renderPartial('_details', array('model' => $productModel));
    }
    else
    {
      Jsonld::register(
        (new argilla\core\jsonLd\Product())
          ->setName($productModel->getName())
          ->addImage(Yii::app()->request->hostInfo.$productModel->getImage()->big)
          ->setDescription($productModel->content ? $productModel->content : $productModel->notice)
          ->setBrand(!empty($productModel->category) ? $productModel->category->name : null)
          ->addOffer(
            (new argilla\core\jsonLd\Offer())
              ->setUrl($this->getCurrentAbsoluteUrl())
              ->setPrice($productModel->getPrice())
              ->setAvailability($productModel->isAvailable() ? \argilla\core\jsonLd\Offer::AVAILABLE : \argilla\core\jsonLd\Offer::NOT_AVAILABLE)
              ->setPriceValidUntil((new DateTime())->add(new DateInterval('P60D'))) // текущая дата + 60 дней
          )
      );

      $this->render('one/product', $data);
    }
  }

  public function isFirstPage()
  {
    return (int)Yii::app()->request->getParam('page', 1) === 1;
  }

  public function actionRelatedProducts()
  {
    $model = ProductOffer::model()->findByPk(Yii::app()->request->getParam('id'));

    if( !Yii::app()->request->isAjaxRequest || !$model )
      throw new CHttpException(404, 'Страница не найдена');

    $relatedDataProvider = $model->product->getFilteredRelatedHardProducts();

    $this->renderPartial('product/_related_products_data', [
      'offer' => $model,
      'relatedDataProvider' => $relatedDataProvider,
    ]);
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

    $productList = ProductListFactory::getInstance()->createProductListForProductController($criteria, $this->getSorting(), $filter, $this->isTable());
    $dataProvider = $productList->getDataProvider();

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

    $data = CMap::mergeArray($renderData, [
      'headerManager' => $headerManager,
      'model' => Arr::reset($models),
      'models' => $models,
      'dataProvider' => $dataProvider,
      'filter' => $filter,
      'banners' => Banner::model()->active()->getByCurrentUrlAll('catalog'),
      'menuAssignment' => $menuAssignment
    ]);

    $this->setVarProxy($data);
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
