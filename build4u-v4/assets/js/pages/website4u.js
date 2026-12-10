(function(){
  var button=document.querySelector('[data-gateway-mode]');
  var note=document.querySelector('[data-gateway-mode-note]');
  var visual=document.querySelector('.gateway-visual');
  if(!button||!note||!visual)return;
  button.addEventListener('click',function(){
    var fullStore=button.getAttribute('aria-pressed')!=='true';
    button.setAttribute('aria-pressed',fullStore?'true':'false');
    visual.classList.toggle('is-full-store',fullStore);
    button.firstChild.textContent=fullStore?'Show a focused gateway flow ':'Compare a full store ';
    note.textContent=fullStore?'A full store may be appropriate when you need catalogue, inventory, tax, shipping, returns or subscription workflows.':'Focused payment flow: connect a gateway where provider and business requirements allow.';
  });
})();
