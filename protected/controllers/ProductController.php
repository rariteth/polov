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
      'productGroupBehavior' => array('class' => 'backend.modules.product.modules.group.frontend.ProductGroupBehavior'),
      'assignmentContent' => 'ProductAssignmentContentBehavior',
    ));
  }

  public function actionCategories($partition)
  {
    $model = ProductPartition::model()->findByUrl($partition);

    $this->breadcrumbs = array('Бренды');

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

    $this->breadcrumbs = array(
      'Бренды' => $this->createUrl('product/categories', ['partition' => $partition]),
    );

    $criteria = new CDbCriteria();
    $criteria->compare('a.partition_id', $modelPartition->id);
    $criteria->compare('a.category_id', $modelCategory->id);

    $this->renderPage(array($modelCategory, $modelPartition), $criteria);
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

    $this->breadcrumbs = array(
      $sectionModel->partition->name => array('product/partition', 'partition' => $sectionModel->partition->url),
    );

    $this->activeUrl = array(
      array('product/partition', 'partition' => $sectionModel->partition->url),
      array('product/section', 'partition' => $sectionModel->partition->url, 'section' => $sectionModel->url),
    );

    $tags = Product::model()->getTagBySection($sectionModel->id);
    $catalogTags = Arr::filter($tags, 'catalog_visible', '1');
    $selectionTags = Arr::filter($tags, 'selection_visible', '1');
    $selectionTagsMenu = $this->getMenuBuilder()->createTagMenu($this->productIcons, $partitionModel, $selectionTags);

    $this->render('section/section', array(
      'model' => $sectionModel,
      'typeMenu' => $this->getMenuBuilder()->getTypeMenu($sectionModel->id),
      'showcase' => $this->getShowCase($sectionModel->partition->id, $sectionModel->id),
      'services' => $sectionModel->getAssociationForMe('Product')->getModels(),
      'selectionTagsMenu' => $selectionTagsMenu,
      'catalogTagsMenu' => $this->getMenuBuilder()->createTagMenu($this->productIcons, $partitionModel, $catalogTags)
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

    $this->breadcrumbs = array(
      $partitionModel->name => array('product/partition', 'partition' => $partitionModel->url),
      $typeModel->section->name => array('product/section', 'partition' => $partitionModel->url, 'section' => $typeModel->section->url),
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

    $this->breadcrumbs = array(
      $partitionModel->name => array('product/partition', 'partition' => $partitionModel->url),
      $productModel->section->name => array('product/section', 'partition' => $partitionModel->url, 'section' => $productModel->section->url),
      $productModel->type->name => array('product/type', 'partition' => $partitionModel->url, 'type' => $productModel->type->url),
    );

    $this->activeUrl = array(
      array('product/partition', 'partition' => $partitionModel->url),
      array('product/type', 'partition' => $partitionModel->url, 'type' => $productModel->type->url),
    );

    $this->getVisited()->collection->add($productModel);

    $data = array(
      'model' => $productModel,
      'similarDataProvider' => $productModel->getSimilarProducts(5),
      'relatedDataProvider' => $productModel->getRelatedProducts(5),
      'documents' => $productModel->getImages('document'),
      'reviews' => $productModel->reviews,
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

  private function renderPage(array $models, CDbCriteria $criteria, $renderData = [])
  {
    Yii::app()->meta->addModels($models);

    $productList = new ProductList($criteria, $this->getSorting(), true, $this->getFilter());
    $dataProvider = $productList->getDataProvider();
    $this->getFilter()->setSelectedModels($models);

    $data = CMap::mergeArray($renderData, [
      'model' => Arr::reset($models),
      'models' => $models,
      'dataProvider' => $dataProvider,
      'filter' => $this->getFilter(),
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