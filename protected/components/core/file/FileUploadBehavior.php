<?php
namespace  argilla\core\file;

use Yii, SBehavior, Utils, SActiveRecord;
Yii::import('share.helpers.Utils');
/**
 * Поведение загрузки файлов, работает совместно c FForm
 * Class FileUploadBehavior
 *
 * @property string $uploadPath - путь для загрузки файлов, по умолчанию /f/названте_модели
 * @property string $uploadModelClass - класс модели  хранения файлов
 * @property string $formAttributes - атрибуты файлов ['file', 'foto']
 * @property SActiveRecord $owner
 */
class FileUploadBehavior extends SBehavior
{
  public $fileAttributes = ['file'];

  public $fileTypes = array('zip', 'rar', 'doc', 'docx', 'pdf', 'jpg', 'jpeg', 'png', 'gif');

  /**
   * @var int Максимальный размер файла в Мб
   */
  public $maxFileSize = 10;

  public $uploadPath;

  public $maxFiles = 5;

  /**
   * @var $uploadModelClass - Класс модели хранящей файлы, по умолчанияю owner. Для табличного ввода может быть потомком FActiveImage (например NewsImage)
   */
  public $uploadModelClass;

  public $allowEmpty = true;

  public function init()
  {
    $this->initPath();
    $this->setUploadModelClass();
    $this->attachFilesValidator();
  }

  protected function setUploadModelClass()
  {
    if( empty($this->uploadModelClass) )
      $this->uploadModelClass = get_class($this->owner);
  }

  protected function attachFilesValidator()
  {
    $validator = new FileValidator();
    $validator->attributes = $this->fileAttributes;
    $validator->allowEmpty = $this->allowEmpty;
    $validator->types = $this->fileTypes;
    $validator->maxFiles = $this->maxFiles;
    $validator->maxSize = $this->maxFileSize * (1024 * 1024);
    $this->owner->getValidatorList()->add($validator);
  }

  protected function initPath()
  {
    $path = $this->uploadPath ? $this->uploadPath : strtolower(Utils::getBaseName(get_class($this->owner)));
    $this->uploadPath = Yii::getPathOfAlias('webroot').'/f/'.$path;
    $this->uploadPath = preg_replace('/\/$/', '', $this->uploadPath).'/';

    if( !file_exists($this->uploadPath) )
    {
      mkdir($this->uploadPath);
      chmod($this->uploadPath, 0777);
    }
  }
}