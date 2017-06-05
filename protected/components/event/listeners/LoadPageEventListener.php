<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

/**
 * Class LoadPageEventListener
 */
class LoadPageEventListener extends \League\Event\AbstractListener
{
  /**
   * @param \League\Event\EventInterface $event
   * @param \CEvent $param
   */
  public function handle(\League\Event\EventInterface $event, $param = null)
  {
    /** @var FController $controller */
    $controller = $param->sender;
    $this->onLoadPage($controller);
  }

  private function onLoadPage(FController $controller)
  {
    Yii::app()->eventManager->getFrontend()->raiseEvent(FrontendEvent::ON_LOAD_PAGE, ['route' => $controller->getRoute()]);
  }
}