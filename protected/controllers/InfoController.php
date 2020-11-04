<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */
/**
 * Class InfoController
 * @mixin PartnerFormBehavior
 */
class InfoController extends FController
{
  // public function behaviors()
  // {
  //   return array_merge(parent::behaviors(), [
  //     'partnerFormBehavior' => array('class' => 'PartnerFormBehavior')
  //   ]);
  // }

  public function actionIndex($url)
  {
    $model = Info::model()->findByAttributes(array('url' => $url));

    if( !$model )
      throw new CHttpException(404, 'Страница не найдена');

    $this->breadcrumbs = $model->getBreadCrumbs();

    $this->render($model->getTemplate(), array(
      'model' => $model,
    ));
  }
}
