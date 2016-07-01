<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
abstract class AbstractConfigSection
{
  protected $name;

  protected $formatDescription;

  protected $examples;

  protected $header;

  /**
   * @var AbstractCsvAggregatorConfig
   */
  protected $aggregatorConfigLink;

  public function __construct(AbstractCsvAggregatorConfig $aggregatorConfigLink)
  {
    $this->aggregatorConfigLink = $aggregatorConfigLink;
  }

  public function setName($name)
  {
    $this->name = $name;
  }

  public function setFormatDescription($formatDescription)
  {
    $this->formatDescription = $formatDescription;
  }

  public function setHeader($header)
  {
    $this->header = $header;
  }

  public abstract function setConfigAttributes($array);

  public function addExample($example)
  {
    $this->examples[] = $example;
  }

  public function getName()
  {
    return $this->name;
  }

  public function getFormatDescription()
  {
    return $this->formatDescription;
  }

  /**
   * @return array
   */
  public function getExamples()
  {
    return $this->examples;
  }
}