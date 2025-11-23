window.string_to_slug = function (str, querySelector){
  str = str.replace(/^\s+|\s+$/g, ''); // trim
  str = str.toLowerCase();
  var from = "àáäâãèéëêìíïîòóöôõùúüûñçßÿœæŕśńṕẃǵǹḿǘẍźḧ·/_,:;";
  var to   = "aaaaaeeeeiiiioooouuuuncsyoarsnpwgnmuxzh------";
  for (var i=0, l=from.length ; i<l ; i++){
    str = str.replace(new RegExp(from.charAt(i), 'g'), to.charAt(i));
  }
  str = str.replace(/[^a-z0-9 -]/g, '') // remove invalid chars
    .replace(/\s+/g, '-') // collapse whitespace and replace by -
    .replace(/-+/g, '-'); // collapse dashes

  document.querySelector(querySelector).value = str;

}