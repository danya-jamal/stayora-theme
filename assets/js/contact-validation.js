(function(){
 'use strict';
 const rules={
  'first-name':name,'last-name':name,'your-name':name,
  'your-phone':v=>/^09[1-5][0-9]{7}$/.test(v)?'':'Enter 10 digits starting with 091, 092, 093, 094 or 095.',
  'your-email':v=>/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/u.test(v)?'':'Enter a valid email address.',
  'your-subject':subject,'subject':subject,
  'your-message':v=>length(v)>=10&&length(v)<=1000?'':'Enter a message between 10 and 1000 characters.'
 };
 function length(v){return Array.from(v).length;}
 function name(v){return /^[\p{L}\s]{2,50}$/u.test(v)?'':'Use letters and spaces only, between 2 and 50 characters.';}
 function subject(v){return length(v)>=3&&length(v)<=100?'':'Enter a subject between 3 and 100 characters.';}
 document.querySelectorAll('.wpcf7 form').forEach(function(form){
  const id=form.querySelector('input[name="_wpcf7"]');if(!id||id.value!=='157')return;
  const fields=Array.from(form.querySelectorAll('input,textarea')).filter(f=>rules[f.name]);
  fields.forEach(function(field,index){
   const error=document.createElement('span');error.id='stayora-error-'+form.closest('.wpcf7').id+'-'+index;error.className='stayora-field-error';error.hidden=true;error.setAttribute('aria-live','polite');
   field.closest('.wpcf7-form-control-wrap').append(error);
   field.setAttribute('aria-describedby',((field.getAttribute('aria-describedby')||'')+' '+error.id).trim());
   let touched=false;
   function validate(){const message=rules[field.name](field.value.trim());error.textContent=message;error.hidden=!message;field.setAttribute('aria-invalid',message?'true':'false');return !message;}
   field.addEventListener('input',function(){
    if(field.name==='your-phone')field.value=field.value.replace(/[^0-9]/g,'').slice(0,10);
    if(touched)validate();
   });
   field.addEventListener('blur',function(){touched=true;validate();});
   field.stayoraValidate=function(){touched=true;return validate();};
  });
  form.addEventListener('submit',function(event){
   fields.forEach(f=>{f.value=f.value.trim();});
   const invalid=fields.filter(f=>!f.stayoraValidate());
   if(invalid.length){event.preventDefault();event.stopImmediatePropagation();invalid[0].focus();}
  },true);
  form.addEventListener('reset',function(){fields.forEach(f=>{f.setAttribute('aria-invalid','false');const e=document.getElementById(f.getAttribute('aria-describedby').split(' ').pop());e.hidden=true;e.textContent='';});});
 });
})();
