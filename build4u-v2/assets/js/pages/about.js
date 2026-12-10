(function(){
  var cards=document.querySelectorAll('.method-card');
  if(!cards.length||!('IntersectionObserver' in window))return;
  var observer=new IntersectionObserver(function(entries){
    entries.forEach(function(entry){if(entry.isIntersecting){entry.target.classList.add('is-current')}});
  },{threshold:.7});
  cards.forEach(function(card){observer.observe(card)});
})();
