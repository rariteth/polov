<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\command;

use argilla\core\logger\ILogger;

class CommandManager implements ICommandManager
{
  protected $commands = [];

  /**
   * @var ILogger
   */
  protected $logger;

  /**
   * @var \ProcessManager
   */
  protected $process;

  public function setCommandList(array $commandList)
  {
    foreach($commandList as $command)
    {
      $this->setCommand($command);
    }
  }

  public function setCommand(ICommand $command)
  {
    $this->commands[] = $command;

    if($this->process)
      $this->process->onStart(count($this->commands));
  }

  public function run()
  {
    $this->sortByPosition($this->commands);
    $this->runCommands($this->commands);
  }

  public function setLogger(ILogger $logger)
  {
    $this->logger = $logger;
  }

  public function setProcess(\ProcessManager $process)
  {
    $this->process = $process;
  }

  protected function sortByPosition(&$list)
  {
    uasort($list, function (ICommand $a, ICommand $b){
      if( $a->getPosition() > $b->getPosition() )
        return 1;
      else if( $a->getPosition() < $b->getPosition() )
        return -1;
      else
        return 0;
    });
  }

  protected function runCommands(&$commands)
  {
    array_map(function (ICommand $command) {
      try
      {
        $command->execute();

        if($this->process)
          $this->process->onUpdate();
      }
      catch(\Exception $exception)
      {
        if( $this->logger )
          $this->logger->error($exception->getMessage());
      }
    }, $commands);

    $this->commands = [];
    if( $this->process )
      $this->process->onFinish();
  }
}