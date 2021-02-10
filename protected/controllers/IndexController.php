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
/*    $s = new \argilla\modules\productExportImport\ProductExportImportService();
    //$header = $s->export();
    $s->import();
    die();*/

    $bannerList = new BannerList(Banner::model()->active()->getByLocationAll('main_banner'));
    $bannerSolutionsList = new BannerList(Banner::model()->active()->getByLocationAll('main_solutions'));

/*    $popularCriteria = new CDbCriteria();
    $popularCriteria->compare('t.popular', 1);
    $popularCriteria->compare('t.main', 1);
    $popularCategories = ProductAssignment::model()->getModels('ProductCategory', $popularCriteria);*/

    $this->render('index', array(
      'bannerList' => $bannerList,
      'publicationGroupList' => $this->getPublicationGroups(),
      'bannerSolutionsList' => $bannerSolutionsList,
      'reviewList' => (new \argilla\modules\review\components\ReviewService())->getLastReview(3)
  //    'popularCategories' => $popularCategories,
    ));
  }

  public function getShowCase()
  {
    $criteria = new CDbCriteria(array('limit' => 8));
    $criteria->compare('t.main', 1);
    $criteria->compare('t.dump', ProductDump::AVAILABLE);

    $showcase = new Showcase($criteria);
    $discountCriteria = new CDbCriteria();
    $discountCriteria->condition = "t.price_old > 0 AND t.price_old > t.price";
    $showcase->createTabByCondition('Новинки', 't.novelty', 1);
    $showcase->createTabByCondition('Лидеры продаж', 't.spec', 1);
    $showcase->createTabByCriteria('Товары со скидкой', $discountCriteria);

    /** @var ShowcaseTab[] $showcase */
    if($showcase['Новинки'])
      $showcase['Новинки']->setPropertyValue('url', $this->createUrl('product/icon', ['icon' => 'novelties']));
    if($showcase['Лидеры продаж'])
      $showcase['Лидеры продаж']->setPropertyValue('url', $this->createUrl('product/icon', ['icon' => 'leaders']));
    if($showcase['Товары со скидкой'])
      $showcase['Товары со скидкой']->setPropertyValue('url', $this->createUrl('product/icon', ['icon' => 'discounts']));

    return $showcase;
  }

  protected function getPublicationGroups(): \argilla\core\group\GroupList
  {
    $news = argilla\modules\news\models\News::model()->sort()->findAll();
    $groupList = new \argilla\core\group\GroupList();

    array_walk($news, function(\argilla\modules\news\models\News $item) use($groupList) {
      if( !($group = $groupList->getGroup($item->section_id)) )
      {
        $group = new \argilla\core\group\Group($item->section->name, $item->section_id);
        $group->setPropertyValue('url', $item->section->getUrl());
        $groupList->addGroup($group);
      }
      $group->addItem($item);

    });

    return $groupList;
  }

}