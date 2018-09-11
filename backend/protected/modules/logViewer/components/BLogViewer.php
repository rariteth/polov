<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BLogViewer
{
  protected $logDir;

  protected $logFileName;

  protected $limit = 200;

  public function __construct($settings)
  {
    $this->limit = Arr::get($settings, 'limit');
    $this->logDir = Arr::get($settings, 'path');
    $this->logFileName = Arr::get($settings, 'file');
  }

  public function getLog()
  {
    $dataLog = "Нет данных";
    $logPath = $this->getLogPath();

    if( file_exists($logPath) )
    {
      $log = $this->formatLog(file($this->getLogPath()));
      $log = array_slice(array_reverse($log), 0, $this->limit);

      $dataLog = implode('', $log);
    }

    return $dataLog;
  }

  public function removeLog()
  {
    $logPath = $this->getLogPath();

    if( file_exists($logPath) )
    {
      unlink($logPath);
    }
  }

  protected function getLogPath()
  {
    return ImportHelper::createPath($this->getBasePath(), $this->logDir, $this->logFileName);
  }

  protected function formatLog($log)
  {
    $blockList = array();
    $block = '';
    $blockStarted = false;
    foreach($log as $line)
    {
      if( preg_match('/^(\d\d\d\d\/\d\d\/\d\d \d\d:\d\d:\d\d)(.*)/', $line) )
      {
        if( $blockStarted )
        {
          $block .= '</div>';
          $blockList[] = $block;
          $block = '';
          $blockStarted = false;
        }

        $blockStarted = true;
        $block .= $this->formatHeader($line);
        $block .= '<div class="log-body" style="display: none; padding-left: 15px; line-height: 1.5;">';
      }
      else
      {
        $block .= $line.'<br/>';
      }
    }

    if( !empty($block) )
    {
      $block .= '</div>';
      $blockList[] = $block;
    }

    return $blockList;
  }

  protected function formatHeader($text)
  {
    if( preg_match('/\[error\]/', $text) )
      $color = 'ffa799';
    else if( preg_match('/\[info\]/', $text) )
      $color = 'f5f5ff';
    else
      $color = 'fcfbc0';

    $header = '<div class="log-header" style="cursor: pointer; color: black; background-color: #'.$color.'; line-height: 2; padding-left: 7px; margin-bottom: 3px;">';
    if( preg_match('/^(\d\d\d\d\/\d\d\/\d\d \d\d:\d\d:\d\d)(.*)/', $text, $result) )
    {
      $header .= '<b>'.$result[1].'</b>';
      $header .= CHtml::encode($result[2]);
    }
    else
    {
      $header .= CHtml::encode($text);
    }
    $header .= '</div>';

    return $header;
  }

  protected function getBasePath()
  {
    return GlobalConfig::instance()->rootPath;
  }
}