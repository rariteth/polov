<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\image\handler;

use argilla\core\command\ICommand;
use argilla\core\logger\DummyLogger;
use argilla\core\logger\ILogger;

class ImageHandlerConfig
{
  private $srcImagePath;

  private $outImagePath;

  /**
   * @var ICommand[]
   */
  private $templateCommandList = [];

  /**
   * @var ILogger
   */
  private $logger;

  private $idColumnIndex = 0;

  private $imageColumnIndex = 1;

  public function __construct()
  {
    $this->logger = new DummyLogger();
  }

  /**
   * @return mixed
   */
  public function getOutImagePath()
  {
    return $this->outImagePath;
  }

  /**
   * @param mixed $outImagePath
   */
  public function setOutImagePath($outImagePath)
  {
    $this->outImagePath = $this->getImagePath($outImagePath);
  }

  private $imageDelimiter = ',';

  /**
   * @return mixed
   */
  public function getSrcImagePath()
  {
    return $this->srcImagePath;
  }

  /**
   * @param mixed $imagePath
   */
  public function setSrcImagePath($imagePath)
  {
    $this->srcImagePath = $this->getImagePath($imagePath);
  }

  /**
   * @return string
   */
  public function getImageDelimiter()
  {
    return $this->imageDelimiter;
  }

  /**
   * @param string $imageDelimiter
   */
  public function setImageDelimiter($imageDelimiter)
  {
    $this->imageDelimiter = $imageDelimiter;
  }

  /**
   * @param ICommand $command
   */
  public function addTemplateCommand(ICommand $command)
  {
    $this->templateCommandList[] = $command;
  }

  /**
   * @return ICommand[]
   */
  public function getTemplateCommandList()
  {
    return $this->templateCommandList;
  }

  public function setLogger(ILogger $logger)
  {
    $this->logger = $logger;
  }

  /**
   * @return int
   */
  public function getIdColumnIndex()
  {
    return $this->idColumnIndex;
  }

  /**
   * @param int $idColumnIndex
   */
  public function setIdColumnIndex($idColumnIndex)
  {
    $this->idColumnIndex = $idColumnIndex;
  }

  /**
   * @return int
   */
  public function getImageColumnIndex()
  {
    return $this->imageColumnIndex;
  }

  /**
   * @param int $imageColumnIndex
   */
  public function setImageColumnIndex($imageColumnIndex)
  {
    $this->imageColumnIndex = $imageColumnIndex;
  }

  /**
   * @return ILogger
   */
  public function getLogger()
  {
    return $this->logger;
  }

  private function getImagePath($imagePath)
  {
    $path = rtrim($imagePath, '\\/');

    $this->checkPath($path);

    return realpath($path);
  }

  private function checkPath($path)
  {
    if( !file_exists($path) )
      throw new \RuntimeException('Путь '.$path.' не существует');
  }
}