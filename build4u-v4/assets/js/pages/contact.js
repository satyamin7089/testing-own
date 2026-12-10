(function(){
  var query=new URLSearchParams(window.location.search);
  var scope=query.get('scope');
  var form=document.querySelector('[data-lead-form]');
  if(!scope||!form)return;
  var labels={foundation:'Foundation website scope',growth:'Growth and CRM-connected scope',scale:'Scale and automation scope'};
  var message=form.querySelector('textarea[name="message"]');
  if(message&&!message.value&&labels[scope])message.value='I would like to discuss the '+labels[scope]+'.';
})();
