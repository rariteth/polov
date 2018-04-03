<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.components.collection
 */
namespace argilla\collection;

use argilla\collection\components\CollectionManager;
use argilla\collection\ui\BasketUI;
use \ProductOffer;

/**
 * Class FBasket
 * @package argilla\collection
 * @property BasketUI $ui
 */
class FBasket extends CollectionManager
{
  /**
   * @var BasketUI
   */
  public $ui;

  protected function createUI()
  {
    return new BasketUI($this->keyCollection, $this->collection);
  }
}