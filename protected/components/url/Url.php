<?php
namespace argilla\components\url;

use argilla\components\url\interfaces\UrlInterface;

use Yii;

class Url implements UrlInterface
{
  private $absolutely;

  private $route;

  private $params;

  public function __construct(string $route, array $params = [], bool $absolutely = false)
  {
    $this->route = $route;
    $this->params = $params;
    $this->absolutely = $absolutely;
  }

  public function create(): string
  {
    $url = $this->absolutely ? Yii::app()->createAbsoluteUrl($this->route, $this->params) : Yii::app()->createUrl($this->route, $this->params);
    return $url;
  }

  public function getRaw(): array
  {
    $raw = [
      $this->route
    ];

    foreach($this->params as $param => $value)
      $raw[$param] = $value;

    return $raw;
  }

  public function __toString(): string
  {
    return $this->create();
  }
}