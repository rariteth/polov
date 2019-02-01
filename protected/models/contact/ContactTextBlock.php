<?php
/**
 * @author Nikita Melnikov <melnikov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.contact
 */

/**
 * Class ContactTextBlock
 * @property integer $id
 * @property integer $contact_id
 * @property string $name
 * @property string $sysname
 * @property string $content
 * @property integer $position
 * @property integer $visible
 */
class ContactTextBlock extends SActiveRecord
{
  protected static $textblocks = array();

  public function tableName()
  {
    return '{{contact_textblock}}';
  }

  public function __toString()
  {
    return $this->content;
  }

  public static function getByKey($key)
  {
    if( empty(self::$textblocks[$key]) )
      self::$textblocks[$key] = self::model()->findByAttributes(array('sysname' => $key));

    return self::$textblocks[$key];
  }
}