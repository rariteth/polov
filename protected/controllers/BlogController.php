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

    $this->registerSocialMeta($model->getUrl(true), $model->getMetaTitle(), $model->getMetaImg(), $model->getMetaDescription());

    $this->render('post', [
      'model' => $model,
      'recentPosts' => $recentPosts
    ]);
  }
}