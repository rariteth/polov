<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.components.cli.ConsoleFileLogger');
/**
 * Class FileLogManager
 */
class FileLogManager extends ConsoleFileLogger
{
  protected $logEnvironmentsData = false;

  protected $backtraceLevel = 5;

  public function __construct($logFileName, $catchErrors = false, $logEnvironmentsData = false)
  {
    parent::__construct($logFileName);
    $this->logEnvironmentsData = $logEnvironmentsData;

    if( $catchErrors )
    {
      register_shutdown_function(array($this, 'shutdownHandler'));
      $this->setErrorHandler();
    }
  }

  public function setErrorHandler()
  {
    set_error_handler(array($this, 'errorHandler'), E_ALL);
  }

  public function shutdownHandler()
  {
    if( is_array($error = error_get_last()) )
    {
      $code = isset($error['type']) ? $error['type'] : 0;

      if( in_array($code, array(E_ERROR, E_CORE_ERROR, 	E_COMPILE_ERROR, E_USER_ERROR, E_RECOVERABLE_ERROR)) )
      {
        $writeMemoryToLog = true;

        $message = isset($error['message']) ? $error['message'] : '';
        $file = isset($error['file']) ? $error['file'] : '';
        $line = isset($error['line']) ? $error['line'] : '';

        if( strpos(strtolower($message), 'memory') !== false  )
        {
          $this->logEnvironmentsData = false;
          $writeMemoryToLog = false;
        }

        $this->errorHandler($code, $message, $file, $line, array(), $writeMemoryToLog);
      }
      else
        $this->flush();
    }
  }

  /**
   * @param int $errNo
   * @param string $errorString
   * @param string $errorFile
   * @param string $errorLine
   * @param array $errorContext
   * @param bool $writeMemoryInfo
   *
   * @return bool
   */
  public function errorHandler($errNo , $errorString , $errorFile='',  $errorLine='', array $errorContext = array(), $writeMemoryInfo = true)
  {
    $message = $errorString;

    if( !empty($errorFile) )
      $message .= PHP_EOL.'file: '.$errorFile;
    if( !empty($errorLine) )
      $message .= PHP_EOL.'line: '.$errorLine;
    if( $this->logEnvironmentsData && !empty($errorContext) )
    {
      $details = '';
      foreach($errorContext as $key => $error)
      {
        $details .= PHP_EOL.$key.' = ';

        if( is_object($error) )
          $details .= PHP_EOL.print_r($error, true);
        else if( is_array($error) )
          $details .= PHP_EOL.print_r($error, true);
        else
          $details .= PHP_EOL.$error;
      }

      $message .= PHP_EOL.'details: '.PHP_EOL.$details;
      ob_start();
      debug_print_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, $this->backtraceLevel);
      $message .= PHP_EOL.'backtrace: '.PHP_EOL.ob_get_clean();
    }
    if( $errNo == E_ERROR )
      $this->error($message, true, $writeMemoryInfo);
    else
      $this->warning($message, true, true);

    return false;
  }
}