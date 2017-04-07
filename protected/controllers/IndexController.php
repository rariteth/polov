<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */
class IndexController extends FController
{
  public function actionIndex()
  {
    $news = News::model()->main()->findAll();

    $banners = Banner::model()->active()->getByLocationAll('main_banner');
    $bannerManager = new BannerManager();
    $bannerManager->fill($banners);

    $rotator = Banner::model()->active()->getByLocationAll('rotator');

    $this->render('index', array(
      'bannerManager' => $bannerManager,
      'rotator' => $rotator,
      'news' => $news,
    ));
  }

  public function getShowCase()
  {
    $criteria = new CDbCriteria(array('limit' => 12));
    $criteria->compare('t.main', 1);

    $showcase = new Showcase($criteria);

    $showcase->createTabByCondition('Лидеры продаж января', 't.spec', 1);
    $showcase->createTabByCondition('Популярные новинки', 't.novelty', 1);
    $showcase->createTabByCondition('Сухие красные вина до 5 000 руб.', 't.discount', 1);

    return $showcase;
  }
}