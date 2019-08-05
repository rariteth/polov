<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.components.db.traits.HintsTrait');
Yii::import('backend.components.db.traits.SearchTrait');
Yii::import('backend.components.db.traits.RelatedModelsTrait');

trait BackendActiveRecordTrait
{
  use HintsTrait, SearchTrait, RelatedModelsTrait;

  /**
   * Получение имени таблицы по имени текущей модели в виде {{class_name}}
   * @return string
   */
  public function tableName()
  {
    return '{{'.Utils::toSnakeCase(BApplication::cutClassPrefix(Utils::getBaseName(get_class($this)))).'}}';
  }

  public function getFormId()
  {
    return Utils::getBaseName(get_called_class()).'-form';
  }

  public function yesNoList()
  {
    return array(
      array('id' => 1, 'name' => 'Да'),
      array('id' => 0, 'name' => 'Нет'),
    );
  }

  public function relations()
  {
    return array_merge(parent::relations(), [
      'associations' => array(self::HAS_MANY, 'BAssociation', 'src_id', 'on' => 'src="'.get_class($this).'"'),
    ]);
  }

  /**
   * @return string
   */
  public function getFrontendModelName()
  {
    // Для простых моделей вида BProduct
    $modelName = preg_replace('/^(B)/', '', get_class($this));

    // Для моделей c namespace вида argilla\modules\review\models\BReview
    $modelName = preg_replace("/\\\(B)(\w+)$/", "\\\\$2", $modelName);

    return $modelName;
  }

  /**
   * @param $eventName
   *
   * @return CComponent[]
   */
  public function findEventsInBehaviors($eventName)
  {
    $behaviors = [];

    foreach($this->behaviors() as $name => $data)
    {
      /**
       * @var CComponent $behavior
       */
      if( !($behavior = $this->asa($name)) )
        continue;

      if( $behavior->hasEvent($eventName) )
        $behaviors[] = $behavior;
    }

    return $behaviors;
  }
}