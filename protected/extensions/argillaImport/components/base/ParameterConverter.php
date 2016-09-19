<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ParameterConverter
{
  protected $config = [];

  /**
   * ['propertyAttribute' => 'guid']
   * ParameterConverter constructor.
   *
   * @param $config
   */
  public function __construct($config)
  {
    $this->setConfig($config);
  }


}