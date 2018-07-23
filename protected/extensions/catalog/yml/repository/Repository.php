<?php

namespace argilla\catalog\yml\repository;

trait Repository
{
  use Command {
    Command::__construct as private setDbConnection;
  }

  use Hydrator {
    Hydrator::__construct as private setHydrator;
  }

  public function __construct(\CDbConnection $dbConnection)
  {
    $this->setDbConnection($dbConnection);
    $this->setHydrator();
  }
}