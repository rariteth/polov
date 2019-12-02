<?php
namespace argilla\components\url\interfaces;

interface HasUrlInterface
{
  public function getUrl(bool $absolutely = false): UrlInterface;
}