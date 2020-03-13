<?php

namespace argilla\core\template;

use argilla\core\template\functions\abstracts\TemplateFunctionInterface;

class TemplateFunctionManager
{
  private $functionExpressionList = [];

  private $replacedFunctionTemplate = '[func{n}]';

  /** @var TemplateFunctionInterface[] */
  private $functionList = [];

  private $extractor;

  protected $paramDelimiter = ',';

  public function __construct()
  {
    $this->extractor = new FunctionExtractor('/\{%\s*[\w_]+\s*[^%]*%\}/',  $this->replacedFunctionTemplate);
  }

  public function registerFunction(TemplateFunctionInterface $function)
  {
    $this->functionList[$function->getName()] = $function;
  }

  public function extract(&$expression)
  {
    [$expression, $this->functionExpressionList] = $this->extractor->extract($expression);
  }

  public function apply(&$expression, array $variableList = [])
  {
    foreach($this->functionExpressionList as $key => $functionExpression)
    {
      $functionExpression = $this->replaceVars($functionExpression, $variableList);
      $functionExpression = $this->replaceVars($functionExpression, $this->functionExpressionList);
      list($functionName, $arguments) = $this->parseExpression($functionExpression);

      if( !isset($this->functionList[$functionName]) )
      {
        $expression = $this->strReplaceOnce($key, '', $expression);
        continue;
      }

      $this->functionList[$functionName]->setAllVariables($variableList);
      $result = $this->functionList[$functionName]->apply($arguments);
      $this->functionExpressionList[$key] = $result;

      $expression = $this->strReplaceOnce($key, $result, $expression);
    }

    return $expression;
  }

  public function setParamDelimiter($paramDelimiter): void
  {
    $this->paramDelimiter = $paramDelimiter;
  }

  private function parseExpression(string $functionExpression)
  {
    $withoutQuotes = trim($functionExpression, '{}%');
    preg_match('/\s*([\w_]+)\s*:(.*)/', $withoutQuotes, $matches);

    $functionName = strtolower($matches[1]);
    $arguments = explode($this->paramDelimiter, $matches[2]);

    return [$functionName, $arguments];
  }

  private function strReplaceOnce($search, $replace, $text)
  {
    $pos = strpos($text, $search);

    return $pos !== false ? substr_replace($text, $replace, $pos, strlen($search)) : $text;
  }

  private function replaceVars($expression, $vars)
  {
    return strtr($expression, $vars);
  }
}