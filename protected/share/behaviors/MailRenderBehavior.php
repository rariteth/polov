<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

/**
 * Class MailRenderBehavior
 *
 * @property CController $owner;
 */
class MailRenderBehavior extends CBehavior
{
  public function mailRender($viewPath, $data = null, $return = false)
  {
    $path = Yii::getPathOfAlias($viewPath).'.php';

    return $this->owner->renderInternal($path, $data, $return);
  }
}