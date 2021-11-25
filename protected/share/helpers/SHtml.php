<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class SHtml extends CHtml
{
  /**
   * Generates a radio button list for a model attribute.
   * The model attribute value is used as the selection.
   * If the attribute has input error, the input field's CSS class will
   * be appended with {@link errorCss}.
   *
   * @param CModel $model the data model
   * @param string $attribute the attribute
   * @param array $data value-label pairs used to generate the radio button list.
   * Note, the values will be automatically HTML-encoded, while the labels will not.
   * @param array $htmlOptions additional HTML options. The options will be applied to
   * each radio button input. The following special options are recognized:
   * <ul>
   * <li>template: string, specifies how each radio button is rendered. Defaults
   * to "{input} {label}", where "{input}" will be replaced by the generated
   * radio button input tag while "{label}" will be replaced by the corresponding radio button label,
   * {beginLabel} will be replaced by &lt;label&gt; with labelOptions, {labelTitle} will be replaced
   * by the corresponding radio button label title and {endLabel} will be replaced by &lt;/label&gt;</li>
   * <li>separator: string, specifies the string that separates the generated radio buttons. Defaults to new line (<br/>).</li>
   * <li>encode: boolean, specifies whether to encode HTML-encode tag attributes and values. Defaults to true.</li>
   * <li>labelOptions: array, specifies the additional HTML attributes to be rendered
   * for every label tag in the list.</li>
   * <li>container: string, specifies the radio buttons enclosing tag. Defaults to 'span'.
   * If the value is an empty string, no enclosing tag will be generated</li>
   * <li>baseID: string, specifies the base ID prefix to be used for radio buttons in the list.
   * This option is available since version 1.1.13.</li>
   * <li>empty: string, specifies the text corresponding to empty selection. Its value is empty.
   * The 'empty' option can also be an array of value-label pairs.
   * Each pair will be used to render a radio button at the beginning. Note, the text label will NOT be HTML-encoded.
   * This option is available since version 1.1.14.</li>
   * </ul>
   * Since version 1.1.7, a special option named 'uncheckValue' is available that can be used to specify the value
   * returned when the radio button is not checked. By default, this value is ''. Internally, a hidden field is
   * rendered so that when the radio button is not checked, we can still obtain the posted uncheck value.
   * If 'uncheckValue' is set as NULL, the hidden field will not be rendered.
   *
   * @return string the generated radio button list
   * @see radioButtonList
   */
  public static function activeRadioButtonList($model, $attribute, $data, $htmlOptions = array())
  {
    static::resolveNameID($model, $attribute, $htmlOptions);

    $selection = static::resolveValue($model, $attribute);
    if( $model->hasErrors($attribute) )
      static::addErrorCss($htmlOptions);

    $name = $htmlOptions['name'];
    unset($htmlOptions['name']);

    if( array_key_exists('uncheckValue', $htmlOptions) )
    {
      $uncheck = $htmlOptions['uncheckValue'];
      unset($htmlOptions['uncheckValue']);
    }
    else
      $uncheck = '';

    $hiddenOptions = isset($htmlOptions['id']) ? array('id' => static::ID_PREFIX.$htmlOptions['id']) : array('id' => false);
    $hidden = $uncheck !== null ? static::hiddenField($name, $uncheck, $hiddenOptions) : '';

    return $hidden.static::radioButtonList($name, $selection, $data, $htmlOptions);
  }

  /**
   * Generates a radio button list.
   * A radio button list is like a {@link checkBoxList check box list}, except that
   * it only allows single selection.
   *
   * @param string $name name of the radio button list. You can use this name to retrieve
   * the selected value(s) once the form is submitted.
   * @param string $select selection of the radio buttons.
   * @param array $data value-label pairs used to generate the radio button list.
   * Note, the values will be automatically HTML-encoded, while the labels will not.
   * @param array $htmlOptions additional HTML options. The options will be applied to
   * each radio button input. The following special options are recognized:
   * <ul>
   * <li>template: string, specifies how each radio button is rendered. Defaults
   * to "{input} {label}", where "{input}" will be replaced by the generated
   * radio button input tag while "{label}" will be replaced by the corresponding radio button label,
   * {beginLabel} will be replaced by &lt;label&gt; with labelOptions, {labelTitle} will be replaced
   * by the corresponding radio button label title and {endLabel} will be replaced by &lt;/label&gt;</li>
   * <li>separator: string, specifies the string that separates the generated radio buttons. Defaults to new line (<br/>).</li>
   * <li>labelOptions: array, specifies the additional HTML attributes to be rendered
   * for every label tag in the list.</li>
   * <li>container: string, specifies the radio buttons enclosing tag. Defaults to 'span'.
   * If the value is an empty string, no enclosing tag will be generated</li>
   * <li>baseID: string, specifies the base ID prefix to be used for radio buttons in the list.
   * This option is available since version 1.1.13.</li>
   * <li>empty: string, specifies the text corresponding to empty selection. Its value is empty.
   * The 'empty' option can also be an array of value-label pairs.
   * Each pair will be used to render a radio button at the beginning. Note, the text label will NOT be HTML-encoded.
   * This option is available since version 1.1.14.</li>
   * </ul>
   *
   * @return string the generated radio button list
   */
  public static function radioButtonList($name, $select, $data, $htmlOptions = array())
  {
    $template = isset($htmlOptions['template']) ? $htmlOptions['template'] : '{input} {label}';
    $separator = isset($htmlOptions['separator']) ? $htmlOptions['separator'] : static::tag('br');
    $container = isset($htmlOptions['container']) ? $htmlOptions['container'] : 'span';
    unset($htmlOptions['template'], $htmlOptions['separator'], $htmlOptions['container']);

    $labelOptions = isset($htmlOptions['labelOptions']) ? $htmlOptions['labelOptions'] : array();
    unset($htmlOptions['labelOptions']);

    if( isset($htmlOptions['empty']) )
    {
      if( !is_array($htmlOptions['empty']) )
        $htmlOptions['empty'] = array('' => $htmlOptions['empty']);
      $data = CMap::mergeArray($htmlOptions['empty'], $data);
      unset($htmlOptions['empty']);
    }

    $items = array();
    $baseID = isset($htmlOptions['baseID']) ? $htmlOptions['baseID'] : static::getIdByName($name);
    unset($htmlOptions['baseID']);
    $id = 0;
    foreach($data as $value => $element)
    {
      $itemOptions = [];
      $htmlOptions['id'] = $baseID.'_'.$id++;
      if( !is_object($element) )
      {
        $label = static::label($element, $htmlOptions['id'], $labelOptions);
        $labelTitle = $element;
        $element = null;
      }
      else
      {
        $attributeValue = Arr::cut($htmlOptions, 'attributeValue', 'id');
        $attributeLabel = Arr::cut($htmlOptions, 'attributeLabel', 'name');

        $value = $element->{$attributeValue};
        $labelTitle = $element->{$attributeLabel};
        $label = static::label($labelTitle, $htmlOptions['id'], $labelOptions);
        
        if( method_exists($element, 'gethtmlOptions') ){
          $itemOptions = $element->gethtmlOptions();
        }
      }

      $checked = !strcmp($value, $select);
      $htmlOptions['value'] = $value;
      $options = Arr::cut($htmlOptions, 'options', []);

      $options = array_merge($htmlOptions, $itemOptions);
      unset($options['hintTemplate']);
      
      $option = static::radioButton($name, $checked, $options);
      $beginLabel = static::openTag('label', $labelOptions);
      $endLabel = static::closeTag('label');

      if( $item = static::buildItem($template, $option, $beginLabel, $label, $labelTitle, $endLabel, $element, $htmlOptions,  $options) )
        $items[] = $item;
    }
    if( empty($container) )
      return implode($separator, $items);
    else
      return static::tag($container, array('id' => $baseID), implode($separator, $items));
  }

  protected static function buildItem($template, $option, $beginLabel, $label, $labelTitle, $endLabel, $element = null, $htmlOptions = [], $options = [])
  {
    $hintTemplate = Arr::cut($htmlOptions, 'hintTemplate', '{hint}');

    $hint = null;
    if( isset($options['hint']))
    {
      $hints = Arr::cut($options, 'hint');
      $id = $htmlOptions['value'];
      $hint = Arr::get($hints, $id);
    }
    elseif($element)
    {
      if( method_exists($element, 'getHint') )
        $hint = $element->getHint();
      elseif(  property_exists($element, 'hint') )
        $hint = $element->hint;
      elseif( $element->hasAttribute('hint') )
        $hint = $element->hint;
    }

    $replace = [
      'input' => $option,
      'beginLabel' => $beginLabel,
      'label' => $label,
      'labelTitle' => $labelTitle,
      'endLabel' => $endLabel,
      'hint' => $hint ? ViewHelper::replace($hintTemplate, ['hint' => $hint]) : ''
    ];

    if( is_callable($template) )
      return call_user_func_array($template, [$replace, $element, $htmlOptions]);
    else
    {
      $out = ViewHelper::replace($template, $replace);

      if( $element )
        $out = ViewHelper::replace($out, $element, true);

      return $out;
    }
  }
}