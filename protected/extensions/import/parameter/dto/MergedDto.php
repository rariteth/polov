<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\parameterExchange\dto;
use stdClass;

class MergedDto extends stdClass
{
  public $oboima_id;

  /**
   * @var array
   */
  public $companion;

  /**
   * @var array
   */
  public $other_color;

  /**
   * @var array
   */
  public $room;

  /**
   * @var array
   */
  public $images_inter;

  /**
   * @var array
   */
  public $picture;

  /**
   * @var array
   */
  public $vid;

  /**
   * @var array
   */
  public $color;

  /**
   * @var array
   */
  public $old_color;

  public $brand;

  public $collection;

  public $basis;

  public $coating;

  public $type_wall;
}