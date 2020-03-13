<?php
namespace argilla\modules\contentSync;

use CConsoleCommand;

class ContentSyncCommand extends CConsoleCommand
{
  /**
   * @var ContentSync
   */
  private $contentSync;

  public function init()
  {
    parent::init();

    $this->contentSync = new ContentSync();
  }

  /**
   * @throws \CException
   */
  public function actionSyncAll()
  {
    $factory = new SchemaFactory();
    $schema = $factory->createByConfig(\GlobalConfig::instance()->frontendConfigPath.'/contentSyncConfig.php');

    $this->contentSync->run($schema);
  }
}