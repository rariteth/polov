<div class="bookmarks-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="bookmarks-page--caption">
    <h1 class="h1"><?php echo Yii::app()->meta->setHeader('Закладки (10 артикулов)')?></h1>
  </div>

  <div class="bookmarks-page--content">
    <div class="wrapper">
      <div class="bookmarks-page--controls">
        <a class="bookmarkd-page--form-link js-scroll-to" data-offset="-10" href="#bookmarks-form-section">Отправить менеджеру</a>
        <a class="bookmarks-page--clear-button" href=""><i class="icon"></i>Удалить все закладки</a>
      </div>
      <div class="bookmarks-vitrine">
        <?php for ($i = 1; $i <= 7; $i++) { ?>
          <div class="product">
            <div class="product--image">
              <a href="">
                <img src="/f/product/pre_882cb62a4470de9dacd596e3ec833792.jpg" alt="" />
              </a>
              <button class="product--remove"></button>
            </div>
            <div class="product--controls">
              <label class="product--check js-checkbox">
                <input type="checkbox" checked />
              </label>
              <div class="spinner js-spinner">
                <button class="spinner-down js-spinner-down">–</button>
                <input class="inp" type="text" value="1" />
                <button class="spinner-up js-spinner-up">+</button>
                <div class="spinner-unit">рулонов</div>
              </div>
            </div>
            <table class="product--params">
              <tr>
                <th>Артикул:</th>
                <td>219106</td>
              </tr>
              <tr>
                <th>Коллекция:</th>
                <td>Christian Fischbacher</td>
              </tr>
              <tr>
                <th>Фабрика:</th>
                <td>Christian Fischbacher</td>
              </tr>
              <tr>
                <th>Размер:</th>
                <td>10.05 м. х 0.52 м.</td>
              </tr>
              <tr>
                <th>Раппорт:</th>
                <td></td>
              </tr>
              <tr>
                <th>Рекоменд. цена:</th>
                <td>21 560 <span class="currency">₽</span></td>
              </tr>
            </table>
            <textarea class="textarea product--comment" rows="4" placeholder='Комментарий, например: "Для детской"'>Распродажа, 12 рул.</textarea>
            <a class="product--buy-btn" href="">Купить</a>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>

  <div id="bookmarks-form-section">
    <div class="bookmarks-page--caption">
      <div class="h1">Запрос менеджеру</div>
    </div>

    <div class="wrapper">
      <div class="bookmarks-page--form-container">
        <form class="form one-column-form bookmarks-form" action="/" method="post">
          <div class="form-row">
            <div class="form-field">
              <input class="inp" type="text" placeholder="Ваше имя*" />
            </div>
          </div>
          <div class="form-row">
            <div class="form-field">
              <input class="inp" type="tel" placeholder="Номер телефона*" />
            </div>
          </div>
          <div class="form-row">
            <div class="form-field">
              <input class="inp" type="email" placeholder="Email" />
            </div>
          </div>
          <div class="form-row">
            <div class="form-field">
              <input class="inp" type="text" placeholder="Город" />
            </div>
          </div>
          <div class="form-row">
            <div class="form-field">
              <textarea class="textarea" rows="4" placeholder="Любая дополнительная информация, которую Вы готовы нам сообщить"></textarea>
            </div>
          </div>
          <div class="form-submit">
            <button class="submit-button"><span>Отправить запрос по&nbsp;отмеченным артикулам менеджеру</span></button>
          </div>
        </form>

        <div class="bookmarks-page--form-description">
          <span>
            Отправьте запрос<br>
            и получите дополнительную скидку!
          </span>
          Наши менеджеры оперативно сообщат о&nbsp;наличии, условия, сроки доставки в Ваш город и индивидуальное предложение, в зависимости от суммы заказа.
        </div>
      </div>
    </div>
  </div>
</div>
