<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
abstract class AbstractGridWidget extends CWidget
{
  public $model;

  public $header;

  public $renderOnTable = false;

  public function run()
  {
    if( $this->renderOnTable )
      echo '<tr><th><label>'.$this->header.'</label></th><td>';
    else
      echo '<h3>'.$this->header.'</h3>';

    $this->renderGrid();

    if( $this->renderOnTable )
      echo '</td></tr>';

    parent::run();
  }

  abstract protected function renderGrid();
}