<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class MetaTagCommand
{
  const COMMAND_PATTERN = "/(ucfirst|lcfirst|upper|lower|wrap|implode|unique|noencode)+\([^\)]*\)/";

  const COMMAND_ARGS = "/([a-z]+)\((.+)\)/";

  public function exec($string)
  {
    return $this->replaceCommands($string);
  }

  private function replaceCommands($string)
  {
    $string = strtr($string, ['\\(' => 'bracket_open', '\\)' => 'bracket_close']);

    if( preg_match_all(self::COMMAND_PATTERN, $string, $matches) )
    {
      foreach($matches[0] as $command)
      {
        $this->replaceCommand($command, $string);
      }
    }

    $string = strtr($string, ['bracket_open' => '(', 'bracket_close' => ')']);

    return $string;
  }

  private function replaceCommand($command, &$string)
  {
    if( !preg_match(self::COMMAND_ARGS, $command, $matches) )
      return;

    if( !empty($matches[0]) )
    {
      $command = $matches[1];
      $value = $this->processCommand($command, $matches[2], $string);

      $string = strtr($string, array($matches[0] => $value));
      $string = $this->replaceCommands($string);
    }
  }

  /**
   * @param string $command
   * @param string $parameter
   * @param string $string
   *
   * @return string
   */
  private function processCommand($command, $parameter, $string)
  {
    $args = Arr::trim(explode(',', $parameter));

    if( empty($args[0]) )
      return '';

    switch($command)
    {
      case 'ucfirst':
        return Utils::ucfirst($parameter);
        break;

      case 'upper':
        return mb_strtoupper($parameter);
        break;

      case 'lower':
        return mb_strtolower($parameter);
        break;

      case 'wrap':
        $left = Arr::get($args, 1, '(');
        $right = Arr::get($args, 2, ')');
        return $left.$args[0].$right;
        break;

      case 'implode':
        return implode(trim(Arr::cut($args, 0), '\'"'), $args);
        break;

      case 'unique':
        $clearThisCommand = strtr($string, [$command.'('.$args[0].')' => '']);
        return strpos($clearThisCommand, $args[0]) === false ? $args[0] : '';
        break;

      case 'lcfirst':
        return Utils::lcfirst($parameter);
        break;

      case 'noencode':
        return '<do_not_encode>'.$parameter.'</do_not_encode>';
       break;

      default:
        return $parameter;
    }
  }
}