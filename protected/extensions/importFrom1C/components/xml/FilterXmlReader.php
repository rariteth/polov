<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.utils.Arr');
/**
 * Class FilterXmlReader
 */
class FilterXmlReader extends XMLReader
{
  const OPEN = 'open';

  const CLOSE = 'close';

  const INNER = 'inner';

  /**
   * @var array
   */
  protected $xmlPathArray = array();

  protected $xmlDepth = 0;

  protected $status;

  protected $tag;

  /**
   * @param XmlFilter[] $filters
   */
  public function setFilters(array $filters)
  {
    while($this->readAndFillPath())
    {
      foreach($filters as $filter)
      {
        $this->filter($filter);
      }
    }
  }

  public function readAndFillPath()
  {
    $result = $this->read();

    //if (in_array($this->nodeType, array(XMLReader::TEXT, XMLReader::CDATA, XMLReader::WHITESPACE, XMLReader::SIGNIFICANT_WHITESPACE)))
    if ($this->nodeType == XMLReader::ELEMENT)
    {
      $this->xmlDepth++;
      $this->xmlPathArray[$this->xmlDepth] = $this->localName;
      $this->tag = $this->localName;
      $this->status = self::OPEN;
    }
    else if ($this->nodeType == XMLReader::END_ELEMENT)
    {
      unset($this->xmlPathArray[$this->xmlDepth]);
      $this->xmlDepth--;
      $this->tag = $this->localName;
      $this->status = self::CLOSE;
    }
    else
    {
      $this->status = self::INNER;
    }

    return $result;
  }

  public function nextAndFixPath()
  {
    parent::next();

    unset($this->xmlPathArray[$this->xmlDepth]);
    $this->xmlDepth--;
    $this->status = self::CLOSE;
  }

  public function isOpenedTag($tag)
  {
    return $this->tag == $tag && $this->status == self::OPEN;
  }

  public function isClosedTag($tag)
  {
    return $this->tag == $tag && $this->status == self::CLOSE;
  }

  /**
   * @param array $elements
   * @param null $item
   *
   * @return array
   */
  public function extract(array $elements, $item = null)
  {
    if( is_null($item) )
      $item = $this->expand();

    return XmlHelper::extract($elements, $item);
  }

  protected function filter(XmlFilter $filter)
  {
    $currentXmlPath = (implode('.', $this->xmlPathArray));

    if( $filter->compare($currentXmlPath) )
    {
      $filter->call($this);
    }
  }
}