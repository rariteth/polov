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
  public $fieldParameter = 'parameter';

  public $fieldName = 'name';

  public $fieldType = 'field_type';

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
    echo '<tr class=""><th>'.$this->model->getAttributeLabel($this->fieldType).'</th><td>';
    echo $this->form->dropDownList($this->model, $this->fieldType, ['' => 'Не задано'] + self::$FIELD_TYPES, ['class' => 'form-control span3 js-field-type', 'v-model' => "fieldType"]);
    echo $this->getContent();
    echo '</td></tr>';

    echo $this->form->textFieldRow($this->model, $this->fieldParameter, ['class' => 'js-field-parameter']);
    echo $this->form->textFieldRow($this->model, $this->fieldName, ['class' => 'js-field-name']);

    $this->registerScript();
  }

  public function registerScript()
  {
    $url = Yii::app()->createUrl('filterAttribute/helper');

    Yii::app()->clientScript->registerScript(__CLASS__.'#Script', "
      $(function() {
        $('.js-field-type').on('change', function() {
          var url = '".$url."';

      $.post(url, {'type': $(this).val(), 'parameter' : $('js-field-parameter').val()}, function(result) {
        $('.js-response').replaceWith(result);
        });
      });

      $('body').on('click', '.js-parameter-value', function() {
        $('.js-parameter-value').closest('li').removeClass('active').removeClass('disabled');
        $(this).closest('li').addClass('active');
        
        $('.js-field-parameter').val($(this).data('attribute'));

        //if( $('.js-field-name').val() == '' )
          $('.js-field-name').val($(thisbtn-box-tool).text());
        });
      });
    ");
  }

  protected function getContent()
  {
    if( $this->model->isNewRecord )
      return '<div class="js-response"></div>';

    $attrHelper = new FilterAttributesHelper();

    return $attrHelper->getData($this->model->{$this->fieldType}, $this->model->{$this->fieldParameter});
  }
}