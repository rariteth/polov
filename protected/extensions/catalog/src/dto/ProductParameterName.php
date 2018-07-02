<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\catalog\dto;

class ProductParameterName
{
  CONST TYPE = 'text';

  CONST CHECKBOX = 'text';

  public $id;

  public $syncId;

  public $parent;

  public $visible;

  public $name;

  public $type;

  /**
   * @var ProductParameterVariant[]
   */
  public $variants = [];
}