(function(){
  var root=document.documentElement;
  var header=document.querySelector('[data-site-header]');
  var menuButton=document.querySelector('[data-menu-toggle]');
  var nav=document.getElementById('primary-navigation');
  var themeButtons=document.querySelectorAll('[data-theme-switch]');
  var reducedMotion=window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function updateTheme(theme){
    root.dataset.theme=theme;
    try{localStorage.setItem('build4u-theme',theme)}catch(error){}
    themeButtons.forEach(function(button){
      var light=theme==='light';
      button.setAttribute('aria-pressed',light?'true':'false');
      button.setAttribute('aria-label',light?'Switch to dark theme':'Switch to light theme');
      var label=button.querySelector('span');
      if(label)label.textContent=light?'Dark':'Light';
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
  revealItems.forEach(function(item,index){item.style.setProperty('--reveal-delay',(index%4)*70+'ms')});
  if(!reducedMotion&&'IntersectionObserver' in window){
    var revealObserver=new IntersectionObserver(function(entries){
      entries.forEach(function(entry){
        if(entry.isIntersecting){entry.target.classList.add('is-visible');revealObserver.unobserve(entry.target)}
      });
    },{threshold:.12,rootMargin:'0px 0px -38px 0px'});
    revealItems.forEach(function(item){revealObserver.observe(item)});
  }else{
    revealItems.forEach(function(item){item.classList.add('is-visible')});
  }

  var tiltEnabled=!reducedMotion&&window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  if(tiltEnabled){
    var tiltItems=document.querySelectorAll('[data-tilt]');
    tiltItems.forEach(function(item){
      item.classList.add('tilt-card');
      item.addEventListener('pointermove',function(event){
        var bounds=item.getBoundingClientRect();
        var x=(event.clientX-bounds.left)/bounds.width;
        var y=(event.clientY-bounds.top)/bounds.height;
        var rotateX=(.5-y)*7;
        var rotateY=(x-.5)*9;
        item.style.setProperty('--tilt-x',rotateX.toFixed(2)+'deg');
        item.style.setProperty('--tilt-y',rotateY.toFixed(2)+'deg');
        item.style.setProperty('--spot-x',(x*100).toFixed(1)+'%');
        item.style.setProperty('--spot-y',(y*100).toFixed(1)+'%');
      });
      item.addEventListener('pointerleave',function(){
        item.style.setProperty('--tilt-x','0deg');
        item.style.setProperty('--tilt-y','0deg');
      });
    });
  }

  var progress=document.createElement('div');
  progress.className='site-progress';
  progress.setAttribute('aria-hidden','true');
  progress.innerHTML='<span></span>';
  document.body.appendChild(progress);
  var progressFill=progress.firstElementChild;
  var progressQueued=false;
  function updateProgress(){
    var travel=document.documentElement.scrollHeight-window.innerHeight;
    var position=travel>0?window.scrollY/travel:0;
    progressFill.style.transform='scaleX('+Math.max(0,Math.min(1,position))+')';
    progressQueued=false;
  }
  window.addEventListener('scroll',function(){
    if(!progressQueued){progressQueued=true;window.requestAnimationFrame(updateProgress)}
  },{passive:true});
  window.addEventListener('resize',updateProgress,{passive:true});
  updateProgress();

  var chat=document.querySelector('[data-chat-widget]');
  if(chat){
    var launcher=chat.querySelector('[data-chat-launcher]');
    var panel=chat.querySelector('.chat-panel');
    var closeButton=chat.querySelector('[data-chat-close]');
    var input=chat.querySelector('#build4u-chat-question');
    var form=chat.querySelector('[data-chat-form]');
    var sendButton=chat.querySelector('[data-chat-send]');
    var messages=chat.querySelector('[data-chat-messages]');
    var prompts=chat.querySelectorAll('[data-chat-topic]');
    var contactLink=chat.querySelector('.chat-disclaimer a');
    var siteRoot=chat.getAttribute('data-chat-root')||window.location.origin+'/';
    var chatAnswers=[
      {match:/seo|search|google|ranking|keyword/,text:'SEO starts with research into how your customers search. We map relevant queries to useful pages, improve the technical foundations and review progress over time. No ranking date can be guaranteed.',href:'services/seo4u/'},
      {match:/payment|gateway|checkout|woocommerce|store/,text:'A direct payment-gateway integration may suit a focused payment flow. A store platform can make more sense when you need catalogue, inventory, shipping, tax or order management.',href:'services/website4u/'},
      {match:/social|smo|post|schedule|marketing|content/,text:'We can plan, approve and schedule social content where official platform tools and account permissions allow it. Marketing follow-up should respect consent and keep people in control.',href:'services/smo4u/'},
      {match:/crm|lead|form|website|site|wordpress/,text:'The enquiry form stays in your website’s design. After validation, the site can send the lead to a configured CRM endpoint from the server, with an admin-email fallback.',href:'solutions/'},
      {match:/whatsapp|message|conversation/,text:'WhatsApp workflows should use the official Business Platform, customer permission and clear team hand-offs. Automation is planned around approved platform features.',href:'services/whatsapp4u/'},
      {match:/price|cost|quote|pricing/,text:'Pricing depends on pages, content, integrations and support. Build4U scopes the work and separates implementation from recurring service and provider fees.',href:'pricing/'},
      {match:/\b(?:hello|hi|hey|help|start)\b/,text:'I can point you toward Website4U, CRM connections, payments, research-led SEO, social workflow or WhatsApp support. Try one of the topic buttons below.',href:'services/'}
    ];

    function setChatOpen(open,returnFocus){
      panel.hidden=!open;
      panel.setAttribute('aria-hidden',open?'false':'true');
      launcher.setAttribute('aria-expanded',open?'true':'false');
      launcher.classList.toggle('is-open',open);
      if(open&&input)window.setTimeout(function(){input.focus()},80);
      if(!open&&returnFocus)launcher.focus();
    }

    function addMessage(kind,text,href){
      var bubble=document.createElement('div');
      bubble.className='chat-message chat-message--'+kind;
      var paragraph=document.createElement('p');
      paragraph.textContent=text;
      bubble.appendChild(paragraph);
      if(kind==='bot'){
        var stamp=document.createElement('span');
        stamp.textContent='Build4U guide · instant reply';
        bubble.appendChild(stamp);
        if(href&&contactLink){
          var link=document.createElement('a');
          link.className='chat-message__link';
          link.href=new URL(href,siteRoot).href;
          link.textContent='Explore this topic';
          bubble.appendChild(link);
        }
      }
      messages.appendChild(bubble);
      messages.scrollTop=messages.scrollHeight;
    }

    function answerFor(question){
      var normalized=question.toLowerCase();
      for(var i=0;i<chatAnswers.length;i++){
        if(chatAnswers[i].match.test(normalized))return chatAnswers[i];
      }
      return {text:'I’m a small on-page guide with preset answers, so I may not know that one. Tell us what you are trying to improve and a person from the team can help.',href:'contact/'};
    }

    function ask(question){
      var clean=question.trim().slice(0,200);
      if(!clean)return;
      addMessage('user',clean);
      var typing=document.createElement('div');
      typing.className='chat-message chat-message--bot chat-typing';
      typing.setAttribute('aria-label','Build4U guide is preparing a reply');
      typing.innerHTML='<span></span><span></span><span></span>';
      messages.appendChild(typing);
      messages.scrollTop=messages.scrollHeight;
      var answer=answerFor(clean);
      window.setTimeout(function(){
        if(typing.parentNode)typing.parentNode.removeChild(typing);
        addMessage('bot',answer.text,answer.href);
      },reducedMotion?0:360);
    }

    if(launcher&&panel){
      launcher.addEventListener('click',function(){setChatOpen(panel.hidden,false)});
      if(closeButton)closeButton.addEventListener('click',function(){setChatOpen(false,true)});
      document.addEventListener('keydown',function(event){if(event.key==='Escape'&&!panel.hidden)setChatOpen(false,true)});
      document.addEventListener('click',function(event){if(!panel.hidden&&!chat.contains(event.target))setChatOpen(false,false)});
      prompts.forEach(function(button){button.addEventListener('click',function(){ask(button.textContent)})});
      function sendChatQuestion(event){
        if(event)event.preventDefault();
        if(!input)return;
        ask(input.value);
        input.value='';
      }
      if(form&&sendButton)sendButton.addEventListener('click',sendChatQuestion);
      if(input)input.addEventListener('keydown',function(event){if(event.key==='Enter'&&!event.shiftKey)sendChatQuestion(event)});
    }
  }

  document.querySelectorAll('[data-lead-form]').forEach(function(form){
    form.addEventListener('submit',function(){
      if(!form.checkValidity())return;
      var button=form.querySelector('button[type="submit"]');
      if(button){button.disabled=true;button.setAttribute('aria-busy','true');button.dataset.originalText=button.textContent.trim();button.textContent='Sending enquiry…'}
    });
  });
})();

/* Build4U V4 — parallax, marquee & form polish (appended layer) */
(function(){
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduced) return;

  /* Subtle parallax on hero art + page-hero figures */
  var parallaxItems = document.querySelectorAll('[data-parallax]');
  if (parallaxItems.length && 'IntersectionObserver' in window) {
    var ticking = false;
    function updateParallax(){
      var vh = window.innerHeight;
      parallaxItems.forEach(function(el){
        var r = el.getBoundingClientRect();
        if (r.bottom < 0 || r.top > vh) return;
        var progress = (r.top + r.height/2 - vh/2) / vh; /* -0.5..0.5 */
        var shift = progress * -14;
        el.style.transform = 'translate3d(0,' + shift.toFixed(1) + 'px,0)';
      });
      ticking = false;
    }
    window.addEventListener('scroll', function(){
      if (!ticking) { ticking = true; window.requestAnimationFrame(updateParallax); }
    }, {passive:true});
    window.addEventListener('resize', updateParallax, {passive:true});
    updateParallax();
  }

  /* Pause marquee when tab hidden (perf) */
  var marquee = document.querySelector('.b4v4-marquee__track');
  if (marquee) {
    document.addEventListener('visibilitychange', function(){
      marquee.style.animationPlayState = document.hidden ? 'paused' : '';
    });
  }

  /* Lead form: inline validation feedback */
  document.querySelectorAll('[data-lead-form]').forEach(function(form){
    form.addEventListener('submit', function(){
      var firstInvalid = form.querySelector(':invalid');
      if (firstInvalid) {
        firstInvalid.focus();
        firstInvalid.setAttribute('aria-invalid','true');
      }
    });
    form.querySelectorAll('input,select,textarea').forEach(function(field){
      field.addEventListener('input', function(){ field.removeAttribute('aria-invalid'); });
    });
  });
})();
