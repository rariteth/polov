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
 * <?php if( !$model->isNewRecord ) echo $form->urlRow($model, 'facetAlias', ['label' => 'Алиас фильтра']); ?> с транслитом на javaScript
 * или
 * <?php if( !$model->isNewRecord ) echo $form->textFieldRow($model, 'facetAlias', ['label' => 'Алиас фильтра']); ?>
 *
 * Подключение в grid
 * ['name' => 'facetAlias', 'class' => 'OnFlyEditField', 'header' => 'Алиас фильтра', 'htmlOptions' => ['class' => 'span2'], 'filter' => false],
 *
 * для relatedItems в BProductParamName или для $form->relatedItemsRow
 * 'facetAlias' => ['class' => 'span2', 'label' => 'Алиас фильтра'],
 *
 *
 * view index для paramName
 *  [
 *   'name' => 'paramAlias',
 *   'header' => 'Алиас фильтра',
 *   'htmlOptions' => ['class' => 'span2'],
 *   'class' => 'BConditionDataColumn',
 *   'filter' => false,
 *   'columns' => [['class' => 'BDataColumn'], ['class' => 'OnFlyEditField']],
 *   'condition' => '$data["selection"]'
 *  ],
 *
 * view form для paramName
 * <?php if( !$model->isNewRecord && $model->selection ) echo $form->textFieldRow($model, 'paramAlias', ['label' => 'Алиас фильтра']); ?>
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

  private $facetAlias;

  private $facetPosition;

  private $paramAlias;

  public function init()
  {
    parent::init();

    $validator = new CSafeValidator();
    $validator->attributes = ['facetAlias', 'paramAlias', 'facetPosition'];
    $this->owner->validatorList->add($validator);
    if( $this->owner->hasEvent('onAfterSave') )
    {
      $this->owner->attachEventHandler('onAfterSave', function(CEvent $event) {
        if( $event->sender instanceof BProductParamName )
        {
          if( !is_null($this->paramAlias) )
          {
            if( empty($this->paramAlias) )
              $this->paramAlias = null;

            $this->getDaoFacet()->updateParameter(['alias' => $this->paramAlias], ['parameter' => $this->owner->id]);
          }
        }
        else
        {
          $data = [];
          if( !is_null($this->facetAlias) )
          {
            $data['alias'] = empty($this->facetAlias) ? null : $this->facetAlias;
          }
          if( !is_null($this->facetPosition) )
            $data['position'] = $this->facetPosition;

          if( !empty($data) )
          {
            $parameter = $this->getParameter();
            $variant = $this->owner->{$this->variantAttribute};
            $this->getDaoFacet()->insertUpdateVariant($parameter, $variant, $data);
          }
        }
      });
    }
  }

  public function getSearchCriteria(CDbCriteria $criteria)
  {
      if (!($criteria instanceof CDbCriteria))
          $criteria = new CDbCriteria();

      if ($this->owner instanceof BProductStructure)
      {
          if (!empty($this->facetAlias))
          {
              $alias = $this->owner->getTableAlias();
              $variantTable = DaoFacet::FACETED_VARIANT_TABLE;
              $criteria->join .= " LEFT JOIN {$variantTable} as fvt ON fvt.`variant` = {$alias}.id" ;
              $criteria->compare('fvt.parameter', $this->getParameter());
              $criteria->compare('fvt.alias', $this->facetAlias, true);
          }
      }

      return $criteria;
  }

  protected function getFacetAlias()
  {
      if (is_null($this->facetAlias))
      {
          if ($this->owner->isNewRecord)
            return '';

          $variantData = $this->getDaoFacet()->getVariantByAttributes(['parameter' => $this->getParameter(), 'variant' => $this->owner->{$this->variantAttribute}], true);

          $this->facetAlias = Arr::get($variantData, 'alias', '', true);
      }

      return $this->facetAlias;
  }

  protected function setFacetAlias($facetAlias)
  {
    $this->facetAlias = $facetAlias;
  }

  protected function getParamAlias()
  {
      if (is_null($this->paramAlias))
      {
          if ($this->owner->isNewRecord)
              return '';

          $parameterData = $this->getDaoFacet()->getParameterByAttributes(['parameter' => $this->owner->id]);

          $this->paramAlias = Arr::get($parameterData, 'alias', '', true);
      }

      return $this->paramAlias;
  }

  protected function setParamAlias($paramAlias)
  {
    $this->paramAlias = $paramAlias;
  }

  protected function getFacetPosition()
  {
      if (is_null($this->facetPosition))
      {
          if ($this->owner->isNewRecord)
              return '0';

          $variantData = $this->getDaoFacet()->getVariantByAttributes(['parameter' => $this->getParameter(), 'variant' => $this->owner->{$this->variantAttribute}], true);

          $this->facetPosition = Arr::get($variantData, 'position', 0, true);
      }

      return $this->facetPosition;
  }

  protected function setFacetPosition($facetPosition)
  {
    $this->facetPosition = $facetPosition;
  }

  private function getParameter()
  {
    if( $this->owner instanceof BProductParamVariant )
      return $this->owner->param_id;
    elseif( $this->owner instanceof BProductStructure )
      return BProductStructure::getRowName(get_class($this->owner));

    if( empty($this->parameter) )
      throw new RuntimeException('Не задано своиство parameter поведения FacetAliasBehavior в классе '.get_class($this->owner));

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