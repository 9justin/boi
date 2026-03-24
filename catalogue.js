let panier=JSON.parse(sessionStorage.getItem('panier')||'[]');
document.addEventListener('DOMContentLoaded',()=>{updateCartUI();renderCartItems();});
function changeQty(id,type,delta){const el=document.getElementById(type==='c'?`qc-${id}`:`qd-${id}`);if(el)el.textContent=Math.max(0,parseInt(el.textContent)+delta);}
function addToCart(id,nom,prixC,prixD,cat){
  const c=parseInt(document.getElementById(`qc-${id}`)?.textContent||0);
  const d=parseInt(document.getElementById(`qd-${id}`)?.textContent||0);
  if(c===0&&d===0){showToast('Sélectionnez une quantité','warning');return;}
  const ex=panier.find(p=>p.boisson_id==id);
  if(ex){ex.casiers+=c;ex.demi_casiers+=d;}
  else panier.push({boisson_id:id,nom,prix_casier:parseFloat(prixC),prix_demi_casier:parseFloat(prixD),categorie:cat,casiers:c,demi_casiers:d});
  const qcEl=document.getElementById(`qc-${id}`);const qdEl=document.getElementById(`qd-${id}`);
  if(qcEl)qcEl.textContent=0;if(qdEl)qdEl.textContent=0;
  savePanier();updateCartUI();renderCartItems();showToast(`${nom} ajouté 🛒`);
}
function removeFromCart(i){panier.splice(i,1);savePanier();updateCartUI();renderCartItems();}
function calcTotal(){return panier.reduce((s,it)=>s+it.casiers*it.prix_casier+it.demi_casiers*it.prix_demi_casier,0);}
const EMOJIS={Sodas:'🥤',Eaux:'💧',Bières:'🍺',Maltes:'🥛',Jus:'🍹',Thés:'🍵',Énergisants:'⚡'};
function renderCartItems(){
  const el=document.getElementById('cartItems');const tot=document.getElementById('cartTotal');
  if(!el)return;
  if(panier.length===0){el.innerHTML='<div class="empty-cart"><div style="font-size:44px">🛒</div><p style="color:var(--text-muted);margin-top:8px">Panier vide</p></div>';if(tot)tot.textContent='0 FCFA';return;}
  el.innerHTML=panier.map((it,i)=>{
    const sub=it.casiers*it.prix_casier+it.demi_casiers*it.prix_demi_casier;
    const emoji=EMOJIS[it.categorie]||'🍾';const parts=[];
    if(it.casiers>0)parts.push(`${it.casiers} casier(s) × ${formatCurrency(it.prix_casier)}`);
    if(it.demi_casiers>0)parts.push(`${it.demi_casiers} demi-casier(s) × ${formatCurrency(it.prix_demi_casier)}`);
    return `<div class="cart-item"><div class="cart-item-icon">${emoji}</div><div class="cart-item-info"><h5>${it.nom}</h5><p>${parts.join('<br>')}</p></div><div class="cart-item-right"><div class="cart-item-price">${formatCurrency(sub)}</div><button class="cart-item-remove" onclick="removeFromCart(${i})">🗑️</button></div></div>`;
  }).join('');
  if(tot)tot.textContent=formatCurrency(calcTotal());
}
function updateCartUI(){
  const n=panier.reduce((s,i)=>s+i.casiers+i.demi_casiers,0);
  ['cartCountDesk','cartCountFab'].forEach(id=>{const el=document.getElementById(id);if(el){el.textContent=n;el.style.display=n>0?'flex':'none';}});
}
function toggleCart(){
  document.getElementById('cartPanel')?.classList.toggle('open');
  document.getElementById('cartOverlay')?.classList.toggle('hidden');
  renderCartItems();
  const open=document.getElementById('cartPanel')?.classList.contains('open');
  document.body.style.overflow=open?'hidden':'';
}
function passerCommande(){
  if(panier.length===0){showToast('Panier vide','warning');return;}
  const mode=document.getElementById('modePaiement')?.value||'espece';
  const note=document.getElementById('noteCmd')?.value||'';
  const addr=document.getElementById('adresseLiv')?.value||'';
  const form=document.createElement('form');form.method='POST';form.action='passer_commande.php';
  const add=(n,v)=>{const f=document.createElement('input');f.type='hidden';f.name=n;f.value=v;form.appendChild(f);};
  add('panier',JSON.stringify(panier));add('mode_paiement',mode);add('note',note);add('adresse_livraison',addr);
  document.body.appendChild(form);form.submit();
}
function filterCat(cat,btn){
  document.querySelectorAll('.filter-btn').forEach(b=>b.classList.remove('active'));btn.classList.add('active');
  document.querySelectorAll('.product-card').forEach(c=>{c.style.display=(!cat||c.dataset.cat===cat)?'':'none';});
}
function searchBoissons(q){
  const t=q.toLowerCase();document.querySelectorAll('.product-card').forEach(c=>{c.style.display=(c.dataset.nom||'').includes(t)?'':'none';});
}
function savePanier(){sessionStorage.setItem('panier',JSON.stringify(panier));}
