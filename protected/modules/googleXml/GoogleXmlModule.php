<?php
namespace argilla\modules\googleXml;

class GoogleXmlModule extends \argilla\core\module\Module
{
  public $enabled = true;

  public $frontendControllerMap = [
    'googleXml' => \argilla\modules\googleXml\controllers\GoogleXmlController::class
  ];
}