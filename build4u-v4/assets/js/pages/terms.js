(function(){
  var content=document.querySelector('.legal-container');
  if(!content)return;
  var progress=document.createElement('div');
  progress.className='legal-reading-progress';
  progress.setAttribute('aria-hidden','true');
  progress.innerHTML='<span></span>';
  document.body.appendChild(progress);
  var fill=progress.firstElementChild;
  function update(){
    var rect=content.getBoundingClientRect();
    var total=content.offsetHeight-window.innerHeight;
    var current=Math.max(0,Math.min(total,-rect.top));
    fill.style.transform='scaleX('+(total>0?current/total:0)+')';
  }
  update();
  window.addEventListener('scroll',update,{passive:true});
  window.addEventListener('resize',update,{passive:true});
})();
