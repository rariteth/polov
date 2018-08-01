<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\imageExchange\imageMaker;

interface IImageMakerRule
{
  public function setQuality($quality);

  public function getQuality();

  public function resize($w, $h);

  public function setPrefix($prefix);

  public function setImageFile($imageFile);

  public function getImageFile();

  public function setOutputDir($outputDir);

  public function getOutputDir();

  public function getActions();
}