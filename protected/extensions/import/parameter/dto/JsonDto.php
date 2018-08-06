<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\parameterExchange\dto;
use stdClass;
/**
 * Class JsonDto
 */
class JsonDto extends stdClass
{
  /**
   * @var OboimaDto
   */
  public $oboima;

  /**
   * @var MergedDto
   */
  public $merged;
}