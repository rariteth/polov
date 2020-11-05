<?php

namespace argilla\modules\merlion\components\import\image;

use argilla\core\image\imageMaker\command\Copy;
use argilla\core\image\imageMaker\command\Fit;
use argilla\core\image\imageMaker\command\Resize;
use argilla\core\image\imageMaker\ImageManagerFactory;
use argilla\core\logger\Logger;
use argilla\import\image\handler\ImageHandlerConfig;

class ImageConfigFactory
{
  public static function create(): ImageHandlerConfig
  {
    $config = new ImageHandlerConfig();
    $config->setSrcImagePath(__DIR__.'/../../../../../../f/merlion');
    $config->setOutImagePath(__DIR__.'/../../../../../../f/product');

    $imageManager = ImageManagerFactory::createImageManager();

    $copyTemplate = new Copy('', '');
    $config->addTemplateCommand($copyTemplate);

    $resizeTemplate = new Resize($imageManager);
    $resizeTemplate->setQuality(97);
    $resizeTemplate->setPrefix('pre_');
    $resizeTemplate->setWidth(270);
    $resizeTemplate->setHeight(270);
    $config->addTemplateCommand($resizeTemplate);

    $resizeTemplate = new Resize($imageManager);
    $resizeTemplate->setQuality(95);
    $resizeTemplate->setPrefix('big_');
    $resizeTemplate->setWidth(517);
    $resizeTemplate->setHeight(424);
    $config->addTemplateCommand($resizeTemplate);

    $logger = new Logger('merlion_import_product_image.log');
    $logger->setDir('import');
    $logger->showOnScreen(\Yii::app() instanceof \CConsoleApplication);
    $config->setLogger($logger);

    return $config;
  }
}