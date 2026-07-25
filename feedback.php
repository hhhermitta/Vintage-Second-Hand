<?php
// подключение к бд
$host = 'localhost';
$dbname = 'victoria';
$user = 'root'; 
$pass = '1234';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Ошибка подключения к БД: ' . $e->getMessage());
}

// получение всех отзывов (от новых к старым)
$stmt = $pdo->query("SELECT * FROM feedback ORDER BY id DESC");
$feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Отзывы и вопросы | Винтаж</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="styles.css">

  <link rel="icon" href="icons\icon-32.ico" type="image/x-icon">
  <script src="script.js" defer></script>
</head>
<body>

<!-- навигация -->
<header class="navbar">
  <div class="container nav-wrapper">
    <div class="logo">
      <i class="fas fa-tshirt"></i> Винтаж
    </div>
    <div class="nav-links">
      <a href="index.html#top">Главная</a>
      <div class="catalog-dropdown">
        <a href="index.html#catalog">Каталог <i class="fas fa-chevron-down" style="font-size:12px; margin-left:5px;"></i></a>
        <div class="dropdown-content">
          <a href="index.html#catalog"><i class="fas fa-female" style="margin-right:8px;"></i>Платья</a>
          <a href="index.html#catalog"><i class="fas fa-tshirt" style="margin-right:8px;"></i>Блузки</a>
          <a href="index.html#catalog"><i class="fas fa-jeans" style="margin-right:8px;"></i>Джинсы</a>
          <a href="index.html#catalog"><i class="fas fa-jeans" style="margin-right:8px;"></i>Юбки</a>
          <a href="index.html#catalog"><i class="fas fa-shopping-bag" style="margin-right:8px;"></i>Аксессуары</a>
        </div>
      </div>
      <a href="feedback.php" style="border-bottom-color: #c9a87c;">Отзывы</a> <!-- активная вкладка -->
      <a href="index.html#about">О нас</a>
      <a href="index.html#delivery">Доставка</a>
    </div>
    <div class="nav-actions">
      <button class="btn-register"><i class="fas fa-user-plus"></i> Регистрация</button>
      <button class="btn-login"><i class="fas fa-sign-in-alt"></i> Вход</button>
      <span class="cart-icon"><i class="fas fa-shopping-bag"></i></span>
    </div>
  </div>
</header>

<!-- баннер -->
<section class="hero" style="background: #efe6da; padding: 30px 0 20px;">
  <div class="container hero-content" style="justify-content: center;">
    <div class="hero-text" style="text-align: center;">
      <h1 style="font-size: 36px;">Отзывы и <span>вопросы</span></h1>
      <p style="max-width: 100%;">Здесь собраны сообщения от наших клиентов. Вы тоже можете оставить свой отзыв или задать вопрос – нажмите на кнопку в правом нижнем углу.</p>
    </div>
  </div>
</section>

<!-- отзывы -->
<div class="container">
  <h2 class="section-title"><i class="fas fa-comments" style="margin-right: 14px;"></i>Все сообщения</h2>

  <?php if (count($feedbacks) === 0): ?>
    <p style="font-size: 18px; color: #5f4c38; text-align: center; padding: 40px 0;">Пока нет ни одного отзыва. Будьте первым!</p>
  <?php else: ?>
    <div class="catalog-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
      <?php foreach ($feedbacks as $fb): ?>
        <div class="product-card" style="background: #fcf9f4; padding: 20px; border-radius: 18px; box-shadow: 0 4px 12px rgba(0,0,0,0.06);">
          <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
            <i class="fas fa-user-circle" style="font-size: 32px; color: #b8946e;"></i>
            <div>
              <strong style="font-size: 18px; color: #1e1b17;"><?= htmlspecialchars($fb['name']) ?></strong>
              <div style="font-size: 13px; color: #7a654e;">
                <i class="fas fa-envelope"></i> <?= htmlspecialchars($fb['email']) ?>
              </div>
            </div>
          </div>
          <p style="font-size: 16px; line-height: 1.6; color: #2d2a24; margin: 8px 0 0; background: #ede3d7; padding: 12px 16px; border-radius: 12px;">
            <?= nl2br(htmlspecialchars($fb['message'])) ?>
          </p>
          <div style="font-size: 12px; color: #8f7f6b; margin-top: 12px; text-align: right;">
            <i class="far fa-clock"></i> <?= date('d.m.Y H:i', strtotime($fb['created_at'] ?? 'now')) ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<!-- футер -->
