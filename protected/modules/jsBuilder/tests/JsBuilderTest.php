<?php
namespace argilla\modules\jsBuilder\tests;

class JsBuilderTest extends \PHPUnit\Framework\TestCase
{
  public function testGetScriptList()
  {
    $jsBuilder = new \argilla\modules\jsBuilder\components\JsBuilder();
    $fileList = $jsBuilder->getScriptList([
    'js/src/vendor/jquery.js',
    'js/src/vendor/jquery-ui.js',
    'js/src/vendor/argilla.js',
    'js/src/vendor/hammer.js',
    'js/src/vendor/jquery_plugins/*.js',
    'js/src/vendor/jquery_ui_widgets/*.js',
    'js/src/vendor/**/*.js']);
  }
}
