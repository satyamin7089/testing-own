(function(){
  var input=document.querySelector('[data-service-search]');
  var cards=Array.prototype.slice.call(document.querySelectorAll('[data-service-card]'));
  var count=document.querySelector('[data-service-count]');
  var empty=document.querySelector('[data-service-empty]');
  if(!input||!cards.length)return;
  input.addEventListener('input',function(){
    var query=input.value.trim().toLowerCase();
    var visible=0;
    cards.forEach(function(card){
      var match=card.textContent.toLowerCase().indexOf(query)!==-1;
      card.hidden=!match;
      if(match)visible++;
    });
    if(count)count.textContent=visible+' '+(visible===1?'service':'services');
    if(empty)empty.hidden=visible!==0;
  });
})();
