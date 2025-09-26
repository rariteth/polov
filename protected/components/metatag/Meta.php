<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.coomponents
 */
Yii::import('frontend.components.metatag.MetaTagCommand');
/**
 * Class Meta
 * @property string $header
 * @property string $title
 * @property string $description
 * @property string $keywords
 * @property string $custom
 */
class Meta extends CApplicationComponent
{
  const VARIABLE_PATTERN = "/\{([^}]+)\}/";
  
  /**
   * @var array
   */
  public $exceptedModels = array('ProductAssignment', 'ProductParameterAssignment', 'ProductTreeAssignment');
  
  /**
   * @var array
   */
  public $replaces = array();
  
  /**
   * @var int
   */
  public $maxSearchDepth = 1;
  
  /**
   * @var FController
   */
  private $controller;
  
  /**
   * @var string
   */
  private $route;
  
  /**
   * @var string
   */
  private $requestUri;
  
  /**
   * @var SActiveRecord[]
   */
  private $renderedModels = array();
  
  /**
   * @var array
   */
  private $renderedVariabels = array();
  
  private $header;
  
  private $title;
  
  private $description;
  
  private $keywords;
  
  private $custom;
  
  private $noindex;
  
  private $always_index;
  
  private $page;
  
  /**
   * @var MetaTagCommand
   */
  private $metaTagCommand;
  
  public function init()
  {
    parent::init();
    
    if( $controller = Yii::app()->controller )
    {
      $this->setController($controller);
      $controller->attachEventHandler('onBeforeRender', function () {
        $this->replaces['{url}'] = Yii::app()->controller->getCurrentAbsoluteUrl();
      });
    }
    
    if( YII_DEBUG )
      Yii::app()->attachEventHandler('onEndRequest', array($this, 'updateRenderedModels'));
    
    $this->replaces = array(
      '{project}' => Arr::get(Yii::app()->params, 'project'),
    );
    
    $this->page = (($page = Yii::app()->request->getQuery('page')) && $page > 1) ? $page : null;
    
    $this->metaTagCommand = new MetaTagCommand();
  }
  
  /**
   * @return string
   */
  public function getTitle()
  {
    return CHtml::encode($this->clear($this->title)).($this->page ? " - страница {$this->page}" : '');
  }
  
  /**
   * @return string
   */
  public function getDescription()
  {
    $description = $this->clear($this->description, true);
    
    return ($this->page ? rtrim($description, '.').". Страница {$this->page}" : $description);
  }
  
  /**
   * @return string
   */
  public function getKeywords()
  {
    return $this->clear($this->keywords);
  }
  
  /**
   * @param bool $stripTags
   *
   * @return string
   */
  public function getCustom()
  {
    return $this->custom;
  }
  
  /**
   * @param $header
   *
   * @return string
   */
  public function setHeader($header, $addPage = false)
  {
    if( $this->isSkip($this->header) )
    {
      $this->header = $header;
    }
    
    $header = $this->clear($this->header);
    
    $this->registerVar('h1', $header);
    
    return $header.($addPage && $this->page ? " - страница {$this->page}" : '');
  }
  
  public function setNoindex($noindex)
  {
    $this->noindex = $noindex;
  }
  
  /**
   * @param FController $controller
   */
  public function setController(FController $controller)
  {
    $this->controller = $controller;
    $this->setRoute();
    
    $this->controller->attachEventHandler('onBeforeRender', array($this, 'setRenderedModels'));
    $this->controller->attachEventHandler('onBeforeRenderLayout', array($this, 'registerMeta'));
  }
  
  /**
   * @param string $uri
   */
  public function setRequestUri($uri)
  {
    $this->requestUri = preg_replace('/\?.*/', '', $uri);
  }
  
