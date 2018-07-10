<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\writer\action;

interface IWriteAction
{
  public function  __construct($actionType, $writerClass);

  public function addItem($item);

  public function getItems();

  public function isEmpty();

  public function getActionType();

  public function getWriterClass();
}