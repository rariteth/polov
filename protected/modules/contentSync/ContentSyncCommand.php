<?php
namespace argilla\modules\contentSync;

use argilla\core\csv\CsvConfig;
use argilla\core\csv\CsvStreamIterator;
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

  public function actionDownloadImages()
  {
    $downloader = new ImageDownloader('http://polov.ru/images/product_images/popup_images/', \GlobalConfig::instance()->rootPath.'/f/src');

    $iterator = function () {
      $csvConfig = new CsvConfig();
      $csvConfig->setDelimiter(',');
      $csvConfig->setFilePath(\GlobalConfig::instance()->rootPath.'/f/import_csv/product_import.csv');
      $csvConfig->setSkipLines(1);

      $csv = new CsvStreamIterator($csvConfig);

      foreach($csv as $item)
      {
        yield $item[7];
      }
    };

    $downloader->downloadImagesByIterator($iterator());

  }
}