<?php

namespace argilla\core\template;

class FunctionExtractor
{
  private $functionExpressionList = [];

  private $replacedFunctionTemplate;

  private $functionCounter = 0;

  private $findPattern;

  public function __construct(string $findPattern, string $replacedFunctionTemplate = '[func{n}]')
  {
    $this->replacedFunctionTemplate = $replacedFunctionTemplate;
    $this->findPattern = $findPattern;
  }

  public function extract($expression): array
  {
    $preparedExpression = $expression;

    $this->functionCounter = 0;

    do
    {
      $notEndFind = $this->findRecursive($preparedExpression);
    }
    while($notEndFind);

    return [$preparedExpression, $this->functionExpressionList];
  }

  private function findRecursive(&$expression): bool
  {
    if( !preg_match_all('/\{%\s*[\w_]+\s*[^%]*%\}/', $expression, $matches) )
      return false;

    foreach($matches[0] as $funcExpresion)
    {
      $newName = strtr($this->replacedFunctionTemplate, ['{n}' => $this->functionCounter++]);

      $this->functionExpressionList[$newName] = $funcExpresion;
      $expression = $this->strReplaceOnce($funcExpresion, $newName, $expression);
    }

    return true;
  }

  public function strReplaceOnce($search, $replace, $text)
  {
    $pos = strpos($text, $search);

    return $pos !== false ? substr_replace($text, $replace, $pos, strlen($search)) : $text;
  }
}