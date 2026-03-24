function showToast(msg,type='success'){
  const icons={success:'✅',error:'❌',warning:'⚠️',info:'ℹ️'};
  const box=document.getElementById('toastBox');if(!box)return;
  const t=document.createElement('div');t.className=`toast ${type}`;
  t.innerHTML=`<span>${icons[type]||'ℹ️'}</span><span>${msg}</span>`;
  box.appendChild(t);setTimeout(()=>t.remove(),3500);
}
function openModal(id){const el=document.getElementById(id);if(!el)return;el.classList.remove('hidden');document.body.style.overflow='hidden';}
function closeModal(id){const el=document.getElementById(id);if(!el)return;el.classList.add('hidden');document.body.style.overflow='';}
document.addEventListener('click',function(e){if(e.target.classList.contains('modal-overlay')){e.target.classList.add('hidden');document.body.style.overflow='';}});
function openSidebar(){document.getElementById('sidebar')?.classList.add('mobile-open');document.getElementById('sidebarOverlay')?.classList.add('active');document.body.style.overflow='hidden';}
function closeSidebar(){document.getElementById('sidebar')?.classList.remove('mobile-open');document.getElementById('sidebarOverlay')?.classList.remove('active');document.body.style.overflow='';}
function formatCurrency(v){return new Intl.NumberFormat('fr-FR').format(Math.round(v))+' FCFA';}
document.addEventListener('DOMContentLoaded',function(){
  const f=document.querySelector('.flash-msg');
  if(f)setTimeout(()=>{f.style.transition='opacity .5s';f.style.opacity='0';setTimeout(()=>f.remove(),500)},4000);
});
