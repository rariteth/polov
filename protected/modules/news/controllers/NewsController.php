<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */

namespace argilla\modules\news\controllers;

use argilla\modules\news\models\News;
use argilla\modules\news\models\NewsSection;
use CDbCriteria;
use CHttpException;
use FActiveDataProvider;
use PaginationBehavior;
use Yii, FController;

Yii::import('frontend.components.FController');

/**
 * Class NewsController
 * @package argilla\modules\news\controllers
 * @mixin \QuestionFormBehavior
 */
class NewsController extends FController
{

  public function behaviors()
  {
    return array_merge(parent::behaviors(), [
      'paginationBehavior' => array(
        'class' => 'PaginationBehavior',
        'pageSizeRange' => [12, PaginationBehavior::IAS => ['label' => 'Все', 'size' => 12]],
        'defaultIndex' => 1
      ),
     'questionFormBehavior' => array('class' => 'QuestionFormBehavior')
    ]);
  }

  /**
   * @param $url
   *
   * @throws CHttpException
   * @throws \CException
   */
  public function actionOne($section, $url)
  {
    /** @var News $model */
    $sectionModel = NewsSection::model()->findByAttributes(['url' => $section]);

    if( !$sectionModel )
      throw new CHttpException(404, 'Страница не найдена');
    
    $model = News::model()->visible()->findByAttributes(['url' => $url]);

    if( !$model || !$model->section )
      throw new CHttpException(404, 'Страница не найдена');

    $this->breadcrumbs = [
      $model->section->name => ['news/section', 'section' => $model->section->url],
      $model->name
    ];
    
    $criteria = new CDbCriteria();
    $criteria->limit = '8';
    $criteria->addInCondition('t.id', $model->getAssociationForMe('Product')->getKeys());
    $productList =  \ProductListFactory::getInstance()->createProductListLite($criteria, 'default', false, true, false);
    $dataProvider = $productList->getRandomDataProvider();
  
    $this->replaseContent($model);
    
    $this->render('news', array(
      'model' => $model,
      'relatedItems' => $this->getRelatedItems($model),
      'relatedProductDataProvider' => $dataProvider,
    ));
  }

  /**
   * @param $section
   *
   * @throws CHttpException
   * @throws \CException
   */
  public function actionSection($section)
  {
    $sectionModel = NewsSection::model()->findByAttributes(['url' => $section]);

    if( !$sectionModel )
      throw new CHttpException(404, 'Страница не найдена');

    $this->breadcrumbs = [
      $sectionModel->name,
    ];

    $criteria = new CDbCriteria();
    $criteria->compare('section_id', $sectionModel->id);
    $criteria->compare('visible', 1);
    $criteria->order = 'date DESC, position ASC';

    $dataProvider = new FActiveDataProvider(News::class, [
      'criteria' => $criteria,
    ]);

    $data = [
      'section' => $sectionModel,
      'dataProvider' => $dataProvider,
      'sections' => NewsSection::model()->findAll(),
    ];

    if( Yii::app()->request->isAjaxRequest )
    {
      $this->renderPartial('section', $data);
    }
    else
    {
      $this->render('section', $data);
    }
  }
  
  public function replaseContent(&$model)
  {
    $criteria = new CDbCriteria();
    $criteria->limit = '3';
    $criteria->addInCondition('t.id', $model->getAssociationForMe('Product')->getKeys());
    $productList =  \ProductListFactory::getInstance()->createProductListLite($criteria, 'default', false, true, false);
    $dataProvider = $productList->getRandomDataProvider();
    
    $contentProducts = $this->renderPartial('_related_content_products', ['relatedContentProductDataProvider' => $dataProvider], true);
    $model->content = str_replace('{{products}}', $contentProducts, $model->content);
  }
  
  public function getRelatedItems(News $news)
  {
    $nextCriteria = new CDbCriteria();
    $nextCriteria->addCondition('id != '.intval($news->id));
    $nextCriteria->compare('section_id', $news->section_id);
    $nextCriteria->limit = 4;

    $previousCriteria = clone $nextCriteria;
    $nextCriteria->addCondition("date >= '{$news->date}'");
    $nextCriteria->order = 'date ASC, position ASC';

    $previousCriteria->addCondition("date <= '{$news->date}'");
    $previousCriteria->order = 'date DESC, position DESC';

    $next = News::model()->visible()->findAll($nextCriteria);

    if( count($next) < 4)
    {
      $previousCriteria->addNotInCondition('id', \CHtml::listData($next, 'id', 'id'));
      $previousCriteria->limit = $previousCriteria->limit - count($next);
      $previous = array_reverse(News::model()->visible()->findAll($previousCriteria));
      $next = array_merge($previous, $next);
    }

    return array_reverse($next);
  }
}