<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */
class CompareController extends FController
{
  public function init()
  {
    parent::init();

    $this->processCompareAction();
  }

  public function actionIndex()
  {
    $this->breadcrumbs = array('Сравнение');

    $data = array();

    if( $selectedSection = $this->getSelectedSection() )
    {
      $productList = $this->compare->getProductListByGroup($selectedSection->id);
      $parametersCompare = $this->getParametersCompare($productList);

      $data = array(
        'selectedSection' => $selectedSection,
        'parametersCompare' => $parametersCompare,
        'productsDataProvider' => $productList->getDataProvider(),
      );
    }

    if( Yii::app()->request->isAjaxRequest )
    {
      $this->renderPartial('//compare/_compare_header');
      $this->renderPartial('compare', $data);
      $this->forward('basket/ajax');
    }
    else
      $this->render('compare', $data);
  }

  public function actionAdd()
  {
    $request = Yii::app()->request;
    $data = $request->getPost($this->compare->keyCollection);

    if( !$request->isAjaxRequest && $request->getPost('action') != 'add'  )
      return;

    /**
     * @var Product $product
     */
    $product = Product::model()->findByPk(Arr::get($data, 'id'));

    if( !$product )
      throw new CHttpException(500, 'Ошибка продукт не найден.');

    if( !$this->compare->collection->isInCollection($product) )
      $this->compare->collection->add($data);

    $this->renderPartial('_compare_header');

    $this->forward('basket/ajax');

    Yii::app()->end();
  }

  public function actionClear()
  {
    $this->compare->collection->clear();

    $this->redirect(Yii::app()->user->returnUrl);
  }

  protected function processCompareAction()
  {
    $request = Yii::app()->request;

    if( !$request->isAjaxRequest )
      return;

    $data = $request->getPost($this->compare->keyCollection);
    $action = $request->getPost('action');

    if( $data && $action )
    {
      switch($action)
      {
        case 'remove':
          $index = $this->compare->collection->getIndex($data);

          if( is_null($index) || !$this->compare->collection->exists($index) )
            throw new CHttpException(500, 'Данный продукт уже удален. Обновите страницу.');

          $this->compare->collection->remove($index);
        break;
      }
    }
  }

  /**
   * Возвращает не пустые параметры сравнения
   * @param ProductList $productList
   *
   * @return array;
   */
  protected function getParametersCompare($productList)
  {
    $notEmptyParametersCompare = array();

    foreach($productList->getDataProvider()->getData() as $product)
    {
      foreach($product->getParameters() as $parameter)
      {
        if( !empty($parameter->value) )
          $notEmptyParametersCompare[$parameter->id] = $parameter;
      }
    }

    return $notEmptyParametersCompare;
  }

  protected function getProductsForChange($sectionId)
  {
    $criteria = new CDbCriteria();
    $criteria->compare('a.section_id', $sectionId);
    $criteria->order = 't.name';

    return new ProductList($criteria, null, false);
  }

  /**
   * @return FCollectionElement|ProductSection
   */
  protected function getSelectedSection()
  {
    $data = Yii::app()->request->getParam($this->compare->keyCollection, array());

    $sectionId = Arr::get($data, 'groupId');
    if( !$sectionId )
      $sectionId = Arr::get($data, 'id');

    $selectedSection = null;

    /**
     * @var FCollectionElement|ProductSection $section
     */
    foreach($this->compare->getGroups() as $section)
    {
      if( $section->id == $sectionId  )
      {
        $selectedSection = $section;
        break;
      }
      else if( empty($selectedSection) )
        $selectedSection = $section;
    }

    return $selectedSection;
  }
}