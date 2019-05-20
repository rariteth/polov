<?php
class Css extends CApplicationComponent
{
  private $headScripts = [];

  public function head($fileName, $position = null, $filePath = 'i/style/css')
  {
    $this->headScripts[] = [
      'file' => $this->createFullPath($fileName, $filePath),
      'position' => $position
    ];
  }

  public function link($fileName, $options = 'default', $filePath = 'i/style/css')
  {
    $fullPath = $this->createFullPath($fileName, $filePath);

    if( $options == 'default' )
    {
      $options = [
        'as' => 'style',
        'onload' => 'this.onload=null;this.rel=\'stylesheet\''
      ];
    }

    return CHtml::linkTag(
      'preload',
      null,
      Yii::app()->assetManager->publish($fullPath),
      null,
      $options
    );
  }

  public function render()
  {
    if( empty($this->headScripts) )
      return;

    $this->sort();

    $htmlOptions = [
      'type' => 'text/css'
    ];

    $html = [];
    $html[] = CHtml::openTag('style', $htmlOptions);

    foreach($this->headScripts as $datum)
    {
      $html[] = file_get_contents($datum['file']);
    }
    $html[] = CHtml::closeTag('style');

    echo implode("\n", $html);
  }

  private function sort()
  {
    //$this->headScripts = array_reverse($this->headScripts);
    uasort($this->headScripts, SortingHelper::sortByPosition());
  }

  private function createFullPath($fileName, $path)
  {
    // Можно добавить проверку file_exists

    return ImportHelper::createAbsolutePath($path, $fileName);
  }
}