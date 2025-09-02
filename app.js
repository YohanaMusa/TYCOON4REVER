// Password eye toggle (blue)
document.addEventListener('click', function(e){
  if(e.target.matches('.toggle-eye')){
    const id = e.target.getAttribute('data-target');
    const input = document.getElementById(id);
    if(input){
      input.type = (input.type === 'password') ? 'text' : 'password';
    }
  }
});

// Simple client validation helper
function requireFields(form, ids){
  let ok = true;
  ids.forEach(id=>{
    const el = form.querySelector('#'+id);
    if(el && !el.value.trim()){
      ok = false;
      el.classList.add('invalid');
      el.addEventListener('input', ()=> el.classList.remove('invalid'), {once:true});
    }
  });
  return ok;
}
