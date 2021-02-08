<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.widgets
 * Examples:
 * <pre>
 * echo $form->relatedItemsRow($model, 'steps', array(
 *   'position' => array('class' => 'span1'),
 *   'content' => array('class' => 'span8', 'label' => 'Текст'),
 *   'visible' => array('tag' => 'checkbox'),
 *   'image' =>  array('tag' => 'image'),
 *   'coating_id' =>  array('tag' => 'dropdownlist', 'items' => CHtml::listData(BProductParamVariant::model()->findAllByAttributes(array('param_id' => self::COATING_ID)), 'id', 'name')),
 *   'value' =>  array('tag' => 'dropdownlist', 'defaultItem' => false, 'items' => array(1 => 'value 1', 2 => 'value 2'),
 *   'description' => array('tag' => 'textarea'),
 *   'color' => array('tag' => 'color')
 *   'date' => array('tag' => 'date')
 *   'dateTime' => array('tag' => 'date', 'format' => 'dd.mm.yy 12:00:00')
 * ));
 * echo $form->relatedItemsRow($model, 'steps', array(
 *   'content' => array('tag' => function($model, $options) use($form) {
 *     $options['class'] = 'span10';
 *     echo CHtml::textArea(Arr::cut($options, 'name'), Arr::cut($options, 'value'), $options);
 *   }),
 * ));
 * echo $form->relatedItemsRow($model, 'steps', array(
 *   'sections' => array('tag' => function($model, $options) use($form) {
 *     echo CHtml::dropDownList(Arr::cut($options, 'name'), Arr::cut($options, 'value'), CHtml::listData(Section::model()->findAll(), 'id', 'name'), $options);
 *   }),
 * ));
 * </pre>
 */
class RelatedItemsWidget extends CWidget
{
  /**
   * @var SActiveRecord
   */
  public $model;

  public $relation;

  public $attributes = array('name');

  public $className;

  public $encodedClassName;

  public $label;

  /**
   *  class ширины  ячейки
   */
  public $columnClass = 'col-md-2';

  public function run()
  {
    if( !isset($this->model) )
    {
      throw new CHttpException(500, '"model" have to be set!');
    }

    if( $this->model->isNewRecord )
      return;

    if( empty($this->className) )
      $this->className = $this->model->getActiveRelation($this->relation)->className;

    $this->encodedClassName = CHtml::modelName($this->className);

    $this->renderLabel();
    $this->renderElements();
    $this->renderCloneScript();
  }

  protected function renderLabel()
  {
    echo CHtml::openTag('th', array('class' => 'multi-list'));
    echo CHtml::tag('label', array(), !empty($this->label) ? $this->label : $this->model->getAttributeLabel($this->relation));
    echo CHtml::tag('div', array(), CHtml::tag('span', array('class' => 'btn btn-primary btn-flat action', 'id' => 'add-item-btn-'.$this->relation), 'Добавить'));
    echo CHtml::closeTag('th');
  }

  protected function renderElements()
  {
    $element = new $this->className;

    echo CHtml::openTag('td', array('class' => 'multi-list'));
    $this->renderHeader($element);

    echo CHtml::openTag('ul', array('class' => 'multi-list-items'));
    $this->renderElement($element, array('id' => 'template', 'style' => 'display: none;', 'class' => 'row no-gutters'));

    foreach($this->model->{$this->relation} as $element)
      $this->renderElement($element, array('class' => 'row no-gutters'));

    echo CHtml::closeTag('ul');
    echo CHtml::closeTag('td');
  }

  /**
   * @param SActiveRecord $element
   */
  protected function renderHeader($element)
  {
    echo CHtml::openTag('ul', array('class' => 'multi-list-header row no-gutters'));
    foreach($this->attributes as $key => $attributeOptions)
    {
      if( is_null($attributeOptions) )
        continue;

      $name = is_array($attributeOptions) ? $key : $attributeOptions;
      $label = Arr::cut($attributeOptions, 'label', $element->getAttributeLabel($name));
      $columnClass = Arr::get($attributeOptions, 'columnClass', $this->columnClass);

      echo CHtml::tag('li', array('class' => 'multi-list-header-col '.$columnClass, 'style' => 'padding-right: 0;'), $label, false);
      echo '&nbsp;';
    }

    echo CHtml::closeTag('ul');
  }

  /**
   * @param CModel $element
   * @param array $htmlOptions
   *
   * @internal param null $id
   */
  protected function renderElement(CModel $element, $htmlOptions = array())
  {
    $id = Arr::get($htmlOptions, 'id', $element->primaryKey);
    $htmlOptions['id'] = CHtml::modelName(get_class($element).'-'.$id);

    echo CHtml::tag('li', $htmlOptions, false, false);

    foreach($this->attributes as $key => $attributeOptions)
    {
      if( is_null($attributeOptions) )
        continue;

      BActiveForm::$fieldCounter++;

      $attribute = is_array($attributeOptions) ? $key : $attributeOptions;
      $tag = Arr::get($attributeOptions, 'tag', 'input');
      $type = Arr::get($attributeOptions, 'type', 'text');

      $options = Arr::get($attributeOptions, 'htmlOptions', array('class' => 'col-md-4 form-control input-sm'));
      $columnClass = Arr::get($attributeOptions, 'columnClass', $this->columnClass);

      if( isset($attributeOptions['class']) )
        $options['class'] .= ' '.$attributeOptions['class'];

      $options['name'] = "{$this->encodedClassName}[{$id}][{$attribute}]";
      $options['value'] = $element->$attribute;

      echo CHtml::openTag('span', array('class' => $columnClass, 'style' => 'padding-right: 0;'));
      if( is_string($tag) )
      {
        switch($tag)
        {
          case 'image':
            echo CHtml::openTag('span', array('style' => 'display: inline-block; white-space: nowrap; margin-top: 3px'));
            echo CHtml::openTag('span', array('style' => 'display: inline-block; width: 68px; margin-right: 7px; vertical-align: middle'));
            echo CHtml::image($element->getImage($attribute), '', Arr::get($attributeOptions, 'imageOptions', array('style' => 'max-width: 24px; max-height: 24px;')));
            if( !empty($element->getImage($attribute)) )
            {
              echo CHtml::tag('span', ['style' => 'display: inline;', 'class' => 'btn btn-info btn-flat fa fa-remove', 'onClick' => new CJavaScriptExpression("
                $(this).next('input').val('delete'); $(this).hide(); ")], '', true); // если не пустро, то удаляем файл
              echo CHtml::hiddenField("{$this->encodedClassName}[{$id}][{$attribute}_delete]", ''); // если не пустро, то удаляем файл
            }
            echo CHtml::closeTag('span');
            echo CHtml::openTag('span', array('style' => 'display: inline-block;'));
            echo '<span style="display: inline-block; width: 50px"><label style=\'display: block\' class="btn btn-info btn-flat fa fa-upload" for="file-selector-'.$id.'">';
            echo CHtml::fileField(
              $options['name'],
              $options['value'],
              [
                'style' => 'display:none',
                'id' => 'file-selector-'.$id,
                'onchange' => '$(this).parent(\'label\').parent(\'span\').find(\'.upload-file-info\').text(this.files[0].name)'
              ]);
            echo "</label>";

            echo "<span class='label label-info upload-file-info'></span></span>";
            echo CHtml::closeTag('span');
            echo CHtml::closeTag('span');
            break;

          case 'dropdownlist':
            $defaultItem = Arr::cut($attributeOptions, 'defaultItem', array('' => 'Не задано'));
            $items = !empty($defaultItem) ? $defaultItem : array();
            $items = CMap::mergeArray($items, Arr::cut($attributeOptions, 'items', array()));
            echo CHtml::dropDownList($options['name'], $options['value'], $items, $options);
            break;

          case 'textarea':
            $options = Arr::mergeElement($options, ['class' => 'related-item-textarea']);
            echo CHtml::textArea($options['name'], $options['value'], $options);
            break;

          case 'date':
            $format = isset($attributeOptions['format']) ? $attributeOptions['format'] : 'dd.mm.yy';
            $this->widget('zii.widgets.jui.CJuiDatePicker', array(
              'language' => 'ru',
              'name' => $options['name'],
              'value' => $options['value'],
              'options' => array(
                'dateFormat' => $format
              ),
              'htmlOptions' => array(
                'class' => 'form-control input-sm js-date'
              )
            ));

            break;

          case 'dateTime':
            $format = isset($attributeOptions['format']) ? $attributeOptions['format'] : 'dd.mm.yy';
            $this->widget('zii.widgets.jui.CJuiDatePicker', array(
              'language' => 'ru',
              'name' => $options['name'],
              'value' => $options['value'],
              'options' => array(
                'showAnim' => 'fold',
                'dateFormat' => $format
              ),
              'htmlOptions' => array(
                'class' => 'form-control input-sm'
              )
            ));

            break;

          case 'color':
            echo '<span>';
            $this->renderColorPickerScript();
            $colorHtmlOptions = ['class' => 'input-color'];
            $relativeImagePath = '/'.ltrim($options['value'], '/');

            // Возможность прописыть ссылку на изображение (прмер: f/upload/color.jpg)
            if( !empty($options['value']) && !strpos($options['value'], '#') && file_exists(GlobalConfig::instance()->rootPath.$relativeImagePath) )
            {
              $colorHtmlOptions['style'] = 'max-width: 44px';
              echo CHtml::image(Yii::app()->request->hostInfo.$relativeImagePath, '', $colorHtmlOptions);
            }
            else
            {
              echo CHtml::colorField('color', $options['value'], $colorHtmlOptions);
            }
            $tag = 'input';
            $options['style'] = 'width: 70px';
            echo CHtml::tag($tag, $options);
            echo '</span>';
            break;

          case 'checkbox':
            $options['type'] = 'checkbox';
            $options['value'] = CheckBoxBehavior::CHECKED_VALUE;
            if( !empty($element->$attribute) )
              $options['checked'] = 'checked';
            echo CHtml::tag('input', $options);
            break;

          case 'input':
            $options['type'] = 'text';
            echo CHtml::tag('input', $options);
            break;

          default:
            $options['type'] = Arr::get($options, 'type', $type);
            echo CHtml::tag($tag, $options);
        }
      }
      elseif( is_callable($tag) )
      {
        call_user_func_array($tag, array($element, $options));
      }

      echo CHtml::closeTag('span');
      echo '&nbsp;';
    }

    $this->renderAjaxButton($id);
    echo CHtml::closeTag('li');
  }

  protected function renderAjaxButton($id)
  {
    if( is_numeric($id) )
    {
      echo CHtml::ajaxLink('', $this->controller->createUrl('deleteRelated'),
        array(
          'type' => 'post',
          'data' => array('id' => $id, 'relation' => $this->relation, 'modelId' => $this->model->id),
          'update' => '#'.$this->encodedClassName.'-'.$id,
          'beforeSend' => "function(){return confirm('Вы действительно хотите удалить данный элемент?')}",
          'error' => 'function(){alert("Невозможно удалить элемент!")}'),
        array(
          'class' => 'btn btn-primary btn-flat fa fa-remove',
          'rel' => 'tooltip',
          'data-original-title' => 'Удалить элемент',

        )
      );
    }
    else
    {
      echo CHtml::link('', false,
        array(
          'class' => 'btn btn-primary btn-flat fa fa-remove',
          'rel' => 'tooltip',
          'data-original-title' => 'Удалить элемент',
          'onClick' => "$(this).closest('li.no-gutters').hide().find('input').val('');"
        )
      );
    }
  }

  protected function renderCloneScript()
  {
    Yii::app()->clientScript->registerScript(__CLASS__.$this->relation, "
      var className = '{$this->encodedClassName}';
      var button    = $('#add-item-btn-{$this->relation}');
      var itemsExp  = '[name*=' + className + '\\\\[template\\\\]]';

      button.parents('tr').find(itemsExp).attr('disabled', 'disabled');

      $(button).on('click', function()
      {
        var tr        = $(this).parents('tr');
        var template  = tr.find('#' + className + '-template');
        var ul        = tr.find('td ul.multi-list-items');
        var count     = $(ul).find('li').length;
        var li        = template.clone();
        var re        = /(\w+)\[(\w+)\]\[(\w+)\]/;

        $(li).find(itemsExp).each(function(){
          var name = $(this).attr('name').replace(re, '$1[new' + String(count) + '][$3]');
          $(this).attr('name', name);
          $(this).removeAttr('disabled');
        });

        $(li).find('#file-selector-template').parent('label').attr('for', 'file-selector-'+'new' + String(count));
        $(li).find('#file-selector-template').attr('id', 'file-selector-'+'new' + String(count));

        li.show().removeAttr('id').find('.delete').remove();
        li.append('<a class=\"btn btn-alone delete\" rel=\"tooltip\" href=\"#\" data-original-title=\"Удалить вариант\">');
        $(li).find('a').on('click', function(e){e.preventDefault();$(this).parents('li').remove()});
        
/*        $(li).find('.hasDatepicker').each(function(el) {
          $(this).removeAttr('id');
          $(this).removeClass('hasDatepicker').datepicker(jQuery.extend({showMonthAfterYear:false, minDate:'Today'},jQuery.datepicker.regional['ru']));
        });*/
        
        $(ul).append(li);
      });

     //  var setHeaderSizes = function() {
     //    $('.multi-list-header li').each(function(index) {
     //      var width = $('ul.multi-list-items li:eq(1)').children().eq(index).outerWidth();
     //      $(this).width(width);
     //    });
     //  };

     // setHeaderSizes();

     //  $(window).on('resize', function() {
     //    setHeaderSizes()
     //  });
      ", CClientScript::POS_READY);
  }

  protected function renderColorPickerScript()
  {
    Yii::app()->clientScript->registerScript('colorPickerScript', "
      $('.input-color').on('change', function(e) {
        e.preventDefault();
        $(this).next().val($(this).val());
      });
    ");
  }
}
