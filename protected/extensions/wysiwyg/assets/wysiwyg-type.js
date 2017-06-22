/**
 * Created by dev on 21.06.17.
 */
if( typeof(argilla) === "undefined" ) {
  argilla = function(){return this;};
}
if( typeof(argilla.backend) === "undefined" ) {
  argilla.backend = function() {return this};
}

argilla.backend.wysiwyg = function() {return this};
argilla.backend.wysiwyg.options = {};
argilla.backend.wysiwyg.url = '';

argilla.backend.wysiwyg.init = function(id, ckEditorOptions) {

  argilla.backend.wysiwyg.options[id] = ckEditorOptions;

  var type = $('#' + id).data('type');

  switch (type) {
    case 'ckEditor':
      argilla.backend.wysiwyg.createCKEditor(id, argilla.backend.wysiwyg.options[id]);
    break;

    case 'markitup':
      argilla.backend.wysiwyg.createMarkitup(id);
    break;
  }

  argilla.backend.wysiwyg._createButton(id);
  argilla.backend.wysiwyg._attachEventHandlers();
};

argilla.backend.wysiwyg.createCKEditor = function(id, ckEditorOptions) {
  CKEDITOR.replace(id, ckEditorOptions);
};

argilla.backend.wysiwyg.removeCKEditor = function(id) {
  var ck = CKEDITOR.instances[id];
  if(ck)
    ck.destroy();
    ck = null;
};

argilla.backend.wysiwyg.createMarkitup = function(id) {
  $('#' + id).markItUp(mySettings);
};

argilla.backend.wysiwyg.removeMarkitup = function(id) {
  var element = $('#' + id);
  if(element.hasClass('markItUpEditor'))
    element.markItUpRemove();
};

argilla.backend.wysiwyg._attachEventHandlers = function() {
  $('body').on('click', '.editor-type', function(e) {
    e.preventDefault();
    var id = $(this).closest('div.dropdown').data('target');
    var type = $(this).data('type');

    $.post(argilla.backend.wysiwyg.url, {url : window.location.pathname, id : id, type : type});

    switch (type)
    {
      case 'textArea':
        argilla.backend.wysiwyg.removeCKEditor(id);
        argilla.backend.wysiwyg.removeMarkitup(id);
      break;

      case 'ckEditor':
        argilla.backend.wysiwyg.removeCKEditor(id);
        argilla.backend.wysiwyg.removeMarkitup(id);
        argilla.backend.wysiwyg.createCKEditor(id, argilla.backend.wysiwyg.options[id]);
      break;

      case 'markitup':
        argilla.backend.wysiwyg.removeCKEditor(id);
        argilla.backend.wysiwyg.removeMarkitup(id);
        argilla.backend.wysiwyg.createMarkitup(id);
      break;
    }
  });
};