  public function setMeta()
  {
    /**
     * @var MetaMask $metaMask
     * @var MetaRoute $metaRoute
     */
    $metaMask = MetaMask::model()->findByUri($this->getRequestUri());
    $metaRoute = MetaRoute::model()->findByRoute($this->route);
    
    foreach(array('header', 'title', 'keywords', 'description', 'noindex', 'custom', 'always_index') as $property)
    {
      if( $property == 'noindex' && !empty($this->$property) )
        continue;
      
      if( $metaRoute )
        $this->$property = Arr::get($metaRoute, $property);
      
      if( $metaMask && trim($metaMask->$property) !== '' )
        $this->$property = $metaMask->$property;
    }

    if(in_array($metaRoute->attributes['route'], array('product/partitionregions','product/sectionregions','product/tagregions','product/oneregions'))){
      $model = Contact::model()->findByAttributes(['sysname' => 'base']);
      $items = Contact::model()->findAllByAttributes(['parent' => $model->id]);
      $find_city = array('Москве'); 
      foreach($items as $city) {
        $find_city[] = 'г. '.$city->name;
      }
      if( $location = Yii::app()->location->getCurrentLocation() )
      {
        $cityname = Contact::model()->findByAttributes(['name' => $location->getCity()]);
        if($cityname){
          $this->title = str_replace('{curcity}', 'г. '.$cityname['name'], $this->title);
          $this->title = str_replace($find_city, 'г. '.$cityname['name'], $this->title);
          $this->description = str_replace('{curcity}', 'г. '.$cityname['name'], $this->description);
          $this->description = str_replace($find_city, 'г. '.$cityname['name'], $this->description);
          $this->header = str_replace('{curcity}', 'г. '.$cityname['name'], $this->header);
          $this->header = str_replace($find_city, 'г. '.$cityname['name'], $this->header);
        }
        else{
          $this->title = str_replace('{curcity}', 'Москве', $this->title);
          $this->description = str_replace('{curcity}', 'Москве', $this->description);
          $this->header = str_replace('{curcity}', 'Москве', $this->header);
        }
      }
    }
    
    if( empty($this->title) )
    {
      $this->title = $this->controller->getPageTitle();
    }
  }
  
  /**
   * Собираем все модели, переданные в render()
   *
   * @param CEvent $event
   */
  public function setRenderedModels(CEvent $event)
  {
    $this->setRoute();
    $this->setMeta();
    
    $this->processModels(Arr::get($event->params, 'data', array()));
  }
  
  /**
   * @param SActiveRecord[] $models
   */
  public function addModels(array $models)
  {
    $this->processModels($models);
  }
  
  public function registerVar($name, $value, $description = null)
  {
    $this->replaces['{'.$name.'}'] = $value;
    $this->renderedVariabels[$name] = $name;
    
    return $value;
  }
  
  /**
   * Запись в базу моделей, найденных во время рендеринга
   */
  public function updateRenderedModels()
  {
    if( strpos($this->route, '/') !== false )
    {
      if( !$model = MetaRoute::model()->resetScope()->findByRoute($this->route, false) )
        $model = new MetaRoute();
      
      $model->route = $this->route;
      $model->models = implode(',', array_keys($this->renderedModels));
      $model->clips = implode(',', array_keys($this->renderedVariabels));
      $model->save();
    }
  }
  
  public function registerMeta()
  {
    if( $clientScript = Yii::app()->clientScript )
    {
      $clientScript->registerMetaTag($this->getDescription(), 'description', null, array('encode' => false), 'description');
      $clientScript->registerMetaTag($this->getKeywords(), 'keywords', null, array(), 'keywords');
      
      if( $this->noindex )
        $this->noindex();
    }
  }
  
  public function noindex()
  {
    if( empty($this->always_index) )
      Yii::app()->clientScript->registerMetaTag('noindex, nofollow', 'robots', null, array(), 'robots');
  }
  
  private function setRoute()
  {
    if( isset($this->controller) )
      $this->route = $this->controller->route;
  }
  
  /**
   * Удаление переменных моделей в строке метатегов
   *
   * @param string $string
   * @param bool $customHtmlEncode
   * @param bool $stripTags
   *
   * @return string
   */
  private function clear($string, $customHtmlEncode = false, $stripTags = true)
  {
    $string = $this->replaceVariables($string);
    $string = preg_replace(self::VARIABLE_PATTERN, '', $string);
    $string = $this->metaTagCommand->exec($string);
    if( $customHtmlEncode )
      $string = $this->customEncode($string);
    $string = preg_replace('/\s+/', ' ', $string);
    if( $stripTags )
      $string = strip_tags($string);
    
    return trim($string);
  }
  
