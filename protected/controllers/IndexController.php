<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */

use argilla\modules\remainder\components\filters\PickpointProductFilter;

/**
 * Class IndexController
 */
class IndexController extends FController
{
  public function actionIndex()
  {
    $news = argilla\modules\news\models\News::model()->main()->findAll(['limit' => 1]);
    $bannerList = new BannerList(Banner::model()->active()->getByLocationAll('main_banner'));

    $popularCriteria = new CDbCriteria();
    $popularCriteria->compare('t.popular', 1);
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
    $criteria = new CDbCriteria(array('limit' => 10));
    $criteria->compare('t.main', 1);
    $criteria->compare('t.dump', ProductDump::AVAILABLE);

    $showcase = new Showcase($criteria);
    $showcase->createTabByCondition('Скидки', 't.action', 1);
    $showcase->createTabByCondition('Новинки', 't.novelty', 1);
    $showcase->createTabByCondition('Лидеры продаж', 't.hit', 1);

    return $showcase;
  }

}