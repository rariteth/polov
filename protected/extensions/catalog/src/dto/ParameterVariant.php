<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\catalog\dto;

class ParameterVariant
{
  public $id;

  public $parameterId;

  public $name;

  /**
   * @var ParameterName
   */
  public $parameterName;
}