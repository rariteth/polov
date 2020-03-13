<?php
/**
 * @author Nikita Melnikov <melnikov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package ext.mainscript
 */
class SClientScript extends CClientScript
{
  public $coreScriptPosition = self::POS_END;

  public $defaultScriptFilePosition = self::POS_END;

  /** @var bool Разрешет кеширование файлов скриптов */
  public $cachingScriptFile = true;

  public $blockLoadMainScripts = false;

  /**
   * @param string $output
   *
   * @return void
   */
  public function render(&$output)
  {
    $this->raiseEvent('onBeforeRenderClientScript', new CEvent($this));

    $this->prepareScripts();
    $this->prepareJsonLd();

    parent::render($output);
  }

  /**
   * @param $url
   * @param null $position
   *
   * @return $this
   */
  public function unregisterScriptFile($url, $position = null)
  {
    if( $position === null )
      $position = $this->defaultScriptFilePosition;

    unset($this->scriptFiles[$position][$url]);

    return $this;
  }

  public function onBeforeRenderClientScript(CEvent $event)
  {
  }

  public function registerScriptFile($url, $position = null, array $htmlOptions = array())
  {
    $params = func_get_args();

    if( $position === null )
      $position = $this->defaultScriptFilePosition;
    $this->hasScripts = true;
    if( empty($htmlOptions) )
      $value = $url;
    else
    {
      $value = $htmlOptions;
      $value['src'] = $url;
    }
    $this->scriptFiles[$position][$url] = $value;

    if( $this->cachingScriptFile )
      $this->recordCachingAction('clientScript', 'registerScriptFile', $params);

    return $this;
  }

  /**
   * Происходит очистка уже загруженных скриптов,
   * для того, чтобы в нужном порядке загрузить список скриптов
   * По порядку идут:
   *  1) файлы скриптов из ядра Yii
   *  2) основной скрипт
   *  3) восстанавливаются остальные скрипты
   */
  private function prepareScripts()
  {
    //Clean total scripts
    $totalScripts = $this->scriptFiles;
    $this->scriptFiles = array();

    $this->prepareCoreScripts();
    if( !$this->blockLoadMainScripts )
      $this->prepareMainScript();
    $this->restoreScripts($totalScripts);
  }

  private function prepareMainScript()
  {
    foreach(Yii::app()->mainscript->getModel()->getScriptList() as $path)
    {
      $url = Yii::app()->assetManager->publish($path, false);

      $this->registerScriptFile($url);

      if( file_exists($sourceMap = $path.'.map') )
        Yii::app()->assetManager->publish($sourceMap, false);
    }
  }

  private function prepareCoreScripts()
  {
    if( Yii::app()->mainscript->mode === 'frontend' )
      $this->coreScripts = array();
  }

  /**
   * @param array $totalScripts
   */
  private function restoreScripts($totalScripts)
  {
    foreach($totalScripts as $position => $scriptList)
    {
      foreach($scriptList as $script)
      {
        $this->registerScriptFile($script, $position);
      }
    }
  }

  /**
   * Группирум jsonld скрипты для валидного вывода
   */
  private function prepareJsonLd()
  {
    if( empty($this->scripts[self::POS_HEAD]) )
      return;

    $jsonLdScripts = [];
    foreach($this->scripts[self::POS_HEAD] as $scriptId => $script)
    {
      if( preg_match('/^(.*)\#JsonldScript$/', $scriptId, $matches) )
      {
        unset($this->scripts[self::POS_HEAD][$scriptId]);
        $jsonLdScripts[$scriptId] = $script['content'];
      }
    }

    if( count($jsonLdScripts) > 1 )
    {
      $this->scripts[self::POS_HEAD]['JsonldScript'] = [
        'type' => 'application/ld+json',
        'content' => '['.implode(',' , $jsonLdScripts).']'
      ];
    }
    else
    {
      $this->scripts[self::POS_HEAD]['JsonldScript'] = [
        'type' => 'application/ld+json',
        'content' => reset($jsonLdScripts)
      ];
    }
  }
}
