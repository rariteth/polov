<?php

namespace argilla\modules\productExportImport\entity;

class Stats
{
  protected $warnings;

  protected $errors;

  public function addWarning($message, $row, $column)
  {
    $this->warnings[] = [
      'message' => $message,
      'row' => $row,
      'column' => $column,
    ];
  }

  public function errors(Error $error)
  {
    $this->errors[] = $error;
  }
}