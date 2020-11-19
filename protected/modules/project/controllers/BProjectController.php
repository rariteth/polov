<?php

namespace argilla\modules\project\controllers;

use argilla\modules\project\models\BProject;

class BProjectController extends \BController
{
  public $name = 'Проекты';

  public $modelClass = BProject::class;
}