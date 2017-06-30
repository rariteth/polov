<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\interfaces;

interface IProductItemCollection
{
  /**
   * @param IProductItem $item
   */
  public function addItem(IProductItem $item);

  /**
   * @param bool $withHidden
   *
   * @return IProductItem[]
   */
  public function getItems($withHidden = false);

  /**
   * @param string|array $type
   *
   * @return IProductItem[]
   */
  public function getItemsByType($type);

  /**
   * @param string|array $type
   *
   * @return IProductItem
   */
  public function getItemByType($type);

  /**
   * @param string|array $name
   *
   * @return IProductItem[]
   */
  public function getItemsByName($name);

  /**
   * @param string|array $name
   *
   * @return IProductItem
   */
  public function getItemByName($name);

  /**
   * @param string|array $exclude
   *
   * @return IProductItem[]
   */
  public function getFilteredItems($exclude);
}