<?php
class DynamicStructureDropdown
{
  private $modelName;

  private $appId;

  private $elements;

  private $selectedList;

  private $dao;

  /**
   * DynamicStructureDrodownList constructor.
   *
   * @param $appId
   * @param $modelName
   * @param $elements
   * @param $selectedList
   */
  public function __construct($appId, $modelName, $elements, $selectedList)
  {
    $this->dao = new DaoAssignment();
    $this->modelName = $modelName;
    $this->appId = $appId;
    $this->elements = $elements;
    $this->selectedList = $selectedList;
  }

  public function create()
  {
    $assignmentTree = new StructureTree($this->elements);

    $data = json_encode([
        'elements' => $this->elements,
        'selectedList' => $this->selectedList,
        'tree' => $assignmentTree->getTree(),
        'labelAttributes' => ProductModuleConfig::getInstance()->getStructureLabels()
     ]);

    $html = '<tr v-for="row in rowList"><th class="">{{row.label}}</th><td>
            <select class="form-control" v-model="selectedList[row.element]"  v-bind:name="row.name" v-bind:id="row.id">
              <option value="">Не задано</option>
              <option v-for="option in row.children" v-bind:value="option.id" v-on:change="">{{option.text}}</option>
            </select>            
          </td></tr>';

    Yii::app()->clientScript->registerScriptFile("/backend/js/src/vendor/vue.min.js");
    $publishPath = Yii::app()->assetManager->publish(Yii::getPathOfAlias('backend.modules.product.components.dynamicStructureDropdown').'/DynamicStructureDropdownVueApp.js');
    Yii::app()->clientScript->registerScriptFile($publishPath);

    Yii::app()->clientScript->registerScript(__CLASS__, "
      window.createDynamicStructureDropdownVueApp('#{$this->appId}', {$data}, '{$this->modelName}');
    ");

    return $html;
  }
}
