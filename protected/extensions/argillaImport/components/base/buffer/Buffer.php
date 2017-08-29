<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.base.buffer.AbstractBuffer');

class Buffer extends AbstractBuffer
{
  protected function isFull()
  {
     return count($this->data) >= $this->maxSize;
  }
}