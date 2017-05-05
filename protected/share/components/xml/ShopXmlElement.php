<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ShopXmlElement
{
  private $name;

  private $company;

  private $url;

  public function __construct($name, $company, $url)
  {
    $this->name = $name;
    $this->company = $company;
    $this->url = $url;
  }

  public function getData()
  {
    return [
      'name' => $this->name,
      'company' => $this->company,
      'url' => $this->url
    ];
  }
}