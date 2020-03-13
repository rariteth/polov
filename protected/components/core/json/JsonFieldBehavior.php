<?php
/**
 * Пример подключения 'jsonFieldBehavior' => ['class' => \argilla\core\json\JsonFieldBehavior::class, 'field' => 'json_data']
 * Пример в form.php
 *   $this->widget('RelatedItemsWidget', [
 *     'model' => $model,
 *     'relation' => 'json_data',
 *     'className' => \argilla\core\json\JsonField::class,
 *     'attributes' => [
 *       'position' => ['class' => 'span1', 'label' => 'Позиция'],
 *       'label' => ['class' => 'span1', 'label' => 'Название'],
 *       'url' => ['class' => 'span1'],
 *     ]
 *  ], true)
 */
namespace argilla\core\json;

use Yii, SActiveRecordBehavior;
use CHtml, Arr, SortingHelper;

Yii::import('frontend.share.behaviors.SActiveRecordBehavior');
/**
 * Поведение приобразует данные табличного вводв в json, работает совместно с виджетом RelatedItemsWidget в формах
 * Class JsonFieldBehavior
 */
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
        $filterDataModel = new JsonField();
        $filterDataModel->setParameters($data);
        $filterDataModel->primaryKey = $this->field;
        $list[] = $filterDataModel;
      }
      else
      {
        foreach($data as $key => $item)
        {
          $filterDataModel = new JsonField();
          $filterDataModel->setParameters($item);
          $filterDataModel->primaryKey = $key;
          $list[] = $filterDataModel;
        }
      }
    }

    uasort($list, SortingHelper::sortByPosition());

    $this->owner->{$this->field} = $list;
  }

  public function beforeSave($event)
  {
    if( $filterData = Yii::app()->request->getPost(CHtml::modelName(JsonField::class)) )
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

        $filterDataModel = new JsonField();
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