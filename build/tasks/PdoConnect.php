<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class PdoConnect
{
  public function connect(Project $project, $parentClass)
  {
    $dsn = $this->getDsn($project);

    try
    {
      return new PDO($dsn,
        $project->getProperty('db.username'),
        $project->getProperty('db.password')
      );
    }
    catch(PDOException $e)
    {
      throw new BuildException($parentClass.": Could not connect to PDO: $dsn");
    }
  }

  private function getDsn(Project $project)
  {
    $dsn = $project->getProperty('db.driver');
    $dsn .= ':host='.$project->getProperty('db.host');

    if( $socket = $project->getProperty('db.unix_socket') )
      $dsn .= ';unix_socket='.$project->getProperty('db.unix_socket');

    return $dsn;
  }
}