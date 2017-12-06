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
 * @mixin ProductFilterBehavior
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
      'productFilterBehavior' => array('class' => 'ProductFilterBehavior'),
      'productSortingBehavior' => array(
        'class' => 'ProductSortingBehavior',
        'defaultSorting' => 'default',
      ),
      'paginationBehavior' => array(
        'class' => 'PaginationBehavior',
        'pageSizeRange' => [30, 45, 60, PaginationBehavior::IAS => ['label' => 'Все', 'size' => 45]],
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

    $this->render('categories/categories', array(
      'categories' => ProductCategory::model()->sortByLetters($categories),
      'popularCategories' => $popularCategories,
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

    $this->renderPage([$modelCategory], $criteria);
  }

  public function actionSection($section)
  {
    /**
     * @var ProductSection $sectionModel
     */
    $sectionModel = ProductSection::model()->findByUrl($section);

    $this->breadcrumbs = array(
      $sectionModel->name
    );

    $this->activeUrl = array(
      array('product/section', 'section' => $sectionModel->url),
    );

    $criteria = new CDbCriteria();
    $criteria->compare('a.section_id', $sectionModel->id);

    $this->renderPage([$sectionModel], $criteria);
  }

  public function actionWine()
  {
    $this->breadcrumbs = array('Вино');

    $data = array();

    $this->render('wine', $data);
  }

  public function actionType($type)
  {
    /**
     * @var ProductType $typeModel
     */
    $typeModel = ProductType::model()->findByUrl($type);

    $this->breadcrumbs = array(
      $typeModel->section->name => array('product/section', 'section' => $typeModel->section->url),
    );

    $this->activeUrl = array(
      array('product/type', 'type' => $typeModel->url),
    );

    $criteria = new CDbCriteria();
    $criteria->compare('a.type_id', $typeModel->id);

    $this->renderPage(array($typeModel, $typeModel->section), $criteria);
  }

  public function actionTag($url)
  {
    Yii::import('backend.modules.tag.models.Tag');
    $model = Tag::model()->findByAttributes(['url' => $url]);

    if( !$model )
      throw new CHttpException(404, 'Страница не найдена');

    $this->breadcrumbs = [$model->name];

    $productIds = Product::model()->getTagProductIds($model->id);
    $criteria = new CDbCriteria();
    $criteria->addInCondition('t.id', $productIds);

    if($model->isSmallFilter())
      $this->setTagFilters();

    $this->renderPage(array($model), $criteria);
  }

  public function actionOne($url)
  {
    /**
     * @var Product $productModel
     */
    $productModel = Product::model()->visible()->findByUrl($url);

    $this->breadcrumbs = [$productModel->section->name => ['product/section', 'section' => $productModel->section->url]];
    $this->breadcrumbs[] = $productModel->getBreadcrumb();

    //$this->getVisited()->collection->add($productModel);

    $data = array(
      'model' => $productModel,
      'similarTabs' => $productModel->getElasticSimilarTabs(),
      'compositionDataProvider' => $productModel->getCompositionDataProvider(),
      //$productModel->getSimilarProducts(12, 't.amount_main DESC, t.amount_other DESC'),
      //'relatedDataProvider' => $productModel->getRelatedProducts(5),
    );

    if( Yii::app()->request->isAjaxRequest )
    {
      $this->renderPartial('_product_line', array('data' => $productModel));
    }
    else
    {
      $this->render($productModel->section->isSets() ? 'one/set' : 'one/product', $data);
    }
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

  public function actionRatingHint($id)
  {
    if( !($rating = Rating::model()->findByPk($id)) || !Yii::app()->request->isAjaxRequest )
      throw new Http404Exception();

    $this->renderPartial('/product/_rating_hint', ['rating' => $rating]);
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

  private function renderPage(array $models, CDbCriteria $criteria, $renderData = [])
  {
    if( Yii::app()->request instanceof FilterHttpRequest )
      $this->getCanonicalUrlManager()->setUrl(Yii::app()->request->getCurrentFilterUrl(true));

    $this->setCurrentSection($models);

    $productList = ProductListFactory::getInstance()->createProductListForProductController($criteria, $this->getSorting(), $this->getFilter(), $this->isTable());
    $productList->pagination = new FilterPagination();
    $dataProvider = $productList->getDataProvider();

    $this->getFilter()->setSelectedModels($models);

    $headerManager = new HeaderManager();
    $headerManager->setModels($models);
    $headerManager->setFilter($this->getFilter());

    $data = CMap::mergeArray($renderData, [
      'headerManager' => $headerManager,
      'model' => Arr::reset($models),
      'models' => $models,
      'dataProvider' => $dataProvider,
      'filter' => $this->getFilter(),
      'bottom_banner' => Banner::model()->active()->getByCurrentUrl('catalog_bottom_popup'),
      'banners' => Banner::model()->active()->getByCurrentUrlAll('catalog'),
      'left_banners' => Banner::model()->active()->getByCurrentUrlAll('catalog_left'),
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
