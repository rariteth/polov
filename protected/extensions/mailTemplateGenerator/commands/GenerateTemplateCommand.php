<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
use argilla\ext\mailTemplateGenerator\components\TemplateGenerator;

Yii::import('frontend.share.components.dao.*');

class GenerateTemplateCommand extends LoggingCommand
{
  public function actionGenerate()
  {
    try
    {
      $templateGenerator = new TemplateGenerator();

      $daoUser = new DaoUser();
      $userList = $daoUser->getUsersByAttributes([]);

      foreach($userList as $user)
      {
        $templateGenerator->generateTemplate($user['id']);
      }
    }
    catch(Exception $e)
    {
      $this->logger->error($e->getMessage());
    }
  }
}