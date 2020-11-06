(function() {
  if (!$('#js-quiz-widget').length) return;

  const vm = new Vue({
    el: '#js-quiz-widget',
    data: {
      currentQuestion: 1,
      questionsCounter: 1,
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
      next() {
        vm.currentQuestion += 1;
        if (vm.quizCompleted) {
          console.log('submit form here');
        }
      },
    },
    mounted() {
      this.questionsCounter = $(this.$el).find('fieldset').length;
    },
  });
})();
