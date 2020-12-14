<?php
class FFormInputElement extends ExtendedBaseFormInputElement
{
  public $layout = null;

  public $hintTemplate = '<div class="hint">{hint}</div>';

  protected $defaultLayout = FormLayouts::ELEMENTS_LAYOUT;

  private $_label;

  /**
   * @return string
   */
  public function render()
  {
    if( isset($this->parent) &&  $this->parent instanceof FForm && $this->parent->renderCounter > 1 )
    {
      $id = CHtml::getIdByName(CHtml::resolveName($this->parent->getModel(), $this->name));
      $this->attributes['id'] = $this->errorOptions['inputID'] = $id.$this->parent->renderCounter;
    }

    if( $this->type === 'hidden' )
      return $this->renderInput();

    $output = array(
      '{label}' => $this->renderLabel(),
      '{input}' => $this->renderInput(),
      '{hint}' => $this->renderHint(),
      '{error}' => $this->getParent()->showErrorSummary ? '' : $this->renderError(),
    );

    return strtr($this->getLayout(), $output);
  }

  public function getLabel()
  {
    if( $this->_label !== null )
      return $this->_label;
    else
      return $this->getParent()->getModel()->getAttributeLabel(preg_replace('/(\[\w+\])?(\w+)/', '$2', $this->name));
  }

  /**
   * @param string $value
   */
  public function setLabel($value)
  {
    $this->_label = $value;
  }

  public function getLayout()
  {
    return $this->layout ? $this->layout : $this->getElementsLayout($this->parent);
  }

  public function renderHint()
  {
    $hint = is_callable($this->hint) ? call_user_func($this->hint, $this) : $this->hint;

    if( empty($hint) )
      return '';

    return ViewHelper::replace($this->hintTemplate, ['hint' => $hint]);
  }

  /**
   * @param FForm $form
   *
   * @return string
   */
  protected function getElementsLayout($form)
  {
    if( is_null($form->elementsLayout) )
    {
      if( $form->parent instanceof CForm )
        return $this->getElementsLayout($form->parent);
      else
        return $this->defaultLayout;
    }

    return $form->elementsLayout;
  }
}