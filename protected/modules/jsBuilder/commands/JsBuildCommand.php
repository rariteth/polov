<?php

namespace argilla\modules\jsBuilder\commands;

use argilla\core\filesystem\FileSystemChangeDetector;

class JsBuildCommand extends \CConsoleCommand
{
  public function actionIsChanged()
  {
    $detector = new FileSystemChangeDetector('js/src');

    echo $detector->isChanged() ? 1 : 0;
  }

  public function actionCommitChanges()
  {
    $detector = new FileSystemChangeDetector('js/src');
    $detector->saveDirHash();
  }
}