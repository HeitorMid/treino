document.addEventListener('DOMContentLoaded', ()=> {
  const form = document.getElementById('formRegister');
  if (!form) return;
  
  form.addEventListener('submit', (e) => {
    const senha = form.querySelector('input[name=senha]').value;
    if (senha.length < 6) {
      e.preventDefault();
      alert('A senha precisa ter pelo menos 6 caracteres.');
    }
  });
});