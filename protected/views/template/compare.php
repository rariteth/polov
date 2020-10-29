<div class="compare-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="wrapper">
    <h1 class="compare-page__caption subcaption">
      <?php echo Yii::app()->meta->setHeader('Сравнение')?>
    </h1>
  </div>

  <div class="wrapper">

    <div class="compare-nav">
      <a class="item item--active">SPC покрытие (6)</a>
      <a class="item" href="">Винил (2)</a>
    </div>

    <div class="compare-page__controls">
      <div class="compare-page__params-toggler">
        Все параметры
        <label class="js-checkbox">
          <input type="checkbox" class="js-params-toggler">
        </label>
        Различающиеся
      </div>
      <button class="compare-page__clear-button">
        <i class="icon"><?php echo file_get_contents(dirname(__DIR__, 3) . '/i/remove-icon.svg'); ?></i>
        Очистить раздел
      </button>
    </div>

    <div class="compare-table-container">
      <div class="compare-table-scroller">
        <table class="compare-table vitrine vitrine--compare js-compare-table">
          <tr>
            <?php for ($i = 0; $i < 5; $i++) {?>
              <th class="compare-table__product">
                <div class="product">
                  <button class="product__remove-button">
                    <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/remove-icon.svg'); ?>
                  </button>
                  <a class="product__image" href="">
                    <img src="/f/product-<?php echo ($i % 4 + 1)?>.jpg" alt="">
                  </a>
                  <div class="product__icons action-icons">
                    <?php if ($i == 0) {?>
                      <div class="item item--gift"></div>
                      <div class="item item--samples"></div>
                      <div class="item item--spc"></div>
                    <?php } else if ($i == 1) {?>
                      <div class="item item--floor"></div>
                      <div class="item item--plinth"></div>
                    <?php } else if ($i == 2) {?>
                      <div class="item item--discount">-5%</div>
                      <div class="item item--spc"></div>
                    <?php } ?>
                  </div>
                  <div class="product__name">
                    <a href="">SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора</a>
                  </div>
                  <div class="product__footer">
                    <div class="product__price">
                      <div class="old-price">2 999 руб.</div>
                      <div class="price">1 999 руб.</div>
                    </div>
                    <div class="product__unit">
                      /м&sup2;
                    </div>
                    <a class="product__buy-button" href="">Купить</a>
                  </div>
                  <div class="product__actions">
                    <a class="item item--favorite" href=""></a>
                    <a class="item item--compare" href=""></a>
                    <a class="item item--zoom" href="/f/product-<?php echo (($i + 1) % 4)?>.jpg" data-fancybox></a>
                  </div>
                </div>
              </th>
            <?php } ?>
          </tr>
          <tr>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Способ укладки</div>
              <div class="compare-table__param-value">Механический замок</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Способ укладки</div>
              <div class="compare-table__param-value">Механический замок</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Способ укладки</div>
              <div class="compare-table__param-value">Механический замок</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Способ укладки</div>
              <div class="compare-table__param-value">Механический замок</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Способ укладки</div>
              <div class="compare-table__param-value">Механический замок</div>
            </td>
          </tr>
          <tr>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Тип напольного покрытия</div>
              <div class="compare-table__param-value">SPC ламинат</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Тип напольного покрытия</div>
              <div class="compare-table__param-value">Кварц-винил</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Тип напольного покрытия</div>
              <div class="compare-table__param-value">SPC ламинат</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Тип напольного покрытия</div>
              <div class="compare-table__param-value">SPC ламинат</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Тип напольного покрытия</div>
              <div class="compare-table__param-value">SPC ламинат</div>
            </td>
          </tr>
          <tr>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Способ укладки</div>
              <div class="compare-table__param-value">Механический замок</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Способ укладки</div>
              <div class="compare-table__param-value">Механический замок</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Способ укладки</div>
              <div class="compare-table__param-value">Механический замок</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Способ укладки</div>
              <div class="compare-table__param-value">Механический замок</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Способ укладки</div>
              <div class="compare-table__param-value">Механический замок</div>
            </td>
          </tr>
          <tr>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Тип напольного покрытия</div>
              <div class="compare-table__param-value">SPC ламинат</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Тип напольного покрытия</div>
              <div class="compare-table__param-value">SPC ламинат</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Тип напольного покрытия</div>
              <div class="compare-table__param-value">SPC ламинат</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Тип напольного покрытия</div>
              <div class="compare-table__param-value">SPC ламинат</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Тип напольного покрытия</div>
              <div class="compare-table__param-value">SPC ламинат</div>
            </td>
          </tr>
          <tr>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Способ укладки</div>
              <div class="compare-table__param-value">Механический замок</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Способ укладки</div>
              <div class="compare-table__param-value">Механический замок</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Способ укладки</div>
              <div class="compare-table__param-value">Механический замок</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Способ укладки</div>
              <div class="compare-table__param-value">Механический замок</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Способ укладки</div>
              <div class="compare-table__param-value">Механический замок</div>
            </td>
          </tr>
          <tr>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Тип напольного покрытия</div>
              <div class="compare-table__param-value">SPC ламинат</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Тип напольного покрытия</div>
              <div class="compare-table__param-value">SPC ламинат</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Тип напольного покрытия</div>
              <div class="compare-table__param-value">SPC ламинат</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Тип напольного покрытия</div>
              <div class="compare-table__param-value">SPC ламинат</div>
            </td>
            <td class="compare-table__param">
              <div class="compare-table__param-label">Тип напольного покрытия</div>
              <div class="compare-table__param-value">SPC ламинат</div>
            </td>
          </tr>
        </table>
      </div>
      <button class="compare-table-control compare-table-control--prev js-compare-prev is-disabled"></button>
      <button class="compare-table-control compare-table-control--next js-compare-next is-disabled"></button>
    </div>

  </div>

</div>

<section class="subscribe-section">
  <div class="wrapper">
    <div class="subscribe-section__caption hero-caption">Будь первым</div>
    <div class="subscribe-section__text">
      <p>
        Подпишись и&nbsp;получай важную информацию о&nbsp;новинках, скидках, акциях первым! Никакого спама, обещаем.
      </p>
    </div>
    <form class="subscribe-form" action="/" method="post">
      <input class="inp" type="email" placeholder="E-mail">
      <button class="btn" type="submit"><i class="icon"></i></button>
    </form>
  </div>
</section>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('compare-critical.css')?>
<?php Yii::app()->css->head('vitrine-critical.css')?>
