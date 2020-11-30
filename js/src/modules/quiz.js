(function() {
  if (!$('#js-quiz-widget').length) return;

  const vm = new Vue({
    el: '#js-quiz-widget',
    data: {
      currentQuestion: 1,
      questionsCounter: 1,
      formSended: false,
    },
    computed: {
      progressPercentStyle() {
        return {
          'width': this.currentQuestion * 100 / this.questionsCounter + '%'
        };
      },
      quizCompleted() {
        return this.currentQuestion > this.questionsCounter;
      }
    },
    methods: {
      prev() {
        if (vm.currentQuestion > 1) {
          vm.currentQuestion -= 1;
        }
        $(window).scrollTo(0, 200);
      },
      next() {
        vm.currentQuestion += 1;
        if (vm.quizCompleted) {
          console.log('submit form here');
        }
        $(window).scrollTo(0, 200);
      },
      reset() {
        vm.currentQuestion = 1;
        vm.formSended = false;
        $(this.$el).find('input[type="radio"], input[type="checkbox"]').each(function() {
          $(this).prop('checked', false).trigger('change');
        });
      },
    },
    mounted() {
      this.questionsCounter = $(this.$el).find('fieldset').length;
      $('.js-quiz-feedback-form').submit(function(e) {
        e.preventDefault();
        vm.formSended = true;
      });
    },
  });
})();
