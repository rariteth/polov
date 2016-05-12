<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class XmlFilter
{
  protected $path;

  protected $callback;

  public function __construct($path, $callback)
  {
    $this->path = $path;

    $this->callback = $callback;
  }

  public function compare($path)
  {
    return $this->path == $path;
  }

  public function call(XMLReader $reader)
  {
    if( $reader->nodeType != XMLReader::ELEMENT )
      return;

    if( !is_callable($this->callback) )
    {
      throw new CException("Не верно задан обратный вызов ".print_r($this->callback, true));
    }

    call_user_func_array($this->callback, array('reader' => $reader));
  }
}