<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CatalogAggregator extends AbstractAggregator
{
  /**
   * @var ProductAggregate
   */
  protected $productAggregator;

  /**
   * @var ParameterAggregate
   */
  protected $parameterAggregator;

  /**
   * @var AssignmentAggregate
   */
  protected $assignmentAggregator;


  public function init()
  {
    parent::init();

    $this->productAggregator = $this->config->createProductAggregate();
    $this->parameterAggregator = $this->config->createParameterAggregate();
    $this->assignmentAggregator = $this->config->createAssignmentAggregate();
  }

  public function process($data, $rowIndex, $file, $groupIndex)
  {
    if( !isset($this->data[$groupIndex]) )
    {
      $this->data[$groupIndex] = array(
        'uniqueIndex' => $data[$this->config->product[$this->writer->uniqueAttribute]],
        'uniqueAttribute' => $this->writer->uniqueAttribute,
        'rowIndex' => $rowIndex,
        'file' => $file,
        'product' => $this->productAggregator->prepareData($data),
        'assignment' => $this->assignmentAggregator->prepareData($data),
        'parameter' => $this->parameterAggregator->prepareData($data),
        'modification' => array()
      );
    }
    else
    {
      $url = isset($this->config->product['url']) ? Utils::translite($data[$this->config->product['url']]) : null;

      if( $this->config->useModification && $url && $this->data[$groupIndex]['product']['url'] != $url )
      {
        if( empty($this->data[$groupIndex]['modification']) )
        {
          $this->data[$groupIndex]['modification'][] = array(
            'product' => $this->data[$groupIndex]['product'],
            'parameter' => $this->data[$groupIndex]['parameter'],
          );
        }

        $this->data[$groupIndex]['modification'][] = array(
          'product' => $this->parameterAggregator->prepareData($data),
          'parameter' => $this->parameterAggregator->prepareData($data),
        );
      }
      else if( !empty($this->config->basketParameter) )
      {
        foreach($this->config->basketParameter as $basketParameter)
        {
          $this->data[$groupIndex]['basketParameter'][] = $this->parameterAggregator->getBasketParameter($data, $basketParameter);
        }
      }
    }
  }
}