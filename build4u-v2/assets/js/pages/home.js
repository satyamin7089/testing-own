(function(){
  var route=document.querySelector('.lead-route');
  if(!route)return;
  if('IntersectionObserver' in window){
    var observer=new IntersectionObserver(function(entries){
      entries.forEach(function(entry){if(entry.isIntersecting){route.classList.add('is-active');observer.disconnect()}});
    },{threshold:.35});
    observer.observe(route);
  }else{
    route.classList.add('is-active');
  }
})();
