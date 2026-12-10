(function(){
  var buttons=document.querySelectorAll('[data-wa-reply]');
  var status=document.querySelector('[data-wa-reply-status]');
  if(!buttons.length||!status)return;
  buttons.forEach(function(button){
    button.addEventListener('click',function(){
      buttons.forEach(function(item){item.classList.remove('is-selected')});
      button.classList.add('is-selected');
      var reply=button.getAttribute('data-wa-reply');
      status.textContent=reply==='Talk to a person'?'Next step: route this conversation to a team member with its context.':'Next step: capture the enquiry and send it to the right CRM workflow.';
    });
  });
})();
