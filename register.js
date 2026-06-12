
const togglePwd     = document.getElementById('togglePwd');
const togglePwdIcon = document.getElementById('togglePwdIcon');
const passwordInput = document.getElementById('password');


// Gestion de l'affichage du mot de passe ou non
if (togglePwd && passwordInput) {
  togglePwd.addEventListener('click', () => {

    const isHidden = passwordInput.type === 'password';

    if (isHidden){
      passwordInput.type = 'text';
      togglePwdIcon.classList.remove('fa-eye-slash');
      togglePwdIcon.classList.add('fa-eye');
    } 
    else {
      passwordInput.type = 'password';
      togglePwdIcon.classList.remove('fa-eye');
      togglePwdIcon.classList.add('fa-eye-slash');
    }
  });
}


// Tu es directement sur le premier case du formulaire
const firstInput = document.querySelector('.auth-form input');
if (firstInput) firstInput.focus();


const bar = document.getElementById('bar')
const text = document.getElementById('bar-entropie-text')

passwordInput.addEventListener('input', () => {
  const value = passwordInput.value
  let score = 0

  if (value.length >= 8) {
    score++;
  }
  if (/[A-Z]/.test(value)) {
    score++;
  }
  if (/[a-z]/.test(value)) {
    score++;
  }
  if (/[0-9]/.test(value)) {
    score++;
  }
  if (/[^A-Za-z0-9]/.test(value)) {
    score++;
  }

  const percent = (score / 5) * 100
  bar.style.width = percent + '%'

  if (score <= 2) {
    bar.style.background = 'red'
    text.innerText = 'Faible ' + score + '/5'
  } else if (score <= 4) {
    bar.style.background = 'orange' 
    text.innerText = 'Moyen '  + score + '/5'
  } else {
    bar.style.background = 'green' 
    text.innerText = 'Fort '  + score + '/5'
  }
})