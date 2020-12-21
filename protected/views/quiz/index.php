<?php
/**
 * @var QuizController $this
 */
?>
<script language="JavaScript">
  window.quizData = {
    questions:
    [
      {
        id: 1,
        parameter: 23,
        type: 'radio', //'checkbox'
        images: false,
        question: "Для какого типа помещения вы&nbsp;выбираете покрытие?",
        answers: [
          {
            id: 1,
            variant: 34,
            text: "Дом",
            image: ""
          },
          {
            id: 2,
            text: "Квартира",
            image: ""
          },
          {
            id: 3,
            text: "Коммерческое помещение/офис",
            image: ""
          },
          {
            id: 4,
            text: "Отдельное помещение",
            image: ""
          }
        ]
      },
      {
        id: 2,
        type: 'radio',
        images: true,
        cssClass: 'quiz-widget__variants--colors',
        question: "Для какого типа помещения вы&nbsp;выбираете покрытие?",
        answers: [
          {
            id: 1,
            text: "Дом 2",
            image: '<?php echo base64_encode(svg('/i/color-6.svg'))?>'
          },
          {
            id: 2,
            text: "Квартира 3",
            image: '<?php echo base64_encode(svg('/i/color-6.svg'))?>'
          }
        ]
      },
    ]
  };
</script>

<div class="quiz-page">
  <div class="wrapper">
    <section class="quiz-widget" id="js-quiz-widget" >
      <div class="quiz-widget__questions-container" v-show="!quizCompleted" v-bind:class="{ wide: currentQuestion == 7 }">
        <h1 class="quiz-page__caption subcaption" v-show="currentQuestion != 7">
          Поможем подобрать напольное покрытие.<br>
          Вы потратите не&nbsp;более <span class="orange">1&nbsp;минуты</span> на&nbsp;тест!
        </h1>
        <div class="quiz-page__caption subcaption" v-show="currentQuestion == 7">
          Выберите один или несколько вариантов покрытия<br><br>
        </div>
        <div class="quiz-widget__container">
          <div class="quiz-widget__content">
            <form class="quiz-widget__form" action="/" method="post">
              <fieldset v-for="(item, index) in quiz.questions" class="quiz-widget__page" v-bind:data-index="item.id" v-show="currentQuestion == item.id">
                <div class="quiz-widget__question" v-html="item.question"></div>
                <div v-bind:class="answerClass('quiz-widget__variants', item)">
                  <div v-for="answerItem in item.answers" class="radio-item">

                    <label class="radio js-radio" v-show="answerItem.image == ''">
                      {{answerItem.text}}
                      <!--<input type="radio" v-bind:name="'question-'+item.id" v-bind:value="item.question+': '+answerItem.text">-->
                      <input type="radio" v-bind:name="item.id" v-bind:value="answerItem.id">
                    </label>

                    <label class="item radio js-radio" v-show="answerItem.image != ''">
                      <div class="item__image" v-html="decodeBase64(answerItem.image)"></div>
                      <div class="item__label">
                        {{answerItem.text}}
                      </div>
                      <input type="radio" v-bind:name="item.id" v-bind:value="answerItem.id">
                    </label>

                  </div>
                </div>
              </fieldset>

