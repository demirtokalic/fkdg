const header=document.querySelector('.header');
const menuBtn=document.querySelector('.menu-btn');
if(menuBtn) menuBtn.addEventListener('click',()=>header.classList.toggle('menu-open'));
document.querySelectorAll('.navlinks a').forEach(a=>a.addEventListener('click',()=>header.classList.remove('menu-open')));

document.querySelectorAll('#anfrage-form').forEach(form=>{
  form.addEventListener('submit',async(e)=>{
    e.preventDefault();
    const status=form.querySelector('.form-status');
    const submit=form.querySelector('button[type="submit"]');
    if(location.hostname.endsWith('github.io') || location.protocol==='file:'){
      status.textContent='Preview-Modus: Das Formular ist fertig vorbereitet. Auf STRATO wird es per PHP versendet.';
      status.style.color='#0f5239';
      return;
    }
    try{
      submit.disabled=true; submit.textContent='Wird gesendet …';
      const res=await fetch(form.action,{method:'POST',body:new FormData(form)});
      const data=await res.json();
      if(!res.ok || !data.ok) throw new Error(data.message||'Fehler');
      form.reset(); status.textContent='Vielen Dank. Ihre Anfrage wurde gesendet.'; status.style.color='#0f5239';
    }catch(err){status.textContent='Versand nicht möglich. Bitte rufen Sie uns unter 0176 625 83 304 an.';status.style.color='#9a3f32';}
    finally{submit.disabled=false; submit.textContent='Anfrage senden';}
  });
});
