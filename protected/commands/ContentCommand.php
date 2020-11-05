<?php


use argilla\modules\contentSync\Content;

class ContentCommand extends CConsoleCommand
{
  public function actionCategories()
  {
    $content = new Content;
    $sections = $content->getSection();
  }
}