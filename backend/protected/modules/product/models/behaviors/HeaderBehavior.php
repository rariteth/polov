<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * Подключение в шаблонах
 * <?php if( !$model->isNewRecord ) echo $form->textFieldRow($model, 'seoHeader', ['label' => 'h1']); ?>
 * <?php if( !$model->isNewRecord ) echo $form->textFieldRow($model, 'seoTemplate', ['label' => 'шаблон h1']); ?>
 */
Yii::import('frontend.share.components.dao.DaoSeo');
/**
 * Class HeaderBehavior
 * @property CActiveRecord $owner
 * @property string $seoHeader
 */
class HeaderBehavior extends SActiveRecordBehavior
{
  /**
   * @var string название парамета
   */
  public $parameter;

  /**
   * @var string атрибут primaryKey параметра
   */
  public $valueAttribute = 'id';

  private $daoSeo;

  private $seoHeader;

  private $seoTemplate;

  public function init()
  {
    parent::init();

    $validator = new CSafeValidator();
    $validator->attributes = ['seoHeader', 'seoTemplate'];
    $this->owner->validatorList->add($validator);
  }

  protected function getSeoHeader()
  {
    if( $this->owner->isNewRecord )
      return '';

    $headerData = $this->getDaoSeo()->getHeaderByAttributes(['parameter' => $this->getParameter(), 'value' => $this->getValue()], true);

    return Arr::get($headerData, 'header');
  }

  public function afterSave($event)
  {
    if( $this->owner->isNewRecord )
      return;

    if( !is_null($this->seoHeader) )
      $this->saveSeoHeader($this->seoHeader);

    if( !is_null($this->seoTemplate) )
      $this->saveSeoTemplate($this->seoTemplate);
  }

  protected function setSeoHeader($seoHeader)
  {
    $this->seoHeader = $seoHeader;
  }

  protected function setSeoTemplate($seoTemplate)
  {
    $this->seoTemplate = $seoTemplate;
  }

  protected function saveSeoHeader($seoHeader)
  {
    $parameter = $this->getParameter();
    $value = $this->getValue();
    $template = $this->getSeoTemplate();

    $data = ['header' => $seoHeader];

    if( !is_null($template) )
      $data['template'] = $template;

    $this->getDaoSeo()->insertUpdateHeader($parameter, $value, $data);
  }

  protected function saveSeoTemplate($seoTemplate)
  {
    $parameter = $this->getParameter();
    $value = $this->getValue();
    $seoHeader = $this->getSeoHeader();

    $this->getDaoSeo()->insertUpdateHeader($parameter, $value, [
      'header' => $seoHeader,
      'template' => $seoTemplate
    ]);
  }


  protected function getSeoTemplate()
  {
    $headerData = $this->getDaoSeo()->getHeaderByAttributes(['parameter' => $this->getParameter(), 'value' => $this->getValue()], true);

    return Arr::get($headerData, 'template');
  }

  private function getParameter()
  {
    if( $this->owner instanceof BProductStructure )
      return BProductStructure::getRelationName(get_class($this->owner));
    else if($this->owner instanceof BProductParamVariant )
      return $this->owner->param_id;
    else if( !empty($this->parameter) )
      return $this->parameter;
    else
      return BProductStructure::getRelationName(get_class($this->owner));
  }

  private function getValue()
  {
    return $this->owner->{$this->valueAttribute};
  }

  /**
   * @return DaoSeo
   */
  private function getDaoSeo()
  {
    if( is_null($this->daoSeo) )
    {
      $this->daoSeo = new DaoSeo();
    }

    return $this->daoSeo;
  }
}