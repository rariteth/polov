<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BContactChildrenBehavior extends SActiveRecordBehavior
{
  public $relationName = 'children';

  public $rowCssClass = 'modification';

  public function init()
  {
    $this->attachRelations();

    $this->owner->attachEventHandler('onBeforeSearch', array($this, 'beforeSearch'));
    $this->attachEventHandler('onAfterRenderTableRow', array($this, 'onAfterRenderTableRow'));
  }

  protected function beforeSearch(CEvent $event)
  {
    /**
     * @var CDbCriteria $criteria
     */
    $criteria = $event->params['criteria'];

    $criteria->addCondition('t.parent <= 0');

    return $criteria;
  }

  protected function onAfterRenderTableRow(CEvent $event)
  {
    if( empty($this->owner->children) || Yii::app()->controller->popup)
      return;

    /**
     * @var BGridView $grid
     */
    $grid = $event->sender;
    $oldDataProvider = $grid->dataProvider;
    $oldRowCssClassExpression = $grid->rowCssClassExpression;

    $dataProvider = new CArrayDataProvider($this->owner->{$this->relationName}, array('pagination' => false));
    $grid->dataProvider = $dataProvider;
    $grid->rowCssClassExpression = '"'.$this->rowCssClass.'"';

    foreach($grid->dataProvider->getData() as $row => $data)
    {
      $grid->renderTableRow($row);
    }

    $grid->dataProvider = $oldDataProvider;
    $grid->rowCssClassExpression = $oldRowCssClassExpression;
  }

  private function attachRelations()
  {
    $order = "IF(children.position=0, 1, 0), children.position ASC, id";
    $className = get_class($this->owner);

    $this->owner->getMetaData()->addRelation($this->relationName, [
      BActiveRecord::HAS_MANY, $className, ['parent' => 'id'], 'order' => $order
    ]);

    $this->owner->getMetaData()->addRelation('parentModel', [
      BActiveRecord::HAS_ONE, 'BProduct', ['id' => 'parent']
    ]);
  }
}