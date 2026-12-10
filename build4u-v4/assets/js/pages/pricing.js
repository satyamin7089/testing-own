(function(){
  document.querySelectorAll('.pricing-level .text-link').forEach(function(link){
    var url=new URL(link.href,window.location.href);
    if(url.searchParams.has('scope'))link.dataset.scope=url.searchParams.get('scope');
  });
})();
