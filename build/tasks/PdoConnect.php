<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class PdoConnect
{
  /**
   * @var Project
   */
  private $project;

  private $parenClass;

  public function __construct(Project $project, $parentClass)
  {
    $this->project = $project;
    $this->parenClass = $parentClass;
  }

  public function connect()
  {
    $dsn = $this->getDsn();

    try
    {
      return new PDO($dsn,
        $this->project->getProperty('db.username'),
        $this->project->getProperty('db.password')
      );
    }
    catch(PDOException $e)
    {
      throw new BuildException($this->parentClass.": Could not connect to PDO: $dsn");
    }
  }

  public function getDsn()
  {
    $dsn = $this->project->getProperty('db.driver');
    $dsn .= ':host='.$this->project->getProperty('db.host');

    if( $socket = $this->project->getProperty('db.unix_socket') )
      $dsn .= ';unix_socket='.$this->project->getProperty('db.unix_socket');

    return $dsn;
  }
}