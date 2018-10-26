<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ToolsCommand extends CConsoleCommand
{
  public function actionSetPermissions()
  {
    $commands = [
      'cd ../../',
      #права на папки
      'chmod 775 ..',
      'find . -type d -exec chmod 775 "{}" \;',
      #права все файлы папки
      'find . -type f -exec chmod 664 "{}" \;',
      'chmod 775 index.php',
      'chmod 775 backend/index.php',
      'chmod 775 protected/yiic*'
    ];

    foreach($commands as $command)
    {
      echo exec($command).PHP_EOL;
    }
  }
}