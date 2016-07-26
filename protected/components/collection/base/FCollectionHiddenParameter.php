<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class FCollectionHiddenParameter
 * @inheritdoc
 */
class FCollectionHiddenParameter extends AbstractCollectionCustomParameter
{
  const TYPE_HIDDEN = 'hiddenParameter';

  public function __construct($name, $value, $type = self::TYPE_HIDDEN, $pk = null)
  {
    parent::__construct($name, $value, $type, $pk);
  }

  public function isHidden()
  {
    return true;
  }
}