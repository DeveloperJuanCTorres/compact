(function () {
  'use strict';
  document.addEventListener('DOMContentLoaded', function () {
    var header = document.querySelector('.compact-header');
    if (!header) return;
    var primary = header.querySelector('#cartCount1');
    var secondary = header.querySelector('#cartCount');
    if (primary && secondary && window.MutationObserver) {
      var sync = function (from, to) { if (from.textContent !== to.textContent) to.textContent = from.textContent; };
      new MutationObserver(function () { sync(primary, secondary); }).observe(primary, {childList:true, characterData:true, subtree:true});
      new MutationObserver(function () { sync(secondary, primary); }).observe(secondary, {childList:true, characterData:true, subtree:true});
    }
  });
})();
