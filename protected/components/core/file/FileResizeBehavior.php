<?php
namespace argilla\core\file;

use \argilla\core\image\ResizeManager;

class FileResizeBehavior extends \SBehavior
{
  public $resizeRules = [];

  public $outputPath;

  /**
   * Выполнять ресайз после завершени приложения
   * Для дотижения эффека нужно в предпологамом месте завершения приложения вызвать Utils::finishRequest();
   * @var bool
   */
  public $makeAfterEnd = false;

  public function resize(array $images)
  {
    if( empty($this->resizeRules))
      return;

    $resizeManager = $this->createResizeManager();

    $resizeManager->createTemplateFromArray($this->resizeRules);
    $resizeManager->setOutputPath($this->outputPath);
    $resizeManager->createCommandList($images);

    $this->run($resizeManager);
  }

  protected function run(ResizeManager $resizeManager)
  {
    // Увеличиваем время работы скрипта до 10 минут
    \Utils::longLife(10);

    if( !$this->makeAfterEnd )
    {
      $resizeManager->make();
    }
    else
    {
      \yii::app()->eventManager->makeAfterEnd([$resizeManager, 'make']);
    }

  }

  protected function createResizeManager()
  {
    return new ResizeManager();
  }
}