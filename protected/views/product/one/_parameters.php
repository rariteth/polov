<?php
/**
 * @var Product $model
 */
 ?>

<?php /* if( $parameters ) { ?>
  <div class="spoiler js-spoiler">
    <div class="spoiler--header js-spoiler-anchor">
      Характеристики
      <i class="icon"></i>
    </div>
    <div class="spoiler--body js-spoiler-body">
      <table class="product-params-table">
        <?php foreach($parameters as $parameter) { ?>
        <tr>
          <th><?php echo $parameter->name?></th>
          <td><?php echo $parameter->value?></td>
        </tr>
        <?php } ?>
      </table>
    </div>
  </div>
<?php } */ ?>

<div class="product-card--params spoiler js-spoiler">
  <div class="spoiler--header js-spoiler-anchor">
    Характеристики
    <i class="icon"></i>
  </div>
  <div class="spoiler--body js-spoiler-body">
    <table class="product-card--params-table">
      <tr>
        <th>Цвет</th>
        <td>полированная сталь</td>
      </tr>
      <tr>
        <th>Объем ведра</th>
        <td>4 л</td>
      </tr>
      <tr>
        <th>Ведро с педалью</th>
        <td>да</td>
      </tr>
      <tr>
        <th>Диаметр</th>
        <td>16 см</td>
      </tr>
      <tr>
        <th>Высота</th>
        <td>27 см</td>
      </tr>
      <tr>
        <th>Материал</th>
        <td>нержавеющая сталь</td>
      </tr>
      <tr>
        <th>Дополнительно</th>
        <td>внутреннее ведро - пластиковое</td>
      </tr>
      <tr>
        <th>Вес (кг)</th>
        <td>0.9</td>
      </tr>
      <tr>
        <th>Производитель</th>
        <td>Германия</td>
      </tr>
    </table>
  </div>
</div>
