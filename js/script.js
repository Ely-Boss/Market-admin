document.addEventListener('DOMContentLoaded', () => {
  const createLink = document.querySelector('.create-market-link');
  const connectLink = document.querySelector('.connect-market-link');
  const createBtn = document.querySelector('.create-market-btn');
  const connectBtn = document.querySelector('.connect-market-btn');
  const createInput = document.querySelectorAll('.create-market-input');
  const errorDivAll = document.querySelectorAll('.error-div');
  const h1_1 = document.querySelector('.create-market-h2-1');
  const formAlert = document.querySelector('.form-alert');
  const divFirst = document.querySelector('.div-first');
  const divSecond = document.querySelector('.div-second');
  // btns
  const signBtn = document.querySelectorAll('.sign-btn');
  const connBtn = document.querySelectorAll('.conn-btn');

  signBtn.forEach((btn) => btn.addEventListener('click', () => {
    divFirst.classList.add('animation-fade-out');
    divFirst.classList.add('animation-fade-out');
    divFirst.addEventListener('animationend', () => {
      divFirst.classList.add('d-none');
    });

    divSecond.classList.remove('d-none');
    divSecond.classList.add('animation-fade-in');
    h1_1.classList.add('d-none');
    createInput.forEach((element) => element.classList.remove('d-none'));
    createLink.classList.add('d-none');
    connectBtn.classList.add('d-none');
  }));
  connBtn.forEach((btn) => btn.addEventListener('click', () => {
    divFirst.classList.add('animation-fade-out');
    divFirst.addEventListener('animationend', () => {
      divFirst.classList.add('d-none');
    });
    divSecond.classList.remove('d-none');
    divSecond.classList.add('animation-fade-in');
    h1_1.classList.remove('d-none');
    createInput.forEach((element) => element.classList.add('d-none'));
    createLink.classList.remove('d-none');
    connectBtn.classList.remove('d-none');
  }));
  // Inputs
  const namee = document.querySelector('.market-input-name');
  const firstname = document.querySelector('.market-input-firstname');
  const date = document.querySelector('.market-input-date');
  const email = document.querySelector('.market-input-email');
  const phone = document.querySelector('.market-input-phone');
  const count_pass = document.querySelector('.market-input-count-password');
  const mk_name = document.querySelector('.market-input-mk-name');
  const mk_pass = document.querySelector('.market-input-mk-password');
  const mk_cf_pass = document.querySelector('.market-input-mk-cf-password');


  // ... (ton code d'événements ici — inchangé)

  // Masquer l’alerte quand on clique dessus
  formAlert.addEventListener('click', () => {
    formAlert.classList.add('d-none');
  });

  // Fonction d’affichage d’erreurs
  function showError(divClassName, message) {
    const errorDiv = document.querySelector(`.${divClassName}`);
    if (errorDiv) {
      errorDiv.innerHTML = message;
    }
  }

  createBtn.addEventListener('click', (e) => {
    e.preventDefault();
    formAlert.classList.add('d-none')
    if (namee.value.trim() == '' || firstname.value.trim() == '' || date.value.trim() == '' || email.value.trim() == '' || phone.value.trim == '' || count_pass.value.trim() == '' || mk_name.value.trim() == '' || mk_pass.value.trim() == '' || mk_cf_pass.value.trim() == '') {
      formAlert.classList.remove('d-none')
    }

    // Réinitialiser les erreurs
    document.querySelectorAll('.error').forEach(err => err.classList.remove('active'));

    let hasError = false;

    // Nom
    if (namee.value.trim().length < 3) {
      showError('name-error', "Le nom d'utilisateur doit faire au moins 3 caractères.");
      hasError = true;
    }

    // Prénom
    if (firstname.value.trim().length < 3) {
      showError('firstname-error', "Le prénom d'utilisateur doit faire au moins 3 caractères.");
      hasError = true;
    }

    // Date
    if (!date.value) {
      showError('date-error', "Veuillez entrer une date valide.");
      hasError = true;
    }

    // Email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email.value.trim())) {
      showError('email-error', "Email invalide.");
      hasError = true;
    }

    // Téléphone
    if ((phone.value.trim() !== '' && !/^\+?[0-9\s\-]{6,15}$/.test(phone.value.trim())) || phone.value.trim().length < 8) {
      showError('phone-error', "Numéro de téléphone invalide.");
      hasError = true;
    }
    // Mot de passe compte
    if (count_pass.value.trim().length < 6) {
      showError('password-count-error', "Le mot de passe doit contenir au moins 6 caractères.");
      hasError = true;
    }
    // Nom du marché
    if (mk_name.value.trim().length < 3) {
      showError('mk-name-error', "Le nom du marché doit contenir au moins 3 caractères.");
      hasError = true;
    }

    // Mot de passe
    if (count_pass.value.trim().length < 6) {
      showError('password-error', "Le mot de passe doit contenir au moins 6 caractères.");
      hasError = true;
    }

    // Confirmation mot de passe
    if (mk_cf_pass.value.trim().length < 6) {
      showError('password-cf-error', "Le mot de passe confirmé doit contenir au moins 6 caractères.");
      hasError = true;
    }

    // Conformité des mots de passe
    if (mk_pass.value.trim() !== mk_cf_pass.value.trim()) {
      showError('password-error', "Les mots de passe ne correspondent pas !");
      hasError = true;
    }

    if (!hasError) {
      formAlert.classList.remove('d-none');
      sendSignForm(namee.value.trim(), firstname.value.trim(), date.value.trim(), email.value.trim(), phone.value.trim(), count_pass.value.trim(), mk_name.value.trim(), mk_pass.value.trim());
    }
  });

  connectBtn.addEventListener('click', (e) => {
    e.preventDefault();
    formAlert.classList.add('d-none')
    if (email.value.trim() == '' || mk_name.value.trim == '' || mk_pass.value.trim() == '') {
      formAlert.classList.remove('d-none')
    }

    // Email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email.value.trim())) {
      showError('email-error', "Email invalide.");
      hasError = true;
    }

    // Nom du marché
    if (mk_name.value.trim().length < 3) {
      showError('mk-name-error', "Le nom du marché doit contenir au moins 3 caractères.");
      hasError = true;
    }

    // Mot de passe
    if (mk_pass.value.trim().length < 6) {
      showError('password-error', "Le mot de passe doit contenir au moins 6 caractères.");
      hasError = true;
    }

  });
  async function sendSignForm(name, firstname, date, email, phone, countPass, mk_name, pass) {
    try {
      const sendForm = await fetch(`sign.php`, {
        method: 'POST',
        headers: { "Content-Type": "Application/json" },
        body: JSON.stringify({
          name: `${name}`, firstname: `${firstname}`, date: `${date}`, email: `${email}`, phone: `${phone}`, countPass: `${countPass}`, mk_name: `${mk_name}`, pass: `${pass}`
        })
      })
      var response = await sendForm.json();
      if (response.status == 'success' && response.ssname !== '' && response.ssname !== 'undefined') {
        window.location.href = "main.php";
      }
    } catch {
      const msg = 'erreur';
    }
  }
});