<?php
namespace argilla\components\url\interfaces;

interface UrlInterface
{
  public function __construct(string $route, array $params =[], bool $absolutely = false);

  public function create(): string;

  public function getRaw(): array;

  public function __toString(): string;
}