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
    $categories = ProductCategory::model()->main()->findAll();

    $this->render('index', array(
      'bannerList' => $bannerList,
      'news' => $news,
      'categories' => $categories,
    ));
  }

  public function getShowCase()
  {
    $criteria = new CDbCriteria(array('limit' => 10));
    $criteria->compare('t.main', 1);
    $criteria->compare('t.dump', ProductDump::AVAILABLE);

    $showcase = new Showcase($criteria);
    $showcase->createTabByCondition('Акция', 't.discount', 1);
    $showcase->createTabByCondition('Лидеры продаж', 't.recommendable', 1);
    $showcase->createTabByCondition('Популярные новинки', 't.novelty', 1);

    return $showcase;
  }
}