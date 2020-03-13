<?php
class CacheClearWidget extends CWidget
{
  private $url;

  public function init()
  {
    $this->url = Yii::app()->request->getUrl();
    $this->url= preg_replace('/\?.*/', '', $this->url);
    $getParams = '?widget='.__CLASS__;
    $this->url .= $getParams;

    if( Yii::app()->request->getParam('widget') == __CLASS__ )
    {
      $cleaner = new \argilla\core\cache\CacheCleaner();
      $cleaner->clear();

      Yii::app()->user->setFlash('success', 'ok');
    }
  }

  public function run()
  {
    echo '<a href="'.$this->url.'" type="button" class="btn btn-block btn-default">Очисить кеш</a>';
  }
}