window.createDynamicStructureDropdownVueApp = function(appId, data, modelName) {
  app = new Vue({
    el: appId,
    data: data,
    computed: {
      rowList: function() {

        var list = this.getElementListAll();

        var rowList = [];
        for (var index in this.elements) {
          var element = this.elements[index];

          if (list[element] == undefined)
            continue;

          var name = modelName + '[' + element + '_id]';

          rowList.push({
            label: this.labelAttributes[element][0],
            name: name,
            element: element,
            id: name.replace('[', '_').replace(']', ''),
            children: list[element],
          });
        }

        return rowList;
      }
    },
    methods: {
      getElementListAll: function() {
        var data = [];
        var arrayIndex = [];
        var arrayIndexDictionary = [];

        for (var key in this.elements) {
          var element = this.elements[key];

          data[element] = this.getElementList(arrayIndex);

          if (this.selectedList[element] == undefined || this.selectedList[element] == '')
            break;

          arrayIndexDictionary.push(element + this.selectedList[element]);
          arrayIndex.push(arrayIndexDictionary.join('_'));
        }

        return data;
      },
      getElementList: function(selectedIndex) {
        var nodeList = [];

        if (selectedIndex.length == 0)
          nodeList = this.tree;
        else {
          var node = this.getByIndex(this.tree, selectedIndex.slice(0));
          nodeList = node['children'];
        }

        data = {};
        for (var index in nodeList) {
          var item = nodeList[index];
          //data[item['id']] = item['text'];
          data[item['id']] = item;
        }

        return data;
      },
      getByIndex(tree, arrayIndex) {

        var index = arrayIndex.shift();
        var element = tree[index];

        if( arrayIndex.length == 0 )
          return element;

        return this.getByIndex(element['children'], arrayIndex);
      },
    }
  });

  return app;
}

      