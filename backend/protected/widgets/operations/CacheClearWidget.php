<?php
class CacheClearWidget extends CWidget
{
  private $url;

  public function init()
  {
    $this->url = Yii::app()->request->getUrl();
    $this->url= preg_replace('/\?.*/', '', $this->url);
    
    if( Yii::app()->request->getParam('widget') == 'cache' )
    {
      $cleaner = new \argilla\core\cache\CacheCleaner();
      $cleaner->clear();

      Yii::app()->user->setFlash('success', 'Кеш базы очищен');
    }
  
    if( Yii::app()->request->getParam('widget') == 'assets' )
    {
      $cleaner = new \argilla\core\cache\CacheCleaner();
      $cleaner->clearAssets();
    
      Yii::app()->user->setFlash('success', 'Кеш скриптов очищен');
    }
  }

  public function run()
  {
    echo '<a href="'.$this->url.'?widget=cache" type="button" class="btn btn-block btn-default">Очисить кеш базы</a>';
    echo '<a  href="'.$this->url.'?widget=assets"type="button" class="btn btn-block btn-default">Очисить кеш скриптов</a>';
  }
}