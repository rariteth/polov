<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * 'jsonFieldBehavior' => ['class' => 'frontend.extensions.set.JsonFieldBehavior', 'field' => 'set_discount_matrix']
 */
Yii::import('frontend.share.behaviors.SActiveRecordBehavior');

class JsonFieldBehavior extends SActiveRecordBehavior
{
  public $field;

  public function afterFind($event)
  {
    $list = [];

    if( $data = json_decode($this->owner->{$this->field}, true) )
    {
      if( !is_array($data) )
      {
        $filterDataModel = new FilterData();
        $filterDataModel->setParameters($data);
        $filterDataModel->primaryKey = $this->field;
        $list[] = $filterDataModel;
      }
      else
      {
        foreach($data as $key => $item)
        {
          $filterDataModel = new FilterData();
          $filterDataModel->setParameters($item);
          $filterDataModel->primaryKey = $key;
          $list[] = $filterDataModel;
        }
      }
    }

    $this->owner->{$this->field} = $list;
  }

  public function beforeSave($event)
  {
    if( $filterData = Yii::app()->request->getPost('FilterData') )
    {
      $data = [];
      foreach($filterData as $item)
      {
        $allEmptyVal = true;
        foreach($item as $val)
        {
          if( !empty($val) )
          {
            $allEmptyVal = false;
            break;
          }
        }

        if( $allEmptyVal )
          continue;

        $filterDataModel = new FilterData();
        $filterDataModel->setParent($this);
        $filterDataModel->setParameters($item);

        $data[] = $filterDataModel;
      }

      $this->owner->{$this->field} = json_encode($data);
    }
    else
    {
      $this->owner->{$this->field} = json_encode($this->owner->{$this->field});
    }
  }
}