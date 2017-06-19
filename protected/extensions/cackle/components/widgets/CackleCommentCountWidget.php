<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CackleCommentCountWidget extends CackleWidget
{
  protected function getWidgetOptions()
  {
    return [
      'id' => $this->siteId,
      'widget' => 'CommentCount',
    ];
  }

  protected function getContainer()
  {
    return null;
  }
}