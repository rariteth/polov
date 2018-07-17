<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
interface IMenuElement
{
  public function getLabel();

  public function setLabel($label);

  public function getUrl();

  public function getNormalUrl();

  public function setUrl($url);

  public function getPosition();

  public function setPosition($position);

  public function setItems($items);

  public function getItems();

  public function isActive();
}