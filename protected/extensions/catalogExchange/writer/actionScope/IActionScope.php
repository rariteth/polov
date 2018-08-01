<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\writer\actionScope;

interface IActionScope
{
  public function  __construct($actionType, $actionClass);

  public function addItem($item);

  public function getItems();

  public function isEmpty();

  public function getActionType();

  public function getActionClass();
}