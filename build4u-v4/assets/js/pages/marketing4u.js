(function(){
  var button=document.querySelector('[data-journey-step]');
  var note=document.querySelector('[data-journey-note]');
  var card=document.querySelector('.journey-card');
  if(!button||!note||!card)return;
  button.addEventListener('click',function(){
    var show=button.getAttribute('aria-pressed')!=='true';
    button.setAttribute('aria-pressed',show?'true':'false');
    note.hidden=!show;
    card.classList.toggle('is-advanced',show);
    button.firstChild.textContent=show?'Show the first step ':'Preview the next step ';
  });
})();
