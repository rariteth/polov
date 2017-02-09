<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class BCommandHandlerExportBikeParameters
{
  private $params = [
    44 => 'Рама',
    45 => 'Вилка',
    46 => 'Задний амортизатор',
    47 => 'Рулевая колонка',
    48 => 'Вынос',
    49 => 'Руль',
    50 => 'Ручки',
    51 => 'Задний переключатель',
    52 => 'Передний переключатель',
    53 => 'Манетки',
    54 => 'Тормозные ручки',
    55 => 'Система',
    56 => 'Каретка',
    57 => 'Педали',
    58 => 'Цепь',
    59 => 'Кассета',
    60 => 'Обода',
    61 => 'Передняя втулка',
    62 => 'Задняя втулка',
    63 => 'Седло',
    64 => 'Подседел. штырь',
    65 => 'Диаметр колес',
    66 => 'Покрышки',
    68 => 'Передний тормоз',
    69 => 'Задний тормоз',
    74 => 'Количество скоростей',
    80 => 'Шатуны',
    81 => 'Втулки',
    82 => 'Вес',
    84 => 'Шины',
    85 => 'Зажим сиденья',
    87 => 'Спицы',
    88 => 'Камера',
    89 => 'Крылья',
    90 => 'Багажник',
    91 => 'Аксессуары',
    92 => 'Ободная лента',
    93 => 'Дополнения',
    94 => 'Дополнительно',
    95 => 'Фары',
    96 => 'Сигнал',
    97 => 'Аккумулятор',
    98 => 'Зарядное устройство',
    100 => 'Ростовка',
    101 => 'Контроллер',
    323 => 'Тормоза',
  ];

  /**
   * Параметры для пачки продуктов выбранных итератором
   * @var array
   */
  private $parameters = [];

  /** @var  string */
  private $path;

  public function handle($params)
  {
    if(empty($params['filepath']))
      throw new CException("{$params['filepath']} Файл не найден");
    $this->path = $params['filepath'];

    $fp = fopen($this->path, 'w+');
    fputcsv($fp, $this->getHeader());
    fputcsv($fp, array_fill(0, count($this->getHeader()), null));

    foreach($this->getRows() as $row)
      fputcsv($fp, $row);

    fclose($fp);
    return true;
  }

  private function getHeader()
  {
    return array_merge([
      'id',
      'Артикул',
      'XmlId',
      'Название',
      'Цена',
      'Старая Цена',
    ], array_values($this->params));
  }

  public function getRows()
  {
    $currentPage = null;
    $iterator = $this->fetchProducts();
    foreach($iterator as $product)
    {
      $page = $iterator->getDataProvider()->getPagination()->getCurrentPage();
      if($page !== $currentPage)
      {
        $keys = $iterator->getDataProvider()->getKeys(true);
        $currentPage = $page;

        $parameters = $this->fetchParameters($keys);
        $this->parameters = Arr::index($parameters, 'id', ['product_id', 'param_id']);
      }

      yield $this->buildRow($product);
    }
  }

  private function buildRow($product)
  {
    $getParamValue = function($variants) {
      $values = array_reduce($variants, function($values, $variant) {
        $values[] = $variant['value'];
        return $values;
      }, []);
      return join(', ', $values);
    };

    $parameters = isset($this->parameters[$product['id']]) ? $this->parameters[$product['id']] : [];
    $columns = [];

    foreach($this->params as $id => $name)
    {
      $columns[$id] = isset($parameters[$id]) ? $getParamValue($parameters[$id]) : '';
    }
    return $product + $columns;
  }

  private function fetchProducts()
  {
    $query = Yii::app()->db->createCommand()
      ->select("product.id, product.articul, product.sync_id, product.name, product.price, product.price_old")
      ->from('{{product}} as product')
      ->where('product.id IN (SELECT assignment.product_id FROM {{product_assignment}} AS assignment WHERE assignment.section_id = 3)');

    $countQuery = clone $query;
    $countQuery->select('COUNT(*)');

    $dataProvider = new CSqlDataProvider($query, ['totalItemCount' => $countQuery->queryScalar()]);
    $iterator = new CDataProviderIterator($dataProvider, 200);
    return $iterator;
  }

  private function fetchParameters(array $products)
  {
    $query = Yii::app()->db->createCommand();
    $query->select("
      param.id,
      param.product_id,
      param.param_id,
      param.variant_id,
      pname.sync_id,
      pname.name AS param_name,
      IF(param.variant_id IS NOT NULL, pvar.name, param.value) AS value
    ")
      ->from("{{product_param}} AS param")
      ->leftJoin('{{product_param_name}} AS pname', 'pname.id = param.param_id')
      ->leftJoin('{{product_param_variant}} AS pvar', 'pvar.id = param.variant_id')
      ->leftJoin('{{product}} AS product', 'product.id = param.product_id')
      ->where(['IN', 'param.product_id', $products])
      ->andWhere(['IN', 'param.param_id', array_keys($this->params)]);
    return $query->queryAll();
  }
}