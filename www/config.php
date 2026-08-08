<?php
session_start();

define('DB_HOST', 'localhost');
define('DB_NAME', 'pantryplus_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');


define('SITE_NAME', 'PantryPlus');
define('SITE_URL', 'http://localhost/pantryplus/');
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('RECIPES_IMG_DIR', __DIR__ . '/images/recipes/');
define('MAX_FILE_SIZE', 5242880);
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('SUPPORTED_LANGUAGES', ['ru', 'en', 'ka']);
define('DEFAULT_LANGUAGE', 'ru');


if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0777, true);
}
if (!file_exists(RECIPES_IMG_DIR)) {
    mkdir(RECIPES_IMG_DIR, 0777, true);
}


date_default_timezone_set('Europe/Moscow');


if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = DEFAULT_LANGUAGE;
}


function t($key) {
    global $translations;
    $lang = $_SESSION['lang'] ?? DEFAULT_LANGUAGE;
    return $translations[$lang][$key] ?? $key;
}


function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['session_token']);
}


function redirect($url) {
    header("Location: " . SITE_URL . $url);
    exit;
}

function jsonResponse($data) {
    header('Content-Type: application/json');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}


function clean($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

$translations = [
    'ru' => [
        'login' => 'Вход',
        'register' => 'Регистрация',
        'email' => 'Email',
        'password' => 'Пароль',
        'username' => 'Имя пользователя',
        'login_btn' => 'Войти',
        'register_btn' => 'Зарегистрироваться',
        'logout' => 'Выйти',
        'dashboard' => 'Панель управления',
        'pantry' => 'Моя кладовая',
        'recipes' => 'Рецепты',
        'shopping' => 'Список покупок',
        'profile' => 'Профиль',
        'add_product' => 'Добавить продукт',
        'search' => 'Поиск',
        'welcome' => 'Добро пожаловать',
        'my_pantry' => 'Моя кладовая',
        'recommended' => 'Рекомендуемые рецепты',
        'expiring_soon' => 'Скоро истекает',
        'no_products' => 'Нет продуктов',
        'no_recipes' => 'Нет рецептов',
        'add_to_pantry' => 'Добавить в кладовую',
        'add_to_shopping' => 'Добавить в список покупок',
        'cook_now' => 'Приготовить сейчас',
        'ingredients' => 'Ингредиенты',
        'instructions' => 'Инструкция',
        'cooking_time' => 'Время приготовления',
        'difficulty' => 'Сложность',
        'easy' => 'Легко',
        'medium' => 'Средне',
        'hard' => 'Сложно',
        'minutes' => 'минут',
        'servings' => 'Порций',
        'category' => 'Категория',
        'all_categories' => 'Все категории',
        'breakfast' => 'Завтрак',
        'lunch' => 'Обед',
        'dinner' => 'Ужин',
        'dessert' => 'Десерт',
        'snack' => 'Закуска',
        'save' => 'Сохранить',
        'cancel' => 'Отмена',
        'delete' => 'Удалить',
        'edit' => 'Редактировать',
        'quantity' => 'Количество',
        'expiry_date' => 'Срок годности',
        'add' => 'Добавить',
        'voice_assistant' => 'Голосовой помощник',
        'theme_light' => 'Светлая тема',
        'theme_dark' => 'Тёмная тема',
        'language' => 'Язык',
        'settings' => 'Настройки',
        'help' => 'Помощь',
        'about' => 'О приложении',
        'version' => 'Версия',
        'total_products' => 'Всего продуктов',
        'recipes_available' => 'Доступно рецептов',
        'shopping_list' => 'Список покупок',
        'items_to_buy' => 'Товаров к покупке',
        'clear_all' => 'Очистить всё',
        'confirm_delete' => 'Вы уверены?',
        'yes' => 'Да',
        'no' => 'Нет',
        'success' => 'Успешно',
        'error' => 'Ошибка',
        'warning' => 'Предупреждение',
        'info' => 'Информация',
        'loading' => 'Загрузка...',
        'no_results' => 'Ничего не найдено',
        'try_again' => 'Попробуйте снова',
        'back' => 'Назад',
        'next' => 'Далее',
        'finish' => 'Завершить',
        'search_placeholder' => 'Поиск рецептов...',
        'filter' => 'Фильтр',
        'sort_by' => 'Сортировать по',
        'newest' => 'Новые',
        'oldest' => 'Старые',
        'popular' => 'Популярные',
        'favorites' => 'Избранное',
        'add_to_favorites' => 'В избранное',
        'remove_from_favorites' => 'Убрать из избранного',
        'share' => 'Поделиться',
        'print' => 'Печать',
        'cooked' => 'Приготовлено',
        'mark_as_cooked' => 'Отметить как приготовленное',
        'rate' => 'Оценить',
        'leave_review' => 'Оставить отзыв',
        'your_rating' => 'Ваша оценка',
        'submit' => 'Отправить',
    ],
    'en' => [
        'login' => 'Login',
        'register' => 'Register',
        'email' => 'Email',
        'password' => 'Password',
        'username' => 'Username',
        'login_btn' => 'Sign In',
        'register_btn' => 'Sign Up',
        'logout' => 'Logout',
        'dashboard' => 'Dashboard',
        'pantry' => 'My Pantry',
        'recipes' => 'Recipes',
        'shopping' => 'Shopping List',
        'profile' => 'Profile',
        'add_product' => 'Add Product',
        'search' => 'Search',
        'welcome' => 'Welcome',
        'my_pantry' => 'My Pantry',
        'recommended' => 'Recommended Recipes',
        'expiring_soon' => 'Expiring Soon',
        'no_products' => 'No products',
        'no_recipes' => 'No recipes',
        'add_to_pantry' => 'Add to Pantry',
        'add_to_shopping' => 'Add to Shopping List',
        'cook_now' => 'Cook Now',
        'ingredients' => 'Ingredients',
        'instructions' => 'Instructions',
        'cooking_time' => 'Cooking Time',
        'difficulty' => 'Difficulty',
        'easy' => 'Easy',
        'medium' => 'Medium',
        'hard' => 'Hard',
        'minutes' => 'minutes',
        'servings' => 'Servings',
        'category' => 'Category',
        'all_categories' => 'All Categories',
        'breakfast' => 'Breakfast',
        'lunch' => 'Lunch',
        'dinner' => 'Dinner',
        'dessert' => 'Dessert',
        'snack' => 'Snack',
        'save' => 'Save',
        'cancel' => 'Cancel',
        'delete' => 'Delete',
        'edit' => 'Edit',
        'quantity' => 'Quantity',
        'expiry_date' => 'Expiry Date',
        'add' => 'Add',
        'voice_assistant' => 'Voice Assistant',
        'theme_light' => 'Light Theme',
        'theme_dark' => 'Dark Theme',
        'language' => 'Language',
        'settings' => 'Settings',
        'help' => 'Help',
        'about' => 'About',
        'version' => 'Version',
        'total_products' => 'Total Products',
        'recipes_available' => 'Recipes Available',
        'shopping_list' => 'Shopping List',
        'items_to_buy' => 'Items to Buy',
        'clear_all' => 'Clear All',
        'confirm_delete' => 'Are you sure?',
        'yes' => 'Yes',
        'no' => 'No',
        'success' => 'Success',
        'error' => 'Error',
        'warning' => 'Warning',
        'info' => 'Information',
        'loading' => 'Loading...',
        'no_results' => 'No results found',
        'try_again' => 'Try Again',
        'back' => 'Back',
        'next' => 'Next',
        'finish' => 'Finish',
        'search_placeholder' => 'Search recipes...',
        'filter' => 'Filter',
        'sort_by' => 'Sort By',
        'newest' => 'Newest',
        'oldest' => 'Oldest',
        'popular' => 'Popular',
        'favorites' => 'Favorites',
        'add_to_favorites' => 'Add to Favorites',
        'remove_from_favorites' => 'Remove from Favorites',
        'share' => 'Share',
        'print' => 'Print',
        'cooked' => 'Cooked',
        'mark_as_cooked' => 'Mark as Cooked',
        'rate' => 'Rate',
        'leave_review' => 'Leave Review',
        'your_rating' => 'Your Rating',
        'submit' => 'Submit',
    ],
    'ka' => [
        'login' => 'შესვლა',
        'register' => 'რეგისტრაცია',
        'email' => 'ელფოსტა',
        'password' => 'პაროლი',
        'username' => 'მომხმარებელი',
        'login_btn' => 'შესვლა',
        'register_btn' => 'რეგისტრაცია',
        'logout' => 'გამოსვლა',
        'dashboard' => 'მთავარი',
        'pantry' => 'ჩემი საკუჭნაო',
        'recipes' => 'რეცეპტები',
        'shopping' => 'საყიდლები',
        'profile' => 'პროფილი',
        'add_product' => 'პროდუქტის დამატება',
        'search' => 'ძებნა',
        'welcome' => 'მოგესალმებით',
        'my_pantry' => 'ჩემი საკუჭნაო',
        'recommended' => 'რეკომენდებული',
        'expiring_soon' => 'ვადა იწურება',
        'no_products' => 'პროდუქტები არ არის',
        'no_recipes' => 'რეცეპტები არ არის',
        'add_to_pantry' => 'საკუჭნაოში დამატება',
        'add_to_shopping' => 'საყიდლებში დამატება',
        'cook_now' => 'მომზადება',
        'ingredients' => 'ინგრედიენტები',
        'instructions' => 'ინსტრუქცია',
        'cooking_time' => 'მომზადების დრო',
        'difficulty' => 'სირთულე',
        'easy' => 'მარტივი',
        'medium' => 'საშუალო',
        'hard' => 'რთული',
        'minutes' => 'წუთი',
        'servings' => 'პორცია',
        'category' => 'კატეგორია',
        'all_categories' => 'ყველა',
        'breakfast' => 'საუზმე',
        'lunch' => 'სადილი',
        'dinner' => 'ვახშამი',
        'dessert' => 'დესერტი',
        'snack' => 'წასახემსებელი',
        'save' => 'შენახვა',
        'cancel' => 'გაუქმება',
        'delete' => 'წაშლა',
        'edit' => 'რედაქტირება',
        'quantity' => 'რაოდენობა',
        'expiry_date' => 'ვარგისიანობა',
        'add' => 'დამატება',
        'voice_assistant' => 'ხმოვანი ასისტენტი',
        'theme_light' => 'ღია თემა',
        'theme_dark' => 'მუქი თემა',
        'language' => 'ენა',
        'settings' => 'პარამეტრები',
        'help' => 'დახმარება',
        'about' => 'შესახებ',
        'version' => 'ვერსია',
        'total_products' => 'პროდუქტები',
        'recipes_available' => 'რეცეპტები',
        'shopping_list' => 'საყიდლების სია',
        'items_to_buy' => 'შესაძენი',
        'clear_all' => 'ყველაფრის წაშლა',
        'confirm_delete' => 'დარწმუნებული ხართ?',
        'yes' => 'კი',
        'no' => 'არა',
        'success' => 'წარმატებით',
        'error' => 'შეცდომა',
        'warning' => 'გაფრთხილება',
        'info' => 'ინფორმაცია',
        'loading' => 'იტვირთება...',
        'no_results' => 'ვერაფერი მოიძებნა',
        'try_again' => 'სცადეთ თავიდან',
        'back' => 'უკან',
        'next' => 'შემდეგი',
        'finish' => 'დასრულება',
        'search_placeholder' => 'მოძებნეთ რეცეპტები...',
        'filter' => 'ფილტრი',
        'sort_by' => 'დალაგება',
        'newest' => 'ახალი',
        'oldest' => 'ძველი',
        'popular' => 'პოპულარული',
        'favorites' => 'რჩეულები',
        'add_to_favorites' => 'რჩეულებში',
        'remove_from_favorites' => 'რჩეულებიდან',
        'share' => 'გაზიარება',
        'print' => 'ბეჭდვა',
        'cooked' => 'მომზადებული',
        'mark_as_cooked' => 'მომზადებულად მონიშვნა',
        'rate' => 'შეფასება',
        'leave_review' => 'კომენტარი',
        'your_rating' => 'თქვენი შეფასება',
        'submit' => 'გაგზავნა',
    ]
];
?>