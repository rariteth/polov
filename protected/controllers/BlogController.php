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
        'condition' => 'visible = :published',
        'order' => 'date DESC',
        'params' => [':published' => BlogPost::STATUS_PUBLISHED],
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
        'condition' => 'section_id = :section AND visible = :published',
        'order' => 'date DESC',
        'params' => [':section' => $model->id, ':published' => BlogPost::STATUS_PUBLISHED],
      ],
    ]);

    $this->render('section', ['model' => $model, 'dataProvider' => $dataProvider]);
  }

  public function actionPost($url)
  {
    /** @var BlogPost $model */
    $model = BlogPost::model()->with(['section', /* 'author' */])->findByAttributes(['url' => $url]);
    if(!$model || $model->visible == 0)
      throw new CHttpException(404, 'Страница не найдена');

    $this->breadcrumbs = [
      'Блог' => ['blog/index'],
      $model->section->name => ['blog/section', 'url' => $model->section->url],
      $model->name
    ];

    $model->viewed();

    $recentPosts = new FActiveDataProvider('BlogPost', [
      'criteria' => [
        'condition' => 'section_id = :section AND visible = :published AND id != :id',
        'limit' => 2,
        'order' => 'date DESC',
        'params' => [':section' => $model->section->id, ':id' => $model->id, ':published' => BlogPost::STATUS_PUBLISHED],
      ],
      'pagination' => false,
    ]);

    $this->registerSocialMeta($model->getUrl(true), $model->getMetaTitle(), $model->getMetaImg(), $model->getMetaDescription());

    $this->render('post', [
      'model' => $model,
      'recentPosts' => $recentPosts
    ]);
  }

  public function actionSubscribe()
  {
    $form = $this->getSubscribeForm();
    $form->ajaxValidation();

    if( $form->process())
    {
      $form->model->subscribe();

      $data = [
        'confirmUrl' => Yii::app()->createAbsoluteUrl('blog/confirm', ['key' => $form->model->confimation_key]),
        'blogBaseUrl' => Yii::app()->createAbsoluteUrl('blog/index'),
      ];
      Yii::app()->notification->send($form->model, $data, $form->model->email);

      $msg = '<div class="m7">Чтобы завершить оформление подписки, следуйте инструкциям отправленным на указанный e-mail</div>';
      $form->responseSuccess($this->textBlockRegister('Подписка на блог', $msg));
    }
  }

  public function actionConfirm()
  {
    $key = Yii::app()->request->getParam('key');
    $model = BlogSubscriber::model()->findByAttributes(['confimation_key' => $key]);
    if($key === null || !$model)
      throw new CHttpException(404);
    $model->activate();

    $this->breadcrumbs = [
      'Блог' => ['blog/index'],
      'Подписка оформлена',
    ];

    $this->render('subscribed');
  }

  protected function getSubscribeForm()
  {
    static $form;
    if($form === null)
      $form = new FForm('BlogSubscribeForm', new BlogSubscriber());
    return $form;
  }
}