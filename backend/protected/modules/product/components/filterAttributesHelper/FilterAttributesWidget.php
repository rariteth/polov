<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.modules.product.components.filterAttributesHelper.FilterAttributesHelper');
/**
 * Class FilterAttributesWidget
 */
class FilterAttributesWidget extends CWidget
{
  /**
   * @var SActiveRecord
   */
  public $model;

  /**
   * @var BActiveForm
   */
  public $form;

  public static $FIELD_TYPES = ['product' => 'Поле продукта', 'assignment' => 'Раздел', 'parameter' => 'Параметр'];

  public function run()
  {
    echo $this->form->dropDownListDefaultRow($this->model, 'field_type', self::$FIELD_TYPES, ['class' => 'span3 js-field-type', 'v-model' => "fieldType"]);

    echo '<tr class=""><td colspan="2">';
    echo $this->getContent();
    echo '</td></tr>';

    echo $this->form->textFieldRow($this->model, 'parameter', ['class' => 'js-field-parameter']);
    echo $this->form->textFieldRow($this->model, 'name', ['class' => 'js-field-name']);

    $this->registerScript();
  }

  public function registerScript()
  {
    $url = Yii::app()->createUrl('product/productFilter/helper');

    Yii::app()->clientScript->registerScript(__CLASS__.'#Script', "
      $(function() {
        $('.js-field-type').on('change', function() {
          var url = '".$url."';

      $.post(url, {'type': $(this).val(), 'parameter' : $('js-field-parameter').val()}, function(result) {
        $('.js-response').replaceWith(result);
        });
      });

      $('body').on('click', '.js-parameter-value', function() {
        $('.js-field-parameter').val($(this).data('attribute'));

        if( $('.js-field-name').val() == '' )
          $('.js-field-name').val($(this).text());
        });
      });
    ");
  }

  protected function getContent()
  {
    if( $this->model->isNewRecord )
      return '<div class="js-response"></div>';

    $attrHelper = new FilterAttributesHelper();

    return $attrHelper->getData($this->model->field_type, $this->model->parameter);
  }
}