  private function customEncode($string)
  {
    if( preg_match_all('/<do_not_encode>(.*)<\/do_not_encode>/U', $string, $matches) )
    {
      $tempString = $string;
      $expressions = [];
      foreach($matches[0] as $index => $expression)
      {
        $key = '__key'.$index;
        $tempString = strtr($tempString, [$expression => $key]);
        $expressions[$key] = $matches[1][$index];
      }
      
      $tempString = CHtml::encode($tempString);
      $tempString = strtr($tempString, $expressions);
      
      return $tempString;
    }
    else
    {
      return CHtml::encode($string);
    }
  }
  
  /**
   * @param SActiveRecord[] $data
   */
  private function processModels(array $data)
  {
    static $depth;
    
    foreach($data as $model)
    {
      if( $model instanceof SActiveRecord )
        $modelName = get_class($model);
      else if( $model instanceof FForm )
      {
        $model = $model->model;
        $modelName = get_class($model);
      }
      else
        continue;
      
      if( in_array($modelName, $this->exceptedModels) )
        continue;
      
      $this->renderedModels[$modelName] = $model;
      
      if( $model instanceof SActiveRecord && $depth <= $this->maxSearchDepth )
      {
        $depth++;
        $this->processRelations($model);
      }
    }
  }
  
  /**
   * @param SActiveRecord $model
   */
  private function processRelations(SActiveRecord $model)
  {
    foreach($model->relations() as $name => $relation)
    {
      if( in_array($relation[0], array(SActiveRecord::HAS_ONE, SActiveRecord::BELONGS_TO)) )
      {
        if( !isset($this->renderedModels[$relation[1]]) )
        {
          $this->processModels(array($model->{$name}));
        }
      }
    }
  }
  
  /**
   * Замена встречающиеся переменных на значения свойств $model
   *
   * @param $string
   *
   * @return string
   */
  private function replaceVariables($string)
  {
    if( preg_match_all(self::VARIABLE_PATTERN, $string, $matches) )
    {
      if( !empty($matches[0]) )
      {
        foreach($matches[0] as $key => $value)
        {
          $replace = $matches[0][$key];
          $value = $matches[1][$key];
          $this->processValue($value, $replace);
        }
      }
      $string = strtr($string, $this->getReplaceVariables());
    }
    
    return $string;
  }
  
  protected function getReplaceVariables()
  {
    $replaceVariables = [];
    
    foreach($this->replaces as $key => $value)
    {
      if( is_callable($value) )
      {
        $replaceVariables[$key] = call_user_func($value);
      }
      else
      {
        $replaceVariables[$key] = $value;
      }
    }
    
    return $replaceVariables;
  }
  
  
  /**
   * @param $value
   * @param $replace
   */
  private function processValue($value, $replace)
  {
    if( strpos($value, ':') !== false )
    {
      list($modelName, $attribute) = explode(':', $value);
      
      $model = $this->findModel($modelName);
      
      if( $model && ($property = $this->getPropertyValue($model, $attribute)) )
      {
        $this->replaces[$replace] = $property;
      }
    }
  }
  
  /**
   * @param $modelName
   *
   * @return SActiveRecord|null
   */
  private function findModel($modelName)
  {
    $model = null;
    
    if( !($model = Arr::get($this->renderedModels, $modelName)) )
    {
      array_walk($this->renderedModels, function ($value) use ($modelName, &$model) {
        if( Utils::getBaseName(get_class($value)) == $modelName )
        {
          $model = $value;
        }
      });
    }
    
    return $model;
  }
  
  /**
   * @param SActiveRecord $model
   * @param string $property
   *
   * @return string
   */
  private function getPropertyValue($model, $property)
  {
    return isset($model->$property) && !is_object($model->$property) && !is_array($model->$property) ? $model->$property : null;
  }
  
  private function isSkip($string)
  {
    return $string === '-' || $string === '' || $string === null;
  }
  
  private function getRequestUri()
  {
    if( is_null($this->requestUri) )
    {
      if( isset(Yii::app()->request) )
      {
        if( Yii::app()->request instanceof FilterHttpRequest )
          $this->setRequestUri(Yii::app()->request->getCurrentFilterUrl());
        else
          $this->setRequestUri(Yii::app()->request->requestUri);
      }
    }
    
    return $this->requestUri;
  }
}