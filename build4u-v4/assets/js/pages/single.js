(function(){
  var article=document.querySelector('.article-card');
  if(!article)return;
  var progress=document.createElement('div');
  progress.className='article-reading-progress';
  progress.setAttribute('aria-hidden','true');
  progress.innerHTML='<span></span>';
  document.body.appendChild(progress);
  var fill=progress.firstElementChild;
  function update(){
    var rect=article.getBoundingClientRect();
    var total=article.offsetHeight-window.innerHeight;
    var current=Math.max(0,Math.min(total,-rect.top));
    fill.style.transform='scaleX('+(total>0?current/total:0)+')';
  }
  update();
  window.addEventListener('scroll',update,{passive:true});
  window.addEventListener('resize',update,{passive:true});
})();
