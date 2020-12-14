<?php
/**
 * ExtendedBaseFormInputElement represents form input element.
 *
 * ExtendedBaseFormInputElement can represent the following types of form input based on {@link type} property:
 * <ul>
 * <li>text: a normal text input generated using {@link SHtml::activeTextField}</li>
 * <li>hidden: a hidden input generated using {@link SHtml::activeHiddenField}</li>
 * <li>password: a password input generated using {@link SHtml::activePasswordField}</li>
 * <li>textarea: a text area generated using {@link SHtml::activeTextArea}</li>
 * <li>file: a file input generated using {@link SHtml::activeFileField}</li>
 * <li>radio: a radio button generated using {@link SHtml::activeRadioButton}</li>
 * <li>checkbox: a check box generated using {@link SHtml::activeCheckBox}</li>
 * <li>listbox: a list box generated using {@link SHtml::activeListBox}</li>
 * <li>dropdownlist: a drop-down list generated using {@link SHtml::activeDropDownList}</li>
 * <li>checkboxlist: a list of check boxes generated using {@link SHtml::activeCheckBoxList}</li>
 * <li>radiolist: a list of radio buttons generated using {@link SHtml::activeRadioButtonList}</li>
 * <li>url: an HTML5 url input generated using {@link SHtml::activeUrlField}</li>
 * <li>email: an HTML5 email input generated using {@link SHtml::activeEmailField}</li>
 * <li>number: an HTML5 number input generated using {@link SHtml::activeNumberField}</li>
 * <li>range: an HTML5 range input generated using {@link SHtml::activeRangeField}</li>
 * <li>date: an HTML5 date input generated using {@link SHtml::activeDateField}</li>
 * <li>time: an HTML5 time input generated using {@link SHtml::activeTimeField}</li>
 * <li>datetime: an HTML5 datetime input generated using {@link SHtml::activeDateTimeField}</li>
 * <li>datetimelocal: an HTML5 datetime-local input generated using {@link SHtml::activeDateTimeLocalField}</li>
 * <li>week: an HTML5 week input generated using {@link SHtml::activeWeekField}</li>
 * <li>color: an HTML5 color input generated using {@link SHtml::activeColorField}</li>
 * <li>tel: an HTML5 tel input generated using {@link SHtml::activeTelField}</li>
 * <li>search: an HTML5 search input generated using {@link SHtml::activeSearchField}</li>
 * </ul>
 * The {@link type} property can also be a class name or a path alias to the class. In this case,
 * the input is generated using a widget of the specified class. Note, the widget must
 * have a property called "model" which expects a model object, and a property called "attribute"
 * which expects the name of a model attribute.
 *
 * Because CFormElement is an ancestor class of ExtendedBaseFormInputElement, a value assigned to a non-existing property will be
 * stored in {@link attributes} which will be passed as HTML attribute values to the {@link SHtml} method
 * generating the input or initial values of the widget properties.
 *
 * @property boolean $required Whether this input is required.
 * @property string $label The label for this input. If the label is not manually set,
 * this method will call {@link CModel::getAttributeLabel} to determine the label.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @package system.web.form
 * @since 1.1
 */
class ExtendedBaseFormInputElement extends CFormElement
{
  /**
   * @var array Core input types (alias=>SHtml method name)
   */
  public static $coreTypes=array(
    'text'=>'activeTextField',
    'hidden'=>'activeHiddenField',
    'password'=>'activePasswordField',
    'textarea'=>'activeTextArea',
    'file'=>'activeFileField',
    'radio'=>'activeRadioButton',
    'checkbox'=>'activeCheckBox',
    'listbox'=>'activeListBox',
    'dropdownlist'=>'activeDropDownList',
    'checkboxlist'=>'activeCheckBoxList',
    'radiolist'=>'activeRadioButtonList',
    'url'=>'activeUrlField',
    'email'=>'activeEmailField',
    'number'=>'activeNumberField',
    'range'=>'activeRangeField',
    'date'=>'activeDateField',
    'time'=>'activeTimeField',
    'datetime'=>'activeDateTimeField',
    'datetimelocal'=>'activeDateTimeLocalField',
    'week'=>'activeWeekField',
    'color'=>'activeColorField',
    'tel'=>'activeTelField',
    'search'=>'activeSearchField',
  );