<footer class="footer">
  <div class="container">
    <div class="footer-content">
      <div>
        <h4><i class="fas fa-store-alt"></i> Винтаж</h4>
        <p>Секонд-хенд с душой. Мы отбираем лучшие вещи из Европы и США.</p>
        <p style="margin-top:8px;"><i class="fas fa-map-pin" style="color:#b8946e;"></i> Москва, ул. Тверская, 13/2</p>
      </div>
      <div>
        <h4>Каталог</h4>
        <a href="index.html#catalog"><i class="fas fa-chevron-right" style="font-size:10px;"></i> Платья</a>
        <a href="index.html#catalog"><i class="fas fa-chevron-right" style="font-size:10px;"></i> Блузки</a>
        <a href="index.html#catalog"><i class="fas fa-chevron-right" style="font-size:10px;"></i> Джинсы</a>
        <a href="index.html#catalog"><i class="fas fa-chevron-right" style="font-size:10px;"></i> Юбки</a>
        <a href="index.html#catalog"><i class="fas fa-chevron-right" style="font-size:10px;"></i> Аксессуары</a>
      </div>
      <div>
        <h4>Информация</h4>
        <a href="index.html#about">О магазине</a>
        <a href="index.html#delivery">Доставка и оплата</a>
        <a href="#">Возврат</a>
      </div>
      <div>
        <h4>Контакты</h4>
        <p class="contact-item"><i class="fas fa-phone-alt"></i> +7 (989) 189-67-67</p>
        <p class="contact-item"><i class="fas fa-envelope"></i> info@vintage-second.ru</p>
        <div class="social-icons">
          <a href="#"><i class="fab fa-telegram-plane"></i></a>
          <a href="#"><i class="fab fa-vk"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <i class="fas fa-copyright"></i> 2026 Винтаж Секонд-хенд. Все права защищены.
    </div>
  </div>
</footer>

<!-- кнопка написать нам -->
<div id="feedbackButton" class="feedback-fab" title="Написать нам">
  <i class="fas fa-comment-dots"></i>
</div>

<!-- модальное окно обратной связи -->
<div id="feedbackModal" class="modal">
  <div class="modal-overlay"></div>
  <div class="modal-content">
    <span class="close-btn" data-modal="feedbackModal">&times;</span>
    <h2><i class="fas fa-comment"></i> Обратная связь</h2>
    <form id="feedbackForm" novalidate>
      <div class="text-field">
        <label for="feedbackName">Ваше имя</label>
        <input type="text" id="feedbackName" required placeholder="Иван">
        <div class="text-field__message"></div>
      </div>
      <div class="text-field">
        <label for="feedbackEmail">Email</label>
        <input type="email" id="feedbackEmail" required placeholder="example@mail.ru">
        <div class="text-field__message"></div>
      </div>
      <div class="text-field">
        <label for="feedbackMessage">Сообщение</label>
        <textarea id="feedbackMessage" rows="4" required placeholder="Ваш отзыв или вопрос..."></textarea>
        <div class="text-field__message"></div>
      </div>
      <button type="submit" class="btn-submit"><i class="fas fa-paper-plane"></i> Отправить</button>
    </form>
  </div>
</div>

<!--модалки входа / регистрации -->
<div id="loginModal" class="modal">
  <div class="modal-overlay"></div>
  <div class="modal-content">
    <span class="close-btn" data-modal="loginModal">&times;</span>
    <h2><i class="fas fa-sign-in-alt"></i> Вход</h2>
    <form id="loginForm" novalidate>
      <div class="text-field">
        <label for="loginEmail">Email</label>
        <input type="email" id="loginEmail" required placeholder="example@mail.ru">
        <div class="text-field__message"></div>
      </div>
      <div class="text-field">
        <label for="loginPassword">Пароль</label>
        <input type="password" id="loginPassword" required minlength="6" placeholder="******">
        <div class="text-field__message"></div>
      </div>
      <button type="submit" class="btn-submit">Войти</button>
    </form>
  </div>
</div>

<div id="registerModal" class="modal">
  <div class="modal-overlay"></div>
  <div class="modal-content">
    <span class="close-btn" data-modal="registerModal">&times;</span>
    <h2><i class="fas fa-user-plus"></i> Регистрация</h2>
    <form id="registerForm" novalidate>
      <div class="text-field">
        <label for="regName">Имя</label>
        <input type="text" id="regName" required placeholder="Иван">
        <div class="text-field__message"></div>
      </div>
      <div class="text-field">
        <label for="regEmail">Email</label>
        <input type="email" id="regEmail" required placeholder="example@mail.ru">
        <div class="text-field__message"></div>
      </div>
      <div class="text-field">
        <label for="regPassword">Пароль</label>
        <input type="password" id="regPassword" required minlength="6" placeholder="******">
        <div class="text-field__message"></div>
      </div>
      <div class="text-field">
        <label for="regConfirm">Подтвердите пароль</label>
        <input type="password" id="regConfirm" required minlength="6" placeholder="******">
        <div class="text-field__message"></div>
      </div>
      <button type="submit" class="btn-submit">Зарегистрироваться</button>
    </form>
  </div>
</div>

<!-- подключение js -->
<script src="script.js"></script>

<script>
  if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('sw.js')
      .then(reg => console.log('SW registered:', reg))
      .catch(err => console.log('SW registration failed:', err));
  }
</script>
</body>
</html>