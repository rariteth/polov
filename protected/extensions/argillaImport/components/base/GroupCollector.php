<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class GroupCollector
{
  public $groupBy;

  protected $data;

  protected $lastGroupIndex = null;

  protected $callback;

  public function __construct($groupBy)
  {
    $this->groupBy = $groupBy;
  }

  public function check($data)
  {
    if( !$groupIndex = Arr::get($data, $this->groupBy) )
      $this->finishCollection();

    if( !is_null($this->lastGroupIndex) && $data[$this->groupBy] != $this->lastGroupIndex )
    {
      $this->finishCollection();
    }

    //ImportHelper::numberToLetters(39)
    $this->collect($data);
  }

  public function setOnFinishCollectionHandler($callback)
  {
    $this->callback = $callback;
  }

  public function finishCollection()
  {
    $this->onFinishCollection();
    $this->data = array();
    $this->lastGroupIndex = null;
  }

  protected function onFinishCollection()
  {
    call_user_func_array($this->callback, array('data' => $this->data));
  }

  protected function collect($data)
  {
    $this->data[] = $data;
    $this->lastGroupIndex = $data[$this->groupBy];
  }
}