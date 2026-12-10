(function(){
  var buttons=document.querySelectorAll('[data-solution-filter]');
  var cards=document.querySelectorAll('[data-solution-card]');
  if(!buttons.length||!cards.length)return;
  buttons.forEach(function(button){
    button.addEventListener('click',function(){
      var filter=button.getAttribute('data-solution-filter');
      buttons.forEach(function(item){var selected=item===button;item.classList.toggle('is-active',selected);item.setAttribute('aria-pressed',selected?'true':'false')});
      cards.forEach(function(card){card.hidden=filter!=='all'&&card.getAttribute('data-solution-card')!==filter});
    });
  });
})();
