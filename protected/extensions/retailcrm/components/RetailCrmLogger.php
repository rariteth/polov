<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\retailCrm\components;

use Yii, FileLogManager;

Yii::import('frontend.share.components.FileLogManager');

class RetailCrmLogger extends FileLogManager
{
  public $debug = false;

  public function createDebugReport($attributes, $offerCounter)
  {
    if( $this->debug )
    {
      $log = 'Product id = '.$attributes['id'].' process'.PHP_EOL;
      $log .= 'Processed items '.$offerCounter.' Date '.date('d.m.Y H:i:s').PHP_EOL;
      $log .= 'Usage memory is '.round(memory_get_usage() / 1024).' KBt'.PHP_EOL;
      $log .= 'Peak usage memory is '.round(memory_get_peak_usage() / 1024).' KBt'.PHP_EOL;
      file_put_contents(Yii::getPathOfAlias('frontend.runtime').'/retail_crm_debug.log', array($log));
    }
  }
}