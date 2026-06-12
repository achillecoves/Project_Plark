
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

