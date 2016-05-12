<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */

error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

Yii::import('frontend.share.helpers.Utils');
Yii::import('frontend.share.DummyLogger');
Yii::import('frontend.share.components.FileLogManager');

class LoggingCommand extends AbstractConsoleCommand
{
  public $logFileName;

  public $useDummyLogSystemLog = true;

  public $loggingEnvironmentsByError = false;

  /**
   * @var FileLogManager
   */
  protected $logger;

  public function init()
  {
    parent::init();

    if( empty($this->logFileName) )
      $this->logFileName = Utils::toSnakeCase(str_replace('Command', '', get_class($this))).'.log';

    if( !Yii::app()->params['mainConsoleLogger'] )
    {
      Yii::app()->params->add('mainConsoleLogger', new FileLogManager($this->logFileName, true, $this->loggingEnvironmentsByError));
      Yii::app()->params['mainConsoleLogger']->log("pid = ".getmypid());

      if( $this->useDummyLogSystemLog )
        Yii::setLogger(new DummyLogger());
    }

    $this->logger = Yii::app()->params['mainConsoleLogger'];
  }

  public function setErrorHandler()
  {
    $this->logger->setErrorHandler();
  }
}