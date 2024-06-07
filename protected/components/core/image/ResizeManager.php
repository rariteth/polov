<?php

namespace argilla\core\image;

use argilla\core\command\CommandManager;
use argilla\core\image\imageMaker\command\Copy;
use argilla\core\image\imageMaker\command\Resize;
use argilla\core\image\imageMaker\component\ImagePropertyTrait;
use argilla\core\image\imageMaker\ImageManagerFactory;

class ResizeManager
{
  /**
   * @var \Intervention\Image\ImageManager
   */
  protected $imageMaker;

  protected $template;

  protected $commands;

  protected $outputPath;

  public function __construct()
  {
    $this->imageMaker = ImageManagerFactory::createImageManager();
    $this->commands = new CommandManager();
  }

  /**
   * @param $outputPath - задает путь к директории где будут созданы ресайзы
   */
  public function setOutputPath($outputPath)
  {
    $this->outputPath = rtrim($outputPath, DIRECTORY_SEPARATOR);
  }

  /**
   * Создает фаблон для ресайзов
   * Пример:
   * [
   *   'origin' => [4500, 4500],
   *   'big' => [1928, 1215],
   *   'pre' => [500, 500],
   * ],
   *
   * @param $array
   */
  public function createTemplateFromArray($array)
  {
    $this->template = [];

    foreach($array as $key => $item)
    {
      $prefix = $key == 'origin' ? '' : $key.'_';

      $resizeTemplate = new Resize($this->imageMaker);
      $resizeTemplate->setQuality(95);
      $resizeTemplate->setPrefix($prefix);
      $resizeTemplate->setWidth($item[0]);
      $resizeTemplate->setHeight($item[1]);
      $this->template[] = $resizeTemplate;
    }
  }

    /**
     * @return Resize[]
     */
  public function getTemplate()
  {
      return $this->template;
  }

  /**
   * Создет список команд ресайзов для $images по заранее установленному шаблону
   *
   * @param array $images - массив полных путей до файлов
   */
  public function createCommandList(array $images)
  {
    $commandList = [];
    foreach($images as $sourceFilePath)
    {
      if( !file_exists($sourceFilePath) )
        throw new \RuntimeException('Не удалсь найти файл '.$sourceFilePath);

      foreach($this->template as $imageCommand)
      {
        if( $imageCommand instanceof Copy )
        {
          $imageName = basename($sourceFilePath);
          $imageName = \UploadHelper::createUniqueFileNameIncrement($this->outputPath, $imageName);
          $outputFile = $this->outputPath.DIRECTORY_SEPARATOR.$imageName;
          $command = new Copy($sourceFilePath, $outputFile);
        }
        else
        {
          if( empty($outputFile))
            $outputFile = $sourceFilePath;

          /** @var ImagePropertyTrait $command */
          $command = clone $imageCommand;
          $command->setSourceFilePath($outputFile);
          $command->setOutputDir($this->outputPath);
        }

        $commandList[] = $command;
      }
    }

    $this->commands->setCommandList($commandList);
  }

  /**
   * Выполняет команды ресайзов
   */
  public function make()
  {
    $this->commands->run();
  }
}