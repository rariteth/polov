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
 */
class IndexController extends FController
{
  public function actionIndex()
  {
    $news = News::model()->main()->findAll();
    $bannerList = new BannerList(Banner::model()->active()->getByLocationAll('main_banner'));

    $popularCriteria = new CDbCriteria();
    $popularCriteria->compare('t.main', 1);
    $popularCategories = ProductAssignment::model()->getModels('ProductCategory', $popularCriteria);

    $this->render('index', array(
      'bannerList' => $bannerList,
      'news' => $news,
      'popularCategories' => $popularCategories,
    ));
  }

  public function getShowCase()
  {
    $criteria = new CDbCriteria(array('limit' => 12));
    $criteria->compare('t.main', 1);
    $criteria->compare('t.dump', ProductDump::AVAILABLE);

    $showcase = new Showcase($criteria);
    //$showcase->createTabByCondition('Скидки', 't.action', 1);
    $showcase->createTabByCriteria('Скидки', Product::getIsSaleCriteria(), ['route' => 'product/sale']);
    //$showcase->createTabByCondition('Новинки', 't.novelty', 1, ['route' => 'product/new']);
    $showcase->createTabByCriteria('Новинки', Product::getIsNewCriteria(), ['route' => 'product/new']);
    //$showcase->createTabByCondition('Лидеры продаж', 't.spec', 1, ['route' => 'product/hit']);
    $showcase->createTabByCriteria('Лидеры продаж', Product::getIsHitCriteria(), ['route' => 'product/hit']);

    return $showcase;
  }
}
