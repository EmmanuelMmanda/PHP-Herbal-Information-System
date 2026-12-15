const menu=document.querySelector('.menu');
const toggle=document.querySelector('[aria-controls="filters"]');
const filters=document.getElementById('filters');
if(toggle && filters){
  filters.hidden=toggle.dataset.active!=='true';
  toggle.setAttribute('aria-expanded',String(!filters.hidden));
  toggle.addEventListener('click',()=>{
    filters.hidden=!filters.hidden;
    toggle.setAttribute('aria-expanded',String(!filters.hidden));
    if(!filters.hidden) filters.querySelector('select')?.focus();
  });
}
document.addEventListener('click',event=>{
  if(menu?.open && !menu.contains(event.target)) menu.open=false;
});
document.addEventListener('keydown',event=>{
  if(event.key!=='Escape') return;
  if(menu?.open){
    menu.open=false;
    menu.querySelector('summary').focus();
  }else if(filters && !filters.hidden){
    filters.hidden=true;
    toggle.setAttribute('aria-expanded','false');
    toggle.focus();
  }
});
