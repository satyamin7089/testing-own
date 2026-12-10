(function(){
  var rows=document.querySelectorAll('.case-proof-row');
  if(!rows.length||!('IntersectionObserver' in window))return;
  var observer=new IntersectionObserver(function(entries){
    entries.forEach(function(entry){if(entry.isIntersecting)entry.target.classList.add('is-reviewed')});
  },{threshold:.8});
  rows.forEach(function(row){observer.observe(row)});
})();
