(function(){
  var items=document.querySelectorAll('[data-checklist-item]');
  var count=document.querySelector('[data-checklist-count]');
  var progress=document.querySelector('[data-checklist-progress]');
  if(!items.length||!count||!progress)return;
  function update(){
    var checked=Array.prototype.filter.call(items,function(item){return item.checked}).length;
    count.textContent=String(checked);
    progress.style.width=(checked/items.length*100)+'%';
    items.forEach(function(item,index){item.setAttribute('aria-label','Item '+(index+1)+(item.checked?' complete':' not yet complete'))});
  }
  items.forEach(function(item){item.addEventListener('change',update)});
  update();
})();
