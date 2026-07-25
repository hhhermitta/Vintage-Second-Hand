// прокрутка к якорям
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function(e) {
    const targetId = this.getAttribute('href');
    if (targetId === '#') return;
    const target = document.querySelector(targetId);
    if (target) {
      e.preventDefault();
      target.scrollIntoView({ behavior: 'auto' });
    }
  });
});

// Модалки открытие / закрытие
const modals = {
  login: document.getElementById('loginModal'),
  register: document.getElementById('registerModal'),
  feedback: document.getElementById('feedbackModal')
};

function openModal(modal) {
  modal.classList.add('active');
  document.body.style.overflow = 'hidden';
}
function closeModal(modal) {
  modal.classList.remove('active');
  document.body.style.overflow = '';
}

// кнопки открытия
document.querySelector('.btn-login').addEventListener('click', e => {
  e.preventDefault();
  openModal(modals.login);
});
document.querySelector('.btn-register').addEventListener('click', e => {
  e.preventDefault();
  openModal(modals.register);
});

// закрытие по крестику
document.querySelectorAll('.close-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    const modalId = this.dataset.modal;
    if (modalId === 'loginModal') closeModal(modals.login);
    else if (modalId === 'registerModal') closeModal(modals.register);
    else if (modalId === 'feedbackModal') closeModal(modals.feedback);
  });
});

// закрытие по клику на оверлей
document.querySelectorAll('.modal-overlay').forEach(overlay => {
  overlay.addEventListener('click', function() {
    const modal = this.closest('.modal');
    if (modal) closeModal(modal);
  });
});


// валидация форм
function validateField(input) {
  const field = input.closest('.text-field');
  const msg = field.querySelector('.text-field__message');
  const valid = input.checkValidity();
  input.classList.toggle('valid', valid);
  input.classList.toggle('invalid', !valid);
  msg.textContent = valid ? 'Отлично!' : (input.validationMessage || 'Заполните поле');
  msg.className = 'text-field__message ' + (valid ? 'success' : 'error');
  return valid;
}

function validateForm(form) {
  let allValid = true;
  form.querySelectorAll('input, textarea').forEach(input => {
    if (!validateField(input)) allValid = false;
  });
  return allValid;
}

// форма входа
document.getElementById('loginForm').addEventListener('submit', function(e) {
  e.preventDefault();
  if (validateForm(this)) {
    alert('Форма входа отправлена (демо)');
    this.reset();
    this.querySelectorAll('input').forEach(i => i.classList.remove('valid', 'invalid'));
    closeModal(modals.login);
  }
});

// форма регистрации
document.getElementById('registerForm').addEventListener('submit', function(e) {
  e.preventDefault();
  const pass = document.getElementById('regPassword');
  const confirm = document.getElementById('regConfirm');
  if (pass.value !== confirm.value) {
    confirm.setCustomValidity('Пароли не совпадают');
    validateField(confirm);
    confirm.setCustomValidity('');
    return;
  }
  if (validateForm(this)) {
    alert('Регистрация выполнена (демо)');
    this.reset();
    this.querySelectorAll('input').forEach(i => i.classList.remove('valid', 'invalid'));
    closeModal(modals.register);
  }
});

// корзина
let cart = JSON.parse(localStorage.getItem('vintageCart')) || [];
const cartIcon = document.querySelector('.cart-icon');
let cartCount = cartIcon.querySelector('.cart-count');
if (!cartCount) {
  cartCount = document.createElement('span');
  cartCount.className = 'cart-count';
  cartIcon.appendChild(cartCount);
}

function updateCart() {
  const total = cart.reduce((sum, item) => sum + item.quantity, 0);
  cartCount.textContent = total;
  localStorage.setItem('vintageCart', JSON.stringify(cart));
}

// добавление товара в корзину
document.querySelectorAll('.btn-add').forEach(btn => {
  btn.addEventListener('click', function() {
    const card = this.closest('.product-card');
    const name = card.querySelector('.product-info h3').textContent.trim();
    const priceText = card.querySelector('.product-info .price').textContent;
    const price = parseInt(priceText.match(/(\d[\d\s]*)/)[1].replace(/\s/g, ''), 10);
    const existing = cart.find(item => item.name === name);
    if (existing) existing.quantity++;
    else cart.push({ name, price, quantity: 1 });
    updateCart();
    alert('Товар добавлен в корзину');
  });
});

// просмотр / очистка корзины
cartIcon.addEventListener('click', function() {
  if (!cart.length) {
    alert('Корзина пуста');
    return;
  }
  let msg = 'Корзина:\n';
  let total = 0;
  cart.forEach((item, i) => {
    const sum = item.price * item.quantity;
    total += sum;
    msg += (i+1) + '. ' + item.name + ' x ' + item.quantity + ' = ' + sum + ' руб.\n';
  });
  msg += '\nИтого: ' + total + ' руб.\nОчистить корзину? (ОК — да, Отмена — нет)';
  if (confirm(msg)) {
    cart = [];
    updateCart();
    alert('Корзина очищена');
  }
});

updateCart();

// Кнопка Вторая жизнь
document.getElementById('secondLife')?.addEventListener('click', function() {
  alert('Вторая жизнь вещей — наша философия!');
});

// обратная связь
const feedbackBtn = document.getElementById('feedbackButton');
const feedbackModal = modals.feedback;

feedbackBtn.addEventListener('click', e => {
  e.preventDefault();
  openModal(feedbackModal);
});

document.getElementById('feedbackForm').addEventListener('submit', function(e) {
  e.preventDefault();
  if (!validateForm(this)) return;

  const data = {
    name: document.getElementById('feedbackName').value.trim(),
    email: document.getElementById('feedbackEmail').value.trim(),
    message: document.getElementById('feedbackMessage').value.trim()
  };

  fetch('save_feedback.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: new URLSearchParams(data)
  })
  .then(res => res.json())
  .then(result => {
    if (result.success) {
      alert('Спасибо! Сообщение отправлено.');
      this.reset();
      this.querySelectorAll('input, textarea').forEach(i => i.classList.remove('valid', 'invalid'));
      closeModal(feedbackModal);
    } else {
      alert('Ошибка: ' + (result.message || 'неизвестная'));
    }
  })
  .catch(() => alert('Ошибка соединения. Попробуйте позже.'));
});
