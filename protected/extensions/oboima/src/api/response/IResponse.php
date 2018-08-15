<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace oboima\api\response;

interface IResponse
{
  public function success($message = '');

  public function error($message = '');

  public function addAttribute($name, $value);

  public function build();

  public function render();
}