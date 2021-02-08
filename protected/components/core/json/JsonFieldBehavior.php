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

use GlobalConfig;
use UploadHelper;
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

  public $uploadPath = 'f/upload';

  public $imageFields = [];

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
      foreach($filterData as $index => $item)
      {
        $allEmptyVal = true;

        $this->processImages($index, $item);
        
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

  protected function processImages($index, &$item)
  {
    $oldItemValue = $this->getOldItem($index);

    foreach($this->imageFields as $imageField)
    {
      if( !$this->uploadFiles($index, $item, $imageField) ) // если новый файл не загружен то проставляем старое значение
      {
        if( $oldItemValue )
          $item[$imageField] = $oldItemValue->getImage($imageField);

        $this->processDelete($index, $item, $imageField);
      }
    }
  }

  protected function uploadFiles($index, &$item, $fieldName): bool
  {
    $uploader = \CUploadedFile::getInstanceByName(CHtml::modelName(JsonField::class)."[{$index}][{$fieldName}]");
    if( !$uploader )
      return false;

    $fullUploadPath = $this->getUploadPath();
    $fileName = UploadHelper::createUniqueFileNameRandom($fullUploadPath, $uploader->getName());

    $this->prepareFolders();

    if( $uploader->saveAs($fullUploadPath.$fileName) )
    {
      $this->deleteFile($index, $fieldName);
      $item[$fieldName] = $this->getUploadPath($relative = true).$fileName;
      return true;
    }

    return false;
  }

  protected function prepareFolders()
  {
    \CFileHelper::createDirectory($this->getUploadPath(), 0777, true);
  }

  protected function getUploadPath($relative = false)
  {
    $uploadPath = trim($this->uploadPath, '/').'/';
    if( $relative )
      return $uploadPath;

    return GlobalConfig::instance()->rootPath.'/'.$uploadPath;
  }

  protected function getOldItem($index)
  {
    return $oldItemValue = isset($this->owner->{$this->field}, $this->owner->{$this->field}[$index]) ? $this->owner->{$this->field}[$index] : null;
  }

  protected function processDelete($index, &$item, $fieldName)
  {
    if( !empty($item[$fieldName.'_delete']) )
    {
      $this->deleteFile($index, $fieldName);
      unset($item[$fieldName]);

    }

    unset($item[$fieldName.'_delete']);
  }


  protected function deleteFile($index, $fieldName)
  {
    if( !($oldItemValue = $this->getOldItem($index) ))
      return;

    if( !($fileName = $oldItemValue->{$fieldName}) )
      return;

    $fullFilePath = GlobalConfig::instance()->rootPath.'/'.ltrim($fileName, '/');

    if( file_exists($fullFilePath) )
      unlink($fullFilePath);
  }
}