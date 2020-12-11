<?php
function replaceUnit($value, $data)
{
  $units = [
    'м2' => 1,
    'м.п.' => 2,
    'шт.' => 3,
    'уп.' => 4,
    'кг' => 5,
    'комплект' => 6,
    'канистра' => 7,
    'литр' => 8,
    'мл.' => 9,
    'лист' => 10
  ];

  return isset($units[$value]) ? $units[$value] : '';
}
