<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\image\imageMaker\component;

interface IImageProperty
{
  public function setQuality($quality);

  public function getQuality();

  public function setPrefix($prefix);

  public function setSourceFilePath($imageFile);

  public function getSourceFilePath();

  public function setOutputDir($outputDir);

  public function setWidth($w);

  public function setHeight($h);

  public function getWidth();

  public function getHeight();

  public function getOutputFilePath();
}