  /**
   * @var string the type of this input. This can be a widget class name, a path alias of a widget class name,
   * or an input type alias (text, hidden, password, textarea, file, radio, checkbox, listbox, dropdownlist, checkboxlist, or radiolist).
   * If a widget class, it must extend from {@link CInputWidget} or (@link CJuiInputWidget).
   */
  public $type;
  /**
   * @var string name of this input
   */
  public $name;
  /**
   * @var string hint text of this input
   */
  public $hint;
  /**
   * @var array the options for this input when it is a list box, drop-down list, check box list, or radio button list.
   * Please see {@link SHtml::listData} for details of generating this property value.
   */
  public $items=array();
  /**
   * @var array the options used when rendering the error part. This property will be passed
   * to the {@link CActiveForm::error} method call as its $htmlOptions parameter.
   * @see CActiveForm::error
   * @since 1.1.1
   */
  public $errorOptions=array();
  /**
   * @var boolean whether to allow AJAX-based validation for this input. Note that in order to use
   * AJAX-based validation, {@link CForm::activeForm} must be configured with 'enableAjaxValidation'=>true.
   * This property allows turning on or off  AJAX-based validation for individual input fields.
   * Defaults to true.
   * @since 1.1.7
   */
  public $enableAjaxValidation=true;
  /**
   * @var boolean whether to allow client-side validation for this input. Note that in order to use
   * client-side validation, {@link CForm::activeForm} must be configured with 'enableClientValidation'=>true.
   * This property allows turning on or off  client-side validation for individual input fields.
   * Defaults to true.
   * @since 1.1.7
   */
  public $enableClientValidation=true;
  /**
   * @var string the layout used to render label, input, hint and error. They correspond to the placeholders
   * "{label}", "{input}", "{hint}" and "{error}".
   */
  public $layout="{label}\n{input}\n{hint}\n{error}";

  private $_label;
  private $_required;

  /**
   * Gets the value indicating whether this input is required.
   * If this property is not set explicitly, it will be determined by calling
   * {@link CModel::isAttributeRequired} for the associated model and attribute of this input.
   * @return boolean whether this input is required.
   */
  public function getRequired()
  {
    if($this->_required!==null)
      return $this->_required;
    else
      return $this->getParent()->getModel()->isAttributeRequired($this->name);
  }

  /**
   * @param boolean $value whether this input is required.
   */
  public function setRequired($value)
  {
    $this->_required=$value;
  }

  /**
   * @return string the label for this input. If the label is not manually set,
   * this method will call {@link CModel::getAttributeLabel} to determine the label.
   */
  public function getLabel()
  {
    if($this->_label!==null)
      return $this->_label;
    else
      return $this->getParent()->getModel()->getAttributeLabel($this->name);
  }

  /**
   * @param string $value the label for this input
   */
  public function setLabel($value)
  {
    $this->_label=$value;
  }

  /**
   * Renders everything for this input.
   * The default implementation simply returns the result of {@link renderLabel}, {@link renderInput},
   * {@link renderHint}. When {@link CForm::showErrorSummary} is false, {@link renderError} is also called
   * to show error messages after individual input fields.
   * @return string the complete rendering result for this input, including label, input field, hint, and error.
   */
  public function render()
  {
    if($this->type==='hidden')
      return $this->renderInput();
    $output=array(
      '{label}'=>$this->renderLabel(),
      '{input}'=>$this->renderInput(),
      '{hint}'=>$this->renderHint(),
      '{error}'=>!$this->getParent()->showErrors ? '' : $this->renderError(),
    );
    return strtr($this->layout,$output);
  }

  /**
   * Renders the label for this input.
   * The default implementation returns the result of {@link SHtml activeLabelEx}.
   * @return string the rendering result
   */
  public function renderLabel()
  {
    $options = array(
      'label'=>$this->getLabel(),
      'required'=>$this->getRequired()
    );

    if(!empty($this->attributes['id']))
      $options['for']=$this->attributes['id'];

    return SHtml::activeLabel($this->getParent()->getModel(), $this->name, $options);
  }

  /**
   * Renders the input field.
   * The default implementation returns the result of the appropriate SHtml method or the widget.
   * @return string the rendering result
   */
  public function renderInput()
  {
    if(isset(self::$coreTypes[$this->type]))
    {
      $method=self::$coreTypes[$this->type];
      if(strpos($method,'List')!==false)
        return SHtml::$method($this->getParent()->getModel(), $this->name, $this->items, $this->attributes);
      else
        return SHtml::$method($this->getParent()->getModel(), $this->name, $this->attributes);
    }
    else
    {
      $attributes=$this->attributes;
      $attributes['model']=$this->getParent()->getModel();
      $attributes['attribute']=$this->name;
      ob_start();
      $this->getParent()->getOwner()->widget($this->type, $attributes);
      return ob_get_clean();
    }
  }

  /**
   * Renders the error display of this input.
   * The default implementation returns the result of {@link SHtml::error}
   * @return string the rendering result
   */
  public function renderError()
  {
    $parent=$this->getParent();
    return $parent->getActiveFormWidget()->error($parent->getModel(), $this->name, $this->errorOptions, $this->enableAjaxValidation, $this->enableClientValidation);
  }

  /**
   * Renders the hint text for this input.
   * The default implementation returns the {@link hint} property enclosed in a paragraph HTML tag.
   * @return string the rendering result.
   */
  public function renderHint()
  {
    return $this->hint===null ? '' : '<div class="hint">'.$this->hint.'</div>';
  }

  /**
   * Evaluates the visibility of this element.
   * This method will check if the attribute associated with this input is safe for
   * the current model scenario.
   * @return boolean whether this element is visible.
   */
  protected function evaluateVisible()
  {
    return $this->getParent()->getModel()->isAttributeSafe($this->name);
  }
}
