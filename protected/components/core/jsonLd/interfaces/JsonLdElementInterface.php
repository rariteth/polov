<?php
namespace argilla\core\jsonLd\interfaces;

interface JsonLdElementInterface
{
  public function validate();

  public function getType();

  public function getFields();
}