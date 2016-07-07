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
    $banners = Banner::model()->active()->getByLocationAll('rotator');
    $categories = ProductCategory::model()->main()->findAll();

    $this->render('index', array(
      'banners' => $banners,
      'news' => $news,
      'categories' => $categories,
    ));
  }

  public function getShowCase()
  {
    $criteria = new CDbCriteria(array('limit' => 12));
    $criteria->compare('t.main', 1);

    $showcase = new Showcase($criteria);

    $showcase->createTabByCondition('Распродажа', 't.discount', 1);
    $showcase->createTabByCondition('Новинки', 't.novelty', 1);
    $showcase->createTabByCondition('Хиты продаж<span class="not-mobile">. Самое популярное</span>', 't.spec', 1);

    return $showcase;
  }

  public function getPartitionMenu()
  {
    return $this->getMenuBuilder()->getPartitionsMenu();
  }
}