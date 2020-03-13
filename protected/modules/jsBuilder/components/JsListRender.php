<?php
namespace argilla\modules\jsBuilder\components;

use GlobalConfig;

class JsListRender
{
  public function getJsListHtml($useAssets = true): string
  {
    $debugJsMode = env('APP_DEBUG_JS', false);

    $this->createMediaQuery($debugJsMode);

    if( !$debugJsMode )
      return '';

    \Yii::app()->clientScript->blockLoadMainScripts = true;
    $html = $this->getVendor($useAssets);
    $html[] = $this->getCommon(false);

    return implode("\n", $html);
  }

  public function createMediaQuery($debugJsMode): void
  {
    if( !$debugJsMode && \Yii::app()->cache->get('media-queries-config') )
      return;

    $html = 'export default ';
    $html .= file_get_contents(GlobalConfig::instance()->rootPath.'/js/src/media-queries-config.json');

    file_put_contents(GlobalConfig::instance()->rootPath.'/js/media-queries-config.json.js', $html);

    \Yii::app()->cache->add('media-queries-config', 1, 280);
  }

  private function getVendor($useAssets)
  {
    return array_map(function ($file) use ($useAssets) {
      if( $useAssets )
        $file = \Yii::app()->assetManager->publish($file);

      return \CHtml::scriptFile($file);
    }, $this->getFileList($useAssets));
  }

  private function getCommon($useAssets)
  {
    $file = 'js/src/common.js';
    $url = $useAssets ? \Yii::app()->assetManager->publish(GlobalConfig::instance()->rootPath.'/'.$file) : 'js/src/common.js';

    return \CHtml::scriptFile($url, ['type' => 'module']);
  }

  private function getFileList($useAssets)
  {
    $builder = new JsBuilder();

    if( $useAssets )
      return $builder->getScriptList($this->getMaskList());
    else
      return $builder->getScripUrlList($this->getMaskList());
  }

  private function getMaskList()
  {
    $fileList = json_decode(strtr(file_get_contents(GlobalConfig::instance()->rootPath.'/js/src/vendor.json'), ['\'' => '"']), true);

    return $fileList;
  }
}