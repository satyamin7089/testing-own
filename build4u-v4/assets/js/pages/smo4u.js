(function(){
  var button=document.querySelector('[data-social-preview]');
  var note=document.querySelector('[data-social-preview-note]');
  var calendar=document.querySelector('.social-calendar');
  if(!button||!note||!calendar)return;
  button.addEventListener('click',function(){
    var show=button.getAttribute('aria-pressed')!=='true';
    button.setAttribute('aria-pressed',show?'true':'false');
    note.hidden=!show;
    calendar.classList.toggle('is-reviewing',show);
    button.firstChild.textContent=show?'Hide the approval-first workflow ':'Preview the approval-first workflow ';
  });
})();
