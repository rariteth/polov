<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var array $_data_
 * @var Product $product
 */
?>
<div class="popup calculator-popup"
     id="calculator-popup"
     data-roll-width="0.53"
     data-roll-height="10.05">
  <button class="popup--close js-close-popup"></button>
  <div class="popup--caption"><span>Расчет количества рулонов</span></div>

  <div class="calculator-popup--sizes">
    <dl class="item item_length">
      <dt>Длина рулона:</dt>
      <dd v-text="ROLL_H + ' м'"></dd>
    </dl>
    <dl class="item item_width">
      <dt>Ширина рулона:</dt>
      <dd v-text="ROLL_W + ' м'"></dd>
    </dl>
  </div>

  <div class="calculator-popup--tabs">
    <div class="calculator-popup--tabs-menu">
      <ul>
        <li v-class="is-active: isRoomCalc">
          <a v-on="click: setTypeOfCalc('room')">
            На комнату
          </a>
        </li>
        <li v-class="is-active: isWallCalc">
          <a v-on="click: setTypeOfCalc('wall')">
            На 1 стену
          </a>
        </li>
      </ul>
    </div>
    <div class="calculator-popup--tab">
      <div class="calc-form">
        <div class="form-row"
             v-if="isRoomCalc">
          <div class="form-field">
            <input type="text" id="calc-1" class="inp"
                   v-model="lengthOfRoom" placeholder="Длина помещения, м">
          </div>
        </div>
        <div class="form-row">
          <div class="form-field">
            <input type="text" id="calc-2" class="inp" v-if="isRoomCalc"
                   v-model="widthOfRoom" placeholder="Ширина помещения, м">
            <input type="text" id="calc-2" class="inp" v-if="isWallCalc"
                   v-model="widthOfRoom" placeholder="Ширина стены, м">
          </div>
        </div>
        <div class="form-row">
          <div class="form-field">
            <input type="text" id="calc-3" class="inp"
                   v-model="heightOfRoom" placeholder="Высота потолка, м">
          </div>
        </div>
        <div class="calculator-popup--result-caption">
          Рекомендуемое количество рулонов
        </div>
        <div class="text-center">
          <input type="text" id="calc-result" class="inp calculator-popup--result" v-model="numberOfRolls" readonly>
        </div>
        <div class="text-center">
          <button type="button" class="calculator-popup--submit-btn"
                  v-on="click: calcPrice">
            Посчитать цену
          </button>
        </div>
        <div class="text-center">
          <p class="s12 m10">
            Результаты расчета носят рекомендательный характер. <br>
            Для более точного расчета звоните
          </p>
          <p class="s20">
            8 800 333-93-38
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  (function() { 'use strict';
    document.addEventListener('DOMContentLoaded', function() {
      var CALC = document.getElementById('calculator-popup');
      var CALC_ATTR_WIDTH = CALC.getAttribute('data-roll-width');
      var CALC_ATTR_HEIGHT = CALC.getAttribute('data-roll-height');

      new Vue({
        el: '#calculator-popup',

        data: {
          ROLL_W: parseFloat(CALC_ATTR_WIDTH.replace(',', '.')),
          ROLL_H: parseFloat(CALC_ATTR_HEIGHT.replace(',', '.')),
          typeOfCalc: 'room',
          lengthOfRoom: '',
          widthOfRoom: '',
          heightOfRoom: ''
        },

        computed: {
          isRoomCalc: function() {
            return this.typeOfCalc === 'room';
          },

          isWallCalc: function() {
            return this.typeOfCalc === 'wall';
          },

          numberOfRolls: function() {
            var l = parseFloat(this.lengthOfRoom.replace(',', '.')) || 1;
            var w = parseFloat(this.widthOfRoom.replace(',', '.')) || 1;
            var h = parseFloat(this.heightOfRoom.replace(',', '.')) || 1;

            var s1 = ((l + w)*2)*h;
            var s2 = w * h;
            var s3 = this.ROLL_W * this.ROLL_H;

            if (this.isRoomCalc) {
              return Math.ceil(s1 / s3);
            }

            else if (this.isWallCalc) {
              return Math.ceil(s2 / s3, 10);
            }
          }
        },

        methods: {
          setTypeOfCalc: function(type) {
            return this.typeOfCalc = type;
          },

          calcPrice: function() {
            $('#number_of_rolls').val(this.numberOfRolls).change();
            $.overlayLoader(false, $('#callback-popup'));
          }
        }
      });
    });
  }());
</script>