
const togglePwd     = document.getElementById('togglePwd');
const togglePwdIcon = document.getElementById('togglePwdIcon');
const passwordInput = document.getElementById('password');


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


const firstInput = document.querySelector('.auth-form input');
if (firstInput) firstInput.focus();