<!--              <fieldset class="quiz-widget__page" v-show="currentQuestion == 1">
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
                        <?php /*echo file_get_contents(dirname(__DIR__, 3) . '/i/type-1.svg'); */?>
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
                        <?php /*echo file_get_contents(dirname(__DIR__, 3) . '/i/type-2.svg'); */?>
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
                        <?php /*echo file_get_contents(dirname(__DIR__, 3) . '/i/type-3.svg'); */?>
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
                        <?php /*echo file_get_contents(dirname(__DIR__, 3) . '/i/type-4.svg'); */?>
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
                        <?php /*echo file_get_contents(dirname(__DIR__, 3) . '/i/type-5.svg'); */?>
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
                        <?php /*echo file_get_contents(dirname(__DIR__, 3) . '/i/type-6.svg'); */?>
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
                        <?php /*echo file_get_contents(dirname(__DIR__, 3) . '/i/type-7.svg'); */?>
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
                        <?php /*echo file_get_contents(dirname(__DIR__, 3) . '/i/color-1.svg'); */?>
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
                        <?php /*echo file_get_contents(dirname(__DIR__, 3) . '/i/color-2.svg'); */?>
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
                        <?php /*echo file_get_contents(dirname(__DIR__, 3) . '/i/color-3.svg'); */?>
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
                        <?php /*echo file_get_contents(dirname(__DIR__, 3) . '/i/color-4.svg'); */?>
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
                        <?php /*echo file_get_contents(dirname(__DIR__, 3) . '/i/color-5.svg'); */?>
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
                        <?php /*echo file_get_contents(dirname(__DIR__, 3) . '/i/color-6.svg'); */?>
                      </div>
                      <div class="item__label">
                        Цветной
                      </div>
                      <input type="radio" name="question-6">
                    </label>
                  </div>
                </div>
              </fieldset>-->
              <fieldset class="quiz-widget__page" style="display: none" v-show="currentQuestion == questionsCounter+1">
                <div class="quiz-widget__vitrine js-scrollbar">
                  <div class="vitrine vitrine--compact">
                    <?php for ($i = 0; $i < 10; $i++) {?>
                      <label class="product checkbox js-checkbox">
                        <div class="product__image">
                          <img src="/f/product-<?php echo ($i % 4 + 1)?>.jpg" alt="">
                        </div>
                        <div class="product__name">
                          SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора
                        </div>
                        <div class="product__footer">
                          <div class="product__price">
                            <div class="old-price">2 999 руб.</div>
                            <div class="price">1 999 руб.</div>
                          </div>
                          <div class="product__unit">
                            /м&sup2;
                          </div>
                        </div>
                        <input type="checkbox">
                      </label>
                    <?php } ?>
                  </div>
                </div>
              </fieldset>
            </form>
          </div>
          <div class="quiz-widget__footer">
            <div class="quiz-widget__progress">
              <div class="quiz-widget__progressbar" v-bind:style="progressPercentStyle"></div>
            </div>
            <button class="quiz-widget__prev" @click="prev()" v-show="currentQuestion != 1" v-bind:class="{ visible : currentQuestion != 1 }" style="display: none"><i class="icon"></i></button>
            <button class="quiz-widget__next" @click="next()">Далее<i class="icon"></i></button>
          </div>
        </div>
      </div>
      <div class="quiz-widget__results" v-show="quizCompleted && !formSended" style="display: none">
        <div class="quiz-widget__results-form-container">
          <div class="subcaption">Не&nbsp;нашли ничего подходящего?</div>
          <div class="quiz-widget__results-text">
            Заполните форму!<br>
            Мы&nbsp;перезвоним вам и&nbsp;сделаем более индивидуальную подборку.<br>
            Рассчитаем полный бюджет проекта с&nbsp;учетом доставки. доставки.
          </div>

          <?php echo $this->getQuizForm()->render();?>
        </div>
      </div>
      <div class="quiz-widget__results" v-show="formSended" style="display: none">
        <div class="quiz-widget__results-form-container">
          <div class="subcaption">Вы&nbsp;прошли всё до&nbsp;конца</div>
          <div class="quiz-widget__results-text">
            <p>
              Заполните форму!<br>
              Мы&nbsp;перезвоним вам и&nbsp;сделаем более индивидуальную подборку.<br>
              Рассчитаем полный бюджет проекта с&nbsp;учетом доставки. доставки.
            </p>
            <p>
              Заполните форму!<br>
              Мы&nbsp;перезвоним вам и&nbsp;сделаем более индивидуальную подборку.<br>
              Рассчитаем полный бюджет проекта с&nbsp;учетом доставки. доставки.
            </p>
            <p>&nbsp;</p>
            <p>
              <button class="quiz-widget__reset-button" @click="reset()">Пройти заново</button>
            </p>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('quiz-critical.css')?>

<?php // Критические стили для общих блоков, используемые на текущей странице как некритические ?>
<?php echo Yii::app()->css->link('vitrine-critical.css')?>
