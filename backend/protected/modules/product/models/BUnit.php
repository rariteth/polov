<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BUnit extends SActiveRecord
{
  use BackendActiveRecordTrait;

  public function tableName()
  {
    return '{{product_unit}}';
  }

  public function rules()
  {
    return [
      ['name, retailcrm_code', 'length', 'max' => 255],
    ];
  }
}