<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.components.collection
 */
/**
 * Class FCollectionCustomParameter
 * @inheritdoc
 */
class FCollectionCustomParameter extends AbstractCollectionCustomParameter
{
  const TYPE_CUSTOM = 'customParameter';

  public function __construct($name, $value, $type = self::TYPE_CUSTOM, $pk = null)
  {
    parent::__construct($name, $value, $type, $pk);
  }

  public function isHidden()
  {
    return false;
  }
} 