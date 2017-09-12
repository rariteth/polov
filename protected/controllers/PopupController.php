<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class PopupController extends FController
{
  public function filters()
  {
    return [
      'ajaxOnly'
    ];
  }

  public function actionPopup($popup)
  {
    $viewPath = 'frontend.views.popups.'.$popup;

    $path = Yii::getPathOfAlias($viewPath).'.php';

    if( !file_exists($path) )
      throw new Http404Exception();

    $this->renderPartial($viewPath);
  }
}