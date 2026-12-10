(function(){
  var picker=document.querySelector('[data-seo-phase-picker]');
  if(!picker)return;
  var buttons=picker.querySelectorAll('[data-seo-phase]');
  var note=picker.querySelector('[data-seo-phase-note]');
  var copy={
    discovery:'Discovery checks customer language, current pages and the search landscape before recommendations are made.',
    priorities:'Priorities map validated query groups to pages and content that can genuinely answer the search.',
    review:'Review compares the agreed baseline with search visibility, useful visits and qualified enquiries over time.'
  };
  buttons.forEach(function(button){
    button.addEventListener('click',function(){
      buttons.forEach(function(item){var selected=item===button;item.classList.toggle('is-active',selected);item.setAttribute('aria-pressed',selected?'true':'false')});
      if(note)note.textContent=copy[button.getAttribute('data-seo-phase')]||copy.discovery;
    });
  });
})();
