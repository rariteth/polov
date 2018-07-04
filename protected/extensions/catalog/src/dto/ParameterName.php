<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\catalog\dto;

class ParameterName
{
  CONST TYPE = 'text';

  CONST CHECKBOX = 'checkbox';

  public $id;

  public $syncId;

  public $parent;

  public $visible;

  public $name;

  public $type;

  public $groupId = 2;

  /**
   * @var ParameterVariant[]
   */
  public $variants = [];

  /**
   * @var Parameter[]
   */
  public $parameters = [];
}