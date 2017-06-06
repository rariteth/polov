<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */
class BlogController extends FController
{
  public function actionIndex()
  {
    $this->breadcrumbs = ['Блог'];

    $dataProvider = new FActiveDataProvider('BlogPost', [
      'criteria' => [
        'condition' => 'visible = 1',
        'order' => 'date DESC',
      ],
    ]);
    $this->render('index', ['dataProvider' => $dataProvider]);
  }

  public function actionSection($url)
  {
    $model = BlogSection::model()->findByAttributes(['url' => $url]);
    if(!$model)
      throw new CHttpException(404, 'Страница не найдена');

    $this->breadcrumbs = [
      'Блог' => ['blog/index'],
      $model->name
    ];

    $dataProvider = new FActiveDataProvider('BlogPost', [
      'criteria' => [
        'condition' => 'section_id = :section AND visible = 1',
        'order' => 'date DESC',
        'params' => [':section' => $model->id],
      ],
    ]);

    $this->render('section', ['model' => $model, 'dataProvider' => $dataProvider]);
  }

  public function actionPost($url)
  {
    /** @var BlogPost $model */
    $model = BlogPost::model()->with(['section', /* 'author' */])->findByAttributes(['url' => $url]);
    if(!$model)
      throw new CHttpException(404, 'Страница не найдена');

    $this->breadcrumbs = [
      'Блог' => ['blog/index'],
      $model->section->name => ['blog/section', 'url' => $model->section->url],
      $model->name
    ];

    $model->viewed();

    $recentPosts = new FActiveDataProvider('BlogPost', [
      'criteria' => [
        'condition' => 'section_id = :section AND visible = 1 AND id != :id',
        'limit' => 2,
        'order' => 'date DESC',
        'params' => [':section' => $model->section->id, ':id' => $model->id],
      ],
      'pagination' => false,
    ]);

    /*
    $share = [
      'title' => $post->getMetaTitle(),
      'description' => $post->getMetaDescription(),
      'image' => $post->getMetaImg(),
      'url' => $post->getUrl(true),
    ];

    Yii::app()->clientScript->registerMetaTag($share['title'], null, null, ['property' => 'og:title']);
    Yii::app()->clientScript->registerMetaTag($share['url'], null, null, ['property' => 'og:url']);

    if(!empty($share['description']))
      Yii::app()->clientScript->registerMetaTag($share['description'], null, null, ['property' => 'og:description']);
    if(!empty($share['image']))
      Yii::app()->clientScript->registerMetaTag($share['image'], null, null, ['property' => 'og:image']);
    */

    $this->render('post', [
      'model' => $model,
      'recentPosts' => $recentPosts
    ]);
  }
}