<?php
namespace argilla\core\grid\abstracts;

interface ImportGridInterface
{
  public function run(): string;

  public function import();

  public function download();
}