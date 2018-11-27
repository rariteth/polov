<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\filter\components\ui;

use argilla\filter\components\elements\items\FilterElementItem;

interface ItemUiInterface
{
  public function __construct(FilterElementItem $item);

  /**
   * Переменные шаблона $template {input} {label} {beginLabel} {labelTitle} {endLabel} {hint}
   * Переменные шаблона $hintTemplate {hint}
   * @param string $template
   * @param array $inputOptions
   * @param array $labelOptions
   * @param string $hintTemplate
   */
  public function renderItem($template, $labelOptions = [], $inputOptions = [], $hintTemplate);

  public function renderSelectedItem($template, $labelOptions = [], $inputOptions = [], $hintTemplate);

  public function renderRemoveButton($content, $htmlOptions = []);
}