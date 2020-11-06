<div class="quiz-page">
  <div class="wrapper">
    <section class="quiz-widget" id="js-quiz-widget">
      <div class="quiz-widget__questions-container" v-show="!quizCompleted">
        <h1 class="quiz-page__caption subcaption">
          Поможем подобрать напольное покрытие.<br>
          Вы потратите не&nbsp;более <span class="orange">1&nbsp;минуты</span> на&nbsp;тест!
        </h1>
        <div class="quiz-widget__container">
          <div class="quiz-widget__content">
            <form class="quiz-widget__form" action="/" method="post">
              <fieldset class="quiz-widget__page" v-show="currentQuestion == 1">
                <div class="quiz-widget__question">
                  Для какого типа помещения вы&nbsp;выбираете покрытие?
                </div>
                <div class="quiz-widget__variants">
                  <div class="radio-item">
                    <label class="radio js-radio">Дом<input type="radio" name="question-1"></label>
                  </div>
                  <div class="radio-item">
                    <label class="radio js-radio">Квартира<input type="radio" name="question-1"></label>
                  </div>
                  <div class="radio-item">
                    <label class="radio js-radio">Коммерческое помещение/офис<input type="radio" name="question-1"></label>
                  </div>
                  <div class="radio-item">
                    <label class="radio js-radio">Отдельное помещение<input type="radio" name="question-1"></label>
                  </div>
                </div>
              </fieldset>
              <fieldset class="quiz-widget__page" style="display: none" v-show="currentQuestion == 2">
                <div class="quiz-widget__question">
                  Отдельное помещение
                </div>
                <div class="quiz-widget__variants">
                  <div class="radio-item">
                    <label class="radio js-radio">Гостиная<input type="radio" name="question-2"></label>
                  </div>
                  <div class="radio-item">
                    <label class="radio js-radio">Кухня<input type="radio" name="question-2"></label>
                  </div>
                  <div class="radio-item">
                    <label class="radio js-radio">Прихожая<input type="radio" name="question-2"></label>
                  </div>
                  <div class="radio-item">
                    <label class="radio js-radio">Ванная комната /туалет<input type="radio" name="question-2"></label>
                  </div>
                  <div class="radio-item">
                    <label class="radio js-radio">Балкон<input type="radio" name="question-2"></label>
                  </div>
                  <div class="radio-item">
                    <label class="radio js-radio">Терраса<input type="radio" name="question-2"></label>
                  </div>
                </div>
              </fieldset>
              <fieldset class="quiz-widget__page" style="display: none" v-show="currentQuestion == 3">
                <div class="quiz-widget__question">
                  У&nbsp;вас будет теплый пол?
                </div>
                <div class="quiz-widget__variants">
                  <div class="radio-item">
                    <label class="radio js-radio">Да<input type="radio" name="question-3"></label>
                  </div>
                  <div class="radio-item">
                    <label class="radio js-radio">Нет<input type="radio" name="question-3"></label>
                  </div>
                  <div class="radio-item">
                    <label class="radio js-radio">Пока не знаю<input type="radio" name="question-3"></label>
                  </div>
                </div>
              </fieldset>
              <fieldset class="quiz-widget__page" style="display: none" v-show="currentQuestion == 4">
                <div class="quiz-widget__question">
                  На&nbsp;какой бюджет вы&nbsp;рассчитываете?
                </div>
                <div class="quiz-widget__variants">
                  <div class="radio-item">
                    <label class="radio js-radio">До 2000 руб/м2<input type="radio" name="question-4"></label>
                  </div>
                  <div class="radio-item">
                    <label class="radio js-radio">От 2 до 3 тыс руб/м2<input type="radio" name="question-4"></label>
                  </div>
                  <div class="radio-item">
                    <label class="radio js-radio">От 3 тыс руб/м2 и выше<input type="radio" name="question-4"></label>
                  </div>
                  <div class="radio-item">
                    <label class="radio js-radio">Не готов сейчас ответить<input type="radio" name="question-4"></label>
                  </div>
                </div>
              </fieldset>
              <fieldset class="quiz-widget__page" style="display: none" v-show="currentQuestion == 5">
                <div class="quiz-widget__question">
                  Какой дизайн напольного покрытия вам ближе:
                </div>
                <div class="quiz-widget__variants quiz-widget__variants--images">
                  <div class="radio-item">
                    <label class="item radio js-radio">
                      <div class="item__image">
                        <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/type-1.svg'); ?>
                      </div>
                      <div class="item__label">
                        Классическое дерево
                      </div>
                      <input type="radio" name="question-5">
                    </label>
                  </div>
                  <div class="radio-item">
                    <label class="item radio js-radio">
                      <div class="item__image">
                        <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/type-2.svg'); ?>
                      </div>
                      <div class="item__label">
                        Состаренное дерево
                      </div>
                      <input type="radio" name="question-5">
                    </label>
                  </div>
                  <div class="radio-item">
                    <label class="item radio js-radio">
                      <div class="item__image">
                        <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/type-3.svg'); ?>
                      </div>
                      <div class="item__label">
                        Под паркет<br> (ёлочка, модуль)
                      </div>
                      <input type="radio" name="question-5">
                    </label>
                  </div>
                  <div class="radio-item">
                    <label class="item radio js-radio">
                      <div class="item__image">
                        <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/type-4.svg'); ?>
                      </div>
                      <div class="item__label">
                        Камень/Плитка
                      </div>
                      <input type="radio" name="question-5">
                    </label>
                  </div>
                  <div class="radio-item">
                    <label class="item radio js-radio">
                      <div class="item__image">
                        <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/type-5.svg'); ?>
                      </div>
                      <div class="item__label">
                        Натуральная пробка
                      </div>
                      <input type="radio" name="question-5">
                    </label>
                  </div>
                  <div class="radio-item">
                    <label class="item radio js-radio">
                      <div class="item__image">
                        <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/type-6.svg'); ?>
                      </div>
                      <div class="item__label">
                        Ковровое покрытие
                      </div>
                      <input type="radio" name="question-5">
                    </label>
                  </div>
                  <div class="radio-item">
                    <label class="item radio js-radio">
                      <div class="item__image">
                        <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/type-7.svg'); ?>
                      </div>
                      <div class="item__label">
                        Ничего из&nbsp;перечисленного&nbsp;/<br>
                        Не&nbsp;знаю
                      </div>
                      <input type="radio" name="question-5">
                    </label>
                  </div>
                </div>
              </fieldset>
              <fieldset class="quiz-widget__page" style="display: none" v-show="currentQuestion == 6">
                <div class="quiz-widget__question">
                  Какой цвет напольного покрытия вам нравится больше?
                </div>
                <div class="quiz-widget__variants quiz-widget__variants--images quiz-widget__variants--colors">
                  <div class="radio-item">
                    <label class="item radio js-radio">
                      <div class="item__image">
                        <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/color-1.svg'); ?>
                      </div>
                      <div class="item__label">
                        Светлый/Белый
                      </div>
                      <input type="radio" name="question-6">
                    </label>
                  </div>
                  <div class="radio-item">
                    <label class="item radio js-radio">
                      <div class="item__image">
                        <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/color-2.svg'); ?>
                      </div>
                      <div class="item__label">
                        Бежевый/Кремовый
                      </div>
                      <input type="radio" name="question-6">
                    </label>
                  </div>
                  <div class="radio-item">
                    <label class="item radio js-radio">
                      <div class="item__image">
                        <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/color-3.svg'); ?>
                      </div>
                      <div class="item__label">
                        Коричневые оттенки
                      </div>
                      <input type="radio" name="question-6">
                    </label>
                  </div>
                  <div class="radio-item">
                    <label class="item radio js-radio">
                      <div class="item__image">
                        <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/color-4.svg'); ?>
                      </div>
                      <div class="item__label">
                        Серый
                      </div>
                      <input type="radio" name="question-6">
                    </label>
                  </div>
                  <div class="radio-item">
                    <label class="item radio js-radio">
                      <div class="item__image">
                        <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/color-5.svg'); ?>
                      </div>
                      <div class="item__label">
                        Тёмный
                      </div>
                      <input type="radio" name="question-6">
                    </label>
                  </div>
                  <div class="radio-item">
                    <label class="item radio js-radio">
                      <div class="item__image">
                        <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/color-6.svg'); ?>
                      </div>
                      <div class="item__label">
                        Цветной
                      </div>
                      <input type="radio" name="question-6">
                    </label>
                  </div>
                </div>
              </fieldset>
            </form>
          </div>
          <div class="quiz-widget__footer">
            <div class="quiz-widget__progress">
              <div class="quiz-widget__progressbar" v-bind:style="progressPercentStyle"></div>
            </div>
            <button class="quiz-widget__next" @click="next()">Далее<i class="icon"></i></button>
          </div>
        </div>
      </div>
      <div class="quiz-widget__results" v-show="quizCompleted" style="display: none">
        <div class="quiz-widget__results-form-container">
          <div class="subcaption">Не&nbsp;нашли ничего подходящего?</div>
          <div class="quiz-widget__results-text">
            Заполните форму!<br>
            Мы&nbsp;перезвоним вам и&nbsp;сделаем более индивидуальную подборку.<br>
            Рассчитаем полный бюджет проекта с&nbsp;учетом доставки. доставки.
          </div>
          <form class="form one-column-form" action="/" method="post">
            <div class="form-row">
              <div class="form-label">
                <label>Имя*</label>
              </div>
              <div class="form-field">
                <input class="inp" type="text">
              </div>
            </div>
            <div class="form-row">
              <div class="form-label">
                <label>Телефон*</label>
              </div>
              <div class="form-field">
                <input class="inp" type="tel">
              </div>
            </div>
            <div class="form-row">
              <div class="form-label">
                <label>E-mail*</label>
              </div>
              <div class="form-field">
                <input class="inp" type="email">
              </div>
            </div>
            <div class="form-submit">
              <input class="submit-button" type="submit" value="Отправить">
            </div>
          </form>
        </div>
        <div class="subcaption">Мы&nbsp;думаем, вам могут понравиться вот эти товары</div>
        <div class="vitrine">
          <?php for ($i = 0; $i < 4; $i++) {?>
            <div class="product">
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
              <div class="product__description">
                122x12, (400-1200)мм, Мербау, Однополосный, Лак, Смешанная, 122x12, (400-1200)мм, Мербау,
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
          <?php } ?>
        </div>
      </div>
    </section>
  </div>
</div>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('quiz-critical.css')?>

<?php // Критические стили для общих блоков, используемые на текущей странице как некритические ?>
<?php echo Yii::app()->css->link('vitrine-critical.css')?>
