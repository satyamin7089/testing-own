(function(){
  var root=document.documentElement;
  var header=document.querySelector('[data-site-header]');
  var menuButton=document.querySelector('[data-menu-toggle]');
  var nav=document.getElementById('primary-navigation');
  var themeButtons=document.querySelectorAll('[data-theme-switch]');

  function updateTheme(theme){
    root.dataset.theme=theme;
    try{localStorage.setItem('build4u-theme',theme)}catch(error){}
    themeButtons.forEach(function(button){
      var light=theme==='light';
      button.setAttribute('aria-pressed',light?'true':'false');
      button.setAttribute('aria-label',light?'Switch to dark theme':'Switch to light theme');
      var label=button.querySelector('span');
      if(label){label.textContent=light?'Dark':'Light'}
    });
  }

  themeButtons.forEach(function(button){
    button.addEventListener('click',function(){updateTheme(root.dataset.theme==='light'?'dark':'light')});
  });
  updateTheme(root.dataset.theme==='light'?'light':'dark');

  function closeMenu(){
    if(!header||!menuButton||!nav)return;
    header.classList.remove('is-open');
    menuButton.setAttribute('aria-expanded','false');
    menuButton.setAttribute('aria-label','Open menu');
  }

  if(header&&menuButton&&nav){
    menuButton.addEventListener('click',function(){
      var open=menuButton.getAttribute('aria-expanded')!=='true';
      header.classList.toggle('is-open',open);
      menuButton.setAttribute('aria-expanded',open?'true':'false');
      menuButton.setAttribute('aria-label',open?'Close menu':'Open menu');
      if(open){var first=nav.querySelector('a');if(first)first.focus()}
    });
    nav.addEventListener('click',function(event){if(event.target.closest('a'))closeMenu()});
    document.addEventListener('keydown',function(event){if(event.key==='Escape')closeMenu()});
    document.addEventListener('click',function(event){if(header.classList.contains('is-open')&&!header.contains(event.target))closeMenu()});
    window.addEventListener('resize',function(){if(window.innerWidth>980)closeMenu()},{passive:true});
  }

  function updateHeader(){if(header)header.classList.toggle('is-scrolled',window.scrollY>10)}
  updateHeader();
  window.addEventListener('scroll',updateHeader,{passive:true});

  root.classList.add('js-ready');
  var revealItems=document.querySelectorAll('[data-reveal]');
  if('IntersectionObserver' in window){
    var revealObserver=new IntersectionObserver(function(entries){
      entries.forEach(function(entry){
        if(entry.isIntersecting){entry.target.classList.add('is-visible');revealObserver.unobserve(entry.target)}
      });
    },{threshold:.12,rootMargin:'0px 0px -36px 0px'});
    revealItems.forEach(function(item){revealObserver.observe(item)});
  }else{
    revealItems.forEach(function(item){item.classList.add('is-visible')});
  }

  document.querySelectorAll('[data-lead-form]').forEach(function(form){
    form.addEventListener('submit',function(){
      if(!form.checkValidity())return;
      var button=form.querySelector('button[type="submit"]');
      if(button){button.disabled=true;button.setAttribute('aria-busy','true');button.dataset.originalText=button.textContent.trim();button.textContent='Sending enquiry…'}
    });
  });
})();
