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
use argilla\collection\ui\FavoriteUI;

/**
 * Class FFavorite
 * @package argilla\collection
 * @property FavoriteUI $ui
 */
class FFavorite extends CollectionManager
{
  /**
   * @var FavoriteUI
   */
  public $ui;

  public function createUI()
  {
    return new FavoriteUI($this->keyCollection, $this->collection);
  }
}