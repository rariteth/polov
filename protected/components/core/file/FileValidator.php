<?php

namespace argilla\core\file;

use CUploadedFile, Yii;

/**
 * Исправлена не корректная валидиция элементров не табличного ввода
 * Class FileValidator
 * @package argilla\core\file
 */
class FileValidator extends \CFileValidator
{
  protected function validateAttribute($object, $attribute)
  {
    $files = $object->$attribute;
    if( $this->maxFiles > 1 )
    {
      if( !is_array($files) || !isset($files[0]) || !$files[0] instanceof CUploadedFile )
        $files = CUploadedFile::getInstances($object, $attribute);

      // Корректируем работу для не табличного вида формы
      if( $file = CUploadedFile::getInstance($object, $attribute) )
        $files = [$file];

      if( array() === $files )
        return $this->emptyAttribute($object, $attribute);

      if( count($files) > $this->maxFiles )
      {
        $message = $this->tooMany !== null ? $this->tooMany : Yii::t('yii', '{attribute} cannot accept more than {limit} files.');
        $this->addError($object, $attribute, $message, array('{attribute}' => $attribute, '{limit}' => $this->maxFiles));
      }
      else
      {
        foreach($files as $file)
        {
          $this->validateFile($object, $attribute, $file);
        }
      }
    }
    else
    {
      if( is_array($files) )
      {
        if( count($files) > 1 )
        {
          $message = $this->tooMany !== null ? $this->tooMany : Yii::t('yii', '{attribute} cannot accept more than {limit} files.');
          $this->addError($object, $attribute, $message, array('{attribute}' => $attribute, '{limit}' => $this->maxFiles));

          return;
        }
        else
          $file = empty($files) ? null : reset($files);
      }
      else
        $file = $files;

      if( !$file instanceof CUploadedFile )
      {
        $file = CUploadedFile::getInstance($object, $attribute);
        if( null === $file )
          return $this->emptyAttribute($object, $attribute);
      }

      $this->validateFile($object, $attribute, $file);
    }
  }
}