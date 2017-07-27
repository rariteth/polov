<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */
/**
 * Class IndexController
 * @mixin ProductSelectionBehavior
 */
class IndexController extends FController
{
  private $resultSearchUrl;

  public function behaviors()
  {
    return array_merge(
      parent::behaviors(), [
        'productSelectionBehavior' => ['class' => 'ProductSelectionBehavior']
      ]
    );
  }

  public function actionIndex()
  {
    $test = new \argilla\modules\score\components\ScoreApi();
    $test->setUserId(1);
    $r = $test->calc(DateTime::createFromFormat('Y-m-d', '2017-07-26'));

    $news = News::model()->main()->findAll();
    $banners = Banner::model()->active()->getByLocationAll('main_banner');
    $rotator = Banner::model()->active()->getByLocationAll('rotator');

    $selection = $this->getSelection(true, 'selection');
    $dataProvider = $this->createDataProvider($selection);

    $this->render('index', array(
      'banners' => $banners,
      'rotator' => $rotator,
      'news' => $news,
      'selection' => $selection,
      'dataProvider' => $dataProvider,
    ));
  }

  public function getShowCase()
  {
    $criteria = new CDbCriteria(array('limit' => 12));
    $criteria->compare('t.main', 1);

    $showcase = new Showcase($criteria);

    $showcase->createTabByCondition('Лидеры продаж', 't.recommendable', 1);
    $showcase->createTabByCondition('Популярные новинки', 't.novelty', 1);
    $showcase->createTabByCondition('Сухие красные вина до 5 000 руб.', 't.discount', 1);

    return $showcase;
  }

  public function getResultSearchUrl(FActiveDataProvider $dataProvider, Filter $selection)
  {
    if( is_null($this->resultSearchUrl) )
    {
      $this->resultSearchUrl = $this->createResultSelectedUrl($dataProvider, $selection);
    }

    return $this->resultSearchUrl;
  }

  protected function createDataProvider($selection)
  {
    $criteria = new CDbCriteria();
    $criteria->compare('a.section_id', ProductSection::WINE_ID);
    $productList = ProductListFactory::getInstance()->createProductListForProductController($criteria, 'default', $selection, true);
    $productList->pagination = new FPagination();
    $productList->pagination->setPageSize(6);

    return $productList->getDataProvider();
  }

  protected function createResultSelectedUrl(FActiveDataProvider $dataProvider, Filter $selection)
  {
    $dataProvider->fetchData();
    $parameters = [];

    foreach($selection->getSelectedItems() as $item)
    {
      $parameters[$item->getParent()->id] = $item->id;
    }

    $route = $this->createUrl('product/section', ['section' => ProductSection::model()->findByPk(ProductSection::WINE_ID)->url]);

    return Yii::app()->request->getFilterUrl($parameters, $route);
  }
}