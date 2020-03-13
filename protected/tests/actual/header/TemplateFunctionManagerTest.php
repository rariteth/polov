<?php


use argilla\core\template\TemplateFunctionManager;

class TemplateFunctionManagerTest extends \PHPUnit\Framework\TestCase
{

  public function testExtract()
  {
    $templateFunctionManager = new TemplateFunctionManager();

    $expression = 'слово1 {%func1:@category hz%}word2 {category} test{%func2:test4,@section,param2%}';
    $expectValue = 'слово1 [func0]word2 {category} test[func1]';

    $this->assertNotEquals($expectValue, $expression);
    $templateFunctionManager->extract($expression);
    $this->assertEquals($expectValue, $expression);
  }

  public function testCount()
  {
    $templateFunctionManager = new TemplateFunctionManager();
    $expression = 'слов: {%count:слово1,слово2,слово3,{word}%}';

    $templateFunctionManager->registerFunction(new \argilla\core\template\functions\Count());
    $templateFunctionManager->extract($expression);
    $templateFunctionManager->apply($expression, ['{word}' => 'слово4']);
    $this->assertEquals('слов: 4', $expression);
  }

  public function testDeclension()
  {
    $templateFunctionManager = new TemplateFunctionManager();
    $templateFunctionManager->registerFunction(new \argilla\core\template\functions\Declension());

    $expression = '{%declension:бренд|бренда|брендов,1%}';
    $templateFunctionManager->extract($expression);
    $templateFunctionManager->apply($expression);
    $this->assertEquals('бренд', $expression);

    $expression = '{%declension:бренд|бренда|брендов,2%}';
    $templateFunctionManager->extract($expression);
    $templateFunctionManager->apply($expression);
    $this->assertEquals('бренда', $expression);

    $expression = '{%declension:бренд|бренда|брендов,10%}';
    $templateFunctionManager->extract($expression);
    $templateFunctionManager->apply($expression);
    $this->assertEquals('брендов', $expression);
  }

  public function testClearIf()
  {
    $templateFunctionManager = new TemplateFunctionManager();
    $templateFunctionManager->registerFunction(new \argilla\core\template\functions\ClearIf());
    $templateFunctionManager->registerFunction(new \argilla\core\template\functions\Declension());
    $templateFunctionManager->registerFunction(new \argilla\core\template\functions\Count());

    $expression = '{%clear_if:{%count:{words}%},{%declension:бренд |бренды |бренды ,{%count:{words}%}}%}{words}%}';
    $templateFunctionManager->extract($expression);
    $templateFunctionManager->apply($expression, ['{words}' => '']);
    $this->assertEquals('', $expression);

    $expression = '{%clear_if:{%count:{words}%},{%declension:бренд |бренды |бренды ,{%count:{words}%}}%}{words}%}';
    $templateFunctionManager->extract($expression);
    $templateFunctionManager->apply($expression, ['{words}' => 'brand1']);
    $this->assertEquals('бренд brand1', $expression);

    $expression = '{%declension:бренд |бренды |бренды ,{%count:{words}%}}%}{words}';
    $templateFunctionManager->extract($expression);
    $templateFunctionManager->apply($expression, ['{words}' => 'brand1, brand2']);
    $this->assertEquals('бренды {words}', $expression);

    $expression = '{%declension:бренд |бренды |бренды ,{%count:{words}%}}%}{words}';
    $templateFunctionManager->extract($expression);
    $templateFunctionManager->apply($expression, ['{words}' => '']);
    $this->assertEquals('{words}', $expression);
  }


  public function testRecursiveExtract()
  {
    $templateFunctionManager = new TemplateFunctionManager();
    $reflection = new ReflectionProperty($templateFunctionManager, 'functionExpressionList');
    $reflection->setAccessible(1);

    $expression = '{replace me}{%test:@ {replace me2} asdf{%test2:{%test3:{%test4:{replace me3}%}%}{%test3: %}{%test3: %}%}asdf%}';
    $templateFunctionManager->extract($expression);

    $funcList = $reflection->getValue($templateFunctionManager);
    $this->assertCount(6, $funcList);
    $this->assertEquals('{replace me}[func5]', $expression);
  }
}
