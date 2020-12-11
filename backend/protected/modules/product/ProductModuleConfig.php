<?php
/**
 * @method static ProductModuleConfig getInstance()
 */
class ProductModuleConfig
{
  use \argilla\core\traits\Singleton;

  /**
   * Структара зависимости разделов
   * Записи необходимо добавлять в строго определенном порядке, от корня дерева к вершинам
   * формат записли потомок => родитель
   * */
  protected $structureDeclaration = [
    'section' => 'partition',
    'collection' => 'category',
  ];

  protected $parameterFilterChain = [
    'section',
    'type',
  ];

  protected $structureLabels = [
    'partition' => [
      'Основной раздел',
      'Основные разделы'
    ],
    'section' => [
      'Раздел',
      'Разделы'
    ],
    'type' => [
      'Тип',
      'Типы'
    ],
    'category' => [
      'Производитель',
      'Производители'
    ],
    'collection' => [
      'Коллекции',
      'Коллекция'
    ],
  ];

  /**
   *
   * записи необходимо добавлять в строго определенном порядке, от корня дерева к вершинам
   * формат записли потомок => родитель
   * @return array
   */
  public function getStructureDeclaration()
  {
    return $this->structureDeclaration;
  }

  /**
   * Возвращает структуру каталога в виде цепочки
   * Пример: [partition, section, type]
   * @return array
   */
  public function getStructureChain()
  {
    $chain = [];

    foreach($this->structureDeclaration as $child => $parent)
    {
      $chain[$parent] = $parent;
      $chain[$child] = $child;
    }

    return $chain;
  }

  /**
   * Возвращает название родительского раздела для заданного элемента $element
   * Для получения в множественном числе нужно указать $plural = true
   *
   * @param $element
   * @param bool $plural
   *
   * @return string
   */
  public function getParentLabel($element, $plural = false)
  {
    if( !($parentElement = Arr::get($this->structureDeclaration, $element)) )
      throw new RuntimeException('Ошибка! Элемент '.$element.' не описан в $structureDeclaration');

    return $this->getLabel($parentElement, $plural);
  }

  /**
   * Возвращает название раздела для заданного элемента $element
   * Для получения в множественном числе нужно указать $plural = true
   *
   * @param $element
   * @param bool $plural
   *
   * @return mixed
   */
  public function getLabel($element, $plural = false)
  {
    if( !($label = Arr::get($this->structureLabels, $element)) )
      throw new RuntimeException('Ошибка! Элемент '.$label.' не описан в $structureLabels');

    return $plural ? $label[1] : $label[0];
  }

  /**
   * @return array
   */
  public function getStructureLabels()
  {
    return $this->structureLabels;
  }

  /**
   * @return array
   */
  public function getParameterFilterChain()
  {
    return $this->parameterFilterChain;
  }

  public function getModule()
  {
    if( Yii::app()->hasModule('product') )
      return Yii::app()->getModule('product');

    Yii::import('backend.modules.product.ProductModule');

    $id = 'product';
    $config = ['class' => 'ProductModule'];
    $class = $config['class'];
    unset($config['class'], $config['enabled']);

    if( $this === Yii::app() )
      $module = Yii::createComponent($class, $id, null, $config);
    else
      $module = Yii::createComponent($class, $id.'/'.$id, $this, $config);

    // Возможно нужно кэшировать
    return $module;
  }

  public function getThumbnailsSettings($section = 'product')
  {
    return $this->getModule()->getThumbsSettings()[$section];
  }
}
