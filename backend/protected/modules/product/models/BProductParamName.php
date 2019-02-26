<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product.models
 */
Yii::import('frontend.share.components.product.ParamManager');
/**
 * Class BProductParamName
 * @property string $id
 * @property integer $parent
 * @property integer $position
 * @property integer $selection_position
 * @property integer $visible
 * @property string $name
 * @property string $type
 * @property string $key
 * @property integer $product
 * @property integer $section
 * @property integer $selection
 * @property integer $system
 * @property integer $use_in_offer
 * @property string $subgroup
 * @property BProductParamVariant[] $variants
 * @property BProductParamAssignment $assignment
 * @method static BProductParamName model(string $class = __CLASS__)
 * @method BProductParamName groups()
 * @mixin BStructureFilterBehavior
 */
class BProductParamName extends BActiveRecord
{
  const ROOT_ID = 1;
  
  /**
   * @var mixed Занчение параметра
   */
  public $value;

  public static function getTypes()
  {
    return array(
      'text' => 'Текст (text)',
      //'slider' => 'Диапазон (slider)',
      'checkbox' => 'Набор (checkbox)',
      'select' => 'Селектор (select)',
      'radio' => 'Радио кнопка (radio)',
    );
  }
  
  public function rules()
  {
    return array(
      array('name, type', 'required'),
      array('parent, position, selection_position, visible, product, section, section_list, selection, system, show_popular, use_in_offer', 'numerical', 'integerOnly' => true),
      array('name, notice', 'length', 'max' => 1024),
      array('type, key, subgroup, sync_id', 'length', 'max' => 50),
      array('notice', 'safe'),
    );
  }
  
  public function behaviors()
  {
    return array(
      'uploadBehavior' => array('class' => 'UploadBehavior', 'validAttributes' => 'img'),
      //'facetedParameterBehavior' => array('class' => 'backend.modules.product.models.behaviors.BFacetedParameterBehavior'),
      'structureFilterBehavior' => array('class' => 'BStructureFilterBehavior', 'filterByAttribute' => 'section_id', 'label' => 'Раздел'),
      'facetAliasBehavior' => ['class' => 'FacetAliasBehavior']
    );
  }
  
  public function relations()
  {
    return array(
      'assignment' => array(self::HAS_ONE, 'BProductParamAssignment', 'param_id'),
      'children' => array(self::HAS_MANY, 'BProductParamName', 'parent', 'order' => 'IF(position=0, 99999, position)'),
      'variants' => array(self::HAS_MANY, 'BProductParamVariant', 'param_id', 'order' => 'IF(p.position=0, 99999, p.position), p.name', 'alias' => 'p'),
    );
  }

  public function scopes()
  {
    $alias = $this->getTableAlias();
    
    return array(
      'groups' => array(
        'condition' => $alias.'.parent='.self::ROOT_ID.' AND id!='.self::ROOT_ID,
      ),
    );
  }
  
  public function isGroup()
  {
    return intval($this->parent) === self::ROOT_ID;
  }
  
  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'type' => 'Тип параметра',
      'product' => 'Выводить в карточке товара',
      'section' => 'На разводной в режиме "плитка"',
      'section_list' => 'На разводной в режиме "список"',
      'system' => 'Системный параметр(не выводится)',
      'variants' => 'Варианты',
      'parent' => 'Группа',
      'selection' => 'Участвует в подборе',
      'show_popular' => 'Показывать только популярные значения<br>(Позиция <= 100)',
      'subgroup' => 'Подгруппа',
      'selection_position' => 'Позиция фильтра',
      'use_in_offer' => 'Использовать в торговых предложениях'
    ));
  }
  
  /**
   * Получаем типы параметров
   *
   * @param array $param_ids
   *
   * @return array
   */
  public function getParameterTypes(array $param_ids)
  {
    $types = array();
    $criteria = new CDbCriteria();
    $criteria->addInCondition('id', $param_ids);
    
    $result = self::model()->findAll($criteria);
    
    foreach($result as $param)
      $types[$param->id] = $param->type;
    
    return $types;
  }
  
  /**
   * @param CDbCriteria $criteria
   *
   * @return BActiveDataProvider|CArrayDataProvider
   */
  public function search(CDbCriteria $criteria = null)
  {
    if( !isset($criteria) )
      $criteria = new CDbCriteria();
    
    $event = new CEvent($this, array('criteria' => $criteria));
    $this->onBeforeSearch($event);
    foreach($this->findEventsInBehaviors('onBeforeSearch') as $behavior)
    {
      $behavior->onBeforeSearch($event);
    }
    
    $criteria->together = true;
    $criteria->with = array('assignment', 'variants');
    $criteria->order = 't.position';
    $criteria->compare('t.id', '<>'.self::ROOT_ID);
    $criteria->compare('parent', self::ROOT_ID);
    
    return $this->buildParams($criteria);
  }
  
  public function getRelatedItems()
  {
    switch($this->key)
    {
      case 'color':
        $config = [
          'position' => ['class' => 'span1', 'columnClass' => 'col-md-1'],
          'name' => ['class' => 'span2'],
          'notice' => ['label' => 'Цвет', 'class' => 'span2', 'tag' => 'color'],
        ];
        break;
      
      case 'url':
        $config = [
          'position' => ['class' => 'span1', 'columnClass' => 'col-md-1'],
          'name' => ['class' => 'span2'],
          'notice' => ['label' => 'Url'],
        ];
        break;
      
      case 'sugar':
        $config = [
          'position' => ['class' => 'span1', 'columnClass' => 'col-md-1'],
          'name' => ['class' => 'span2'],
          'notice' => ['label' => 'Css class'],
        ];
        break;
      
      case 'became': // подходит к
        $config = [
          'position' => ['class' => 'span1', 'columnClass' => 'col-md-1'],
          'name' => ['class' => 'span2'],
          'notice' => ['label' => 'Цвет', 'tag' => 'color'],
        ];
        break;
      
      default:
        $config = [
          'position' => ['class' => 'span1', 'columnClass' => 'col-md-1'],
          'name' => ['class' => 'span2'],
        ];
    }
    
    $config['facetAlias'] = ['class' => 'span1', 'label' => 'Алиас фильтра'];
    $config['seoHeader'] = ['class' => 'span2', 'label' => 'H1'];
    
    if( in_array($this->id, [3, 10]) )
      $config['image'] = ['class' => 'span1', 'tag' => 'image', 'columnClass' => 'col-md-3'];
    
    if( $this->selection )
    {
      $config['hint'] = ['tag' => 'textarea', 'class' => 'span2', 'label' => 'Подсказка'];
    }

    //$config['sync_id'] = ['class' => 'span2', 'label' => 'Guid'];
    
    return $config;
  }
  
  /**
   * @param CDbCriteria $criteria
   *
   * @return CArrayDataProvider
   */
  public function buildParams(CDbCriteria $criteria)
  {
    $params = array();
    $groups = $this->findAll($criteria);
    
    foreach($groups as $group)
    {
      $params[] = $group;
      foreach($group->children as $children)
        $params[] = $children;
    }
    
    return new CArrayDataProvider($params, array(
      'pagination' => false
    ));
  }
}