// Preview copy only: the real form needs PHP
const f=document.querySelector('.enquiry');
if(f){const s=new URLSearchParams(location.search).get('service');if(s&&[...f.service.options].some(o=>o.value===s))f.service.value=s;
f.addEventListener('submit',e=>{e.preventDefault();let n=document.querySelector('.note');if(!n){n=document.createElement('p');n.className='note';n.setAttribute('role','alert');f.before(n)}n.textContent='This is a preview of the website, so your message was not sent.';n.scrollIntoView({block:'center'})})}
