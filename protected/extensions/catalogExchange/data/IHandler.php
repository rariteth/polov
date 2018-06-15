<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */


namespace argilla\ext\catalogExchange\data;


interface IHandler
{
  public function handle($data);

  public function handleList($data);
}