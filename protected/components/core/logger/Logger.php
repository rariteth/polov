<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\logger;

use Yii, ConsoleFileLogger;

Yii::import('frontend.components.cli.ConsoleFileLogger');

class Logger implements ILogger
{
  protected $logger;

  /**
   * Logger constructor.
   *
   * @param $logFile
   * @param int $rotationMaxFilesCount
   * @param int $maxLogSizeMb
   *
   * @throws \CException
   */
  public function __construct($logFile, $rotationMaxFilesCount = 5, $maxLogSizeMb = 5)
  {
    $this->logger = new ConsoleFileLogger($logFile);
    $this->logger->setMaxLogFiles($rotationMaxFilesCount);
    $this->logger->setMaxFileSize($maxLogSizeMb * 1024);
    $this->showOnScreen(false);
  }

  /**
   * @param $dir
   *
   * @throws \CException
   */
  public function setDir($dir)
  {
    $dir = trim($dir, '/\\');

    $logDir = realpath(__DIR__.'/../../../runtime');
    $logPath = $logDir.DIRECTORY_SEPARATOR.$dir.DIRECTORY_SEPARATOR;
    if( !file_exists($logPath) )
      \CFileHelper::createDirectory($logPath, intval('777', 8));

    $this->logger->setLogPath($logPath);
  }

  /**
   * @param bool $show
   */
  public function showOnScreen(bool $show)
  {
    $this->logger->showLog = $show;
  }

  public function log($message)
  {
    $this->logger->log($message);
  }

  public function warning($message)
  {
    $this->logger->warning($message, true);
  }

  public function error($message)
  {
    $this->logger->error($message, true);
  }

  public function flush()
  {
    $this->logger->flush();
  }

}