<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
class FilterAttributeController extends BController
{
  public $showInMenu = false;

  public function actionHelper()
  {
    $type = Yii::app()->request->getParam('type');
    $parameter = Yii::app()->request->getParam('parameter');

    $attrHelper = new FilterAttributesHelper();
    echo $attrHelper->getData($type, $parameter);
  }

  /**
   * @param CAction $action
   *
   * @throws BTestRedirectException
   * @throws CHttpException
   */
  protected function checkAccess(CAction $action)
  {
    if( Yii::app()->user->isGuest )
    {
      if( Yii::app()->request->isAjaxRequest )
        throw new CHttpException(401, 'Требуется авторизация');

      Yii::app()->user->setReturnUrl(Yii::app()->request->requestUri);
      $this->redirect(Yii::app()->baseUrl.'/base');
    }
  }
}