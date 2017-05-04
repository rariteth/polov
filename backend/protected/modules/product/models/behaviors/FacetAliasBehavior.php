<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * Подключение в моделе
 *   для экземпляров BProductStructure уже подключено
 *  'facetAliasBehavior' => ['class' => 'FacetAliasBehavior'], в BProductParamVariant и в BProductParamName
 *  'facetAliasBehavior' => ['class' => 'FacetAliasBehavior', 'parameter' => 'volume_id'], для других классов
 *  'facetAliasBehavior' => ['class' => 'FacetAliasBehavior', 'parameter' => 'type_id', 'variantAttribute' => 'id'], для других классов
 *
 * Подключение в шаблоне form
 * <?php if( !$model->isNewRecord ) echo $form->urlRow($model, 'facetAlias', ['label' => 'Алис филтра']); ?> с транслитом на javaScript
 * или
 * <?php if( !$model->isNewRecord ) echo $form->textFieldRow($model, 'facetAlias', ['label' => 'Алис филтра']); ?>
 *
 * Подключение в grid
 * ['name' => 'facetAlias', 'class' => 'OnFlyEditField', 'header' => 'Алис филтра', 'htmlOptions' => ['class' => 'span2'], 'filter' => false],
 *
 * для relatedItems в BProductParamName или для $form->relatedItemsRow
 * 'facetAlias' => ['class' => 'span2', 'label' => 'Алис филтра'],
 *
 *
 * view index для paramName
 *  [
 *   'name' => 'paramAlias',
 *   'header' => 'Алис филтра',
 *   'htmlOptions' => ['class' => 'span2'],
 *   'class' => 'BConditionDataColumn',
 *   'filter' => false,
 *   'columns' => [['class' => 'BDataColumn'], ['class' => 'OnFlyEditField']],
 *   'condition' => '$data["selection"]'
 *  ],
 *
 * view form для paramName
 * <?php if( !$model->isNewRecord && $model->selection ) echo $form->textFieldRow($model, 'paramAlias', ['label' => 'Алис филтра']); ?>
 */
Yii::import('frontend.share.components.dao.DaoFacet');
/**
 * Class FacetAliasBehavior
 * @property CActiveRecord $owner
 * @property string $facetAlias
 * @property string $paramAlias
 */
class FacetAliasBehavior extends SBehavior
{
  /**
   * @var string название парамета
   */
  public $parameter;

  /**
   * @var string атрибут варианта параметра
   */
  public $variantAttribute = 'id';

  private $daoFacet;

  public function init()
  {
    parent::init();

    $validator = new CSafeValidator();
    $validator->attributes = ['facetAlias', 'paramAlias'];
    $this->owner->validatorList->add($validator);
  }

  protected function getFacetAlias()
  {
    $variantData = $this->getDaoFacet()->getVariantByAttributes(['parameter' => $this->getParameter(), 'variant' => $this->owner->{$this->variantAttribute}], true);

    return Arr::get($variantData, 'alias');
  }

  protected function setFacetAlias($facetAlias)
  {
    $parameter = $this->getParameter();
    $variant = $this->owner->{$this->variantAttribute};

    if( empty($facetAlias) )
    {
      $this->getDaoFacet()->deleteVariant([
        'parameter' => $parameter,
        'variant' => $variant
        ]);
    }

    $this->getDaoFacet()->insertUpdateVariant([
      'parameter' => $parameter,
      'variant' => $variant,
      'alias' => $facetAlias
    ]);
  }

  protected function setParamAlias($paramAlias)
  {
    if( empty($paramAlias) )
      $paramAlias = null;

    $this->getDaoFacet()->updateParameter(['alias' => $paramAlias], ['parameter' => $this->owner->id]);
  }

  protected function getParamAlias()
  {
    $parameterData = $this->getDaoFacet()->getParameterByAttributes(['parameter' => $this->owner->id]);

    return Arr::get($parameterData, 'alias');
  }

  private function getParameter()
  {
    if( $this->owner instanceof BProductParamVariant )
      return $this->owner->param_id;
    elseif( $this->owner instanceof BProductStructure )
      return BProductStructure::getRowName(get_class($this->owner));

    if( empty($this->parameter) )
      throw new RuntimeException('Не зазано своиство parameter поведения FacetAliasBehavior в классе '.get_class($this->owner));

    return $this->parameter;
  }

  /**
   * @return DaoFacet
   */
  private function getDaoFacet()
  {
    if( is_null($this->daoFacet) )
    {
      $this->daoFacet = new DaoFacet();
    }

    return $this->daoFacet;
  }
}