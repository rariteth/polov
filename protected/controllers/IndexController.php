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
    /*    Yii::import('frontend.extensions.importFrom1C.OrderImport');
    Yii::import('frontend.share.components.FileLogManager');
    $import = new OrderImport();
    $import->logger = new FileLogManager('test');
    $import->run();
    die();*/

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
    $criteria = new CDbCriteria(array('limit' => 10));
    $criteria->compare('t.main', 1);

    $showcase = new Showcase($criteria);

    $showcase->createTabByCondition('Распродажа', 't.discount', 1);
    $showcase->createTabByCondition('Новинки', 't.novelty', 1);
    $showcase->createTabByCondition('Хиты продаж<span class="not-mobile">. Самое популярное</span>', 't.spec', 1);

    return $showcase;
  }
}