(function(){
  var main=document.querySelector('.not-found__inner');
  if(!main)return;
  var action=main.querySelector('.not-found__actions a');
  if(action&&window.matchMedia('(prefers-reduced-motion: reduce)').matches)action.style.scrollBehavior='auto';
})();