argilla.backend.wysiwyg._createButton = function(id) {

  var data = $('<div class="dropdown pull-right" data-target="' + id + '">');
  data.append('<img class="dropdown-toggle" data-toggle="dropdown"  src="data:image/svg+xml;utf8;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iaXNvLTg4NTktMSI/Pgo8IS0tIEdlbmVyYXRvcjogQWRvYmUgSWxsdXN0cmF0b3IgMTYuMC4wLCBTVkcgRXhwb3J0IFBsdWctSW4gLiBTVkcgVmVyc2lvbjogNi4wMCBCdWlsZCAwKSAgLS0+CjwhRE9DVFlQRSBzdmcgUFVCTElDICItLy9XM0MvL0RURCBTVkcgMS4xLy9FTiIgImh0dHA6Ly93d3cudzMub3JnL0dyYXBoaWNzL1NWRy8xLjEvRFREL3N2ZzExLmR0ZCI+CjxzdmcgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4bWxuczp4bGluaz0iaHR0cDovL3d3dy53My5vcmcvMTk5OS94bGluayIgdmVyc2lvbj0iMS4xIiBpZD0iQ2FwYV8xIiB4PSIwcHgiIHk9IjBweCIgd2lkdGg9IjE2cHgiIGhlaWdodD0iMTZweCIgdmlld0JveD0iMCAwIDYxMiA2MTIiIHN0eWxlPSJlbmFibGUtYmFja2dyb3VuZDpuZXcgMCAwIDYxMiA2MTI7IiB4bWw6c3BhY2U9InByZXNlcnZlIj4KPGc+Cgk8Zz4KCQk8cGF0aCBkPSJNMzQyLjk4Miw2MTJoLTczLjk3NWMtMTQuNzc1LDAtMjcuMDExLTExLjA3My0yOC40NjctMjUuNzQ3bC03LjU4NC00NS40NDZjLTE0LjI0OS00LjQzLTI4LjA5My0xMC4xODQtNDEuMzItMTcuMTQxICAgIGwtMzguMDY0LDI3LjE4M2MtNC41NTEsMy43NzItMTAuOTgyLDYuMDc3LTE3LjU3Niw2LjA3N2MtNy42NDYsMC0xNC44MjUtMi45ODItMjAuMjM2LTguMzkzbC01Mi4zMDMtNTIuMzA0ICAgIGMtMTAuNDQ2LTEwLjQ0Ni0xMS4yNTUtMjYuOTMtMS45MDEtMzguMzU3bDI2Ljc3OC0zNy41MDhjLTYuOTc4LTEzLjI0Ny0xMi43MjItMjcuMTAyLTE3LjE0MS00MS4zMTFsLTQ2LjExNC03LjY5NSAgICBDMTEuMDgzLDM3MC4wMTQsMCwzNTcuNzc3LDAsMzQyLjk4MnYtNzMuOTY0YzAtMTQuNzc1LDExLjA3My0yNy4wMTEsMjUuNzQ3LTI4LjQ3OGw0NS40NDYtNy42MDUgICAgYzQuNDM5LTE0LjI2OSwxMC4xOTMtMjguMTEzLDE3LjEzMS00MS4zbC0yNy4xNzMtMzguMDY0QzUyLjE5MSwxNDIuNyw1MywxMjYuMjE3LDYzLjQ1NywxMTUuNzhsNTIuMzEzLTUyLjMyMyAgICBjMTAuMDgzLTEwLjA2MiwyNy4zNDUtMTAuOTAxLDM4LjMyNy0xLjkyMWwzNy41NTksMjYuNzg5YzEzLjE3Ny02Ljk0NywyNy4wMjEtMTIuNjkxLDQxLjMtMTcuMTMxbDcuNjc1LTQ2LjEwNCAgICBDMjQxLjk5NywxMS4wNzMsMjU0LjI0MywwLDI2OS4wMTgsMGg3My45NzRjMTQuNzU1LDAsMjYuOTkxLDExLjA2MywyOC40NzgsMjUuNzI3bDcuNTk1LDQ1LjQ2NyAgICBjMTQuMjU5LDQuNDM5LDI4LjEwMywxMC4xODQsNDEuMjksMTcuMTMxbDM4LjA3NC0yNy4xODNjNC41NDEtMy43NjIsMTAuOTczLTYuMDU4LDE3LjU2NS02LjA1OCAgICBjNy42NDYsMCwxNC44MjUsMi45NzMsMjAuMjI2LDguMzczbDUyLjMwMyw1Mi4zMjNjMTAuNDM3LDEwLjQwNiwxMS4yNzUsMjYuODc5LDEuOTQxLDM4LjMxN2wtMjYuNzg4LDM3LjUzOSAgICBjNi45NTcsMTMuMTg3LDEyLjY5MSwyNy4wMzEsMTcuMTMxLDQxLjNsNDYuMTE0LDcuNjk2QzYwMC45MzcsMjQyLjAwNyw2MTIsMjU0LjI0Myw2MTIsMjY5LjAxOHY3My45NjQgICAgYzAsMTQuNzk1LTExLjA3MywyNy4wMjEtMjUuNzY4LDI4LjQ0NmwtNDUuNDI2LDcuNTk1Yy00LjQzOSwxNC4yNzktMTAuMTg0LDI4LjEzNC0xNy4xMzEsNDEuMzJsMjcuMTgzLDM4LjA1NSAgICBjOC45NSwxMC45MTEsOC4xMSwyNy40MDUtMi4zNDYsMzcuODIxbC01Mi4yOTMsNTIuMjkzYy0xMC4wNDIsMTAuMDUyLTI3LjM0NSwxMC45NDEtMzguMzU3LDEuOTExbC0zNy41MDgtMjYuNzY5ICAgIGMtMTMuMjI4LDYuOTY4LTI3LjA3MSwxMi43MjItNDEuMjksMTcuMTQybC03LjcwNiw0Ni4xMjRDMzY5Ljk4Myw2MDAuOTI3LDM1Ny43NDcsNjEyLDM0Mi45ODIsNjEyeiBNMTkwLjkwNyw1MDEuNjQxICAgIGMxLjY5OSwwLDMuNDA4LDAuNDI0LDQuOTQ1LDEuMjk0YzE1LjQxMiw4LjYzNywzMS44MTQsMTUuNDQyLDQ4Ljc5NCwyMC4yNDVjMy43NjIsMS4wNjIsNi41NzMsNC4yMDcsNy4yMiw4LjA3bDguNzA3LDUyLjM0NCAgICBjMC41MDYsNC44NzQsNC4xNzcsOC4xODEsOC40MzQsOC4xODFoNzMuOTc1YzQuMjU3LDAsNy45MTgtMy4yOTcsOC4zMzMtNy41MTRsOC44MjgtNTMuMDExYzAuNjM3LTMuODUzLDMuNDU4LTYuOTk4LDcuMjIxLTguMDYgICAgYzE2LjkzOC00Ljc5NCwzMy4zNDEtMTEuNiw0OC43NjMtMjAuMjQ2YzMuNDA4LTEuOTIxLDcuNjM2LTEuNjg4LDEwLjgyMSwwLjU5N2w0My4xOSwzMC44NTRjNC4zNTksMy41MDksOC43OTksMi43OCwxMS43NTEtMC4xNjIgICAgbDUyLjMxMy01Mi4zMTNjMy4wNzQtMy4wNjMsMy4zMTYtNy44ODgsMC41ODYtMTEuMjM0bC0zMS4yNjgtNDMuNzE4Yy0yLjI4Ni0zLjE4Ni0yLjUwOC03LjQwMi0wLjU5Ny0xMC44MyAgICBjOC42MzYtMTUuMzUyLDE1LjQzMi0zMS43NTQsMjAuMjI2LTQ4Ljc2NGMxLjA2Mi0zLjc3Miw0LjIwNi02LjU4Myw4LjA3OS03LjIzbDUyLjM1NC04LjcyOGM0Ljg3NS0wLjUwNiw4LjE4Mi00LjE1Niw4LjE4Mi04LjQxNCAgICB2LTczLjk2NGMwLTQuMjU3LTMuMjk3LTcuOTI4LTcuNTE0LTguMzQzbC01My4wMTEtOC44MThjLTMuODczLTAuNjQ3LTcuMDA5LTMuNDU4LTguMDgtNy4yMyAgICBjLTQuNzk0LTE3LjAxLTExLjYtMzMuNDEzLTIwLjIyNi00OC43NDNjLTEuOTExLTMuNDI5LTEuNjg4LTcuNjQ2LDAuNTk3LTEwLjgzMWwzMC44NzQtNDMuMjExICAgIGMzLjEyNS0zLjg2MywyLjg3Mi04LjY3Ny0wLjE4Mi0xMS43MzFMNDgxLjkxLDc3Ljc5N2MtMi45NDItMi45NDMtOC4wMDktMy4xOTUtMTEuMjA1LTAuNTc2bC00My43NDcsMzEuMjc4ICAgIGMtMy4xODYsMi4yODYtNy40MTMsMi41MDgtMTAuODIsMC41OTdjLTE1LjM2MS04LjYyNi0zMS43NjUtMTUuNDMyLTQ4Ljc2NC0yMC4yNDZjLTMuNzYyLTEuMDUyLTYuNTczLTQuMjA3LTcuMjIxLTguMDcgICAgbC04LjcxNy01Mi4zNDNjLTAuNTM2LTQuOTc2LTQuMTI2LTguMjExLTguNDU0LTguMjExaC03My45NzVjLTQuMzM4LDAtNy45MTgsMy4yMjYtOC4zNDMsNy41MTRsLTguNzk4LDUzICAgIGMtMC42MzcsMy44NjMtMy40NTgsNy4wMDgtNy4yMiw4LjA3Yy0xNy4wMyw0LjgyNC0zMy40MzMsMTEuNjItNDguNzUzLDIwLjI0NmMtMy40MzgsMS45MTItNy42NTUsMS42ODktMTAuODMxLTAuNTk3ICAgIGwtNDMuMjMyLTMwLjg3NGMtNC4zNDktMy40NzktOC44MDgtMi43ODEtMTEuNzUxLDAuMTgyTDc3Ljc2NywxMzAuMDhjLTMuMDU0LDMuMDU0LTMuMjg3LDcuODY4LTAuNTU2LDExLjE5NWwzMS4yNTgsNDMuNzU4ICAgIGMyLjI4NiwzLjE5NSwyLjUwOCw3LjQxMiwwLjU5NywxMC44MzFjLTguNjE2LDE1LjMzMS0xNS40MjIsMzEuNzMzLTIwLjI0Niw0OC43NTNjLTEuMDUyLDMuNzYyLTQuMjA3LDYuNTc0LTguMDcsNy4yMjEgICAgbC01Mi4zNDMsOC43MjdjLTQuOTU2LDAuNTI2LTguMTgxLDQuMTE2LTguMTgxLDguNDU1djczLjk2NGMwLDQuMzI4LDMuMjE2LDcuOTA4LDcuNDkzLDguMzIybDUzLjAyMSw4LjgxOCAgICBjMy44NjMsMC42MzgsNy4wMDgsMy40NTksOC4wNyw3LjIzYzQuNzgzLDE2LjkxOSwxMS41ODksMzMuMzMyLDIwLjI0Niw0OC43ODRjMS45MTIsMy40MTgsMS42ODksNy42MjUtMC41OTcsMTAuODExICAgIEw3Ny42MDUsNDcwLjE0Yy0zLjE1NSwzLjg4My0yLjkxMyw4LjY5NiwwLjE1MSwxMS43NjFsNTIuMzEzLDUyLjMwM2MyLjk3MywyLjk2Myw4LjAyLDMuMjI2LDExLjIwNSwwLjU3Nmw0My43NDgtMzEuMjU4ICAgIEMxODYuNzgxLDUwMi4yNzcsMTg4Ljg0NCw1MDEuNjQxLDE5MC45MDcsNTAxLjY0MXogTTMwNi4wMSw0MjcuMDQ5Yy02Ni43NjQsMC0xMjEuMDc5LTU0LjMwNS0xMjEuMDc5LTEyMS4wNTkgICAgYzAtNjYuNzY0LDU0LjMxNS0xMjEuMDc5LDEyMS4wNzktMTIxLjA3OWM2Ni43NjUsMCwxMjEuMDY5LDU0LjMxNSwxMjEuMDY5LDEyMS4wNzkgICAgQzQyNy4wNjksMzcyLjczMywzNzIuNzY0LDQyNy4wNDksMzA2LjAxLDQyNy4wNDl6IE0zMDYuMDEsMjA1LjEzNmMtNTUuNjA5LDAtMTAwLjg1NCw0NS4yNDUtMTAwLjg1NCwxMDAuODU0ICAgIGMwLDU1LjYsNDUuMjQ0LDEwMC44MzMsMTAwLjg1NCwxMDAuODMzYzU1LjYsMCwxMDAuODQ0LTQ1LjIzMywxMDAuODQ0LTEwMC44MzNDNDA2Ljg0NCwyNTAuMzgsMzYxLjYwOSwyMDUuMTM2LDMwNi4wMSwyMDUuMTM2eiIgZmlsbD0iIzAwNkRGMCIvPgoJPC9nPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+Cjwvc3ZnPgo=" style="cursor: pointer; margin: 3px;"/>');

  var ul =  $('<ul class="dropdown-menu" role="menu" aria-labelledby="dLabel">');
  ul.append('<li><a href="#" class="editor-type" data-type="ckEditor">CKEditor</a></li>');
  ul.append('<li><a href="#" class="editor-type" data-type="markitup">Markitup</a></li>');
  ul.append('<li><a href="#" class="editor-type" data-type="textArea">TextArea</a></li>');

  data.append(ul);
  $('#' + id).closest('div.wysiwyg-container').after(data);
};

