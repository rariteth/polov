<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BYesNoColumn extends BDataColumn
{
  private $list = [
    0 => 'Нет',
    1 => 'Да'
  ];

  public function init()
  {
    parent::init();

    $this->filter = $this->list;
  }

  public function getDataCellContent($row)
  {
    $data=$this->grid->dataProvider->data[$row];
    if($this->value!==null)
      $value=$this->evaluateExpression($this->value,array('data'=>$data,'row'=>$row));
    elseif($this->name!==null)
      $value=CHtml::value($data,$this->name);
    $outputValue = $value===null ? $this->grid->nullDisplay : $this->grid->getFormatter()->format($value,$this->type);

    return Arr::get($this->list, $outputValue);
  }
}