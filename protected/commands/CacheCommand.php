<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

use argilla\core\cache\CacheCleaner;

class CacheCommand extends CConsoleCommand
{
  /**
   * @var CacheCleaner
   */
  protected $cacheCleaner;

  public function init()
  {
    $this->cacheCleaner = new CacheCleaner();
  }

  public function actionClear()
  {
    $this->cacheCleaner->clear();
  }

  public function actionClearAll()
  {
    $this->cacheCleaner->clearAll();
  }

  public function actionClearAssets()
  {
    $this->cacheCleaner->clearAssets();
  }

  public function actionClearLogs()
  {
   $this->actionClearLogs();
  }
}