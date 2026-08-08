 <?php
require_once 'config.php';
require_once 'User.php';

$user = new User();
$isLoggedIn = false;
$userData = null;

if (isset($_SESSION['session_token'])) {
    $auth = $user->validateSession($_SESSION['session_token']);
    if ($auth['success']) {
        $isLoggedIn = true;
        $userData = $auth['user'];
    }
}

if (!$isLoggedIn) {
    header('Location: index.php');
    exit;
}

$lang = $_SESSION['lang'] ?? 'ru';
$sessionToken = $_SESSION['session_token'];


$translations = [
    'ru' => [
         'choose_avatar' => 'Выберите аватар',
    'upload_photo' => ' Загрузить свое фото',
    'avatar_size_limit' => 'Максимальный размер: 2MB. JPG, PNG, WEBP',
 'clear_all' => ' Очистить все ',
        'profile'=>' Профиль',
        'Add to pantry ' => ' Добавить в кладовую ',
        'List is empty' => 'Список пуст ',
        'Not available' => 'Нет ингредиента ',
        'Not enough' => 'Не хватает ', 
        'or enter name'=>'Или введите название',
            'cmd_show_pantry' => 'Покажи кладовую',
    'choose product' => 'Выберите продукт',
    'cmd_what_in_fridge' => 'Что у меня есть',
    'cmd_add_to_shopping' => 'Добавь в список',
    'cmd_show_recipes' => 'Покажи рецепты',
    'cmd_what_to_cook' => 'Что приготовить',
    'cmd_add_product' => 'Добавь продукт',
    'cmd_help' => 'Помощь',
    'cmd_hello' => 'Привет',
    'cmd_thanks' => 'Спасибо',
    'cmd_bye' => 'Пока',
    'speak_now' => 'Говорите сейчас',
    'command_not_recognized' => 'Команда не распознана',
    'try_again' => 'Попробуйте еще раз',
    'ai_thinking' => 'AI думает...',
    'ai_ready' => 'Готов отвечать!',
        'pcs' => 'шт',
        'kg' => 'кг',
        'g' => 'г',
        'l' => 'л',
        'ml' => 'мл',
        'pack' => 'упак',
        'bunch' => 'пучок',
        'can' => 'банка',
        'head' => 'головка',
        'dashboard' => 'Панель управления',
        'pantry' => 'Моя кладовая',
        'recipes' => 'Рецепты',
        'shopping' => 'Список покупок',
        'assistant' => 'Голосовой помощник',
        'welcome' => 'Добро пожаловать',
        'total_products' => 'Всего продуктов',
        'expiring_soon' => 'Истекает скоро',
        'to_buy' => 'К покупке',
        'recipes_available' => 'Рецептов',
        'add_product' => 'Добавить продукт',
        'refresh' => 'Обновить',
        'all_categories' => 'Все категории',
        'search_recipes' => 'Поиск рецептов...',
        'voice_assistant' => 'Голосовой ассистент',
        'logout' => 'Выйти',
        'category' => 'Категория',
           'camera' => 'Камера',
          'gallery' => 'Галерея',
         'product_photo' => 'Фото продукта',
         'remove_photo' => 'Удалить фото',
          'take_photo' => 'Сделайте фото',
         'photograph' => 'Сфотографировать',
        'product' => 'Продукт',
        'quantity' => 'Количество',
        'expiry_date' => 'Срок годности',
        'add' => 'Добавить',
        'cancel' => 'Отмена',
        'select_category' => 'Выберите категорию',
        'select_product' => 'Сначала выберите категорию',
        'empty_pantry' => 'Кладовая пуста',
        'loading' => 'Загрузка...',
        'recommended' => 'Рекомендуемые рецепты',
        'minutes' => 'мин',
        'can_cook' => 'Можно приготовить',
        'match' => 'Совпадение',
        'available_commands' => 'Доступные команды',
        'click_to_speak' => 'Нажмите и говорите',
        'listening' => 'Слушаю...',
        'chat_with_ai' => 'Чат с AI ассистентом',
        'type_message' => 'Введите сообщение...',
        'send' => 'Отправить',
        'ai_assistant' => 'AI Ассистент',
        'ai_greeting' => 'Привет! Я ваш кулинарный помощник. Спросите меня о рецептах, продуктах или что можно приготовить!',
        'ingredient' => 'Ингредиенты ',
        'Instruction' => 'Инструкция',
        'Available' => 'Есть ',
        'Need' => 'Нужно ',
        'Need more' => 'Нужно еще ',
        'No products'=> 'Нет продуктов'
    ],
    'en' => [
          'choose_avatar' => 'Choose Avatar',
    'upload_photo' => ' Upload Photo',
    'avatar_size_limit' => 'Max size: 2MB. JPG, PNG, WEBP',
        'No products' => 'No products',
        'profile'=> ' Profile ',
        'camera' => ' Camera',
         'gallery' => ' Gallery',
            'product_photo' => 'Product photo',
            'remove_photo' => 'Remove photo',
         'take_photo' => 'Take a photo',
             'photograph' => 'Capture',
             'or enter name'=>'Or enter name',
        ' clear_all' => ' Clear all ',
        'Add to pantry ' => ' Add to pantry ',
        'List is empty' => 'List is empty ',
        'Not available' => 'Not available ',
        'Need more' => 'Need more ',
         'Need' => 'Need ' ,
        'Available' => 'Available ',
        'Instruction' => 'Instruction',
                'or enter  name'=>'Or enter  name',
        'ingredient' => 'Ingredients',
        'choose product' => 'Choose product',
        'cmd_show_pantry' => 'Show pantry',
    'cmd_what_in_fridge' => 'What do I have',
    'cmd_add_to_shopping' => 'Add to shopping list',
    'cmd_show_recipes' => 'Show recipes',
    'cmd_what_to_cook' => 'What to cook',
    'cmd_add_product' => 'Add product',
    'cmd_help' => 'Help',
    'cmd_hello' => 'Hello',
    'cmd_thanks' => 'Thanks',
    'cmd_bye' => 'Bye',
    'speak_now' => 'Speak now',
    'command_not_recognized' => 'Command not recognized',
    'try_again' => 'Try again',
    'ai_thinking' => 'AI thinking...',
    'ai_ready' => 'Ready to answer!',
            'pcs' => 'pcs',
         'kg' => 'kg',
         'g' => 'g',
         'l' => 'L',
        'ml' => 'ml',
        'pack' => 'pack',
        'bunch' => 'bunch',
        'can' => 'can',
        'head' => 'head',
        'dashboard' => 'Dashboard',
        'pantry' => 'My Pantry',
        'recipes' => 'Recipes',
        'shopping' => 'Shopping List',
        'assistant' => 'Voice Assistant',
        'welcome' => 'Welcome',
        'total_products' => 'Total Products',
        'expiring_soon' => 'Expiring Soon',
        'to_buy' => 'To Buy',
        'recipes_available' => 'Recipes',
        'add_product' => 'Add Product',
        'refresh' => 'Refresh',
        'all_categories' => 'All Categories',
        'search_recipes' => 'Search recipes...',
        'voice_assistant' => 'Voice Assistant',
        'logout' => 'Logout',
        'category' => 'Category',
        'product' => 'Product',
        'quantity' => 'Quantity',
        'expiry_date' => 'Expiry date',
        'add' => 'Add',
        'cancel' => 'Cancel',
        'select_category' => 'Select category',
        'select_product' => 'Select category first',
        'empty_pantry' => 'Pantry is empty',
        'loading' => 'Loading...',
        'recommended' => 'Recommended Recipes',
        'minutes' => 'min',
        'can_cook' => 'Can cook',
        'match' => 'Match',
        'available_commands' => 'Available Commands',
        'click_to_speak' => 'Click and speak',
        'listening' => 'Listening...',
        'chat_with_ai' => 'Chat with AI Assistant',
        'type_message' => 'Type a message...',
        'send' => 'Send',
        'ai_assistant' => 'AI Assistant',
        'ai_greeting' => 'Hi! I am your cooking assistant. Ask me about recipes, products, or what you can cook!',
        'Not enough' => 'Not enough ', 
    ],
    'ka' => [
         'choose_avatar' => 'აირჩიეთ ავატარი',
    'upload_photo' => ' ფოტოს ატვირთვა',
    'avatar_size_limit' => 'მაქს ზომა: 2MB. JPG, PNG, WEBP',
 'No products'=> 'პროდუქტები არ არის',
    'profile' => 'პროფილი ',
           'camera' => ' კამერა',
    'gallery' => ' გალერეა',
    'product_photo' => 'პროდუქტის ფოტო',
    'remove_photo' => 'ფოტოს წაშლა',
    'take_photo' => 'გადაიღეთ ფოტო',
    'photograph' => 'გადაღება',
    'or enter name'=>'ან შეიყვანეთ სახელი',
        ' clear_all' => ' ყველას წაშლა ',
          'Add to pantry ' => ' დაამატე საკუჭნაოში ',
        'List is empty' => 'სია ცარიელია ',
          'Not available' => 'ინგრედიენტი არ არის ',
        'Not enough' => 'აკლია ', 
        'Need more' => 'დამატებით საჭიროა ',
        'Need' => 'საჭიროა ',
        'Available' => 'არის ',
 'Instruction' => 'ინსტრუქცია',
    'ingredient' => 'ინგრიდიენტები ',
           'or enter  name'=>'ან ჩაწერეთ სახელი ',
    'choose product' => 'აირჩიეთ პროდუქტი ',
        'cmd_show_pantry' => 'საკუჭნაოს ჩვენება',
    'cmd_what_in_fridge' => 'რა მაქვს',
    'cmd_add_to_shopping' => 'საყიდლებში დამატება',
    'cmd_show_recipes' => 'რეცეპტების ჩვენება',
    'cmd_what_to_cook' => 'რა მოვამზადო',
    'cmd_add_product' => 'პროდუქტის დამატება',
    'cmd_help' => 'დახმარება',
    'cmd_hello' => 'გამარჯობა',
    'cmd_thanks' => 'მადლობა',
    'cmd_bye' => 'ნახვამდის',
    'speak_now' => 'ილაპარაკეთ',
    'command_not_recognized' => 'ბრძანება არ არის ამოცნობილი',
    'try_again' => 'სცადეთ კიდევ',
    'ai_thinking' => 'AI ფიქრობს...',
    'ai_ready' => 'მზად ვარ პასუხისთვის!',
          'pcs' => 'ც',
        'kg' => 'კგ',
        'g' => 'გ',
        'l' => 'ლ',
         'ml' => 'მლ',
            'pack' => 'შეკვრა',
         'bunch' => 'კონა',
         'can' => 'ქილა',
        'head' => 'თავი',
        'dashboard' => 'მთავარი',
        'pantry' => 'საკუჭნაო',
        'recipes' => 'რეცეპტები',
        'shopping' => 'საყიდლები',
        'assistant' => 'ხმოვანი ასისტენტი',
        'welcome' => 'მოგესალმებით',
        'total_products' => 'პროდუქტები',
        'expiring_soon' => 'ვადა იწურება',
        'to_buy' => 'შესაძენი',
        'recipes_available' => 'რეცეპტები',
        'add_product' => 'დამატება',
        'refresh' => 'განახლება',
        'all_categories' => 'ყველა',
        'search_recipes' => 'ძებნა...',
        'voice_assistant' => 'ხმოვანი ასისტენტი',
        'logout' => 'გამოსვლა',
        'category' => 'კატეგორია',
        'product' => 'პროდუქტი',
        'quantity' => 'რაოდენობა',
        'expiry_date' => 'ვადა',
        'add' => 'დამატება',
        'cancel' => 'გაუქმება',
        'select_category' => 'აირჩიეთ კატეგორია',
        'select_product' => 'ჯერ აირჩიეთ კატეგორია',
        'empty_pantry' => 'საკუჭნაო ცარიელია',
        'loading' => 'იტვირთება...',
        'recommended' => 'რეკომენდებული',
        'minutes' => 'წთ',
        'can_cook' => 'შესაძლებელია',
        'match' => 'შესაბამისობა',
        'available_commands' => 'ხელმისაწვდომი ბრძანებები',
        'click_to_speak' => 'დააჭირეთ და ილაპარაკეთ',
        'listening' => 'ვუსმენ...',
        'chat_with_ai' => 'ჩატი AI ასისტენტთან',
        'type_message' => 'შეიყვანეთ შეტყობინება...',
        'send' => 'გაგზავნა',
        'ai_assistant' => 'AI ასისტენტი',
        'ai_greeting' => 'გამარჯობა! მე თქვენი კულინარიული ასისტენტი ვარ. მკითხეთ რეცეპტებზე, პროდუქტებზე ან რისი მომზადება შეიძლება!',
    ]
];


$t = $translations[$lang];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>PantryPlus - <?php echo $t['dashboard']; ?></title>
    <meta name="theme-color" content="#0d1117">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="icon" type="image/x-icon" href="/images/favicon.ico">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        body.dark-theme { background: linear-gradient(135deg, #0a0e17 0%, #0d1117 100%); color: #e6edf3; }
        body.light-theme { background: linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%); color: #1e293b; }
        .glass-card { background: rgba(22, 23, 34, 0.95); backdrop-filter: blur(10px); border: 1px solid rgba(48, 54, 61, 0.6); border-radius: 20px; transition: all 0.3s ease; }
        body.light-theme .glass-card { background: rgba(255, 255, 255, 0.95); border: 1px solid rgba(203, 213, 225, 0.8); }
        .sidebar-item { transition: all 0.2s; border-left: 3px solid transparent; padding: 12px 16px; cursor: pointer; }
        .sidebar-item:hover { background: rgba(16, 185, 129, 0.1); }
        .sidebar-item.active { background: linear-gradient(90deg, rgba(16, 185, 129, 0.15), transparent); border-left-color: #10b981; color: #10b981; }
        body.light-theme .sidebar-item.active { background: linear-gradient(90deg, rgba(16, 185, 129, 0.12), rgba(16, 185, 129, 0.02)); color: #059669; }
        .btn-primary { background: linear-gradient(135deg, #10b981 0%, #059669 100%); transition: all 0.3s ease; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(16, 185, 129, 0.4); }
        .btn-purple { background: linear-gradient(135deg, #8b5cf6, #6d28d9); transition: all 0.3s ease; }
        .btn-purple:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(139, 92, 246, 0.4); }
        .voice-btn { background: linear-gradient(135deg, #8b5cf6, #6d28d9); animation: voicePulse 2s infinite; }
        .voice-btn.listening { animation: voicePulseFast 0.5s infinite; background: linear-gradient(135deg, #ef4444, #dc2626); }
        @keyframes voicePulse { 0%,100%{ box-shadow:0 0 0 0 rgba(139,92,246,0.7) } 50%{ box-shadow:0 0 0 10px rgba(139,92,246,0) } }
        @keyframes voicePulseFast { 0%,100%{ box-shadow:0 0 0 0 rgba(239,68,68,0.7) } 50%{ box-shadow:0 0 0 15px rgba(239,68,68,0) } }
        .page-content { display: none; animation: fadeInUp 0.4s ease; }
        .page-content.active { display: block; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .toast { position: fixed; bottom: 30px; right: 30px; background: #10b981; color: white; padding: 14px 24px; border-radius: 12px; z-index: 1000; animation: slideInRight 0.3s ease; }
        @keyframes slideInRight { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        .modal { position: fixed; inset: 0; background: rgba(0,0,0,0.8); display: flex; align-items: center; justify-content: center; z-index: 100; }
        .modal.hidden { display: none; }
        .lang-selector { display: flex; gap: 8px; background: rgba(16, 185, 129, 0.1); padding: 5px; border-radius: 12px; }
        .lang-btn { padding: 6px 12px; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 500; background: transparent; border: none; color: #9ca3af; }
        .lang-btn.active { background: #10b981; color: white; }
        body.light-theme .lang-btn { color: #64748b; }
        select, input { color: #e6edf3 !important; }
        body.light-theme select, body.light-theme input { color: #1e293b !important; background: rgba(255, 255, 255, 0.9) !important; }
        select option { background: #1a202c; color: #e6edf3; }
        body.light-theme select option { background: white; color: #1e293b; }
        .recipe-card { cursor: pointer; transition: all 0.3s ease; }
        .recipe-card:hover { transform: translateY(-5px); border-color: #10b981; }
        .recipe-image { height: 180px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #1a202c, #0d1117); border-radius: 16px 16px 0 0; overflow: hidden; }
        body.light-theme .recipe-image { background: linear-gradient(135deg, #e2e8f0, #cbd5e1); }
        .recipe-image img { width: 100%; height: 100%; object-fit: cover; }
        .recipe-image i { font-size: 64px; color: #10b981; }
        .chat-message { max-width: 80%; padding: 12px 16px; border-radius: 18px; margin-bottom: 12px; }
        .chat-message.user { background: #10b981; color: white; margin-left: auto; border-bottom-right-radius: 4px; }
        .chat-message.bot { background: rgba(48, 54, 61, 0.8); color: #e6edf3; margin-right: auto; border-bottom-left-radius: 4px; }
        body.light-theme .chat-message.bot { background: rgba(203, 213, 225, 0.8); color: #1e293b; }

@media (max-width: 1024px) {
    /* Планшеты */
    .sidebar-mobile {
        position: fixed;
        left: -320px;
        top: 0;
        height: 100vh;
        height: 100dvh; 
        z-index: 100;
        transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        width: 300px;
        overflow-y: auto;
        box-shadow: 5px 0 25px rgba(0, 0, 0, 0.3);
    }
    
    .sidebar-mobile.open {
        left: 0;
    }
    
    .overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
        z-index: 99;
        display: none;
        backdrop-filter: blur(2px);
        transition: opacity 0.3s ease;
    }
    
    .overlay.open {
        display: block;
    }
    

    #mobileMenuBtn {
        position: fixed;
        top: 15px;
        right: 25px;
        z-index: 0;
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: rgba(22, 27, 34, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(48, 54, 61, 0.6);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    }
    

    main {
        
       
    }
    

    #pantry-list {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 10px !important;
    }

    #recipes-list {
        grid-template-columns: 1fr !important;
        gap: 12px !important;
    }

    .recipe-card {
        max-width: 100%;
    }
    
    .recipe-image {
        height: 160px !important;
    }
    

    .modal .glass-card {
        width: 95% !important;
        max-width: 95% !important;
        margin: 8px !important;
        padding: 16px !important;
        border-radius: 16px !important;
    }
    

    .modal .glass-card input,
    .modal .glass-card select {
        padding: 10px 14px !important;
        font-size: 14px !important;
    }
    

    .modal .flex.gap-3 {
        flex-direction: column;
        gap: 8px !important;
    }
    
    .modal .flex.gap-3 button {
        width: 100%;
    }
    
    #chatWidget .glass-card {
        width: 100% !important;
        height: 100vh !important;
        height: 100dvh !important;
        border-radius: 0 !important;
        position: fixed;
        bottom: 0;
        right: 0;
    }
    
    #chatToggleBtn {
        width: 50px;
        height: 50px;
        bottom: 16px;
        right: 16px;
    }
    
    header {
        flex-direction: column;
        gap: 12px !important;
        align-items: flex-start !important;
        margin-bottom: 16px !important;
    }
    
    header h2 {
        font-size: 1.5rem !important;
        line-height: 1.2 !important;
    }
    

    .lang-selector {
        gap: 4px !important;
        padding: 3px !important;
        border-radius: 10px !important;
    }
    
    .lang-btn {
        padding: 4px 10px !important;
        font-size: 12px !important;
        border-radius: 7px !important;
    }

    #dashboard .grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 10px !important;
    }
    
    #dashboard .glass-card.p-5 {
        padding: 12px !important;
    }
    
    #dashboard .text-4xl {
        font-size: 1.5rem !important;
    }
    

    #premium .grid {
        grid-template-columns: 1fr !important;
    }

    .flex.gap-4.mb-6.flex-wrap {
        gap: 8px !important;
    }
    
    .flex.gap-4.mb-6.flex-wrap button,
    .flex.gap-4.mb-6.flex-wrap select {
        font-size: 13px !important;
        padding: 8px 14px !important;
    }
    

    #recipeSearch {
        max-width: 100% !important;
    }
    

    #shopping-items .flex.items-center {
        padding: 10px 12px !important;
    }
    

    .btn-primary {
        padding: 10px 18px !important;
        font-size: 14px !important;
        border-radius: 14px !important;
    }
    

    .toast {
        left: 16px;
        right: 16px;
        bottom: 20px;
        text-align: center;
        font-size: 13px;
        padding: 12px 16px;
    }
}

@media (max-width: 480px) {

    .sidebar-mobile {
        width: 280px;
    }
    

    #pantry-list {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 8px !important;
    }
    
    #pantry-list .glass-card {
        padding: 10px !important;
    }
    
    #pantry-list .text-4xl {
        font-size: 2rem !important;
    }
    
    #pantry-list .font-medium {
        font-size: 0.8rem !important;
    }
    
    .recipe-image {
        height: 140px !important;
    }
    

    header h2 {
        font-size: 1.3rem !important;
    }
    

    #dashboard .grid {
        grid-template-columns: 1fr 1fr !important;
        gap: 8px !important;
    }
    

    .modal .glass-card {
        width: 98% !important;
        margin: 4px !important;
        padding: 12px !important;
    }

    #addProductModal .glass-card {
        padding: 14px !important;
    }
    
    #addProductModal .text-xl {
        font-size: 1.1rem !important;
    }

    .btn-primary,
    .glass-card.px-6.py-3 {
        padding: 8px 14px !important;
        font-size: 12px !important;
        border-radius: 12px !important;
    }
    

    #chatWidget .glass-card {
        width: 100% !important;
        height: 100vh !important;
        height: 100dvh !important;
    }
    

    .toast {
        bottom: 16px;
        font-size: 12px;
        padding: 10px 14px;
        border-radius: 10px;
    }
    

    .hidden-on-mobile {
        display: none !important;
    }
    
    main {
        padding: 8px !important;
        padding-top: 56px !important;
    }
    
    
    #syncIndicator {
        font-size: 11px !important;
        padding: 4px 8px !important;
    }
}


@supports (padding-bottom: env(safe-area-inset-bottom)) {
    #chatWidget .glass-card {
        padding-bottom: env(safe-area-inset-bottom);
    }
    
    .toast {
        bottom: calc(20px + env(safe-area-inset-bottom));
    }
    
    #chatToggleBtn {
        bottom: calc(16px + env(safe-area-inset-bottom));
    }
}

html {
    scroll-behavior: smooth;
}


@media (hover: none) and (pointer: coarse) {
    ::-webkit-scrollbar {
        width: 4px;
    }
    
    ::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 4px;
    }
}

<meta name="theme-color" content="#0d1117">
        .badge { background: rgba(16, 185, 129, 0.2); color: #10b981; padding: 2px 8px; border-radius: 9999px; font-size: 12px; }
    </style>
</head>
<body class="dark-theme">


<div id="mobileOverlay" class="overlay" onclick="closeMobileMenu()"></div>

<div class="flex h-screen w-full overflow-hidden">
    
</button>
    <aside id="sidebar" class="sidebar-mobile w-80 glass-card flex flex-col p-6 h-full overflow-y-auto lg:relative lg:right-0">
   <div class="flex items-center gap-3 mb-10 cursor-pointer hover:opacity-80 transition-all duration-200 active:scale-95" 
     onclick="navigate('dashboard')"
     title="<?php echo $t['dashboard'] ?? 'Панель управления'; ?>">
    <div class="w-12 h-12 rounded-xl flex items-center justify-center shadow-lg overflow-hidden">
        <img src="/images/512.png" alt="Logo" class="w-full h-full object-cover">
    </div>
    <h1 class="text-2xl font-bold">Pantry<span class="text-green-500">Plus</span></h1>
</div>
        
        <nav class="flex-1 space-y-2">
            <button onclick="navigate('dashboard')" id="nav-dashboard" class="sidebar-item active w-full flex items-center gap-4 px-4 py-3 rounded-xl text-left font-medium">
                <i class="fas fa-th-large w-5"></i> <?php echo $t['dashboard']; ?>
            </button>

            <button onclick="navigate('pantry')" id="nav-pantry" class="sidebar-item w-full flex items-center gap-4 px-4 py-3 rounded-xl text-left font-medium">
                <i class="fas fa-box-open w-5"></i> <?php echo $t['pantry']; ?>
                <span id="pantryBadge" class="ml-auto badge">0</span>
            </button>
           
            <button onclick="navigate('recipes')" id="nav-recipes" class="sidebar-item w-full flex items-center gap-4 px-4 py-3 rounded-xl text-left font-medium">
                <i class="fas fa-utensils w-5"></i> <?php echo $t['recipes']; ?>
            </button>
            <button onclick="navigate('shopping')" id="nav-shopping" class="sidebar-item w-full flex items-center gap-4 px-4 py-3 rounded-xl text-left font-medium">
                <i class="fas fa-shopping-basket w-5"></i> <?php echo $t['shopping']; ?>
                <span id="shoppingBadge" class="ml-auto badge">0</span>
            </button>
              <button onclick="navigate('premium')" id="nav-premium" class="sidebar-item w-full flex items-center gap-4 px-4 py-3 rounded-xl text-left font-medium">
    <i class="fas fa-crown w-5 text-yellow-500"></i> 
    <?php echo $t['premium'] ?? 'Premium'; ?>
    <?php if (($userData['level'] ?? 'basic') != 'basic'): ?>
        <span class="ml-auto text-yellow-500 text-xs">✓</span>
    <?php endif; ?>
            <button onclick="navigate('profile')" id="nav-profile" class="sidebar-item w-full flex items-center gap-4 px-4 py-3 rounded-xl text-left font-medium">
    <i class="fas fa-user w-5"></i> 
    <?php echo $t['profile'] ?>
</button>
        </nav>
        
<div class="mt-auto pt-6 border-t border-gray-700">
    <div class="flex items-center gap-3 p-3 rounded-xl bg-white/5 cursor-pointer hover:bg-white/10 transition" 
         onclick="openAvatarModal()" id="avatarContainer">
        <div class="w-10 h-10 rounded-full border-2 border-green-500 overflow-hidden flex-shrink-0">
            <img src="<?php echo $userData['avatar'] ?? 'https://ui-avatars.com/api/?name=User&background=10b981&color=fff'; ?>" 
                 id="currentAvatar" class="w-full h-full object-cover">
        </div>
        <div class="flex-1 min-w-0">
            <p class="font-semibold text-sm truncate"><?php echo htmlspecialchars($userData['username']); ?></p>
            <p class="text-xs text-gray-500"><?php echo ucfirst($userData['level'] ?? 'basic'); ?></p>
        </div>
        <a href="logout.php" class="text-gray-400 hover:text-red-500 transition" onclick="event.stopPropagation()">
            <i class="fas fa-sign-out-alt"></i>
        </a>
    </div>
</div>


<div id="avatarModal" class="modal hidden" onclick="closeAvatarModal(event)">
    <div class="glass-card p-6 w-96 max-w-[90%] text-center" onclick="event.stopPropagation()">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">
                <?php echo $t['choose_avatar'] ?? 'Выберите аватар'; ?>
            </h3>
            <button onclick="document.getElementById('avatarModal').classList.add('hidden')" class="text-gray-400 hover:text-white p-1">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <div class="mb-4">
            <img id="modalCurrentAvatar" src="<?php echo $userData['avatar'] ?? ''; ?>" 
                 class="w-24 h-24 rounded-full border-4 border-green-500 mx-auto object-cover bg-gray-800">
        </div>
        
        <div class="grid grid-cols-4 gap-3 mb-4">
            <?php
            $avatars = [
                'images/avatars/avatar1.png',
                'images/avatars/avatar2.png',
                'images/avatars/avatar3.png',
                'images/avatars/avatar4.png',
                'images/avatars/avatar5.png',
                'images/avatars/avatar6.png',
                'images/avatars/avatar7.png',
                'images/avatars/avatar8.png',
            ];
            foreach ($avatars as $avatar):
            ?>
            <div class="w-16 h-16 rounded-full border-2 border-gray-600 hover:border-green-500 cursor-pointer overflow-hidden transition-all hover:scale-110 mx-auto"
                 onclick="changeAvatar('<?php echo $avatar; ?>')">
                <img src="<?php echo $avatar; ?>" class="w-full h-full object-cover" loading="lazy" 
                     onerror="this.style.display='none'; this.parentElement.innerHTML='<div class=\\'w-full h-full flex items-center justify-center text-2xl\\' style=\\'background:#10b981\\'>😀</div>'">
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="border-t border-gray-700 pt-4">
            <input type="file" id="avatarUpload" accept="image/*" class="hidden" onchange="uploadCustomAvatar(event)">
            <button onclick="document.getElementById('avatarUpload').click()" 
                    class="w-full glass-card py-3 rounded-lg text-sm hover:bg-green-500/20 transition">
                <i class="fas fa-camera mr-2"></i>
                <?php echo $t['upload_photo'] ?? 'Загрузить свое фото'; ?>
            </button>
        </div>
    </div>
</div>
    </aside>
    

    <main class="flex-1 overflow-y-auto p-4 lg:p-6">
        <header class="flex justify-between items-center mb-8 flex-wrap gap-4">
            <div>
                <h2 id="page-header" class="text-3xl lg:text-4xl font-bold"><?php echo $t['welcome']; ?>, <?php echo htmlspecialchars($userData['username']); ?>!</h2>
                
            </div>
            <div class="flex items-center gap-3">

                <div class="lang-selector">
                    <button id="langToggleBtn" class="glass-card w-10 h-10 flex items-center justify-center">
    <img id="langIcon" src="images/world.png" alt="Language" class="w-5 h-5">
</button>
    <div id="langMenu" class="lang-menu hidden">
                    <button class="lang-btn <?php echo $lang == 'ru' ? 'active' : ''; ?>" onclick="setLanguage('ru')">RU</button>
                    <button class="lang-btn <?php echo $lang == 'en' ? 'active' : ''; ?>" onclick="setLanguage('en')">EN</button>
                    <button class="lang-btn <?php echo $lang == 'ka' ? 'active' : ''; ?>" onclick="setLanguage('ka')">KA</button>
                </div>
    </div>
                <button id="themeToggleBtn" class="glass-card w-10 h-10 flex items-center justify-center overflow-hidden">
  <img id="themeIcon" src="/images/brightness.png" alt="Logo" class="w-6 h-6 object-contain">
</button><button id="mobileMenuBtn" class="fixed top-4 right-4 z-50 lg:hidden glass-card p-3 rounded-xl">
    <i class="fas fa-bars text-xl"></i>
</button>
            </div>
            
        </header>

<div id="premium" class="page-content">
    <div id="premium-content">
        <div class="text-center py-12"><?php echo $t['loading']; ?></div>
    </div>
</div>
        <div id="dashboard" class="page-content active">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                <div class="glass-card p-5 cursor-pointer" onclick="navigate('pantry')">
                    <p class="text-gray-400 text-sm mb-2"><?php echo $t['total_products']; ?></p>
                    <div class="flex justify-between items-end">
                        <h3 id="total-products" class="text-4xl font-bold">0</h3>
                        <i class="fas fa-box-open text-green-500 opacity-30 text-3xl"></i>
                    </div>
                </div>
                
                <div class="glass-card p-5 border-l-4 border-orange-500">
                    <p class="text-orange-400 text-sm mb-2"><?php echo $t['expiring_soon']; ?></p>
                    <h3 id="expiring-count" class="text-4xl font-bold">0</h3>
                </div>
                <div class="glass-card p-5 border-l-4 border-purple-500">
                    <p class="text-purple-400 text-sm mb-2"><?php echo $t['to_buy']; ?></p>
                    <h3 id="shopping-count" class="text-4xl font-bold">0</h3>
                </div>
                <div class="glass-card p-5 border-l-4 border-blue-500">
                    <p class="text-gray-400 text-sm mb-2"><?php echo $t['recipes_available']; ?></p>
                    <h3 class="text-4xl font-bold">50+</h3>
                </div>
            </div>
            <div class="glass-card p-6">
                <h4 class="font-bold text-xl mb-4"> <?php echo $t['recommended']; ?></h4>
                <div id="recommended-recipes" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="col-span-full text-center text-gray-500 py-8"><?php echo $t['loading']; ?></div>
                </div>
            </div>
        </div>
  <div id="pantry" class="page-content">
    <div class="flex gap-4 mb-6 flex-wrap">
        <button onclick="showAddProductModal()" class="btn-primary text-white px-6 py-3 rounded-xl text-sm font-semibold">
            <i class="fas fa-plus mr-2"></i> <?php echo $t['add_product']; ?>
        </button>
        <select id="categoryFilter" onchange="filterPantry()" class="glass-card px-4 py-3 rounded-xl text-sm bg-transparent">
            <option value=""><?php echo $t['all_categories']; ?></option>
        </select>
    </div>
    <div id="pantry-list" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
        <div class="col-span-full text-center text-gray-500 py-12"><?php echo $t['loading']; ?></div>
    </div>
</div>
        <div id="recipes" class="page-content">
            <div class="mb-6 flex gap-4 flex-wrap">
                <input type="text" id="recipeSearch" placeholder="<?php echo $t['search_recipes']; ?>" class="glass-card px-4 py-3 rounded-xl text-sm flex-1 max-w-md bg-transparent">
                <select id="recipeCategoryFilter" onchange="filterRecipes()" class="glass-card px-4 py-3 rounded-xl text-sm bg-transparent">
                    <option value=""><?php echo $t['all_categories']; ?></option>
                </select>
            </div>
            <div id="recipes-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="col-span-full text-center text-gray-500 py-12"><?php echo $t['loading']; ?></div>
            </div>
        </div>

<div id="profile" class="page-content">
    <div class="max-w-2xl mx-auto space-y-6">

        <div class="glass-card p-6">
            <h3 class="text-xl font-bold mb-4">
                <?php echo $t['profile_info'] ?? ($lang == 'ru' ? 'Информация профиля' : ($lang == 'en' ? 'Profile Information' : 'პროფილის ინფორმაცია')); ?>
            </h3>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm text-gray-400 mb-1">
                        <?php echo $t['username'] ?? ($lang == 'ru' ? 'Имя пользователя' : ($lang == 'en' ? 'Username' : 'მომხმარებლის სახელი')); ?>
                    </label>
                    <input type="text" id="profileUsername" class="w-full glass-card px-4 py-3 bg-transparent" 
                           value="<?php echo htmlspecialchars($userData['username']); ?>">
                </div>
                
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Email</label>
                    <input type="email" id="profileEmail" class="w-full glass-card px-4 py-3 bg-transparent" 
                           value="<?php echo htmlspecialchars($userData['email']); ?>">
                </div>
                
                <button onclick="updateProfile()" class="btn-primary w-full py-3 rounded-lg font-semibold">
                    <i class="fas fa-save mr-2"></i> 
                    <?php echo $t['save'] ?? ($lang == 'ru' ? 'Сохранить' : ($lang == 'en' ? 'Save' : 'შენახვა')); ?>
                </button>
            </div>
        </div>
        <div class="glass-card p-6 border-2 border-black-500/30">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold text-yellow-500">
                    <i class="fas fa-key mr-2"></i>
                    <?php echo $t['recovery_key'] ?? ($lang == 'ru' ? 'Ключ восстановления' : ($lang == 'en' ? 'Recovery Key' : 'აღდგენის გასაღები')); ?>
                </h3>

            </div>
            
            <div class="bg-gray-900/50 rounded-xl p-4 mb-4 text-center">
                <p class="text-gray-400 text-sm mb-2">
                    <?php echo $t['your_recovery_key'] ?? ($lang == 'ru' ? 'Ваш ключ восстановления пароля:' : ($lang == 'en' ? 'Your password recovery key:' : 'თქვენი პაროლის აღდგენის გასაღები:')); ?>
                </p>
                <p id="recoveryKeyDisplay" class="text-3xl font-mono font-bold tracking-widest text-yellow-500">
                    ••••••
                </p>
                <button onclick="toggleRecoveryKey()" id="showKeyBtn" class="text-green-500 text-sm mt-2 hover:underline">
                    <i class="fas fa-eye mr-1"></i> 
                    <?php echo $t['show_key'] ?? ($lang == 'ru' ? 'Показать ключ' : ($lang == 'en' ? 'Show Key' : 'გასაღების ჩვენება')); ?>
                </button>
            </div>
            
            <div class="bg-red-500/10 border border-red-500/20 rounded-lg p-3 mb-4">
                <p class="text-red-400 text-xs">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <?php echo $t['key_warning'] ?? ($lang == 'ru' ? ' Сохраните этот ключ! Он нужен для восстановления пароля. Без него восстановить доступ будет невозможно!' : ($lang == 'en' ? ' Save this key! It is needed for password recovery. Without it, access recovery will be impossible!' : ' შეინახეთ ეს გასაღები! ის საჭიროა პაროლის აღსადგენად. მის გარეშე წვდომის აღდგენა შეუძლებელი იქნება!')); ?>
                </p>
            </div>
            
            <button onclick="regenerateKey()" class="glass-card w-full py-3 rounded-lg text-sm hover:bg-yellow-500/10 transition">
                <i class="fas fa-sync-alt mr-2"></i> 
                <?php echo $t['regenerate_key'] ?? ($lang == 'ru' ? 'Сгенерировать новый ключ' : ($lang == 'en' ? 'Generate New Key' : 'ახალი გასაღების გენერირება')); ?>
            </button>
        </div>
        <div class="glass-card p-6">
            <h3 class="text-xl font-bold mb-4">
                <?php echo $t['change_password'] ?? ($lang == 'ru' ? 'Сменить пароль' : ($lang == 'en' ? 'Change Password' : 'პაროლის შეცვლა')); ?>
            </h3>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm text-gray-400 mb-1">
                        <?php echo $t['old_password'] ?? ($lang == 'ru' ? 'Текущий пароль' : ($lang == 'en' ? 'Current Password' : 'მიმდინარე პაროლი')); ?>
                    </label>
                    <input type="password" id="oldPassword" class="w-full glass-card px-4 py-3 bg-transparent">
                </div>
                
                <div>
                    <label class="block text-sm text-gray-400 mb-1">
                        <?php echo $t['new_password'] ?? ($lang == 'ru' ? 'Новый пароль' : ($lang == 'en' ? 'New Password' : 'ახალი პაროლი')); ?>
                    </label>
                    <input type="password" id="newPassword" class="w-full glass-card px-4 py-3 bg-transparent" 
                           placeholder="<?php echo $lang == 'ru' ? 'Минимум 6 символов' : ($lang == 'en' ? 'Minimum 6 characters' : 'მინიმუმ 6 სიმბოლო'); ?>">
                </div>
                
                <button onclick="changePassword()" class="btn-primary w-full py-3 rounded-lg font-semibold">
                    <i class="fas fa-lock mr-2"></i> 
                    <?php echo $t['change_password_btn'] ?? ($lang == 'ru' ? 'Сменить пароль' : ($lang == 'en' ? 'Change Password' : 'პაროლის შეცვლა')); ?>
                </button>
            </div>
        </div>
    </div>
</div>
<div id="shopping" class="page-content">
    <div class="max-w-3xl glass-card p-6 mx-auto">
        <div class="flex gap-2 mb-4">
            <input type="text" id="newShoppingItem" placeholder="<?php echo $t['add_product']; ?>" class="flex-1 glass-card px-4 py-3 rounded-lg bg-transparent">
            <button onclick="addShoppingItem()" class="btn-primary px-6 py-3 rounded-lg"><i class="fas fa-plus"></i></button>
        </div>
        <div id="shopping-items" class="space-y-2">
            <div class="text-center text-gray-500 py-8"><?php echo $t['loading']; ?></div>
        </div>
<button onclick="clearAllShoppingItems()" class="w-full mt-4 text-red-400 text-sm hover:underline">
    <i class="fas fa-trash-alt mr-1"></i> 
    <?php echo $t[' clear_all'] ?? 'Очистить всё'; ?>
</button>
    </div>
</div>
        

<div id="addProductModal" class="modal hidden" onclick="if(event.target===this) hideAddProductModal()">
    <div class="glass-card p-6 w-96 max-w-[90%]" onclick="event.stopPropagation()">
        <h3 class="text-xl font-bold mb-4"> <?php echo $t['add_product']; ?></h3>
       <div class="mb-4">
    <label class="block text-sm text-gray-400 mb-2"><?php echo $t['product_photo'] ?? 'Фото продукта'; ?></label>
    <div class="flex items-center gap-3">
        <div id="productPhotoPreview" class="w-20 h-20 rounded-xl bg-gray-800 flex items-center justify-center overflow-hidden border border-gray-700">
            <i class="fas fa-camera text-2xl text-gray-500"></i>
            <img id="productPhotoImg" src="" alt="" class="hidden w-full h-full object-cover">
        </div>
        <div class="flex flex-col gap-2">
            <button type="button" onclick="openCamera()" class="glass-card px-4 py-2 rounded-lg text-sm hover:bg-green-500/20 transition">
                <i class="fas fa-camera mr-2"></i><?php echo $t['camera'] ?? ' Камера'; ?>
            </button>

            <button type="button" onclick="removeProductPhoto()" class="text-red-400 text-xs hover:underline" id="removePhotoBtn" style="display:none;">
                <?php echo $t['remove_photo'] ?? 'Удалить фото'; ?>
            </button>
        </div>
        <input type="file" id="productPhotoInput" accept="image/*" capture="environment" onchange="handleProductPhotoSelect(event)" class="hidden">
    </div>
</div>
        <input type="hidden" id="newProductPhoto" value="">  
        <label class="block text-sm text-gray-400 mb-1"><?php echo $t['category']; ?></label>
        <select id="newProductCategory" class="w-full glass-card px-4 py-3 mb-3 bg-transparent" onchange="onCategoryChange()">
            <option value=""> <?php echo $t['select_category']; ?></option>
        </select>
        
        <label class="block text-sm text-gray-400 mb-1"><?php echo $t['product']; ?></label>
        <select id="newProductNameSelect" class="w-full glass-card px-4 py-3 mb-3 bg-transparent" onchange="onProductSelect()">
            <option value=""> <?php echo $t['select_product']; ?></option>
        </select>
        <label class="block text-sm text-gray-400 mb-1"><?php echo $t['or enter name'] ; ?></label>
        <input type="text" id="newProductName" placeholder="<?php echo $t['product']; ?>" class="w-full glass-card px-4 py-3 mb-3 bg-transparent">      
        <label class="block text-sm text-gray-400 mb-1"><?php echo $t['quantity']; ?></label>
        <div class="flex gap-2 mb-3">
            <input type="number" id="newProductQuantityValue" value="1" min="0.1" step="0.1" class="w-24 glass-card px-4 py-3 bg-transparent">
            <select id="newProductQuantityUnit" class="flex-1 glass-card px-4 py-3 bg-transparent">
                <option value="шт"><?php echo $t['pcs']; ?></option>
                <option value="kg"><?php echo $t['kg']; ?></option>
                <option value="г"><?php echo $t['g']; ?></option>
                <option value="л"><?php echo $t['l']; ?></option>
                <option value="мл"><?php echo $t['ml']; ?></option>
                <option value="упак"><?php echo $t['pack']; ?></option>
                <option value="пучок"><?php echo $t['bunch']; ?></option>
                <option value="банка"><?php echo $t['can']; ?></option>
            </select>
        </div>
        
        <label class="block text-sm text-gray-400 mb-1"><?php echo $t['expiry_date']; ?></label>
        <input type="text" id="newProductExpiry" placeholder="ДД/ММ/ГГГГ" 
               class="w-full glass-card px-4 py-3 mb-4 bg-transparent font-mono text-lg tracking-wider text-center"
               maxlength="10" oninput="formatExpiryDate(this)" onkeypress="return isNumberOrSlash(event)"
               value="<?php echo date('d/m/Y', strtotime('+7 days')); ?>">
        
        <div class="flex gap-3">
            <button onclick="addProduct()" class="btn-primary flex-1 py-3 rounded-lg font-semibold"><?php echo $t['add']; ?></button>
            <button onclick="hideAddProductModal()" class="glass-card flex-1 py-3 rounded-lg"><?php echo $t['cancel']; ?></button>
        </div>
    </div>
</div>
<canvas id="cameraCanvas" class="hidden"></canvas>
<script>const API_URL = 'api/';
const sessionToken = '<?php echo $sessionToken; ?>';
let currentLang = '<?php echo $lang; ?>';
let categories = [];
let pantryProducts = [];
let recognition = null;
let chatRecognition = null;
let isListening = false;
let conversationContext = [];
let chatSoundEnabled = localStorage.getItem('chatSoundEnabled') !== 'false';
let chatHistory = [];
let currentRecipePage = 1;
let isLoadingMore = false;
let hasMoreRecipes = true;
let currentRecipeCategory = '';
let availableImages = [];

async function loadAvailableImages() {
    try {
        const res = await fetch('api/product_images.php');
        const data = await res.json();
        if (data.success) {
            availableImages = data.images;
            
        }
    } catch (error) {
        console.log('Не удалось загрузить карту изображений');
    }
}

const t = <?php echo json_encode($t, JSON_UNESCAPED_UNICODE); ?>;
function setupInfiniteScroll() {
    const recipesPage = document.getElementById('recipes');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && hasMoreRecipes && !isLoadingMore) {
                loadMoreRecipes();
            }
        });
    }, { threshold: 0.1 });
    
    const target = document.querySelector('#recipes-list');
    if (target) observer.observe(target);
}
const langToggleBtn = document.getElementById('langToggleBtn');
const langMenu = document.getElementById('langMenu');

langToggleBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    langMenu.classList.toggle('hidden');
});
document.addEventListener('DOMContentLoaded', () => {
    loadDashboard();
    loadCategories();
    initTheme();
    updateSoundIcon();
    setupInfiniteScroll();
    loadAvailableImages();



    const savedPage = localStorage.getItem('pantryplus_current_page') || 'dashboard';
    const hash = window.location.hash.replace('#', '');
    if (hash && ['dashboard', 'pantry', 'recipes', 'shopping', 'premium'].includes(hash)) {
        navigate(hash);
    } else if (savedPage) {
        navigate(savedPage);
    }
    
    window.addEventListener('beforeunload', () => {
        const activePage = document.querySelector('.page-content.active');
        if (activePage) {
            localStorage.setItem('pantryplus_current_page', activePage.id);
        }
    });
});

document.addEventListener('click', (e) => {
    if (!langToggleBtn.contains(e.target) && !langMenu.contains(e.target)) {
        langMenu.classList.add('hidden');
    }
});

function formatExpiryDate(input) {
    let value = input.value.replace(/\D/g, ''); 
    
    if (value.length > 8) value = value.slice(0, 8);
    if (value.length >= 4) {
        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4);
    } else if (value.length >= 2) {
        value = value.slice(0, 2) + '/' + value.slice(2);
    }
    
    input.value = value;
}

function isNumberOrSlash(event) {
    const char = String.fromCharCode(event.which);
    if (char === '/' || /[0-9]/.test(char)) {
        return true;
    }
    event.preventDefault();
    return false;
}

function setQuickDate(days) {
    const date = new Date();
    date.setDate(date.getDate() + days);
    
    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const year = date.getFullYear();
    
    document.getElementById('newProductExpiry').value = `${day}/${month}/${year}`;
}
function convertDateForAPI(dateStr) {
    if (!dateStr) return '';
    
    const parts = dateStr.split('/');
    if (parts.length === 3) {
        const day = parts[0];
        const month = parts[1];
        const year = parts[2];
        return `${year}-${month}-${day}`;
    }
    return dateStr; 
}


function isValidDate(dateStr) {
    if (!dateStr) return false;
    
    const parts = dateStr.split('/');
    if (parts.length !== 3) return false;
    
    const day = parseInt(parts[0]);
    const month = parseInt(parts[1]);
    const year = parseInt(parts[2]);
    
    if (isNaN(day) || isNaN(month) || isNaN(year)) return false;
    if (month < 1 || month > 12) return false;
    if (day < 1 || day > 31) return false;
    if (year < 2024 || year > 2035) return false;
    const date = new Date(year, month - 1, day);
    return date.getDate() === day && date.getMonth() === month - 1 && date.getFullYear() === year;
}

document.querySelectorAll('.lang-option').forEach(option => {
    option.addEventListener('click', () => {
        const lang = option.getAttribute('data-lang');
        setLanguage(lang);
        langMenu.classList.add('hidden');
    });
});

function navigate(page) {
    document.querySelectorAll('.page-content').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.sidebar-item').forEach(b => b.classList.remove('active'));
    
    const pageElement = document.getElementById(page);
    if (!pageElement) {
        console.error('Страница не найдена:', page);
        return;
    }
    
    pageElement.classList.add('active');
    
    const navElement = document.getElementById('nav-' + page);
    if (navElement) {
        navElement.classList.add('active');
    }
    localStorage.setItem('pantryplus_current_page', page);
    window.location.hash = page;
    
    const titles = { 
        dashboard: t.dashboard || 'Dashboard', 
        pantry: t.pantry || 'Pantry', 
        premium: t.premium || 'Premium', 
        recipes: t.recipes || 'Recipes', 
        shopping: t.shopping || 'Shopping' ,
        profile: t.profile || 'profile'
    };
    
    const header = document.getElementById('page-header');
    if (header) {
        header.innerText = titles[page] || page;
    }
    
    if (page === 'profile') loadProfile();
    if (page === 'dashboard') loadDashboard();
    else if (page === 'pantry') loadPantry();
    else if (page === 'recipes') loadRecipes();
    else if (page === 'shopping') loadShopping();
    else if (page === 'premium') loadPremiumPage();

    closeMobileMenu();

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

window.addEventListener('hashchange', () => {
    const hash = window.location.hash.replace('#', '');
    if (hash && ['dashboard', 'pantry', 'recipes', 'shopping', 'premium'].includes(hash)) {
        navigate(hash);
    }
});


function openAvatarModal() {
    const modal = document.getElementById('avatarModal');
    if (modal) {
        modal.classList.remove('hidden');
        document.getElementById('modalCurrentAvatar').src = document.getElementById('currentAvatar').src;
    }
}

function closeAvatarModal(event) {
    if (!event || event.target.id === 'avatarModal') {
        document.getElementById('avatarModal').classList.add('hidden');
    }
}

async function changeAvatar(avatarUrl) {
    document.getElementById('currentAvatar').src = avatarUrl;
    document.getElementById('modalCurrentAvatar').src = avatarUrl;
    
    try {
        const res = await fetch('api/profile.php?action=update_avatar&token=' + sessionToken, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ avatar: avatarUrl })
        });
        
        const data = await res.json();
        
        if (data.success) {
            document.getElementById('avatarModal').classList.add('hidden');
            showToast(' ' + (currentLang === 'ru' ? 'Аватар обновлен!' : (currentLang === 'en' ? 'Avatar updated!' : 'ავატარი განახლებულია!')));
        } else {
            showToast(' ' + (data.message || 'Ошибка'), true);
        }
    } catch (error) {
        console.error('Ошибка:', error);
        showToast(' Ошибка', true);
    }
}

// Загрузка своего фото
async function uploadCustomAvatar(event) {
    const file = event.target.files[0];
    if (!file) return;
    
    if (file.size > 2 * 1024 * 1024) {
        showToast('Файл слишком большой (макс 2MB)', true);
        return;
    }
    
    const formData = new FormData();
    formData.append('avatar', file);
    formData.append('token', sessionToken);
    
    // Показываем превью
    const reader = new FileReader();
    reader.onload = (e) => {
        document.getElementById('currentAvatar').src = e.target.result;
        document.getElementById('modalCurrentAvatar').src = e.target.result;
    };
    reader.readAsDataURL(file);
    
    try {
        const res = await fetch('api/profile.php?action=upload_avatar', {
            method: 'POST',
            body: formData
        });
        
        const data = await res.json();
        
        if (data.success) {
            document.getElementById('currentAvatar').src = data.avatar_url;
            document.getElementById('modalCurrentAvatar').src = data.avatar_url;
            document.getElementById('avatarModal').classList.add('hidden');
            showToast(' ' + (currentLang === 'ru' ? 'Фото загружено!' : 'Photo uploaded!'));
        } else {
            showToast(' ' + (data.message || 'Ошибка'), true);
        }
    } catch (error) {
        showToast(' Ошибка', true);
    }
    
    event.target.value = '';
}
let currentPhotoFile = null;
let cameraStream = null;

async function openCamera() {
    try {
        
        cameraStream = await navigator.mediaDevices.getUserMedia({ 
            video: { 
                facingMode: 'environment', 
                width: { ideal: 1280 },
                height: { ideal: 720 }
            } 
        });
        
        const cameraModal = document.createElement('div');
        cameraModal.id = 'cameraModal';
        cameraModal.className = 'modal';
        cameraModal.style.zIndex = '300';
        cameraModal.onclick = (e) => { 
            if (e.target === cameraModal) closeCamera(); 
        };
        
        cameraModal.innerHTML = `
            <div class="glass-card p-4 w-full max-w-lg" onclick="event.stopPropagation()">
                <div class="flex justify-between items-center mb-3">
                    <h3 class="text-lg font-bold">📸 Сделайте фото</h3>
                    <button onclick="closeCamera()" class="text-gray-400 hover:text-white p-2">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <video id="cameraVideo" autoplay playsinline class="w-full rounded-xl" style="max-height: 70vh;"></video>
                <div class="flex gap-3 mt-4">
                    <button onclick="capturePhoto()" class="btn-primary flex-1 py-3 rounded-lg font-semibold">
                        <i class="fas fa-camera mr-2"></i>Сфотографировать
                    </button>
                    <button onclick="closeCamera()" class="glass-card px-6 py-3 rounded-lg">
                        Отмена
                    </button>
                </div>
            </div>
        `;
        
        document.body.appendChild(cameraModal);
        
        const video = document.getElementById('cameraVideo');
        video.srcObject = cameraStream;
        
    } catch (error) {
        console.error('Ошибка камеры:', error);
        showToast('❌ Не удалось открыть камеру. Проверьте разрешения.', true);
    }
}

function closeCamera() {
    if (cameraStream) {
        cameraStream.getTracks().forEach(track => track.stop());
        cameraStream = null;
    }
    document.getElementById('cameraModal')?.remove();
}


function capturePhoto() {
    const video = document.getElementById('cameraVideo');
    const canvas = document.getElementById('cameraCanvas');
    
    if (!video || !canvas) return;
    
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    const ctx = canvas.getContext('2d');
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

    canvas.toBlob((blob) => {
        const fileName = 'product_' + Date.now() + '.jpg';
        const file = new File([blob], fileName, { type: 'image/jpeg' });
        displayProductPhoto(file);
        closeCamera();
    }, 'image/jpeg', 0.8);
}

function handleProductPhotoSelect(event) {
    const file = event.target.files[0];
    if (file) {
        displayProductPhoto(file);
    }
}

function displayProductPhoto(file) {
    
    currentPhotoFile = file;  
    
    
    const reader = new FileReader();
    reader.onload = (e) => {
        const img = document.getElementById('productPhotoImg');
        const preview = document.getElementById('productPhotoPreview');
        const icon = preview.querySelector('i');
        const removeBtn = document.getElementById('removePhotoBtn');
        
        if (img) {
            img.src = e.target.result;
            img.classList.remove('hidden');
        }
        if (icon) icon.style.display = 'none';
        if (removeBtn) removeBtn.style.display = 'block';
        
    };
    reader.readAsDataURL(file);
}

function removeProductPhoto() {
    currentPhotoFile = null;
    
    const img = document.getElementById('productPhotoImg');
    const preview = document.getElementById('productPhotoPreview');
    const icon = preview.querySelector('i');
    const removeBtn = document.getElementById('removePhotoBtn');
    
    img.src = '';
    img.classList.add('hidden');
    if (icon) icon.style.display = 'block';
    removeBtn.style.display = 'none';
    
    document.getElementById('newProductPhoto').value = '';
    document.getElementById('productPhotoInput').value = '';
}


async function addProduct() {
    const name = document.getElementById('newProductName').value.trim();
    const categoryId = document.getElementById('newProductCategory').value;
    const quantityValue = document.getElementById('newProductQuantityValue')?.value || '1';
    const quantityUnit = document.getElementById('newProductQuantityUnit')?.value || 'шт';
    const quantity = quantityValue + ' ' + quantityUnit;
    const expiryInput = document.getElementById('newProductExpiry').value.trim();
    
    if (!name) { 
        showToast('Введите название', true); 
        return; 
    }
    
    const expiry = convertDateForAPI(expiryInput);
    
    let photoPath = '';
    
    if (currentPhotoFile) {
        const formData = new FormData();
        formData.append('photo', currentPhotoFile);
        formData.append('product_name', name);
        formData.append('category_id', categoryId || '');
        formData.append('quantity', quantity);
        formData.append('expiry_date', expiry);
        formData.append('token', sessionToken);
        
        try {
            const res = await fetch('api/add_product_with_photo.php', {
                method: 'POST',
                body: formData
            });
            const data = await res.json();
            console.log(' Ответ:', data);
            
            if (data.success) {
                hideAddProductModal();
                removeProductPhoto();
                loadPantry();
                loadDashboard();
                return;
            } else {
                showToast(' ' + (data.message || 'Error'), true);
                return;
            }
        } catch (error) {
            console.error('Error:', error);
            showToast(' Error', true);
            return;
        }
    }
    
    try {
        const res = await fetch(API_URL + 'products.php?token=' + sessionToken, { 
            method: 'POST', 
            headers: { 'Content-Type': 'application/json' }, 
            body: JSON.stringify({ 
                product_name: name, 
                category_id: categoryId || null, 
                quantity: quantity, 
                expiry_date: expiry 
            }) 
        });
        const data = await res.json();
        if (data.success) {
            showToast(' Added ');
            hideAddProductModal();
            loadPantry();
            loadDashboard();
        } else { 
            showToast(data.message, true); 
        }
    } catch (error) { 
        showToast('Error', true); 
    }
}

async function uploadProductPhoto(file, productName) {
    const formData = new FormData();
    formData.append('photo', file);
    formData.append('product_name', productName);
    formData.append('token', sessionToken);
    
    
    try {
        const res = await fetch('api/upload_product_photo.php', {
            method: 'POST',
            body: formData
        });
        
        const text = await res.text();
        
        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            console.error('  JSON:', text);
            throw new Error('Invalid server response');
        }
        
        if (data.success) {
            console.log('Photo uploaded:', data.path);
            return data.path;
        }
        
        throw new Error(data.message || 'Upload failed');
    } catch (error) {
        console.error(' Loading error ', error);
        throw error;
    }
}
function capturePhoto() {
    const video = document.getElementById('cameraVideo');
    const canvas = document.getElementById('cameraCanvas');
    
    if (!video || !canvas) {
        console.error(' Video or canvas not found');
        return;
    }
    
    
    canvas.width = video.videoWidth || 640;
    canvas.height = video.videoHeight || 480;
    
    const ctx = canvas.getContext('2d');
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
    canvas.toBlob((blob) => {
        if (!blob) {
            console.error(' Failed to create blob');
            return;
        }
        
        const fileName = 'product_' + Date.now() + '.jpg';
        const file = new File([blob], fileName, { type: 'image/jpeg' });
        
        console.log('Photo created:', { name: file.name, size: file.size });
        displayProductPhoto(file);
        closeCamera();
    }, 'image/jpeg', 0.9);
}

async function deleteProduct(id) {
    const msg = currentLang === 'ru' ? 'Удалить продукт?' : (currentLang === 'en' ? 'Delete product?' : 'წავშალოთ?');
    if (!confirm(msg)) return;
    
    try {
        await fetch(API_URL + 'products.php?id=' + id + '&token=' + sessionToken + '&delete_photo=1', { method: 'DELETE' });
        loadPantry();
        loadDashboard();
        showToast(' ' + (currentLang === 'ru' ? 'Удалено' : (currentLang === 'en' ? 'Deleted' : 'წაშლილია')));
    } catch (error) {
        showToast('Ошибка', true);
    }
}

function showAddProductModal() { 
    document.getElementById('addProductModal').classList.remove('hidden');
    document.getElementById('newProductName').value = '';
    document.getElementById('newProductCategory').value = '';
    document.getElementById('newProductNameSelect').innerHTML = '<option value=""> ' + t.select_product + '</option>';
    document.getElementById('newProductQuantityValue').value = '1';
    document.getElementById('newProductQuantityUnit').value = 'шт';
    document.getElementById('newProductPhoto').value = '';
    
    removeProductPhoto();
    setQuickDate(7);
}
async function loadCategories() {
    try {
        const res = await fetch(API_URL + 'products.php?action=categories&lang=' + currentLang + '&token=' + sessionToken);
        const data = await res.json();
        
        if (data.success && data.categories && data.categories.length > 0) {
            categories = data.categories;
            
            const select = document.getElementById('newProductCategory');
            const filterSelect = document.getElementById('categoryFilter');
            
            if (select) {
                const currentValue = select.value;
                select.innerHTML = '<option value=""> ' + t.select_category + '</option>';
                categories.forEach(cat => {
                    select.innerHTML += `<option value="${cat.id}" ${cat.id == currentValue ? 'selected' : ''}>${cat.icon || ''} ${cat.name}</option>`;
                });
            }
            
            if (filterSelect) {
                const currentFilter = filterSelect.value;
                filterSelect.innerHTML = '<option value="">' + t.all_categories + '</option>';
                categories.forEach(cat => {
                    filterSelect.innerHTML += `<option value="${cat.id}" ${cat.id == currentFilter ? 'selected' : ''}>${cat.icon || ''} ${cat.name}</option>`;
                });
            }
        }
    } catch (error) {
        console.error(' Error:', error);
    }
}
async function onCategoryChange() {
    const categoryId = document.getElementById('newProductCategory').value;
    const select = document.getElementById('newProductNameSelect');
    
    if (!categoryId) {
        select.innerHTML = '<option value=""> ' + t.select_product + '</option>';
        return;
    }
    
    try {
        const res = await fetch(API_URL + 'products.php?action=category_products&category_id=' + categoryId + '&lang=' + currentLang + '&token=' + sessionToken);
        const data = await res.json();
        if (data.success && data.products && data.products.length > 0) {
            select.innerHTML = '<option value=""><?php echo $t['choose product']; ?></option>';
            data.products.forEach(p => {
                const unit = p.defaultUnit || 'шт';
                select.innerHTML += `<option value="${p.name}" data-unit="${unit}">${p.icon} ${p.name}</option>`;
            });
        } else {
            select.innerHTML = '<option value=""> <?php echo $t['No products']; ?></option>';
        }
    } catch (error) {
        select.innerHTML = '<option value=""> Error</option>';
    }
}

function onProductSelect() {
    const select = document.getElementById('newProductNameSelect');
    const input = document.getElementById('newProductName');
    const qtyValue = document.getElementById('newProductQuantityValue');
    const qtyUnit = document.getElementById('newProductQuantityUnit');
    
    if (select.value) {
        input.value = select.value;
        const selectedOption = select.options[select.selectedIndex];
        const unit = selectedOption.getAttribute('data-unit') || 'шт';
        if (qtyUnit) {
            const options = Array.from(qtyUnit.options);
            const exists = options.some(opt => opt.value === unit);
            if (!exists) {
                qtyUnit.innerHTML += `<option value="${unit}">${unit}</option>`;
            }
            qtyUnit.value = unit;
        }
        if (qtyValue) qtyValue.value = '1';
    }
}

async function loadDashboard() {
    try {
        const res = await fetch(API_URL + 'products.php?token=' + sessionToken);
        const data = await res.json();
        
        if (data.success) {
            document.getElementById('total-products').innerText = data.products.length;
            document.getElementById('pantryBadge').innerText = data.products.length;
            const expiring = data.products.filter(p => p.days_until_expiry <= 3 && p.days_until_expiry >= 0);
            document.getElementById('expiring-count').innerText = expiring.length;
            pantryProducts = data.products;
        }
        
        const recRes = await fetch(API_URL + 'recipes.php?action=recommendations&lang=' + currentLang + '&token=' + sessionToken);
        const recData = await recRes.json();
        const container = document.getElementById('recommended-recipes');
        
        if (recData.success && recData.recipes.length > 0) {
            container.innerHTML = recData.recipes.slice(0, 6).map(r => `
                <div class="glass-card p-4 recipe-card" onclick="showRecipe(${r.id})">
                    <div class="recipe-image mb-3" style="height: 120px;">
                        ${r.image_url ? `<img src="${r.image_url}" alt="${r.name}">` : '<i class="fas fa-utensils"></i>'}
                    </div>
                    <h5 class="font-semibold">${r.name}</h5>
                    <p class="text-xs text-gray-400">${r.cooking_time} ${t.minutes}</p>
                </div>
            `).join('');
        } else {
            container.innerHTML = '<p class="col-span-full text-center text-gray-500 py-8">Добавьте продукты</p>';
        }
        
        const shopRes = await fetch(API_URL + 'shopping.php?token=' + sessionToken);
        const shopData = await shopRes.json();
        if (shopData.success) {
            document.getElementById('shopping-count').innerText = shopData.pending_count || 0;
            document.getElementById('shoppingBadge').innerText = shopData.pending_count || 0;
        }
    } catch (error) {
        console.error('Error:', error);
    }
}
const unitTranslations = {
    ru: {
        'шт': 'шт', 'pcs': 'шт', 'ც': 'шт', 'ცალი': 'шт',
        'кг': 'кг', 'kg': 'кг', 'კგ': 'кг',
        'г': 'г', 'g': 'г', 'გ': 'г',
        'л': 'л', 'l': 'л', 'ლ': 'л',
        'мл': 'мл', 'ml': 'мл', 'მლ': 'мл',
        'упак': 'упак', 'pack': 'упак', 'შეკვრა': 'упак',
        'пучок': 'пучок', 'bunch': 'пучок', 'კონა': 'пучок',
        'банка': 'банка', 'can': 'банка', 'ქილა': 'банка',
        'головка': 'головка', 'head': 'головка', 'თავი': 'головка',
        'по рецепту': 'по рецепту', 'by recipe': 'по рецепту',
    },
    en: {
        'шт': 'pcs', 'pcs': 'pcs', 'ც': 'pcs', 'ცალი': 'pcs',
        'кг': 'kg', 'kg': 'kg', 'კგ': 'kg',
        'г': 'g', 'g': 'g', 'გ': 'g',
        'л': 'L', 'l': 'L', 'ლ': 'L',
        'мл': 'ml', 'ml': 'ml', 'მლ': 'ml',
        'упак': 'pack', 'pack': 'pack', 'შეკვრა': 'pack',
        'пучок': 'bunch', 'bunch': 'bunch', 'კონა': 'bunch',
        'банка': 'can', 'can': 'can', 'ქილა': 'can',
        'головка': 'head', 'head': 'head', 'თავი': 'head',
        'по рецепту': 'by recipe', 'by recipe': 'by recipe',
    },
    ka: {
        'шт': 'ცალი', 'pcs': 'ცალი', 'ც': 'ცალი', 'ცალი': 'ცალი',
        'кг': 'კგ', 'kg': 'კგ', 'კგ': 'კგ',
        'г': 'გ', 'g': 'გ', 'გ': 'გ',
        'л': 'ლ', 'l': 'ლ', 'ლ': 'ლ',
        'мл': 'მლ', 'ml': 'მლ', 'მლ': 'მლ',
        'упак': 'შეკვრა', 'pack': 'შეკვრა', 'შეკვრა': 'შეკვრა',
        'пучок': 'კონა', 'bunch': 'კონა', 'კონა': 'კონა',
        'банка': 'ქილა', 'can': 'ქილა', 'ქილა': 'ქილა',
        'головка': 'თავი', 'head': 'თავი', 'თავი': 'თავი',
        'по рецепту': 'რეცეპტით', 'by recipe': 'რეცეპტით',
    }
};
function translateUnit(unit) {
    if (!unit) return '';
    const langTranslations = unitTranslations[currentLang] || unitTranslations.ru;
    return langTranslations[unit.toLowerCase()] || unit;
}

function translateQuantity(quantityStr) {
    if (!quantityStr) return '';

    const match = quantityStr.match(/^([\d.]+)\s*(.+)$/);
    if (match) {
        const number = match[1];
        const unit = match[2].toLowerCase().trim();
        const translatedUnit = translateUnit(unit);
        return number + ' ' + translatedUnit;
    }
    return translateUnit(quantityStr) || quantityStr;
}

const expiryTranslations = {
    ru: {
        days: 'дн',
        today: ' Сегодня',
        expired: ' Просрочено',
        noDate: ' Без срока',
    },
    en: {
        days: 'd',
        today: ' Today',
        expired: ' Expired',
        noDate: ' No date',
    },
    ka: {
        days: 'დღე',
        today: ' დღეს',
        expired: ' ვადაგასული',
        noDate: ' ვადის გარეშე',
    }
};

function getExpiryText(daysUntilExpiry) {
    const t = expiryTranslations[currentLang] || expiryTranslations.ru;
    
    if (daysUntilExpiry === null || daysUntilExpiry === undefined) {
        return { text: t.noDate, class: 'text-gray-500' };
    }
    
    if (daysUntilExpiry > 3) {
        return { text: ' ' + daysUntilExpiry + ' ' + t.days, class: 'text-gray-500' };
    } else if (daysUntilExpiry > 0) {
        return { text: ' ' + daysUntilExpiry + ' ' + t.days, class: 'text-orange-400' };
    } else if (daysUntilExpiry == 0) {
        return { text: t.today, class: 'text-orange-400 font-bold' };
    } else {
        return { text: t.expired, class: 'text-red-400 font-bold' };
    }
}
async function loadPantry() {
    try {
        const categoryId = document.getElementById('categoryFilter').value;
        let url = API_URL + 'products.php?token=' + sessionToken;
        if (categoryId) url += '&category_id=' + categoryId;

        const res = await fetch(url);
        const data = await res.json();
        const container = document.getElementById('pantry-list');
        
        if (data.success && data.products.length > 0) {
            pantryProducts = data.products;
            const sortedProducts = [...data.products].sort((a, b) => {
                const aExpired = a.days_until_expiry !== null && a.days_until_expiry !== undefined && a.days_until_expiry < 0;
                const bExpired = b.days_until_expiry !== null && b.days_until_expiry !== undefined && b.days_until_expiry < 0;
                
                if (aExpired && !bExpired) return 1;
                if (!aExpired && bExpired) return -1;
                
                if (!aExpired && !bExpired) {
                    const aDays = a.days_until_expiry ?? 999;
                    const bDays = b.days_until_expiry ?? 999;
                    return aDays - bDays;
                }
                
                return 0;
            });
            const validCount = data.products.filter(p => 
                p.days_until_expiry === null || 
                p.days_until_expiry === undefined || 
                p.days_until_expiry >= 0
            ).length;
            
            container.innerHTML = sortedProducts.map(p => {
                const isExpired = p.days_until_expiry !== null && 
                                  p.days_until_expiry !== undefined && 
                                  p.days_until_expiry < 0;

                const translatedName = translateProductName(p.product_name);
                const translatedQuantity = translateQuantity(p.quantity);
                
                const russianName = getRussianName(p.product_name);
                
                const isUserPhoto = p.icon && p.icon.includes('images/products/');
                
                const referencePhoto = getProductImage(russianName);

                const isIconImage = p.icon && (
                    p.icon.startsWith('images/') || 
                    p.icon.startsWith('http') ||
                    p.icon.match(/\.(jpg|jpeg|png|gif|webp|svg)$/i)
                );

                let displayImage = null;
                let fallbackContent = '';
                
                if (isUserPhoto) {
                    displayImage = p.icon;
                } else if (referencePhoto) {
                    displayImage = referencePhoto;
                } else if (isIconImage) {
                    displayImage = p.icon;
                } else {
                    fallbackContent = `<img src="images/512.png" class="w-24 h-24 object-contain opacity-70" alt="${translatedName}">`;
                }

                const expiry = getExpiryText(p.days_until_expiry);
                
                return `
                <div class="glass-card p-3 text-center relative group flex flex-col transition-all duration-200
                     ${isExpired ? 
                        'opacity-50 border-2 border-red-500/40 bg-red-500/5' : 
                        'hover:border-green-500/30 border border-transparent'}">
                    
                    <div class="w-full h-40 mb-2 rounded-xl overflow-hidden flex items-center justify-center p-2
                         ${isExpired ? 'bg-gradient-to-br from-red-900/30 to-gray-800/50' : 'bg-gradient-to-br from-gray-800/50 to-gray-900/50'}">
                        ${displayImage ? 
                            `<img src="${displayImage}" 
                                  alt="${translatedName}" 
                                  class="w-full h-full object-contain ${isExpired ? 'opacity-60 grayscale' : 'hover:scale-110 transition-transform duration-300'}" 
                                  onerror="this.style.display='none'; this.parentElement.innerHTML='<img src=\\'images/512.png\\' class=\\'w-24 h-24 object-contain opacity-70\\'>';"
                                  loading="lazy">` : 
                            fallbackContent
                        }
                    </div>
                    
                    <div class="flex-1 flex flex-col justify-between">
                        <p class="font-medium text-sm leading-tight line-clamp-2 ${isExpired ? 'text-gray-500' : ''}" 
                           title="${translatedName}">
                            ${translatedName}
                        </p>
                        <p class="text-xs text-gray-400 mt-1">${translatedQuantity}</p>
                        <p class="text-xs mt-1 ${expiry.class}">
                            ${expiry.text}
                        </p>
                    </div>
                    <button onclick="event.stopPropagation(); deleteProduct(${p.id})" 
                            class="absolute top-2 right-2 w-7 h-7 bg-red-500/80 hover:bg-red-500 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-200 shadow-lg z-10"
                            title="${currentLang === 'ru' ? 'Удалить' : (currentLang === 'en' ? 'Delete' : 'წაშლა')}">
                        <i class="fas fa-times text-white text-xs"></i>
                    </button>
                </div>
            `}).join('');
            
            document.getElementById('pantryBadge').innerText = validCount;
            
            if (document.getElementById('total-products')) {
                document.getElementById('total-products').innerText = validCount;
            }
            
        } else {
            container.innerHTML = `<div class="col-span-full text-center text-gray-500 py-12">
                <i class="fas fa-box-open text-4xl mb-3 opacity-30"></i>
                <p> ${t.empty_pantry || 'Кладовая пуста'}</p>
            </div>`;
            document.getElementById('pantryBadge').innerText = '0';
        }
    } catch (error) {
        console.error('Error:', error);
        container.innerHTML = '<p class="col-span-full text-center text-gray-500 py-12"> Ошибка загрузки</p>';
    }
}
const productNameMap = {
    'яблоки': ['apple', 'ვაშლი'],
    'яблоко': ['apple', 'ვაშლი'],
    'банан': ['banana', 'ბანანი'],
    'апельсин': ['orange', 'ფორთოხალი'],
    'груша': ['pear', 'მსხალი'],
    'клубника': ['strawberry', 'მარწყვი'],
    'виноград': ['grapes', 'ყურძენი'],
    'лимон': ['lemon', 'ლიმონი'],
    'киви': ['kiwi', 'კივი'],
    'мандарин': ['mandarin', 'მანდარინი'],
    'персик': ['peach', 'ატამი'],
    'ананас': ['pineapple', 'ანანასი'],
    'слива': ['plum', 'ქლიავი'],
    'арбуз': ['watermelon', 'საზამთრო'],
    'дыня': ['melon', 'ნესვი'],
    'гранат': ['pomegranate', 'ბროწეული'],
    'манго' : ['mango', 'მანგო'],
    'хурма': ['persimmon', 'ხურმა'],
    'инжир': ['fig', 'ლეღვი'],
    'финик': ['date', 'ფინიკი'],
    'авокадо': ['avocado', 'ავოკადო'],

    'помидор': ['tomato', 'პომიდორი'],
    'огурец': ['cucumber', 'კიტრი'],
    'лук': ['onion', 'ხახვი'],
    'картофель': ['potato', 'კარტოფილი'],
    'морковь': ['carrot', 'სტაფილო'],
    'перец': ['pepper', 'წიწაკა'],
    'чеснок': ['garlic', 'ნიორი'],
    'капуста': ['cabbage', 'კომბოსტო'],
    'брокколи': ['broccoli', 'ბროკოლი'],
    'кабачок': ['zucchini', 'ყაბაყი'],
    'баклажан': ['eggplant', 'ბადრიჯანი'],
    'свекла': ['beetroot', 'ჭარხალი'],
    'редис': ['radish', 'ბოლოკი'],
    'сельдерей': ['celery', 'ნიახური'],
    'шпинат': ['spinach', 'ისპანახი'],
    'салат': ['lettuce', 'სალათის ფოთოლი'],
    'кукуруза': ['corn', 'სიმინდი'],
    'горох': ['peas', 'ბარდა'],
    'фасоль': ['beans', 'ლობიო'],
    'тыква': ['pumpkin', 'გოგრა'],
    'имбирь': ['ginger', 'ჯანჯაფილი'],
    

    'курица': ['chicken', 'ქათამი'],
    'говядина': ['beef', 'ძროხის ხორცი'],
    'свинина': ['pork', 'ღორის ხორცი'],
    'баранина': ['lamb', 'ცხვრის ხორცი'],
    'индейка': ['turkey', 'ინდაური'],
    'фарш': ['minced meat', 'ფარში'],
    'колбаса': ['sausage', 'ძეხვი'],
    'бекон': ['bacon', 'ბეკონი'],
    'сосиски': ['sausages', 'სოსისები'],
    'ветчина': ['ham', 'შაშხი'],
    'сало': ['lard', 'ქონი'],

    'лосось': ['salmon', 'ორაგული'],
    'креветки': ['shrimp', 'კრევეტები'],
    'тунец': ['tuna', 'თინუსი'],
    'скумбрия': ['mackerel', 'სკუმბრია'],
    'сельдь': ['herring', 'ქაშაყი'],
    'форель': ['trout', 'კალმახი'],
    'треска': ['cod', 'ვირთევზა'],
    'кальмары': ['squid', 'კალმარი'],
    'мидии': ['mussels', 'მიდიები'],
    'краб': ['crab', 'კრაბი'],
    'икра': ['caviar', 'ხიზილალა'],

    'молоко': ['milk', 'რძე'],
    'сыр': ['cheese', 'ყველი'],
    'яйца': ['eggs', 'კვერცხი'],
    'масло': ['butter', 'კარაქი'],
    'сметана': ['sour cream', 'არაჟანი'],
    'творог': ['cottage cheese', 'ხაჭო'],
    'йогурт': ['yogurt', 'იოგურტი'],
    'сливки': ['cream', 'ნაღები'],
    'кефир': ['kefir', 'კეფირი'],
    'ряженка': ['ryazhenka', 'რიაჟენკა'],
    'простокваша': ['sour milk', 'მაწონი'],

    'рис': ['rice', 'ბრინჯი'],
    'макароны': ['pasta', 'მაკარონი'],
    'гречка': ['buckwheat', 'წიწიბურა'],
    'мука': ['flour', 'ფქვილი'],
    'сахар': ['sugar', 'შაქარი'],
    'соль': ['salt', 'მარილი'],
    'хлеб': ['bread', 'პური'],
    'чай': ['tea', 'ჩაი'],
    'кофе': ['coffee', 'ყავა'],
    'овсянка': ['oatmeal', 'შვრიის ფაფა'],
    'манка': ['semolina', 'სემოლინა'],
    'пшено': ['millet', 'ფეტვი'],
    'перловка': ['barley', 'ქერი'],
    'чечевица': ['lentils', 'ოსპი'],
    'нут': ['chickpeas', 'მუხუდო'],
    'крахмал': ['starch', 'სახამებელი'],
    'желатин': ['gelatin', 'ჟელატინი'],
    'разрыхлитель': ['baking powder', 'გამაფხვიერებელი'],
    'дрожжи': ['yeast', 'საფუარი'],
    'какао': ['cocoa', 'კაკაო'],
    'шоколад': ['chocolate', 'შოკოლადი'],
    
    'растительное масло': ['vegetable oil', 'მცენარეული ზეთი'],
    'оливковое масло': ['olive oil', 'ზეითუნის ზეთი'],
    'подсолнечное масло': ['sunflower oil', 'მზესუმზირის ზეთი'],
    'майонез': ['mayonnaise', 'მაიონეზი'],
    'кетчуп': ['ketchup', 'კეტჩუპი'],
    'горчица': ['mustard', 'მდოგვი'],
    'соевый соус': ['soy sauce', 'სოიოს სოუსი'],
    'уксус': ['vinegar', 'ძმარი'],
    'томатная паста': ['tomato paste', 'ტომატის პასტა'],
    

    'черный перец': ['black pepper', 'შავი პილპილი'],
    'красный перец': ['red pepper', 'წითელი წიწაკა'],
    'паприка': ['paprika', 'პაპრიკა'],
    'куркума': ['turmeric', 'კურკუმა'],
    'корица': ['cinnamon', 'დარიჩინი'],
    'ваниль': ['vanilla', 'ვანილი'],
    'лавровый лист': ['bay leaf', 'დაფნის ფოთოლი'],
    'укроп': ['dill', 'კამა'],
    'петрушка': ['parsley', 'ოხრახუში'],
    'базилик': ['basil', 'რეჰანი'],
    'розмарин': ['rosemary', 'როზმარინი'],
    'тимьян': ['thyme', 'თივა'],
    'кориандр': ['coriander', 'ქინძი'],
    'тмин': ['cumin', 'კვლიავი'],
    'гвоздика': ['cloves', 'მიხაკი'],
    'мускатный орех': ['nutmeg', 'მუსკატის კაკალი'],
    'карри': ['curry', 'კარი'],

    'грецкий орех': ['walnut', 'ნიგოზი'],
    'миндаль': ['almond', 'ნუში'],
    'фундук': ['hazelnut', 'თხილი'],
    'арахис': ['peanut', 'არაქისი'],
    'кешью': ['cashew', 'კეშიუ'],
    'фисташки': ['pistachios', 'ფისტა'],
    'изюм': ['raisins', 'ქიშმიში'],
    'курага': ['dried apricots', 'გამხმარი გარგარი'],
    'чернослив': ['prunes', 'ქლიავის ჩირი'],
    
    'вода': ['water', 'წყალი'],
    'сок': ['juice', 'წვენი'],
    'газировка': ['soda', 'გაზიანი სასმელი'],
    'квас': ['kvass', 'კვასი'],
    'компот': ['compote', 'კომპოტი'],
    'вино': ['wine', 'ღვინო'],
    'пиво': ['beer', 'ლუდი'],
    

    'горошек': ['green peas', 'მწვანე ბარდა'],
    'кукуруза консервированная': ['canned corn', 'დაკონსერვებული სიმინდი'],
    'оливки': ['olives', 'ზეთისხილი'],
    'маслины': ['olives', 'ზეთისხილი'],
    'огурцы соленые': ['pickles', 'მწნილი კიტრი'],
    'помидоры консервированные': ['canned tomatoes', 'დაკონსერვებული პომიდორი'],
    'тушенка': ['stewed meat', 'შუშხუნა'],
    'рыбные консервы': ['canned fish', 'თევზის კონსერვები'],
    'варенье': ['jam', 'მურაბა'],
    'мед': ['honey', 'თაფლი'],
    

    'замороженные овощи': ['frozen vegetables', 'გაყინული ბოსტნეული'],
    'замороженные ягоды': ['frozen berries', 'გაყინული კენკრა'],
    'пельмени': ['dumplings', 'პელმენი'],
    'вареники': ['vareniki', 'ვარენიკი'],
    
    'батон': ['loaf', 'ბატონი'],
    'булочка': ['bun', 'ფუნთუშა'],
    'лаваш': ['lavash', 'ლავაში'],
    'тортилья': ['tortilla', 'ტორტილა'],
    'сухари': ['croutons', 'სუხარი'],
    'хлебцы': ['crispbread', 'ხრაშუნა პური'],
    
    'шампиньоны': ['champignons', 'შამპინიონი'],
    'белые грибы': ['porcini', 'თეთრი სოკო'],
    'лисички': ['chanterelles', 'მელიას სოკო'],
    'вешенки': ['oyster mushrooms', 'ხამო სოკო'],
};

const reverseProductMap = {};
for (const [ru, translations] of Object.entries(productNameMap)) {
    reverseProductMap[ru.toLowerCase()] = ru;
    reverseProductMap[ru.toLowerCase().replace(/\s+/g, '_')] = ru;
    
    for (const trans of translations) {
        reverseProductMap[trans.toLowerCase()] = ru;
        reverseProductMap[trans.toLowerCase().replace(/\s+/g, '_')] = ru;
    }

}



function getProductImage(productName) {
    if (!productName) return null;
    
    const name = productName.toLowerCase().trim();
    const ruName = reverseProductMap[name] || name;
    
    for (const img of availableImages) {
        const imgName = img.name.toLowerCase();
        if (imgName === ruName || imgName === name) {
            return img.path;
        }
        if (productNameMap[ruName]) {
            for (const trans of productNameMap[ruName]) {
                if (imgName === trans.toLowerCase()) {
                    return img.path;
                }
            }
        }
    }
    
    return null;
}
//Рецепты
async function loadRecipes() {
    const container = document.getElementById('recipes-list');
    container.innerHTML = '<div class="col-span-full text-center text-gray-500 py-12">' + t.loading + '</div>';
    
    try {
        const category = document.getElementById('recipeCategoryFilter')?.value || '';
        let url = API_URL + 'recipes.php?lang=' + currentLang + '&token=' + sessionToken;
        if (category) url += '&category=' + encodeURIComponent(category);
        
        const res = await fetch(url);
        const data = await res.json();
        
        if (data.success && data.recipes && data.recipes.length > 0) {
            
            const catSelect = document.getElementById('recipeCategoryFilter');
            if (catSelect) {
                const currentValue = catSelect.value;
                const categoryTranslations = {
                    'ru': {
                        'Супы': 'Супы', 'Салаты': 'Салаты', 'Паста': 'Паста', 
                        'Завтраки': 'Завтраки', 'Гарниры': 'Гарниры', 'Десерты': 'Десерты',
                        'Выпечка': 'Выпечка', 'Напитки': 'Напитки', 'Закуски': 'Закуски',
                        'Горячее': 'Горячее', 'Праздничные': 'Праздничные', 'Овощные': 'Овощные',
                        'Куриные': 'Куриные', 'Итальянская': 'Итальянская', 'Каши': 'Каши',
                        'Пироги': 'Пироги', 'Картофель': 'Картофель'
                    },
                    'en': {
                        'Супы': 'Soups', 'Салаты': 'Salads', 'Паста': 'Pasta',
                        'Завтраки': 'Breakfasts', 'Гарниры': 'Side Dishes', 'Десерты': 'Desserts',
                        'Выпечка': 'Bakery', 'Напитки': 'Drinks', 'Закуски': 'Appetizers',
                        'Горячее': 'Hot Dishes', 'Праздничные': 'Holiday', 'Овощные': 'Vegetable',
                        'Куриные': 'Chicken', 'Итальянская': 'Italian', 'Каши': 'Porridge',
                        'Пироги': 'Pies', 'Картофель': 'Potato'
                    },
                    'ka': {
                        'Супы': 'სუპები', 'Салаты': 'სალათები', 'Паста': 'პასტა',
                        'Завтраки': 'საუზმეები', 'Гарниры': 'გარნირები', 'Десерты': 'დესერტები',
                        'Выпечка': 'ცომეული', 'Напитки': 'სასმელები', 'Закуски': 'საჭმელები',
                        'Горячее': 'ცხელი კერძები', 'Праздничные': 'სადღესასწაულო', 'Овощные': 'ბოსტნეულის',
                        'Куриные': 'ქათმის', 'Итальянская': 'იტალიური', 'Каши': 'ფაფები',
                        'Пироги': 'ღვეზელები', 'Картофель': 'კარტოფილი'
                    }
                };
                const categories = [...new Set(data.recipes.map(r => r.category))];
                categories.sort((a, b) => {
                    const transA = categoryTranslations[currentLang]?.[a] || a;
                    const transB = categoryTranslations[currentLang]?.[b] || b;
                    return transA.localeCompare(transB);
                });
                
                catSelect.innerHTML = '<option value="">' + t.all_categories + '</option>';
                
                categories.forEach(cat => {
                    const translatedCat = categoryTranslations[currentLang]?.[cat] || cat;
                    catSelect.innerHTML += `<option value="${cat}">${translatedCat}</option>`;
                });
                if (currentValue) {
                    catSelect.value = currentValue;
                }
            }
             container.innerHTML = data.recipes.map(r => `
    <div class="glass-card overflow-hidden recipe-card" onclick="showRecipe(${r.id})">
        <div class="recipe-image relative">
            ${r.image_url ? `<img src="${r.image_url}" alt="${r.name}">` : '<i class="fas fa-utensils text-yellow-400"></i>'}
            ${r.is_premium ? '<span class="absolute top-2 right-2 bg-yellow-500 text-black text-xs px-2 py-1 rounded-full font-bold">👑 PREMIUM</span>' : ''}
        </div>
        <div class="p-4 text-yellow-400">
            <h4 class="font-bold text-lg">${r.name}</h4>
            <p class="text-sm text-yellow-300">${r.cooking_time} ${t.minutes} • ${r.difficulty}</p>
            <p class="text-xs text-yellow-200 line-clamp-2 mt-1">${r.description || ''}</p>
            ${r.can_cook ? '<p class="text-yellow-400 text-xs mt-2"> ' + t.can_cook + '</p>' : ''}
            ${r.match_percentage > 0 ? `<p class="text-yellow-500 text-xs mt-1"> Совпадение: ${r.match_percentage}%</p>` : ''}
        </div>
    </div>
`).join('');   
            container.innerHTML = data.recipes.map(r => {
                 let ingredients = [];
                try {
                    if (typeof r.ingredients === 'string') {
                        ingredients = JSON.parse(r.ingredients);
                    } else {
                        ingredients = r.ingredients;
                    }
                    if (ingredients[currentLang]) {
                        ingredients = ingredients[currentLang];
                    } else if (ingredients.ru) {
                        ingredients = ingredients.ru;
                    }
                } catch (e) {
                    ingredients = Array.isArray(r.ingredients) ? r.ingredients : [];
                }
                
                return `
                <div class="glass-card overflow-hidden recipe-card" onclick="showRecipe(${r.id})">
                    <div class="recipe-image">
                        ${r.image_url ? 
                            `<img src="${r.image_url}" alt="${r.name}" onerror="this.src='images/recipes/default.jpg'">` : 
                            '<i class="fas fa-utensils"></i>'
                        }
                    </div>
                    <div class="p-4">
                        <h4 class="font-bold text-lg ${r.is_premium || r.recipe_type === 'premium' || r.id >= 100 ? 'text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 via-amber-500 to-yellow-600 font-extrabold' : ''}">${r.name}</h4>
                        <p class="text-sm text-gray-400">${r.cooking_time} ${t.minutes} • ${translateDifficulty(r.difficulty)}</p>
                        <p class="text-xs text-gray-500 line-clamp-2 mt-1">${r.description || ''}</p>
                        <div class="flex flex-wrap gap-1 mt-2">
                            ${ingredients.slice(0, 3).map(ing => 
                                `<span class="text-xs bg-green-500/20 text-green-400 px-2 py-0.5 rounded-full">${ing}</span>`
                            ).join('')}
                            ${ingredients.length > 3 ? 
                                `<span class="text-xs bg-gray-500/20 text-gray-400 px-2 py-0.5 rounded-full">+${ingredients.length - 3}</span>` : ''
                            }
                        </div>
                    </div>
                </div>
            `}).join('');
            
        } else {
            container.innerHTML = '<p class="col-span-full text-center text-gray-500 py-12">Рецепты не найдены</p>';
        }
    } catch (error) {
        console.error('Error:', error);
        container.innerHTML = '<p class="col-span-full text-center text-gray-500 py-12">Ошибка загрузки</p>';
    }
}
function translateDifficulty(difficulty) {
    if (!difficulty) return '';
    
    const translations = {
        'ru': { 'easy': 'Легко', 'medium': 'Средне', 'hard': 'Сложно' },
        'en': { 'easy': 'Easy', 'medium': 'Medium', 'hard': 'Hard' },
        'ka': { 'easy': 'მარტივი', 'medium': 'საშუალო', 'hard': 'რთული' }
    };
    
    return translations[currentLang]?.[difficulty] || difficulty;
}
function filterRecipes() { 
    loadRecipes(); 
}
async function loadRecipeCategories() {
    try {
        const res = await fetch(API_URL + 'recipes.php?lang=' + currentLang + '&token=' + sessionToken + '&limit=100');
        const data = await res.json();
        
        if (data.success && data.recipes) {
            const categories = [...new Set(data.recipes.map(r => r.category))];
            const catSelect = document.getElementById('recipeCategoryFilter');
            
            if (catSelect) {
                const currentValue = catSelect.value;
                catSelect.innerHTML = '<option value="">' + t.all_categories + '</option>';
                categories.sort().forEach(cat => {
                    catSelect.innerHTML += `<option value="${cat}" ${cat === currentValue ? 'selected' : ''}>${cat}</option>`;
                });
            }
        }
    } catch (error) {
        console.error('Error loading categories:', error);
    }
}

function addLoadMoreButton() {
    removeLoadMoreButton();
    
    const container = document.getElementById('recipes-list');
    const buttonDiv = document.createElement('div');
    buttonDiv.id = 'load-more-container';
    buttonDiv.className = 'col-span-full text-center py-4';
    buttonDiv.innerHTML = `
        <button onclick="loadMoreRecipes()" class="glass-card px-6 py-3 rounded-xl hover:bg-green-500/20 transition">
            <i class="fas fa-arrow-down mr-2"></i> Загрузить еще
        </button>
    `;
    container.appendChild(buttonDiv);
}

function removeLoadMoreButton() {
    const btn = document.getElementById('load-more-container');
    if (btn) btn.remove();
}

function loadMoreRecipes() {
    removeLoadMoreButton();
    loadRecipes(false);
}

function filterRecipes() {
    currentRecipePage = 1;
    hasMoreRecipes = true;
    loadRecipes(true);
}

let searchTimeout;
document.getElementById('recipeSearch')?.addEventListener('input', (e) => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => searchRecipes(e.target.value), 500);
});

async function searchRecipes(query) {
    if (query.length < 2) { loadRecipes(); return; }
    
    const container = document.getElementById('recipes-list');
    container.innerHTML = '<div class="col-span-full text-center text-gray-500 py-12">🔍 ' + (currentLang === 'ru' ? 'Поиск...' : (currentLang === 'en' ? 'Searching...' : 'ძებნა...')) + '</div>';
    
    try {
        const res = await fetch(API_URL + 'recipes.php?action=search&q=' + encodeURIComponent(query) + '&lang=' + currentLang + '&token=' + sessionToken);
        const data = await res.json();
        
        let allRecipes = [];
        
        if (data.success && data.recipes.length > 0) {
            allRecipes = [...data.recipes];
        }

        try {
            const premiumRes = await fetch(API_URL + 'premium.php?action=premium_recipes&lang=' + currentLang + '&token=' + sessionToken);
            const premiumData = await premiumRes.json();
            
            if (premiumData.success && premiumData.recipes && premiumData.recipes.length > 0) {
                const filteredPremium = premiumData.recipes.filter(r => 
                    r.name.toLowerCase().includes(query.toLowerCase()) ||
                    (r.description && r.description.toLowerCase().includes(query.toLowerCase()))
                );
                
             
                filteredPremium.forEach(r => r.is_premium = true);
                
                allRecipes = [...allRecipes, ...filteredPremium];
            }
        } catch (e) {
            
        }
        
        const uniqueRecipes = [];
        const ids = new Set();
        for (const r of allRecipes) {
            if (!ids.has(r.id)) {
                ids.add(r.id);
                uniqueRecipes.push(r);
            }
        }
        
        if (uniqueRecipes.length > 0) {
            container.innerHTML = uniqueRecipes.map(r => `
                <div class="glass-card overflow-hidden recipe-card relative" onclick="showRecipe(${r.id})">
                    ${r.is_premium ? `
                        <div class="absolute top-3 left-3 z-10 bg-gradient-to-r from-yellow-500 to-amber-500 text-black text-xs px-3 py-1 rounded-full font-bold shadow-lg">
                             PREMIUM
                        </div>
                    ` : ''}
                    <div class="recipe-image relative">
                        ${r.is_premium ? '<div class="absolute inset-0 bg-gradient-to-t from-yellow-500/20 to-transparent z-10"></div>' : ''}
                        ${r.image_url ? 
                            `<img src="${r.image_url}" alt="${r.name}" onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\\'fas ${r.is_premium ? 'fa-crown text-yellow-500' : 'fa-utensils text-green-500'}\\'></i>'">` : 
                            `<i class="fas ${r.is_premium ? 'fa-crown text-yellow-500' : 'fa-utensils text-green-500'}"></i>`
                        }
                    </div>
                    <div class="p-4">
                        <h4 class="font-bold text-lg ${r.is_premium ? 'text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-amber-500' : ''}">
                            ${r.is_premium ? ' ' : ''}${r.name}
                        </h4>
                        <p class="text-sm ${r.is_premium ? 'text-yellow-400/60' : 'text-gray-400'}">${r.cooking_time} ${t.minutes} • ${r.difficulty}</p>
                        ${r.is_premium ? '<p class="text-yellow-500 text-xs mt-1"> Premium</p>' : ''}
                    </div>
                </div>
            `).join('');
            
            const premiumCount = uniqueRecipes.filter(r => r.is_premium).length;
            const basicCount = uniqueRecipes.length - premiumCount;
            console.log(`🔍 Найдено: ${basicCount} обычных + ${premiumCount} премиум = ${uniqueRecipes.length} всего`);
        } else {
            container.innerHTML = '<p class="col-span-full text-center text-gray-500 py-12">' + 
                (currentLang === 'ru' ? 'Ничего не найдено' : 
                (currentLang === 'en' ? 'Nothing found' : 
                'ვერაფერი მოიძებნა')) + '</p>';
        }
    } catch (error) { 
        console.error('Error:', error); 
        container.innerHTML = '<p class="col-span-full text-center text-gray-500 py-12">' + 
            (currentLang === 'ru' ? 'Ошибка поиска' : 
            (currentLang === 'en' ? 'Search error' : 
            'ძებნის შეცდომა')) + '</p>';
    }
}

function translateProductName(productName) {
    if (!productName) return productName;
    
    const name = productName.toLowerCase().trim();
    
    if (currentLang === 'ru') {
        if (reverseProductMap[name]) {
            return reverseProductMap[name]; 
        }
        return productName; 
    }
    
    const ruName = reverseProductMap[name] || name;

    if (productNameMap[ruName]) {
        const translations = productNameMap[ruName];
        if (currentLang === 'en') return translations[0]; 
        if (currentLang === 'ka') return translations[1]; 
    }
    
    return productName; 
}

function getRussianName(productName) {
    if (!productName) return productName;
    const name = productName.toLowerCase().trim();
    return reverseProductMap[name] || productName;
}

async function debugPantry() {

    
    if (pantryProducts && pantryProducts.length > 0) {
        
        pantryProducts.forEach((p, i) => {
            console.log(`Продукт ${i}:`, {
                name: p.product_name,
                quantity: p.quantity,
                unit: p.unit,
                raw: p
            });
        });
    } else {
    }
}


const ingredientNormalizeMap = {
    'яблоко': 'яблоко', 'яблоки': 'яблоко', 'яблок': 'яблоко',
    'помидор': 'помидор', 'помидоры': 'помидор', 'помидора': 'помидор',
    'огурец': 'огурец', 'огурцы': 'огурец', 'огурца': 'огурец',
    'лук': 'лук', 'лука': 'лук', 'луковица': 'лук',
    'картофель': 'картофель', 'картошка': 'картофель', 'картофеля': 'картофель',
    'морковь': 'морковь', 'моркови': 'морковь', 'морковка': 'морковь',
    'яйцо': 'яйцо', 'яйца': 'яйцо', 'яиц': 'яйцо',
    'молоко': 'молоко', 'молока': 'молоко',
    'сыр': 'сыр', 'сыра': 'сыр',
    'масло': 'масло', 'масла': 'масло',
    'мука': 'мука', 'муки': 'мука',
    'сахар': 'сахар', 'сахара': 'сахар',
    'соль': 'соль', 'соли': 'соль',
    'курица': 'курица', 'курицы': 'курица', 'куриное': 'курица',
    'говядина': 'говядина', 'говядины': 'говядина',
    'свинина': 'свинина', 'свинины': 'свинина',
    'хлеб': 'хлеб', 'хлеба': 'хлеб',
    'рис': 'рис', 'риса': 'рис',
    'макароны': 'макароны', 'макарон': 'макароны', 'спагетти': 'макароны',
    'сметана': 'сметана', 'сметаны': 'сметана',
    'творог': 'творог', 'творога': 'творог',
    'чеснок': 'чеснок', 'чеснока': 'чеснок',
    'перец': 'перец', 'перца': 'перец',
    'капуста': 'капуста', 'капусты': 'капуста',
    'свекла': 'свекла', 'свеклы': 'свекла', 'свёкла': 'свекла',
    'бекон': 'бекон', 'бекона': 'бекон',
    'пармезан': 'пармезан', 'пармезана': 'пармезан',
    'сливки': 'сливки', 'сливок': 'сливки',
    'зелень': 'зелень', 'зелени': 'зелень',
    'колбаса': 'колбаса', 'колбасы': 'колбаса',
    'горошек': 'горошек', 'горошка': 'горошек',
    'огурец соленый': 'огурец соленый', 'огурцы соленые': 'огурец соленый',
    'майонез': 'майонез', 'майонеза': 'майонез',
    'кетчуп': 'кетчуп', 'кетчупа': 'кетчуп',
    'горчица': 'горчица', 'горчицы': 'горчица',
    'масло растительное': 'масло растительное', 'масла растительного': 'масло растительное',
    'масло сливочное': 'масло сливочное', 'масла сливочного': 'масло сливочное',
    'масло оливковое': 'масло оливковое', 'оливковое масло': 'масло оливковое',
    'томатная паста': 'томатная паста', 'томатной пасты': 'томатная паста',
    'лавровый лист': 'лавровый лист',
    'соевый соус': 'соевый соус',
    
    'apple': 'яблоко', 'apples': 'яблоко',
    'tomato': 'помидор', 'tomatoes': 'помидор',
    'cucumber': 'огурец', 'cucumbers': 'огурец',
    'onion': 'лук', 'onions': 'лук',
    'potato': 'картофель', 'potatoes': 'картофель',
    'carrot': 'морковь', 'carrots': 'морковь',
    'egg': 'яйцо', 'eggs': 'яйцо',
    'milk': 'молоко',
    'cheese': 'сыр',
    'butter': 'масло',
    'flour': 'мука',
    'sugar': 'сахар',
    'salt': 'соль',
    'chicken': 'курица',
    'beef': 'говядина',
    'pork': 'свинина',
    'bread': 'хлеб',
    'rice': 'рис',
    'pasta': 'макароны', 'spaghetti': 'макароны',
    'sour cream': 'сметана', 'sourcream': 'сметана',
    'cottage cheese': 'творог', 'cottagecheese': 'творог',
    'garlic': 'чеснок',
    'pepper': 'перец',
    'cabbage': 'капуста',
    'beet': 'свекла', 'beets': 'свекла', 'beetroot': 'свекла',
    'bacon': 'бекон',
    'parmesan': 'пармезан',
    'cream': 'сливки',
    'herbs': 'зелень', 'greens': 'зелень',
    'sausage': 'колбаса',
    'peas': 'горошек', 'green peas': 'горошек',
    'pickles': 'огурец соленый', 'pickled cucumbers': 'огурец соленый',
    'mayonnaise': 'майонез', 'mayo': 'майонез',
    'ketchup': 'кетчуп',
    'mustard': 'горчица',
    'vegetable oil': 'масло растительное',
    'olive oil': 'масло оливковое',
    'tomato paste': 'томатная паста',
    'bay leaf': 'лавровый лист',
    'soy sauce': 'соевый соус',

    'ვაშლი': 'яблоко', 'ვაშლები': 'яблоко',
    'პომიდორი': 'помидор', 'პომიდვრები': 'помидор',
    'კიტრი': 'огурец', 'კიტრები': 'огурец',
    'ხახვი': 'лук',
    'კარტოფილი': 'картофель', 'კარტოფილები': 'картофель',
    'სტაფილო': 'морковь',
    'კვერცხი': 'яйцо', 'კვერცხები': 'яйцо',
    'რძე': 'молоко',
    'ყველი': 'сыр',
    'კარაქი': 'масло',
    'ფქვილი': 'мука',
    'შაქარი': 'сахар',
    'მარილი': 'соль',
    'ქათამი': 'курица',
    'ძროხის': 'говядина', 'ძროხის ხორცი': 'говядина',
    'ღორის': 'свинина', 'ღორის ხორცი': 'свинина',
    'პური': 'хлеб',
    'ბრინჯი': 'рис',
    'მაკარონი': 'макароны',
    'არაჟანი': 'сметана',
    'ხაჭო': 'творог',
    'ნიორი': 'чеснок',
    'წიწაკა': 'перец',
    'კომბოსტო': 'капуста',
    'ჭარხალი': 'свекла',
    'ბეკონი': 'бекон',
    'პარმეზანი': 'пармезан',
    'ნაღები': 'сливки',
    'მწვანილი': 'зелень',
    'ძეხვი': 'колбаса',
    'ბარდა': 'горошек',
    'მწნილი': 'огурец соленый',
    'მაიონეზი': 'майонез',
    'კეტჩუპი': 'кетчуп',
    'მდოგვი': 'горчица',
    'მცენარეული ზეთი': 'масло растительное',
    'ზეითუნის ზეთი': 'масло оливковое',
    'ტომატის პასტა': 'томатная паста',
    'დაფნის ფოთოლი': 'лавровый лист',
    'სოიოს სოუსი': 'соевый соус',
};

function normalizeIngredientName(name) {
    if (!name) return '';
    
    let cleaned = name
        .toLowerCase()
        .replace(/[\d\-\–\—\.\,\;\:\(\)\[\]]/g, '') 
        .replace(/\s+/g, ' ') 
        .trim();
    
    if (ingredientNormalizeMap[cleaned]) {
        return ingredientNormalizeMap[cleaned];
    }
    
    const withoutEnding = cleaned
        .replace(/[ыиая]$/g, '')  
        .replace(/s$|es$/g, '')  
        .replace(/[იე]$/g, '')    
        .trim();
    
    if (ingredientNormalizeMap[withoutEnding]) {
        return ingredientNormalizeMap[withoutEnding];
    }
    
    return cleaned;
}

function checkIngredient(ingredient, products) {
    if (!products || products.length === 0) {
        return { has: false, available: 0, needed: 0, remaining: 0, unit: '' };
    }

    const validProducts = products.filter(p => {
        if (!p.expiry_date && p.days_until_expiry === undefined) return true;

        if (p.days_until_expiry !== undefined && p.days_until_expiry !== null) {
            return p.days_until_expiry >= 0; // Только не просроченные (>= 0 дней)
        }
        if (p.expiry_date) {
            const expiryDate = new Date(p.expiry_date);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            return expiryDate >= today;
        }
        
        return true;
    });
    

    function parseQuantityString(str) {
        if (!str) return { quantity: 0, unit: 'шт' };
        const match = str.toString().match(/(\d+(?:[\/\.]\d+)?)\s*(гр|грамм|г|кг|килограмм|мл|миллилитр|л|литр|шт|штук|pcs|kg|g|l|ml|ც|კგ|გ|ლ|მლ)/i);
        if (match) {
            let quantity = parseFloat(match[1].replace(',', '.'));
            let unit = match[2].toLowerCase();
            if (unit === 'грамм' || unit === 'гр') unit = 'г';
            if (unit === 'килограмм') unit = 'кг';
            if (unit === 'литр') unit = 'л';
            if (unit === 'штук') unit = 'шт';
            return { quantity, unit };
        }
        return { quantity: parseFloat(str) || 0, unit: 'шт' };
    }
    
    function parseIngredientQuantity(str) {
        if (!str) return { quantity: null, unit: null, name: '' };
        
        const patterns = [
            /(\d+(?:[\/\.]\d+)?)\s*(гр|грамм|г|кг|килограмм|мл|миллилитр|л|литр|шт|штук|pcs|kg|g|l|ml|ც|კგ|გ|ლ|მლ)\s*$/i,
            /^\s*(\d+(?:[\/\.]\d+)?)\s*(гр|грамм|г|кг|килограмм|мл|миллилитр|л|литр|шт|штук|pcs|kg|g|l|ml|ც|კგ|გ|ლ|მლ)\s+/i,
            /(\d+(?:[\/\.]\d+)?)\s*(гр|грамм|г|кг|килограмм|мл|миллилитр|л|литр|шт|штук|pcs|kg|g|l|ml|ც|კგ|გ|ლ|მლ)/i,
        ];
        
        for (const pattern of patterns) {
            const match = str.match(pattern);
            if (match) {
                let quantity = parseFloat(match[1].replace(',', '.'));
                let unit = match[2].toLowerCase();
                if (unit === 'грамм' || unit === 'гр') unit = 'г';
                if (unit === 'килограмм') unit = 'кг';
                if (unit === 'литр') unit = 'л';
                if (unit === 'миллилитр') unit = 'мл';
                if (unit === 'штук') unit = 'шт';
                let name = str.replace(match[0], '').trim();
                name = name.replace(/[-–—]\s*$/, '').trim();
                return { quantity, unit, name: name || str };
            }
        }
        
        return { quantity: null, unit: null, name: str.trim() };
    }
    
    function convertToNeededUnit(value, fromUnit, toUnit) {
        const from = fromUnit.toLowerCase();
        const to = toUnit.toLowerCase();
        if (from === 'кг' && to === 'г') return value * 1000;
        if (from === 'г' && to === 'кг') return value / 1000;
        if (from === 'л' && to === 'мл') return value * 1000;
        if (from === 'мл' && to === 'л') return value / 1000;
        if (from === to) return value;
        return null;
    }
    
    const needed = parseIngredientQuantity(ingredient);
    const neededName = normalizeIngredientName(needed.name);
    
    if (!neededName) {
        return { has: false, available: 0, needed: needed.quantity || 1, remaining: needed.quantity || 1, unit: needed.unit || 'шт' };
    }
    

    let totalAvailable = 0;
    let foundUnit = '';
    
    for (const product of validProducts) {  
        const productName = normalizeIngredientName(product.product_name || '');
        if (productName === neededName) {
            const parsed = parseQuantityString(product.quantity);
            totalAvailable = parsed.quantity || 1;
            foundUnit = parsed.unit;
            break;
        }
    }
    
    if (totalAvailable === 0) {
        const needQty = needed.quantity || 1;
        const needUnit = needed.unit || 'шт';
        return {
            has: false,
            available: 0,
            needed: needQty,
            remaining: needQty,
            unit: needUnit
        };
    }
    
    if (needed.quantity === null) {
        return { has: true, available: totalAvailable, needed: 1, remaining: 0, unit: foundUnit };
    }
    
    let neededQuantity = needed.quantity;
    let availableQuantity = totalAvailable;
    let usedUnit = needed.unit || foundUnit;
    
    const converted = convertToNeededUnit(totalAvailable, foundUnit, usedUnit);
    if (converted !== null) {
        availableQuantity = converted;
    } else {
        const convertedReverse = convertToNeededUnit(needed.quantity, usedUnit, foundUnit);
        if (convertedReverse !== null) {
            neededQuantity = convertedReverse;
            availableQuantity = totalAvailable;
            usedUnit = foundUnit;
        }
    }
    
    const hasEnough = availableQuantity >= neededQuantity;
    const remaining = hasEnough ? 0 : +(neededQuantity - availableQuantity).toFixed(1);
    
    return {
        has: hasEnough,
        available: availableQuantity,
        needed: neededQuantity,
        remaining: remaining,
        unit: usedUnit
    };
}

function getRussianName(name) {
    return name;
}
function normalizeIngredient(str) {
    if (!str) return '';
    return str.toLowerCase()
        .trim()
        .replace(/[^\w\sа-яё]/gi, '')
        .replace(/\s+/g, ' ')
        .replace(/ё/g, 'е')
        .replace(/(?:и|ы|а|я|ь|ъ|е|ё|ю)$/g, ''); 
}

function filterPantry() {
    loadPantry(); 
}

function getYouTubeEmbedUrl(url) {
    if (!url) return null;
    if (url.includes('/embed/')) return url;
    
    let videoId = null;
    if (url.includes('youtube.com/watch')) {
        const urlParams = new URLSearchParams(new URL(url).search);
        videoId = urlParams.get('v');
    }
    else if (url.includes('youtu.be/')) {
        videoId = url.split('youtu.be/')[1]?.split('?')[0];
    }
    else if (url.includes('/embed/')) {
        videoId = url.split('/embed/')[1]?.split('?')[0];
    }
    
    if (videoId) {
        return `https://www.youtube.com/embed/${videoId}`;
    }
    
    return url; 
}

async function checkPremiumStatus() {
    if (!sessionToken) return false;
    
    try {
        const res = await fetch(API_URL + 'user.php?action=premium-status&token=' + sessionToken);
        const data = await res.json();
        return data.is_premium === true;
    } catch (error) {
        
        return false;
    }
}

async function showRecipe(id) {
    
    try {
        const res = await fetch(API_URL + 'recipes.php?id=' + id + '&lang=' + currentLang + '&token=' + sessionToken);
        const data = await res.json();
        
        
        if (data.success && data.recipe) {
            const r = data.recipe;
            const isPremium = r.is_premium || r.recipe_type === 'premium' || r.id >= 100;
let ingredients = [];
try {
    let rawIngredients = r.ingredients;
    if (typeof rawIngredients === 'string') {
        rawIngredients = JSON.parse(rawIngredients);
    }
    

    if (Array.isArray(rawIngredients)) {
        ingredients = rawIngredients;
    } else if (rawIngredients && typeof rawIngredients === 'object') {

        if (rawIngredients[currentLang] && Array.isArray(rawIngredients[currentLang])) {
            ingredients = rawIngredients[currentLang];
        } 

        else if (rawIngredients.ru && Array.isArray(rawIngredients.ru)) {
            ingredients = rawIngredients.ru;
        } 
        else if (rawIngredients.en && Array.isArray(rawIngredients.en)) {
            ingredients = rawIngredients.en;
        } 
        else if (rawIngredients.ka && Array.isArray(rawIngredients.ka)) {
            ingredients = rawIngredients.ka;
        } 
        else {
            for (const key of Object.keys(rawIngredients)) {
                if (Array.isArray(rawIngredients[key])) {
                    ingredients = rawIngredients[key];
                    break;
                }
            }
        }
    }
    
    if (!Array.isArray(ingredients)) {
        ingredients = [];
    }
    
} catch (e) {
    ingredients = [];
}


            const statusText = {
                have: { ru: 'Есть', en: 'Have', ka: 'არსებობს' },
                none: { ru: 'Нет', en: 'None', ka: 'არა' },
                allHave: { ru: ' Все ингредиенты есть!', en: ' All ingredients available!', ka: ' ყველა ინგრედიენტი არსებობს!' },
                missing: { ru: ' Ингредиентов:', en: ' Ingredients:', ka: ' ინგრედიენტები:' },
                missingCount: { ru: 'Не хватает', en: 'Missing', ka: 'აკლია' },
                addToList: { ru: 'Добавить недостающее в список покупок', en: 'Add missing to shopping list', ka: 'დაამატეთ აკლია საყიდლების სიაში' },
                canCook: { ru: ' У вас есть все ингредиенты для этого блюда!', en: ' You have all ingredients for this dish!', ka: ' თქვენ გაქვთ ყველა ინგრედიენტი ამ კერძისთვის!' }
            };
            


    let availableCount = 0;
    let missingIngredients = [];

    const ingredientsList = ingredients.map(ing => {
    const result = checkIngredient(ing, pantryProducts);
    const hasIngredient = result.has;
    
    
    if (hasIngredient) {
        availableCount++;
    } else {
        missingIngredients.push(ing);
    }
    
    let statusHtml = '';
    let bgClass = '';
    let iconClass = '';
    
    if (hasIngredient) {
        bgClass = 'bg-green-500/10 border border-green-500/20';
        iconClass = 'fa-check-circle text-green-500';
        if (result.needed && result.needed > 0) {
            statusHtml = `<span class="text-green-500 text-xs font-bold"> <?php echo $t['Available']; ?> (${result.available} ${result.unit} из ${result.needed} ${result.unit})</span>`;
        } else {
            statusHtml = `<span class="text-green-500 text-xs font-bold"><?php echo $t['Available']; ?></span>`;
        }
    } else if (result.available > 0) {
        bgClass = 'bg-yellow-500/10 border border-yellow-500/20';
        iconClass = 'fa-exclamation-triangle text-yellow-500';
        statusHtml = `<span class="text-yellow-500 text-xs font-bold"> <?php echo $t['Not enough']; ?>( <?php echo $t['Available']; ?>${result.available} ${result.unit}, <?php echo $t['Need more']; ?>${result.remaining} ${result.unit})</span>`;
    } else {
        bgClass = 'bg-red-500/5 border border-red-500/10';
        iconClass = 'fa-times-circle text-red-400';
        if (result.needed && result.needed > 0) {
            statusHtml = `<span class="text-red-400 text-xs font-bold"><?php echo $t['Not available']; ?>(<?php echo $t['Need']; ?>${result.needed} ${result.unit})</span>`;
        } else {
            statusHtml = `<span class="text-red-400 text-xs font-bold"><?php echo $t['Not available']; ?></span>`;
        }
    }
    
    return `
        <li class="flex items-center justify-between gap-2 py-2 px-3 rounded-lg ${bgClass}">
            <div class="flex items-center gap-2">
                <i class="fas ${iconClass}"></i>
                <span class="${hasIngredient ? 'text-white' : (result.available > 0 ? 'text-yellow-400' : 'text-gray-400')}">${ing}</span>
            </div>
            ${statusHtml}
        </li>
    `;
}).join('');

            const totalIngredients = ingredients.length;
            const readyPercent = totalIngredients > 0 ? Math.round((availableCount / totalIngredients) * 100) : 0;
            const canCook = availableCount === totalIngredients;
            function getYouTubeEmbedUrl(url) {
                if (!url) return null;
                if (url.includes('/embed/')) return url;
                
                let videoId = null;
                if (url.includes('youtube.com/watch')) {
                    const urlParams = new URLSearchParams(new URL(url).search);
                    videoId = urlParams.get('v');
                } else if (url.includes('youtu.be/')) {
                    videoId = url.split('youtu.be/')[1]?.split('?')[0];
                } else if (url.includes('/embed/')) {
                    videoId = url.split('/embed/')[1]?.split('?')[0];
                }
                
                return videoId ? `https://www.youtube.com/embed/${videoId}` : null;
            }
            const showVideo = r.show_video === true && r.youtube_url && r.youtube_url.trim() !== '';
            const youtubeEmbedUrl = showVideo ? getYouTubeEmbedUrl(r.youtube_url) : null;
            const modal = document.createElement('div');
            modal.className = 'modal';
            modal.onclick = (e) => { if (e.target === modal) modal.remove(); };
            const titleClass = isPremium ? 
                'text-2xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 via-amber-500 to-yellow-600' : 
                'text-2xl font-bold';
            
            modal.innerHTML = `
                <div class="glass-card p-6 w-full max-w-4xl max-h-[90vh] overflow-y-auto m-4 ${isPremium ? 'border-2 border-yellow-500/50 shadow-lg shadow-yellow-500/10' : ''}" onclick="event.stopPropagation()">
                    <!-- Заголовок -->
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="${titleClass}">
                                ${isPremium ? ' ' : ''}${r.name || 'Рецепт'}
                            </h3>
                            ${isPremium ? '<span class="text-yellow-500 text-sm font-bold"> Premium Recipe</span>' : ''}
                        </div>
                        <button onclick="this.closest('.modal').remove()" class="text-gray-400 hover:text-white p-2">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                    <div class="mb-4">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium">
                                ${canCook ? 
                                    `<span class="text-green-500">${statusText.allHave[currentLang] || statusText.allHave.ru}</span>` : 
                                    `<span class="text-yellow-500">${statusText.missing[currentLang] || statusText.missing.ru} ${availableCount} ${(currentLang === 'ru' ? 'из' : (currentLang === 'en' ? 'of' : ''))} ${totalIngredients}</span>`
                                }
                            </span>
                            <span class="text-sm ${canCook ? 'text-green-500' : 'text-yellow-500'} font-bold">${readyPercent}%</span>
                        </div>
                        <!-- Прогресс-бар -->
                        <div class="w-full bg-gray-700 rounded-full h-3 overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500 ${canCook ? 'bg-green-500' : readyPercent >= 50 ? 'bg-yellow-500' : 'bg-red-500'}" 
                                 style="width: ${readyPercent}%"></div>
                        </div>
                        
                        ${!canCook && missingIngredients.length > 0 ? `
                        <div class="mt-3 p-3 bg-yellow-500/10 border border-yellow-500/20 rounded-lg">
                            <p class="text-yellow-500 text-sm mb-2">
                                <i class="fas fa-shopping-cart mr-1"></i> 
                                ${statusText.missingCount[currentLang] || statusText.missingCount.ru} ${missingIngredients.length} ${(currentLang === 'ru' ? 'ингредиентов' : (currentLang === 'en' ? 'ingredients' : 'ინგრედიენტი'))}:
                            </p>
                            <div class="flex flex-wrap gap-1">
                                ${missingIngredients.map(ing => 
                                    `<span class="text-xs bg-yellow-500/20 text-yellow-400 px-2 py-0.5 rounded-full">${ing}</span>`
                                ).join('')}
                            </div>
                            <button onclick="addMissingToShoppingList([${missingIngredients.map(ing => `'${ing.replace(/'/g, "\\'")}'`).join(',')}], ${JSON.stringify(ingredients).replace(/"/g, '&quot;')})"
                                    class="btn-primary w-full mt-2 py-2 rounded-lg text-sm font-semibold">
                                <i class="fas fa-cart-plus mr-2"></i>${statusText.addToList[currentLang] || statusText.addToList.ru}
                            </button>
                        </div>
                        ` : ''}
                        
                        ${canCook ? `
                        <div class="mt-3 p-3 bg-green-500/10 border border-green-500/20 rounded-lg">
                            <p class="text-green-500 text-sm text-center">
                                ${statusText.canCook[currentLang] || statusText.canCook.ru}
                            </p>
                        </div>
                        ` : ''}
                    </div>
                    ${showVideo && youtubeEmbedUrl ? `
                    <div class="mb-6">
                        <div class="relative pb-[56.25%] h-0 rounded-xl overflow-hidden bg-black">
                            <iframe src="${youtubeEmbedUrl}?autoplay=0&rel=0&modestbranding=1" 
                                class="absolute top-0 left-0 w-full h-full"
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen>
                            </iframe>
                        </div>
                
                    </div>
                    ` : (!showVideo && r.youtube_url ? `
                    <div class="mb-6 p-4 bg-gradient-to-r from-yellow-500/10 to-amber-500/10 rounded-xl text-center border border-yellow-500/20">
                        <i class="fas fa-lock text-yellow-500 text-3xl mb-2"></i>
                        <p class="text-yellow-500 font-bold mb-2"> Видео-рецепт доступен только по Premium подписке</p>
                        <p class="text-gray-400 text-sm mb-3">Оформите Premium, чтобы смотреть видео-инструкции</p>
                        <button onclick="closeModalAndShowPremium()" class="bg-gradient-to-r from-yellow-500 to-amber-500 text-black font-bold px-6 py-2 rounded-lg hover:shadow-lg transition-all">
                             Получить Premium
                        </button>
                    </div>
                    ` : '')}
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            ${!showVideo && !r.youtube_url ? `
                            <div class="recipe-image rounded-xl mb-4" style="height: 250px;">
                                ${r.image_url ? 
                                    `<img src="${r.image_url}" alt="${r.name}" class="w-full h-full object-cover rounded-xl" onerror="this.parentElement.innerHTML='<div class=\\'w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-800 to-gray-900\\'><i class=\\'fas ${isPremium ? 'fa-crown text-yellow-500' : 'fa-utensils text-green-500'}\\' style=\\'font-size: 80px\\'></i></div>'">` : 
                                    `<div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-800 to-gray-900"><i class="fas ${isPremium ? 'fa-crown text-yellow-500' : 'fa-utensils text-green-500'}" style="font-size: 80px"></i></div>`
                                }
                            </div>
                            ` : ''}
                            
                            <div class="flex gap-4 mb-4">
                                <div class="glass-card px-4 py-2 rounded-lg text-center flex-1">
                                    <i class="far fa-clock text-green-500"></i>
                                    <p class="font-bold">${r.cooking_time || '?'} <?php echo $t['minutes']; ?></p>
                                </div>
                                <div class="glass-card px-4 py-2 rounded-lg text-center flex-1">
                                    <i class="fas fa-chart-bar text-green-500"></i>
                                    <p class="font-bold">${translateDifficulty(r.difficulty)}</p>
                                </div>
                            </div>
                            
                            <p class="${isPremium ? 'text-yellow-400/60' : 'text-gray-400'} text-sm mb-4">${r.description || ''}</p>
                        </div>
                        
                        <div>
                            <h4 class="font-bold text-lg mb-3"><?php echo $t['ingredient']; ?></h4>
                            <ul class="space-y-1 mb-6">
                                ${ingredientsList || '<li class="text-gray-500">Ингредиенты не указаны</li>'}
                            </ul>
                            
                            <h4 class="font-bold text-lg mb-3"> <?php echo $t['Instruction']; ?></h4>
                            <div class="glass-card p-4 rounded-lg text-sm whitespace-pre-line max-h-80 overflow-y-auto">
                                ${r.instructions || 'Инструкция не добавлена'}
                            </div>
                        </div>
                    </div>
                    
                    ${isPremium ? `
                    <div class="mt-6 pt-4 border-t border-yellow-500/30">
                        <p class="text-center text-yellow-500 text-sm"> Premium Recipe </p>
                    </div>
                    ` : ''}
                </div>
            `;
            
            document.body.appendChild(modal);
            
        } else {
            showToast('Рецепт не найден', true);
        }
    } catch (error) {
        console.error(' Ошибка загрузки рецепта:', error);
        showToast('Ошибка загрузки рецепта', true);
    }
}
function closeModalAndShowPremium() {
    const modal = document.querySelector('.modal');
    if (modal) modal.remove();
    if (typeof showPremiumPage === 'function') {
        showPremiumPage();
    } else {
    }
}

async function loadShopping() {
    try {
        const res = await fetch(API_URL + 'shopping.php?token=' + sessionToken);
        const data = await res.json();
        const container = document.getElementById('shopping-items');
        
        if (data.success && data.items.length > 0) {
            container.innerHTML = data.items.map(item => {
                const translatedName = translateShoppingItemName(item.item_name);
                const translatedQuantity = translateQuantity(item.quantity);
                const isChecked = item.checked;
                
                return `
                <div class="flex items-center gap-3 p-3 hover:bg-white/5 rounded-lg group cursor-pointer"
                     onclick="handleShoppingItemClick(${item.id})">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0
                         ${isChecked ? 'bg-green-500/20 text-green-500' : 'bg-yellow-500/20 text-yellow-500'}">
                        <i class="fas ${isChecked ? 'fa-check' : 'fa-shopping-cart'} text-sm"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="${isChecked ? 'line-through text-gray-500' : 'text-white'} truncate">${translatedName}</p>
                       
                    </div>
                    <div class="flex items-center gap-2">
                        <button onclick="event.stopPropagation(); deleteShoppingItem(${item.id})" 
                                class="text-red-400 opacity-0 group-hover:opacity-100 transition hover:text-red-500 p-2">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
            `}).join('');
            
            document.getElementById('shoppingBadge').innerText = data.pending_count;
        } else {
            const emptyMsg = currentLang === 'ru' ? 'Список покупок пуст' : 
                           (currentLang === 'en' ? 'Shopping list is empty' : 'საყიდლების სია ცარიელია');
            container.innerHTML = `<div class="text-center text-gray-500 py-8">
                <i class="fas fa-shopping-basket text-4xl mb-3 opacity-30"></i>
                <p> ${emptyMsg}</p>
            </div>`;
            document.getElementById('shoppingBadge').innerText = '0';
        }
    } catch (error) { console.error('Error:', error); }
}

async function handleShoppingItemClick(itemId) {
    const res = await fetch(API_URL + 'shopping.php?token=' + sessionToken + '&show_checked=1');
    const data = await res.json();
    const item = data.items.find(i => i.id == itemId);
    if (!item) return;
    
    if (item.checked) {
        const msg = currentLang === 'ru' ? 'Вернуть в список?' : (currentLang === 'en' ? 'Return to list?' : 'დავაბრუნოთ?');
        if (confirm(msg)) {
            await fetch(API_URL + 'shopping.php?token=' + sessionToken, { 
                method: 'PUT', headers: { 'Content-Type': 'application/json' }, 
                body: JSON.stringify({ id: itemId, checked: false }) 
            });
            loadShopping(); loadDashboard();
        }
        return;
    }

    const wasAdded = await showAddToPantryModalPromise(item);
    
    if (wasAdded) {
        await fetch(API_URL + 'shopping.php?token=' + sessionToken, { 
            method: 'PUT', headers: { 'Content-Type': 'application/json' }, 
            body: JSON.stringify({ id: itemId, checked: true }) 
        });
        showToast(currentLang === 'ru' ? ' Добавлено в кладовую' : (currentLang === 'en' ? ' Added to pantry' : ' დაემატა'));
    }
    
    loadShopping(); loadDashboard();
}

function showAddToPantryModalPromise(item) {
    return new Promise((resolve) => {
        const oldModal = document.getElementById('addToPantryModal');
        if (oldModal) { oldModal.remove(); resolve(false); return; }
        window._pantryResolve = resolve;
        window._pantryItem = item;
        
        const translatedItemName = translateShoppingItemName(item.item_name);
        const cleanProductName = extractProductName(translatedItemName);
        
        let qtyValue = 1;
        let qtyUnit = 'шт';
        
        if (item.quantity) {
            const qtyMatch = item.quantity.match(/(\d+[.,]?\d*)\s*(.+)/);
            if (qtyMatch) {
                qtyValue = parseFloat(qtyMatch[1].replace(',', '.'));
                qtyUnit = normalizeUnit(qtyMatch[2]);
            }
        }
        
        if (qtyValue === 1 && qtyUnit === 'шт' && item.item_name) {
            const nameMatch = item.item_name.match(/(\d+[.,]?\d*)\s*(гр|грамм|г|кг|мл|л|шт|штук|упак|пучок|банка|головка|pcs|kg|g|l|ml|pack|bunch|can|head|ც|კგ|გ|ლ|მლ|შეკვრა|კონა|ქილა|თავი)/i);
            if (nameMatch) {
                qtyValue = parseFloat(nameMatch[1].replace(',', '.'));
                qtyUnit = normalizeUnit(nameMatch[2]);
            }
        }
        
        const i18n = {
            ru: { title: ' Добавить в кладовую', product: 'Продукт:', inList: 'В списке:', howMuch: 'Сколько добавить?', expiry: 'Срок годности', addBtn: ' Добавить в кладовую', cancel: 'Отмена', units: {'шт':'шт','кг':'кг','г':'г','л':'л','мл':'мл','упак':'упак','пучок':'пучок','банка':'банка','головка':'головка'} },
            en: { title: ' Add to Pantry', product: 'Product:', inList: 'In list:', howMuch: 'How much?', expiry: 'Expiry date', addBtn: ' Add to Pantry', cancel: 'Cancel', units: {'шт':'pcs','кг':'kg','г':'g','л':'L','мл':'ml','упак':'pack','пучок':'bunch','банка':'can','головка':'head'} },
            ka: { title: ' საკუჭნაოში დამატება', product: 'პროდუქტი:', inList: 'სიაში:', howMuch: 'რამდენი?', expiry: 'ვადა', addBtn: ' დამატება', cancel: 'გაუქმება', units: {'шт':'ცალი','кг':'კგ','г':'გ','л':'ლ','мл':'მლ','упак':'შეკვრა','пучок':'კონა','банка':'ქილა','головка':'თავი'} }
        };
        
        const t = i18n[currentLang] || i18n.ru;
        const unitOptions = Object.entries(t.units).map(([k, v]) => `<option value="${k}" ${qtyUnit===k?'selected':''}>${v}</option>`).join('');
        
        const modal = document.createElement('div');
        modal.id = 'addToPantryModal';
        modal.className = 'modal';
        modal.onclick = (e) => { 
            if (e.target === modal) { 
                modal.remove(); 
                window._pantryResolve = null;
                resolve(false); 
            } 
        };
        
        modal.innerHTML = `
            <div class="glass-card p-6 w-96 max-w-[90%]" onclick="event.stopPropagation()">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold">${t.title}</h3>
                    <button onclick="this.closest('.modal').remove(); window._pantryResolve=false; resolve(false);" class="text-gray-400 hover:text-white"><i class="fas fa-times"></i></button>
                </div>
                <div class="mb-4"><p class="text-sm text-gray-400">${t.product}</p><p class="text-lg font-medium">${cleanProductName}</p></div>
                
                <label class="block text-sm text-gray-400 mb-2">${t.howMuch}</label>
                <div class="flex gap-2 mb-4">
                    <input type="number" id="addToPantryQty" value="${qtyValue}" min="0.1" step="0.1" class="w-24 glass-card px-4 py-3 bg-transparent text-center">
                    <select id="addToPantryUnit" class="flex-1 glass-card px-4 py-3 bg-transparent">${unitOptions}</select>
                </div>
                <label class="block text-sm text-gray-400 mb-2">${t.expiry}</label>
                <input type="text" id="addToPantryExpiry" placeholder="ДД/ММ/ГГГГ" value="${getDefaultExpiryDate()}" class="w-full glass-card px-4 py-3 mb-4 bg-transparent font-mono text-center" maxlength="10" oninput="formatExpiryDate(this)">
           
                <div class="flex gap-3">
                    <button onclick="addToPantryFromModal()" class="btn-primary flex-1 py-3 rounded-lg font-semibold">${t.addBtn}</button>
                    <button onclick="this.closest('.modal').remove(); window._pantryResolve=false; resolve(false);" class="glass-card px-4 py-3 rounded-lg text-sm">${t.cancel}</button>
                </div>
            </div>`;
        document.body.appendChild(modal);
    });
}

async function addToPantryFromModal() {
    const qtyValue = document.getElementById('addToPantryQty')?.value || '1';
    const qtyUnit = document.getElementById('addToPantryUnit')?.value || 'шт';
    const expiryInput = document.getElementById('addToPantryExpiry')?.value || '';
    const quantity = qtyValue + ' ' + qtyUnit;
    const expiry = convertDateForAPI(expiryInput);

    const productNameEl = document.querySelector('#addToPantryModal .text-lg.font-medium');
    const cleanName = productNameEl ? productNameEl.textContent.trim() : 'Продукт';
    
    
    try {
        const res = await fetch(API_URL + 'products.php?token=' + sessionToken, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                product_name: cleanName,
                category_id: null,
                quantity: quantity,
                expiry_date: expiry
            })
        });
        
        const data = await res.json();
        
        if (data.success) {
            document.getElementById('addToPantryModal')?.remove();
            loadPantry();
            loadDashboard();

            if (window._pantryResolve) {
                window._pantryResolve(true);
                window._pantryResolve = null;
            }
            
            const msg = currentLang === 'ru' ? ' Добавлено в кладовую' : 
                       (currentLang === 'en' ? ' Added to pantry' : ' დაემატა');
            showToast(msg);
        } else {
            showToast(' ' + (data.message || 'Ошибка'), true);
        }
    } catch (error) {
        console.error('Error:', error);
    }
}
async function addToPantryAndResolve(itemName, shoppingItemId, resolve) {
    const qtyValue = document.getElementById('addToPantryQty')?.value || '1';
    const qtyUnit = document.getElementById('addToPantryUnit')?.value || 'шт';
    const expiryInput = document.getElementById('addToPantryExpiry')?.value || '';
    const quantity = qtyValue + ' ' + qtyUnit;
    const expiry = convertDateForAPI(expiryInput);
    const cleanName = extractProductName(itemName);
    
    try {
        const res = await fetch(API_URL + 'products.php?token=' + sessionToken, {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ product_name: cleanName, category_id: null, quantity, expiry_date: expiry })
        });
        const data = await res.json();
        if (data.success) {
            document.getElementById('addToPantryModal')?.remove();
            loadPantry(); loadDashboard();
            resolve(true);
        } else { showToast(' ' + (data.message || 'Ошибка'), true); }
    } catch (error) { showToast(' Error', true); }
}

async function addShoppingItem() {
    const input = document.getElementById('newShoppingItem');
    const name = input.value.trim();
    if (!name) return;
    try {
        const res = await fetch(API_URL + 'shopping.php?token=' + sessionToken, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ item_name: name, quantity: '1 шт' }) });
        const data = await res.json();
        if (data.success) { showToast(' ' + (currentLang === 'ru' ? 'Добавлено' : (currentLang === 'en' ? 'Added' : 'დაემატა'))); input.value = ''; loadShopping(); loadDashboard(); }
        else { showToast(data.message || 'Ошибка', true); }
    } catch (error) { showToast('Error', true); }
}

async function deleteShoppingItem(id) {
    if (!confirm(currentLang === 'ru' ? 'Удалить?' : (currentLang === 'en' ? 'Delete?' : 'წავშალოთ?'))) return;
    try {
        await fetch(API_URL + 'shopping.php?id=' + id + '&token=' + sessionToken, { method: 'DELETE' });
        loadShopping(); loadDashboard();
        showToast(' ' + (currentLang === 'ru' ? 'Удалено' : (currentLang === 'en' ? 'Deleted' : 'წაშლილია')));
    } catch (error) { showToast('Ошибка', true); }
}

async function clearAllShoppingItems() {
    const msg = currentLang === 'ru' ? 'Удалить ВСЕ товары из списка покупок?' : 
               (currentLang === 'en' ? 'Delete ALL items from shopping list?' : 
               'წავშალოთ ყველა პროდუქტი საყიდლების სიიდან?');
    
    if (!confirm(msg)) return;
    
    try {
        // Получаем все товары
        const res = await fetch(API_URL + 'shopping.php?token=' + sessionToken + '&show_checked=1');
        const data = await res.json();
        
        if (data.success && data.items && data.items.length > 0) {
            // Удаляем каждый товар
            for (const item of data.items) {
                await fetch(API_URL + 'shopping.php?id=' + item.id + '&token=' + sessionToken, { 
                    method: 'DELETE' 
                });
            }
        }
        
        loadShopping();
        loadDashboard();
        
        const successMsg = currentLang === 'ru' ? ' Список покупок очищен' : 
                         (currentLang === 'en' ? ' Shopping list cleared' : 
                         ' საყიდლების სია გასუფთავებულია');
        showToast(successMsg);
    } catch (error) {
        showToast(' ' + (currentLang === 'ru' ? 'Ошибка' : (currentLang === 'en' ? 'Error' : 'შეცდომა')), true);
    }
}

async function addMissingToShoppingList(ingredients, recipeIngredients) {
    if (!ingredients || ingredients.length === 0) return;
    
    let added = 0;
    const itemsToAdd = [];
    
    for (const ing of ingredients) {
        const result = checkIngredient(ing, pantryProducts);
        let itemName = ing;
        let needQuantity = '1 шт';
        
        if (result.remaining > 0) {
            needQuantity = result.remaining + ' ' + result.unit;
            itemName = ing.replace(/[-–—]\s*\d+.*$/, '').replace(/\d+.*$/, '').trim();
        } else if (result.needed > 0 && result.available === 0) {
            needQuantity = result.needed + ' ' + result.unit;
            itemName = ing.replace(/[-–—]\s*\d+.*$/, '').replace(/\d+.*$/, '').trim();
        } else {
            needQuantity = '1 шт';
        }
        
        itemsToAdd.push({ name: itemName, quantity: needQuantity });
    }
    
    for (const item of itemsToAdd) {
        try {
            const res = await fetch(API_URL + 'shopping.php?token=' + sessionToken, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    item_name: item.name, 
                    quantity: item.quantity 
                })
            });
            
            const data = await res.json();
            if (data.success) added++;
        } catch (error) {
            console.error('Error adding:', item.name);
        }
    }
    
    if (added > 0) {
        const msg = currentLang === 'ru' ? ` Добавлено ${added} товаров в список покупок` :
                   currentLang === 'en' ? ` Added ${added} items to shopping list` :
                   ` დაემატა ${added} ნივთი საყიდლების სიაში`;
        showToast(msg);
        loadShopping(); 
    } else {
        const msg = currentLang === 'ru' ? ' Товары уже в списке' :
                   currentLang === 'en' ? ' Items already in list' :
                   ' ნივთები უკვე სიაშია';
        showToast(msg, true);
    }
}
function translateShoppingItemName(itemName) {
    if (!itemName) return itemName;
    const cleanName = extractProductName(itemName);
    const translatedName = translateProductName(cleanName);
    if (translatedName !== cleanName) {
        const qtyPart = itemName.replace(cleanName, '').trim();
        return translatedName + (qtyPart ? ' ' + qtyPart : '');
    }
    return itemName;
}

function extractProductName(itemName) {
    if (!itemName) return itemName;
    return itemName.replace(/\s*[-–—]\s*\d+[.,]?\d*\s*(гр|грамм|г|кг|мл|л|шт|штук|упак|пучок|банка|головка|pcs|kg|g|l|ml|pack|bunch|can|head|ც|კგ|გ|ლ|მლ|შეკვრა|კონა|ქილა|თავi).*$/i, '')
        .replace(/\s*\d+[.,]?\d*\s*(гр|грамм|г|кг|мл|л|шт|штук|упак|пучок|банка|головка|pcs|kg|g|l|ml|pack|bunch|can|head|ც|კგ|გ|ლ|მლ|შეკვრა|კონა|ქილა|თავi).*$/i, '').trim() || itemName;
}

function normalizeUnit(unit) {
    if (!unit) return 'шт';
    const map = { 'шт': 'шт', 'штук': 'шт', 'pcs': 'шт', 'ც': 'шт', 'ცალი': 'шт', 'кг': 'кг', 'kg': 'кг', 'კგ': 'кг', 'г': 'г', 'g': 'г', 'გ': 'г', 'грамм': 'г', 'л': 'л', 'l': 'л', 'ლ': 'л', 'мл': 'мл', 'ml': 'мл', 'მლ': 'мл', 'упак': 'упак', 'pack': 'упак', 'შეკვრა': 'упак', 'пучок': 'пучок', 'bunch': 'пучок', 'კონა': 'пучок', 'банка': 'банка', 'can': 'банка', 'ქილა': 'банка', 'головка': 'головка', 'head': 'головка', 'თავი': 'головка' };
    return map[unit.toLowerCase()] || 'шт';
}

function getDefaultExpiryDate() { return getQuickDate(7); }
function getQuickDate(days) { const d = new Date(); d.setDate(d.getDate() + days); return `${String(d.getDate()).padStart(2,'0')}/${String(d.getMonth()+1).padStart(2,'0')}/${d.getFullYear()}`; }
function formatExpiryDate(input) { let v = input.value.replace(/\D/g,'').slice(0,8); if(v.length>=4) v = v.slice(0,2)+'/'+v.slice(2,4)+'/'+v.slice(4); else if(v.length>=2) v = v.slice(0,2)+'/'+v.slice(2); input.value = v; }
function convertDateForAPI(s) { if(!s) return ''; const p = s.split('/'); return p.length===3 ? `${p[2]}-${p[1]}-${p[0]}` : s; }
function hideAddProductModal() { document.getElementById('addProductModal').classList.add('hidden'); }

async function addProduct() {
    const name = document.getElementById('newProductName').value.trim();
    const categoryId = document.getElementById('newProductCategory').value;
    const quantityValue = document.getElementById('newProductQuantityValue')?.value || '1';
    const quantityUnit = document.getElementById('newProductQuantityUnit')?.value || 'шт';
    const quantity = quantityValue + ' ' + quantityUnit;
    const expiryInput = document.getElementById('newProductExpiry').value.trim();


    if (expiryInput && !isValidDate(expiryInput)) {
        showToast(' ' + (currentLang === 'ru' ? 'Неверный формат даты. Используйте ДД/ММ/ГГГГ' : 
                         (currentLang === 'en' ? 'Invalid date format. Use DD/MM/YYYY' : 
                         'არასწორი თარიღის ფორმატი. გამოიყენეთ ДД/ММ/ГГГГ')), true);
        return;
    }
    
    const expiry = convertDateForAPI(expiryInput);
    
    if (!name) { 
        showToast(currentLang === 'ru' ? 'Введите название' : 
                 (currentLang === 'en' ? 'Enter product name' : 'შეიყვანეთ პროდუქტის სახელი'), true); 
        return; 
    }
    
    if (currentPhotoFile && currentPhotoFile.size > 0) {
        console.log(' ОТПРАВЛЯЕМ С ФОТО...');
        console.log(' Файл:', currentPhotoFile.name, 'Размер:', currentPhotoFile.size, 'байт');
        
        const formData = new FormData();
        formData.append('photo', currentPhotoFile, currentPhotoFile.name);
        formData.append('product_name', name);
        formData.append('category_id', categoryId || '');
        formData.append('quantity', quantity);
        formData.append('expiry_date', expiry);
        formData.append('token', sessionToken);
        
        console.log(' FormData:');
        for (let [key, value] of formData.entries()) {
            if (value instanceof File) {
                console.log(`   ${key}: File(${value.name}, ${value.size} bytes, ${value.type})`);
            } else {
                console.log(`  ${key}: ${value}`);
            }
        }
        
        try {
            const res = await fetch('api/add_product_with_photo.php', {
                method: 'POST',
                body: formData
            });
            
            const responseText = await res.text();
            console.log(' Ответ сервера (сырой):', responseText);
            
            let data;
            try {
                data = JSON.parse(responseText);
            } catch (e) {
                console.error(' Ответ не JSON:', responseText.substring(0, 200));
                showToast(' Ошибка сервера1', true);
                return;
            }
            
            console.log(' Ответ (JSON):', data);
            
            if (data.success) {
                
                showToast(' ' + (currentLang === 'ru' ? 'Продукт добавлен' : 
                                 (currentLang === 'en' ? 'Product added' : 'პროდუქტი დაემატა')));
                hideAddProductModal();
                currentPhotoFile = null;
                removeProductPhoto();
                loadPantry();
                loadDashboard();
            } else {
                showToast(' ' + (data.message || 'Ошибка'), true);
            }
        } catch (error) {
            showToast(' ' + (currentLang === 'ru' ? 'Ошибка соединения' : 'Connection error'), true);
        }
        return;
    }
    

    
    try {
        const res = await fetch(API_URL + 'products.php?token=' + sessionToken, { 
            method: 'POST', 
            headers: { 'Content-Type': 'application/json' }, 
            body: JSON.stringify({ 
                product_name: name, 
                category_id: categoryId || null, 
                quantity: quantity, 
                expiry_date: expiry 
            }) 
        });
        const data = await res.json();
        
        if (data.success) {
           
            showToast(' ' + (currentLang === 'ru' ? 'Продукт добавлен' : 
                             (currentLang === 'en' ? 'Product added' : 'პროდუქტი დაემატა')));
            hideAddProductModal();
            loadPantry();
            loadDashboard();
        } else { 
            console.error(' Ошибка:', data.message);
            showToast(data.message, true); 
        }
    } catch (error) { 
        console.error(' Ошибка:', error);
        showToast(currentLang === 'ru' ? 'Ошибка' : 
                 (currentLang === 'en' ? 'Error' : 'შეცდომა'), true); 
    }
    
}

async function deleteProduct(id) {
    if (!confirm('Удалить?')) return;
    await fetch(API_URL + 'products.php?id=' + id + '&token=' + sessionToken, { method: 'DELETE' });
    loadPantry();
    loadDashboard();
}


function showAddProductModal() { 
    document.getElementById('addProductModal').classList.remove('hidden');
    document.getElementById('newProductName').value = '';
    document.getElementById('newProductCategory').value = '';
    document.getElementById('newProductNameSelect').innerHTML = '<option value="">' + t.select_product + '</option>';
    const qtyValue = document.getElementById('newProductQuantityValue');
    const qtyUnit = document.getElementById('newProductQuantityUnit');
    if (qtyValue) qtyValue.value = '1';
    if (qtyUnit) qtyUnit.value = 'шт';
    
    setQuickDate(7);
}


function extractProductFromCommand(cmd) {
    const stopWords = {
        ru: ['добавь', 'в', 'список', 'покупок', 'пожалуйста'],
        en: ['add', 'to', 'list', 'shopping', 'please'],
        ka: ['დაამატე', 'სიაში', 'საყიდლების', 'გთხოვთ']
    };
    const stops = stopWords[currentLang] || stopWords.ru;
    
    let words = cmd.split(' ');
    words = words.filter(w => !stops.includes(w.toLowerCase()) && w.length > 1);
    
    return words.join(' ') || null;
}

function executeVoiceAction(action, t) {
    switch(action) {
        case 'pantry':
            navigate('pantry');
            speakText(t.openingPantry);
            addChatMessage('bot', t.openingPantry);
            break;
            
        case 'recipes':
            navigate('recipes');
            speakText(t.openingRecipes);
            addChatMessage('bot', t.openingRecipes);
            break;
            
        case 'shopping':
            navigate('shopping');
            speakText(t.openingShopping);
            addChatMessage('bot', t.openingShopping);
            break;
            
        case 'whatToCook':
            navigate('recipes');
            loadRecipes();
            speakText(t.openingRecipes);
            addChatMessage('bot', t.openingRecipes);
            break;
            
        case 'addProduct':
            showAddProductModal();
            speakText(t.addingProduct);
            addChatMessage('bot', t.addingProduct);
            break;
            
        case 'whatIHave':
            const items = pantryProducts.length > 0 
                ? pantryProducts.map(p => p.product_name).join(', ') 
                : t.emptyPantry;
            const response = t.youHave + items;
            speakText(response);
            addChatMessage('bot', response);
            break;
            
        case 'hello':
            speakText(t.helloResponse);
            addChatMessage('bot', t.helloResponse);
            break;
            
        case 'help':
            speakText(t.helpResponse);
            addChatMessage('bot', t.helpResponse);
            break;
    }
}

function handleUnknownCommand(cmd) {
    const foundProduct = findProductInCommand(cmd);
    
    if (foundProduct) {
        const responses = {
            ru: [`Нашла продукт "${foundProduct}" в вашей кладовой?`, `Вы ищете ${foundProduct}?`],
            en: [`Found "${foundProduct}" in your pantry?`, `Are you looking for ${foundProduct}?`],
            ka: [`ვიპოვე "${foundProduct}" თქვენს საკუჭნაოში?`, `ეძებთ ${foundProduct}?`]
        };
        const langResponses = responses[currentLang] || responses.ru;
        const response = langResponses[Math.floor(Math.random() * langResponses.length)];
        
        speakText(response);
        addToChatHistory('assistant', response);
        
        const hasProduct = pantryProducts.some(p => 
            p.product_name.toLowerCase().includes(foundProduct.toLowerCase())
        );
        
        if (hasProduct) {
            setTimeout(() => {
                const confirmResponse = currentLang === 'ru' ? 'Да, этот продукт есть в кладовой' :
                                      (currentLang === 'en' ? 'Yes, this product is in your pantry' :
                                      'დიახ, ეს პროდუქტი საკუჭნაოშია');
                speakText(confirmResponse);
                addToChatHistory('assistant', confirmResponse);
            }, 1000);
        }
    } else {
        const helpResponses = {
            ru: ['Извините, я не поняла. Скажите "помощь" чтобы узнать что я умею'],
            en: ['Sorry, I didn\'t understand. Say "help" to see what I can do'],
            ka: ['ბოდიში, ვერ გავიგე. თქვით "დახმარება" რომ გაიგოთ რა შემიძლია']
        };
        const response = helpResponses[currentLang] || helpResponses.ru;
        speakText(response);
        addToChatHistory('assistant', response);
    }
}

function findProductInCommand(cmd) {
    const allProducts = [
        'яблоко', 'банан', 'апельсин', 'помидор', 'огурец', 'картофель', 'морковь', 'лук',
        'молоко', 'сыр', 'яйца', 'хлеб', 'масло', 'курица', 'говядина', 'свинина', 'рыба',
        'apple', 'banana', 'orange', 'tomato', 'cucumber', 'potato', 'carrot', 'onion',
        'milk', 'cheese', 'eggs', 'bread', 'butter', 'chicken', 'beef', 'pork', 'fish',
        'ვაშლი', 'ბანანი', 'ფორთოხალი', 'პომიდორი', 'კიტრი', 'კარტოფილი', 'სტაფილო', 'ხახვი',
        'რძე', 'ყველი', 'კვერცხი', 'პური', 'კარაქი', 'ქათამი', 'ძროხის', 'ღორის', 'თევზი'
    ];
    
    for (const product of allProducts) {
        if (cmd.includes(product)) {
            return product;
        }
    }
    return null;
}


let wrongCommandCount = 0;
let chatBlocked = false;
let chatBlockedUntil = null;

const chatTranslations = {
    ru: {
        typing: 'печатает',
        greeting: [
            'Привет! Я ваш кулинарный помощник.\n\nЯ умею:\n Показывать рецепты\n Находить блюда по ингредиентам\n Анализировать продукты\n Составлять список покупок\n Давать советы\n\nСпросите: "что приготовить", "покажи рецепты", "помощь"',
            'Здравствуйте! Готов помочь с рецептами и продуктами! Что вас интересует?',
            'Добрый день! Я ваш AI шеф-повар. Спросите меня о рецептах или продуктах!'
        ],
        howAreYou: [
            'У меня всё отлично! Готова помогать вам с готовкой! ',
            'Прекрасно! Жду ваших кулинарных вопросов!',
            'Замечательно! А у вас как дела?'
        ],
        whatToCook: [
            'Давайте посмотрим что у вас есть в кладовой... Открываю рецепты!',
            'Могу предложить пасту, суп или салат. Что больше нравится?',
            'Сейчас посмотрю рецепты по вашим продуктам!'
        ],
        recipe: [
            'У меня большая коллекция рецептов! Что именно ищете?',
            'Могу найти рецепты по ингредиентам или времени приготовления.',
            'Давайте подберем что-нибудь вкусное!'
        ],
        pantry: [
            'В вашей кладовой есть продукты. Хотите посмотреть?',
            'Могу показать что у вас есть в наличии.',
            'Проверим вашу кладовую?'
        ],
        shopping: [
            'Открываю список покупок.',
            'Давайте проверим что нужно купить.',
            'Показываю список покупок.'
        ],
        thanks: [
            'Пожалуйста! Обращайтесь ещё! ',
            'Рада помочь! Приятного аппетита!',
            'Всегда к вашим услугам!'
        ],
        bye: [
            'До свидания! Хорошего дня! ',
            'Пока! Возвращайтесь за новыми рецептами!',
            'Удачи на кухне!'
        ],
        help: [
            'Что я умею:\n\n Рецепты - "покажи рецепты", "найди рецепт пиццы"\n Что приготовить - "что можно приготовить из курицы"\n Кладовая - "покажи кладовую", "что у меня есть"\n  Советы - "дай совет", "как сварить рис"\n Шутки - "расскажи шутку"\n Очистить - "очисти чат"\n\nНапишите что вас интересует!'
        ],
        unknown: [
            'Извините, я не поняла команду. Напишите "помощь" чтобы узнать что я умею.',
            'Я не распознала эту команду. Попробуйте спросить про рецепты или продукты.',
            'Команда не найдена. Скажите "помощь" для списка команд.'
        ],
        emptyPantry: 'У вас пока нет продуктов в кладовой. Добавьте продукты через вкладку "Кладовая".',
        productsList: 'У вас есть: ',
        openPantry: 'Открываю кладовую...',
        openRecipes: 'Открываю рецепты...',
        openShopping: 'Открываю список покупок...',
        commandNotFound: ' Команда не распознана: ',
        tryHelp: 'Напишите "помощь" для списка команд.',
        blockedTitle: ' ЧАТ ЗАБЛОКИРОВАН',
        blockedMessage: 'Вы ввели 3 неверные команды подряд. Чат заблокирован на 30 секунд.',
        blockedHint: ' Очистите чат чтобы разблокировать, или подождите.',
        unblockedMessage: ' Чат разблокирован! Теперь вы можете продолжать.',
        wrongCount: ' Неверная команда',
        wrongCountMessage: 'Осталось попыток до блокировки: ',
        cookingTips: [
            ' Всегда читайте рецепт полностью перед началом готовки!',
            ' Подготовьте все ингредиенты заранее - mise en place.',
            ' Используйте острые ножи - это безопаснее.',
            ' Пробуйте блюдо в процессе готовки.',
            ' Дайте мясу отдохнуть 5-10 минут после приготовления.',
            ' Макароны солите когда вода уже кипит!',
            ' Для пышного омлета добавьте немного молока.',
        ],
        joke: [
            ' Почему повара спокойные? У них всё под контролем... и под крышкой!',
            ' Что сказал нож вилке? Ты такая острая!',
            ' Колобок повесился... Не уходи от проблем!',
        ]
    },
    en: {
        typing: 'typing',
        greeting: [
            'Hello!  I\'m your cooking assistant.\n\nI can:\n Show recipes\n Find dishes by ingredients\n Analyze products\n Make shopping lists\n Give tips\n\nAsk: "what to cook", "show recipes", "help"',
            'Hi there! Ready to help with recipes and products!',
            'Good day! I\'m your AI chef. Ask me about recipes!'
        ],
        howAreYou: [
            'I\'m great! Ready to help you cook! ',
            'Wonderful! Waiting for your questions!',
            'Fantastic! How are you doing?'
        ],
        whatToCook: [
            'Let\'s see what you have... Opening recipes!',
            'I can suggest pasta, soup, or salad.',
            'Let me check recipes based on your products!'
        ],
        recipe: [
            'I have a large recipe collection! What are you looking for?',
            'I can find recipes by ingredients or cooking time.',
            'Let\'s find something delicious!'
        ],
        pantry: [
            'You have products in your pantry. Want to see?',
            'I can show you what\'s in stock.',
            'Let\'s check your pantry?'
        ],
        shopping: [
            'Opening shopping list.',
            'Let\'s check what needs to be bought.',
            'Showing shopping list.'
        ],
        thanks: [
            'You\'re welcome! ',
            'Happy to help! Enjoy your meal!',
            'Always at your service!'
        ],
        bye: [
            'Goodbye! Have a nice day! ',
            'Bye! Come back for new recipes!',
            'Good luck in the kitchen!'
        ],
        help: [
            ' What I can do:\n\n Recipes - "show recipes", "find pizza recipe"\n What to cook - "what can I cook with chicken"\n Pantry - "show pantry", "what do I have"\n Tips - "give me a tip", "how to cook rice"\n Jokes - "tell me a joke"\n Clear - "clear chat"\n\nJust ask!'
        ],
        unknown: [
            'Sorry, I didn\'t understand. Type "help" to see what I can do.',
            'Command not recognized. Try asking about recipes or products.',
            'I didn\'t get that. Say "help" for command list.'
        ],
        emptyPantry: 'You have no products yet. Add products via the "Pantry" tab.',
        productsList: 'You have: ',
        openPantry: 'Opening pantry...',
        openRecipes: 'Opening recipes...',
        openShopping: 'Opening shopping list...',
        commandNotFound: ' Command not recognized: ',
        tryHelp: 'Type "help" for command list.',
        blockedTitle: ' CHAT BLOCKED',
        blockedMessage: 'You entered 3 wrong commands in a row. Chat blocked for 30 seconds.',
        blockedHint: ' Clear the chat to unblock, or wait.',
        unblockedMessage: ' Chat unblocked! You can continue now.',
        wrongCount: ' Wrong command',
        wrongCountMessage: 'Attempts left before block: ',
        cookingTips: [
            ' Always read the recipe completely before starting!',
            ' Prepare all ingredients beforehand - mise en place.',
            ' Sharp knives are safer than dull ones.',
            ' Taste your dish while cooking.',
            ' Let meat rest 5-10 minutes after cooking.',
            ' Salt pasta water only when boiling!',
            ' Add a bit of milk for fluffy omelette.',
        ],
        joke: [
            ' Why are chefs calm? Everything under control... and under a lid!',
            ' What did the knife say to the fork? You\'re so sharp!',
            ' Cooking puns are half-baked!',
        ]
    },
    ka: {
        typing: 'იბეჭდება',
        greeting: [
            'გამარჯობა!  მე თქვენი კულინარიული ასისტენტი ვარ.\n\nმე შემიძლია:\n რეცეპტების ჩვენება\n კერძების პოვნა\n პროდუქტების ანალიზი\n საყიდლების სია\n რჩევები\n\nიკითხეთ: "რა მოვამზადო", "მაჩვენე რეცეპტები", "დახმარება"',
            'სალამი! მზად ვარ დაგეხმაროთ!',
            'მოგესალმებით! მე თქვენი AI შეფ-მზარეული ვარ!'
        ],
        howAreYou: [
            'შესანიშნავად! მზად ვარ დაგეხმაროთ! ',
            'მშვენივრად! ველოდები თქვენს კითხვებს!',
            'ფანტასტიკურად! თქვენ როგორ ხართ?'
        ],
        whatToCook: [
            'ვნახოთ რა გაქვთ... ვხსნი რეცეპტებს!',
            'შემიძლია შემოგთავაზოთ პასტა, წვნიანი ან სალათი.',
            'ახლა ვნახავ რეცეპტებს თქვენი პროდუქტებით!'
        ],
        recipe: [
            'მაქვს რეცეპტების დიდი კოლექცია! რას ეძებთ?',
            'შემიძლია რეცეპტების პოვნა ინგრედიენტებით.',
            'მოდით ვიპოვოთ რამე გემრიელი!'
        ],
        pantry: [
            'თქვენს საკუჭნაოში არის პროდუქტები. გსურთ ნახოთ?',
            'შემიძლია გაჩვენოთ რა გაქვთ.',
            'შევამოწმოთ თქვენი საკუჭნაო?'
        ],
        shopping: [
            'ვხსნი საყიდლების სიას.',
            'შევამოწმოთ რა უნდა ვიყიდოთ.',
            'გაჩვენებთ საყიდლების სიას.'
        ],
        thanks: [
            'არაფრის! ',
            'სიამოვნებით! გემრიელად მიირთვით!',
            'ყოველთვის თქვენს სამსახურში!'
        ],
        bye: [
            'ნახვამდის! კარგ დღეს გისურვებთ! ',
            'მშვიდობით! დაბრუნდით ახალი რეცეპტებისთვის!',
            'წარმატებები სამზარეულოში!'
        ],
        help: [
            ' რა შემიძლია:\n\n რეცეპტები - "მაჩვენე რეცეპტები", "იპოვე პიცა"\n რა მოვამზადო - "რა მოვამზადო ქათმით"\n საკუჭნაო - "მაჩვენე საკუჭნაო", "რა მაქვს"\n რჩევები - "მომეცი რჩევა"\n ხუმრობები - "მომიყევი ხუმრობა"\n გასუფთავება - "გაასუფთავე ჩატი"\n\nუბრალოდ მკითხეთ!'
        ],
        unknown: [
            'ბოდიში, ვერ გავიგე. დაწერეთ "დახმარება".',
            'ბრძანება ვერ ვიცანი. სცადეთ რეცეპტებზე კითხვა.',
            'ვერ გავიგე. თქვით "დახმარება" ბრძანებებისთვის.'
        ],
        emptyPantry: 'ჯერ არ გაქვთ პროდუქტები. დაამატეთ "საკუჭნაოს" ჩანართიდან.',
        productsList: 'თქვენ გაქვთ: ',
        openPantry: 'ვხსნი საკუჭნაოს...',
        openRecipes: 'ვხსნი რეცეპტებს...',
        openShopping: 'ვხსნი საყიდლების სიას...',
        commandNotFound: ' ბრძანება ვერ იქნა ამოცნობილი: ',
        tryHelp: 'დაწერეთ "დახმარება" ბრძანებებისთვის.',
        blockedTitle: ' ჩატი დაბლოკილია',
        blockedMessage: 'თქვენ შეიყვანეთ 3 არასწორი ბრძანება. ჩატი დაბლოკილია 30 წამით.',
        blockedHint: ' გაასუფთავეთ ჩატი განბლოკვისთვის, ან მოიცადეთ.',
        unblockedMessage: ' ჩატი განბლოკილია! შეგიძლიათ გააგრძელოთ.',
        wrongCount: ' არასწორი ბრძანება',
        wrongCountMessage: 'დარჩენილი მცდელობები ბლოკირებამდე: ',
        cookingTips: [
            ' ყოველთვის წაიკითხეთ რეცეპტი ბოლომდე!',
            ' წინასწარ მოამზადეთ ინგრედიენტები.',
            ' ბასრი დანები უფრო უსაფრთხოა.',
            ' დააგემოვნეთ კერძი მომზადებისას.',
            ' ხორცს დაასვენეთ 5-10 წუთი.',
            ' მაკარონი დაამარილეთ როცა წყალი დუღს!',
            ' ომლეტისთვის დაამატეთ ცოტა რძე.',
        ],
        joke: [
            ' რატომ არიან მზარეულები მშვიდად? ყველაფერი კონტროლქვეშაა!',
            ' რა უთხრა დანამ ჩანგალს? ბასრი ხარ!',
            ' კოლობოკი ჩამოიხრჩო... ნუ გაურბიხარ პრობლემებს!',
        ]
    }
};

function sendChatMessage() {
    const input = document.getElementById('chatInput');
    const message = input.value.trim();
    if (!message) return;

    if (chatBlocked) {
        const t = chatTranslations[currentLang] || chatTranslations.ru;
        addChatMessage('user', message);
        addChatMessage('bot', ` ${t.blockedTitle}\n\n${t.blockedMessage}\n\n${t.blockedHint}`);
        input.value = '';
        return;
    }
    
    input.value = '';
    addChatMessage('user', message);
    showTypingIndicator();
    
    setTimeout(() => {
        const result = generateChatResponse(message);
        removeTypingIndicator();
        
        if (result.isWrong) {
            wrongCommandCount++;
            const t = chatTranslations[currentLang] || chatTranslations.ru;
            
            if (wrongCommandCount >= 3) {
                // Блокируем чат
                chatBlocked = true;
                chatBlockedUntil = Date.now() + 30000; 
                
                addChatMessage('bot', ` ${t.blockedTitle}\n\n${t.blockedMessage}\n\n${t.blockedHint}\n\n${currentLang === 'ru' ? 'Очистите чат чтобы разблокировать.' : (currentLang === 'en' ? 'Clear chat to unblock.' : 'გაასუფთავეთ ჩატი განბლოკვისთვის.')}`);
                
                setTimeout(() => {
                    if (chatBlocked) {
                        unblockChat();
                    }
                }, 30000);
            } else {
                const remaining = 3 - wrongCommandCount;
                addChatMessage('bot', `${result.message}\n\n ${t.wrongCount} (${wrongCommandCount}/3)\n${t.wrongCountMessage}${remaining}`);
            }
        } else {
            wrongCommandCount = 0;
            addChatMessage('bot', result.message);
            speakText(result.message);
        }
    }, 800 + Math.random() * 1000);
}

function generateChatResponse(message) {
    const msg = message.toLowerCase().trim();
    const t = chatTranslations[currentLang] || chatTranslations.ru;
    let found = false;
    let response = '';
    
    if (msg.includes('привет') || msg.includes('здравст') || msg.includes('добр') || 
        msg.includes('hello') || msg.includes('hi') || msg.includes('hey') ||
        msg.includes('გამარჯობა') || msg.includes('სალამი')) {
        response = t.greeting[Math.floor(Math.random() * t.greeting.length)];
        found = true;
    }
    else if (msg.includes('как дел') || msg.includes('как ты') || 
        msg.includes('how are you') || msg.includes('how\'s it') ||
        msg.includes('როგორ ხარ')) {
        response = t.howAreYou[Math.floor(Math.random() * t.howAreYou.length)];
        found = true;
    }
    else if (msg.includes('помощь') || msg.includes('помоги') || msg.includes('что ты умеешь') ||
        msg.includes('команд') || msg.includes('help') || msg.includes('what can you do') ||
        msg.includes('დახმარება') || msg.includes('რა შეგიძლია') || msg.includes('ბრძანებ')) {
        response = t.help[0];
        found = true;
    }
    else if (msg.includes('что приготовить') || msg.includes('что можно') || msg.includes('что посоветуешь') ||
        msg.includes('what to cook') || msg.includes('what can i cook') || msg.includes('suggest') ||
        msg.includes('რა მოვამზადო') || msg.includes('რა შეიძლება')) {
        navigate('recipes');
        response = t.whatToCook[Math.floor(Math.random() * t.whatToCook.length)];
        found = true;
    }
    else if (msg.includes('рецепт') || msg.includes('recipe') || msg.includes('რეცეპტ')) {
        navigate('recipes');
        response = t.recipe[Math.floor(Math.random() * t.recipe.length)];
        found = true;
    }
    else if (msg.includes('кладовая') || msg.includes('продукт') || msg.includes('что есть') ||
        msg.includes('pantry') || msg.includes('products') || msg.includes('what do i have') ||
        msg.includes('საკუჭნაო') || msg.includes('პროდუქტ') || msg.includes('რა მაქვს')) {
        
        if (msg.includes('покажи') || msg.includes('открой') || msg.includes('show') || msg.includes('open') ||
            msg.includes('მაჩვენე') || msg.includes('გახსენი')) {
            navigate('pantry');
            response = t.openPantry;
        } else if (pantryProducts.length === 0) {
            response = t.emptyPantry;
        } else {
            const productList = pantryProducts.slice(0, 5).map(p => p.product_name).join(', ');
            const more = pantryProducts.length > 5 ? (currentLang === 'ru' ? ' и другие' : (currentLang === 'en' ? ' and more' : ' და სხვა')) : '';
            response = t.productsList + productList + more;
        }
        found = true;
    }
    else if (msg.includes('список') || msg.includes('покуп') || msg.includes('купить') ||
        msg.includes('shopping') || msg.includes('buy') || msg.includes('purchase') ||
        msg.includes('საყიდლები') || msg.includes('სია') || msg.includes('ყიდვა')) {
        navigate('shopping');
        response = t.shopping[Math.floor(Math.random() * t.shopping.length)];
        found = true;
    }
    else if (msg.includes('спасибо') || msg.includes('благодар') ||
        msg.includes('thanks') || msg.includes('thank you') ||
        msg.includes('მადლობ')) {
        response = t.thanks[Math.floor(Math.random() * t.thanks.length)];
        found = true;
    }

    else if (msg.includes('пока') || msg.includes('до свидан') || msg.includes('прощай') ||
        msg.includes('bye') || msg.includes('goodbye') || msg.includes('see you') ||
        msg.includes('ნახვამდის') || msg.includes('მშვიდობით')) {
        response = t.bye[Math.floor(Math.random() * t.bye.length)];
        found = true;
    }
    else if (msg.includes('совет') || msg.includes('tip') || msg.includes('advice') ||
        msg.includes('как приготовить') || msg.includes('как сварить') || msg.includes('как испечь') ||
        msg.includes('how to cook') || msg.includes('how to make') ||
        msg.includes('რჩევა') || msg.includes('როგორ მოვამზადო')) {
        response = t.cookingTips[Math.floor(Math.random() * t.cookingTips.length)];
        found = true;
    }
    else if (msg.includes('шутк') || msg.includes('анекдот') || msg.includes('joke') || msg.includes('funny') ||
        msg.includes('ხუმრობა') || msg.includes('ანეკდოტი')) {
        response = t.joke[Math.floor(Math.random() * t.joke.length)];
        found = true;
    }
    else if (msg.includes('очист') || msg.includes('clear') || msg.includes('удали сообщения') ||
        msg.includes('გასუფთავება') || msg.includes('წაშალე')) {
        clearChat();
        response = currentLang === 'ru' ? ' Чат очищен!' : (currentLang === 'en' ? ' Chat cleared!' : ' ჩატი გასუფთავებულია!');
        found = true;
    }
    
    if (found) {
        return { isWrong: false, message: response };
    }

    return { 
        isWrong: true, 
        message: `${t.commandNotFound}"${message}"\n\n${t.tryHelp}` 
    };
}

function unblockChat() {
    chatBlocked = false;
    wrongCommandCount = 0;
    chatBlockedUntil = null;
    
    const t = chatTranslations[currentLang] || chatTranslations.ru;
    addChatMessage('bot', ` ${t.unblockedMessage}`);
}

function clearChat() {
    const messagesDiv = document.getElementById('chatMessages');
    const ct = chatTranslations[currentLang] || chatTranslations.ru;
    
    if (chatBlocked) {
        unblockChat();
    }
    
    wrongCommandCount = 0;
    chatBlocked = false;
    
    messagesDiv.innerHTML = `<div class="chat-message bot"><span class="mr-2">🤖</span>${ct.greeting[0]}</div>`;
    stopSpeaking();
}

function addChatMessage(role, message) {
    const messagesDiv = document.getElementById('chatMessages');
    const messageDiv = document.createElement('div');
    messageDiv.className = `chat-message ${role}`;
    
    const icon = role === 'user' ? '👤' : '🤖';
    messageDiv.innerHTML = `<span class="mr-2">${icon}</span><span style="white-space: pre-line">${message}</span>`;
    
    messagesDiv.appendChild(messageDiv);
    messagesDiv.scrollTop = messagesDiv.scrollHeight;
}

function showTypingIndicator() {
    const messagesDiv = document.getElementById('chatMessages');
    const t = chatTranslations[currentLang] || chatTranslations.ru;
    
    const typingDiv = document.createElement('div');
    typingDiv.id = 'typing-indicator';
    typingDiv.className = 'chat-message bot';
    typingDiv.innerHTML = `<span class="mr-2">🤖</span> ${t.typing}...`;
    
    messagesDiv.appendChild(typingDiv);
    messagesDiv.scrollTop = messagesDiv.scrollHeight;
}

function removeTypingIndicator() {
    const typingDiv = document.getElementById('typing-indicator');
    if (typingDiv) typingDiv.remove();
}

function speakText(text) {
    if (!chatSoundEnabled) return;
    
    if ('speechSynthesis' in window) {
        speechSynthesis.cancel();
        
        const utterance = new SpeechSynthesisUtterance(text);
        const langMap = { 'ru': 'ru-RU', 'en': 'en-US', 'ka': 'ka-GE' };
        utterance.lang = langMap[currentLang] || 'ru-RU';
        utterance.rate = 0.95;
        
        speechSynthesis.speak(utterance);
    }
}

function stopSpeaking() {
    if ('speechSynthesis' in window) speechSynthesis.cancel();
}

function startVoiceForChat() {
    if ('webkitSpeechRecognition' in window) {
        const rec = new webkitSpeechRecognition();
        const langMap = { 'ru': 'ru-RU', 'en': 'en-US', 'ka': 'ka-GE' };
        rec.lang = langMap[currentLang] || 'ru-RU';
        rec.onresult = (e) => {
            document.getElementById('chatInput').value = e.results[0][0].transcript;
            sendChatMessage();
        };
        rec.start();
    }
}

function toggleChatWidget() {
    const widget = document.getElementById('chatWidget');
    const toggleBtn = document.getElementById('chatToggleBtn');
    
    if (widget.classList.contains('hidden')) {
        widget.classList.remove('hidden');
        toggleBtn.classList.add('hidden');
        setTimeout(() => document.getElementById('chatInput')?.focus(), 100);
    } else {
        widget.classList.add('hidden');
        toggleBtn.classList.remove('hidden');
        stopSpeaking();
    }
}

function toggleChatSound() {
    chatSoundEnabled = !chatSoundEnabled;
    localStorage.setItem('chatSoundEnabled', chatSoundEnabled);
    updateSoundIcon();
    
    const messages = {
        ru: chatSoundEnabled ? ' Звук чата включен' : ' Звук чата выключен',
        en: chatSoundEnabled ? ' Chat sound on' : ' Chat sound off',
        ka: chatSoundEnabled ? ' ჩატის ხმა ჩართულია' : ' ჩატის ხმა გამორთულია'
    };
    showToast(messages[currentLang] || messages.ru);
}

function updateSoundIcon() {
    const icon = document.getElementById('chatSoundIcon');
    if (icon) icon.className = chatSoundEnabled ? 'fas fa-volume-up' : 'fas fa-volume-mute';
}

if ('speechSynthesis' in window) speechSynthesis.getVoices();
document.getElementById('themeToggleBtn').addEventListener('click', () => {
    if (document.body.classList.contains('light-theme')) {
        document.body.classList.remove('light-theme');
        localStorage.setItem('pantryplus_theme', 'dark');
        document.getElementById('themeIcon').src = '/images/brightness.png';
    } else {
        document.body.classList.add('light-theme');
        localStorage.setItem('pantryplus_theme', 'light');
        document.getElementById('themeIcon').src = '/images/moon.png';
    }
});
        function setLanguage(lang) {
            fetch('set_lang.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ lang })
            }).then(() => window.location.reload());
        }
function closeMobileMenu() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('mobileOverlay').classList.remove('open');
}

function showToast(message, isError = false) {
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.style.background = isError ? '#ef4444' : '#10b981';
    toast.innerHTML = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

document.getElementById('mobileMenuBtn').addEventListener('click', () => {
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('mobileOverlay').classList.add('open');
});


function removeTypingIndicator() {
    const typingDiv = document.getElementById('typing-indicator');
    if (typingDiv) typingDiv.remove();
}
let recoveryKeyVisible = false;
let actualRecoveryKey = '';
async function loadProfile() {
    try {
        const res = await fetch(API_URL + 'profile.php?action=get_recovery_key&token=' + sessionToken);
        const data = await res.json();
        
        if (data.success) {
            actualRecoveryKey = data.recovery_key;
        }
    } catch (error) {
        console.error('Ошибка загрузки профиля:', error);
    }
}

// Показать/скрыть ключ
async function toggleRecoveryKey() {
    const display = document.getElementById('recoveryKeyDisplay');
    const btn = document.getElementById('showKeyBtn');
    
    if (recoveryKeyVisible) {
        display.textContent = '••••••';
        btn.innerHTML = '<i class="fas fa-eye mr-1"></i> ' + (currentLang === 'ru' ? 'Показать ключ' : (currentLang === 'en' ? 'Show key' : 'გასაღების ჩვენება'));
        recoveryKeyVisible = false;
    } else {
        // Показываем
        if (!actualRecoveryKey) {
            const res = await fetch(API_URL + 'profile.php?action=get_recovery_key&token=' + sessionToken);
            const data = await res.json();
            if (data.success) {
                actualRecoveryKey = data.recovery_key;
            }
        }
        
        display.textContent = actualRecoveryKey || '------';
        btn.innerHTML = '<i class="fas fa-eye-slash mr-1"></i> ' + (currentLang === 'ru' ? 'Скрыть ключ' : (currentLang === 'en' ? 'Hide key' : 'გასაღების დამალვა'));
        recoveryKeyVisible = true;
    }
}

async function regenerateKey() {
    const msg = currentLang === 'ru' ? 'Сгенерировать новый ключ? Старый ключ перестанет работать!' :
               (currentLang === 'en' ? 'Generate new key? Old key will stop working!' :
               'ახალი გასაღების გენერირება? ძველი გასაღები აღარ იმუშავებს!');
    
    if (!confirm(msg)) return;
    
    try {
        const res = await fetch(API_URL + 'profile.php?action=regenerate_key&token=' + sessionToken);
        const data = await res.json();
        
        if (data.success) {
            actualRecoveryKey = data.recovery_key;
            
            if (recoveryKeyVisible) {
                document.getElementById('recoveryKeyDisplay').textContent = data.recovery_key;
            }
            
            showToast(' ' + (currentLang === 'ru' ? 'Новый ключ сгенерирован' : (currentLang === 'en' ? 'New key generated' : 'ახალი გასაღები შექმნილია')));
        }
    } catch (error) {
        showToast(' Ошибка', true);
    }
}

async function updateProfile() {
    const username = document.getElementById('profileUsername').value.trim();
    const email = document.getElementById('profileEmail').value.trim();
    
    if (!username || !email) {
        showToast(' ' + (currentLang === 'ru' ? 'Заполните все поля' : 'Fill all fields'), true);
        return;
    }
    
    try {
        const res = await fetch(API_URL + 'profile.php?action=update_profile&token=' + sessionToken, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ username, email })
        });
        
        const data = await res.json();
        
        if (data.success) {
            showToast(' ' + (currentLang === 'ru' ? 'Профиль обновлен' : 'Profile updated'));
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showToast(' ' + (data.message || 'Ошибка'), true);
        }
    } catch (error) {
        showToast(' Ошибка', true);
    }
}

async function changePassword() {
    const oldPassword = document.getElementById('oldPassword').value;
    const newPassword = document.getElementById('newPassword').value;
    
    if (!oldPassword || !newPassword) {
        showToast(' ' + (currentLang === 'ru' ? 'Заполните все поля' : 'Fill all fields'), true);
        return;
    }
    
    if (newPassword.length < 6) {
        showToast(' ' + (currentLang === 'ru' ? 'Пароль минимум 6 символов' : 'Min 6 characters'), true);
        return;
    }
    
    try {
        const res = await fetch(API_URL + 'profile.php?action=change_password&token=' + sessionToken, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ old_password: oldPassword, new_password: newPassword })
        });
        
        const data = await res.json();
        
        if (data.success) {
            showToast(' ' + (currentLang === 'ru' ? 'Пароль изменен' : 'Password changed'));
            document.getElementById('oldPassword').value = '';
            document.getElementById('newPassword').value = '';
        } else {
            showToast(' ' + (data.message || 'Ошибка'), true);
        }
    } catch (error) {
        showToast(' Ошибка', true);
    }
}

async function loadPremiumPage() {
    const container = document.getElementById('premium-content');
    if (!container) return;
    
    container.innerHTML = '<div class="text-center py-12"> Загрузка...</div>';
    
    try {
        const statusRes = await fetch(API_URL + 'premium.php?action=status&token=' + sessionToken);
        const statusData = await statusRes.json();
        
        if (statusData.success && statusData.is_premium) {
         container.innerHTML = `
    <div class="glass-card p-8 text-center mb-6">
        <div class="text-6xl mb-4"></div>
        <h2 class="text-3xl font-bold mb-2">
            ${currentLang === 'ru' ? 'Premium Активен!' : 
              (currentLang === 'en' ? 'Premium Active!' : 
              'Premium აქტიურია!')}
        </h2>
        <p class="text-green-400 text-lg">
            ${currentLang === 'ru' ? 'План' : 
              (currentLang === 'en' ? 'Plan' : 
              'გეგმა')}: ${statusData.plan.toUpperCase()}
        </p>
        <p class="text-gray-400">
            ${currentLang === 'ru' ? 'Действует до' : 
              (currentLang === 'en' ? 'Valid until' : 
              'მოქმედებს')}: ${statusData.expires_at || 
                (currentLang === 'ru' ? 'Навсегда' : 
                (currentLang === 'en' ? 'Forever' : 
                'სამუდამოდ'))}
        </p>
    </div>
                
                
                <div id="premium-recipes-list" class="grid grid-cols-1 md:grid-cols-3 gap-4"></div>
            `;

            setTimeout(() => loadPremiumRecipes(), 500);
            
        } else {


container.innerHTML = `
    <div class="max-w-4xl mx-auto">

        
        <div class="grid md:grid-cols-2 gap-6">
            <!-- BASIC PLAN -->
            <div class="glass-card p-8 text-center">
                <h3 class="text-2xl font-bold mb-4">Basic</h3>
                <p class="text-5xl font-bold mb-4">${currentLang === 'ru' ? 'Бесплатно' : (currentLang === 'en' ? 'Free' : 'უფასო')}</p>
                <ul class="text-left space-y-2 mb-6">
                    <li> ${currentLang === 'ru' ? '30 базовых рецептов' : (currentLang === 'en' ? '30 basic recipes' : '30 ძირითადი რეცეპტი')}</li>
                    <li> ${currentLang === 'ru' ? 'Учет продуктов' : (currentLang === 'en' ? 'Product tracking' : 'პროდუქტების აღრიცხვა')}</li>
                    <li> ${currentLang === 'ru' ? 'Список покупок' : (currentLang === 'en' ? 'Shopping list' : 'საყიდლების სია')}</li>
                    <li> ${currentLang === 'ru' ? 'Базовый чат-бот' : (currentLang === 'en' ? 'Basic chatbot' : 'საბაზისო ჩატბოტი')}</li>

                </ul>
                <button class="glass-card w-full py-3 rounded-lg opacity-50" disabled>
                    ${currentLang === 'ru' ? 'Текущий план' : (currentLang === 'en' ? 'Current plan' : 'მიმდინარე გეგმა')}
                </button>
            </div>
            
            <!-- PREMIUM PLAN -->
            <div class="glass-card p-8 text-center border-2 border-yellow-500">
                <div class="bg-yellow-500 text-black px-3 py-1 rounded-full inline-block text-sm font-bold mb-4">
                    ${currentLang === 'ru' ? 'ПОПУЛЯРНЫЙ' : (currentLang === 'en' ? 'POPULAR' : 'პოპულარული')}
                </div>
                <h3 class="text-2xl font-bold mb-4">Premium</h3>
                <p class="text-5xl font-bold mb-4">$4.99<span class="text-lg text-gray-400">/${currentLang === 'ru' ? 'мес' : (currentLang === 'en' ? 'mo' : 'თვე')}</span></p>
                <ul class="text-left space-y-2 mb-6">
                    <li> ${currentLang === 'ru' ? 'Всё из Basic' : (currentLang === 'en' ? 'Everything from Basic' : 'ყველაფერი Basic-იდან')}</li>
                    <li> ${currentLang === 'ru' ? '50+ премиум рецептов' : (currentLang === 'en' ? '50+ premium recipes' : '50+ Premium რეცეპტი')}</li>
                    <li> ${currentLang === 'ru' ? 'AI Чат Premium' : (currentLang === 'en' ? 'AI Chat Premium' : 'AI ჩატი Premium')}</li>
                    <li> ${currentLang === 'ru' ? 'Видео инструкции' : (currentLang === 'en' ? 'Video instructions' : 'ვიდეო ინსტრუქციები')}</li>
                    <li> ${currentLang === 'ru' ? 'Профессиональные советы' : (currentLang === 'en' ? 'Professional tips' : 'პროფესიონალური რჩევები')}</li>
                </ul>
                <button onclick="activatePremium('premium')" class="btn-primary w-full py-3 rounded-lg font-bold text-lg">
                     ${currentLang === 'ru' ? 'Купить Premium' : (currentLang === 'en' ? 'Buy Premium' : 'შეიძინეთ Premium')}
                </button>
            </div>
        </div>
        
        <!-- PRO PLAN -->
        <div class="glass-card p-8 text-center mt-6 border-2 border-purple-500">
            <div class="bg-purple-500 text-white px-3 py-1 rounded-full inline-block text-sm font-bold mb-4">
                ${currentLang === 'ru' ? 'МАКСИМУМ' : (currentLang === 'en' ? 'MAXIMUM' : 'მაქსიმუმი')}
            </div>
            <h3 class="text-2xl font-bold mb-4">Pro</h3>
            <p class="text-5xl font-bold mb-4">$9.99<span class="text-lg text-gray-400">/${currentLang === 'ru' ? 'мес' : (currentLang === 'en' ? 'mo' : 'თვე')}</span></p>
            <ul class="text-left space-y-2 mb-6 columns-2">
                <li> ${currentLang === 'ru' ? 'Всё из Premium' : (currentLang === 'en' ? 'Everything from Premium' : 'ყველაფერი Premium-იდან')}</li>
                <li> ${currentLang === 'ru' ? '200+ рецептов' : (currentLang === 'en' ? '200+ recipes' : '200+ რეცეპტი')}</li>
                <li> ${currentLang === 'ru' ? 'AI Чат GPT-4' : (currentLang === 'en' ? 'AI Chat GPT-4' : 'AI ჩატი GPT-4')}</li>
                <li> ${currentLang === 'ru' ? 'Индивидуальная диета' : (currentLang === 'en' ? 'Personalized diet' : 'ინდივიდუალური დიეტა')}</li>
                <li> ${currentLang === 'ru' ? 'Сканирование штрих-кода' : (currentLang === 'en' ? 'Barcode scanning' : 'შტრიხკოდის სკანირება')}</li>
                <li> ${currentLang === 'ru' ? 'План питания' : (currentLang === 'en' ? 'Meal plan' : 'კვების გეგმა')}</li>
            </ul>
            <button  class="btn-primary w-full py-3 rounded-lg font-bold text-lg" style="background: linear-gradient(135deg, #8b5cf6, #6d28d9);">
                ${currentLang === 'ru' ? 'Купить Pro' : (currentLang === 'en' ? 'Buy Pro' : 'შეიძინეთ Pro')}
            </button>
        </div>
    </div>
`;
        }
    } catch (error) {
        console.error('Error:', error);
        container.innerHTML = '<p class="text-center py-12 text-red-400"> Ошибка загрузки</p>';
    }
}

async function activatePremium(plan) {
    
    try {
        const res = await fetch(API_URL + 'premium.php?action=activate&token=' + sessionToken, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                plan: plan,
                payment_method: 'card',
                transaction_id: 'TXN_' + Date.now()
            })
        });
        
        const data = await res.json();
        
        
    } catch (error) {
       
    }
}
</script>
<div id="chatWidget" class="fixed bottom-20 right-6 z-50 hidden">
    <div class="glass-card w-96 h-[550px] flex flex-col shadow-2xl">
   <div class="flex items-center justify-between p-4 border-b border-gray-700">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-full flex items-center justify-center">
            <i class="fas fa-robot text-white"></i>
        </div>
        <div>
            <h3 class="font-bold"><?php echo $t['ai_assistant']; ?></h3>
            <p class="text-xs text-green-400">● Online</p>
        </div>
    </div>
    <div class="flex gap-2">
        <!-- КНОПКА ЗВУКА -->
        <button id="chatSoundToggleBtn" onclick="toggleChatSound()" class="text-gray-400 hover:text-white" title="Включить/выключить звук">
            <i id="chatSoundIcon" class="fas fa-volume-up"></i>
        </button>
        <button onclick="clearChat()" class="text-gray-400 hover:text-white" title="Очистить чат">
            <i class="fas fa-trash-alt"></i>
        </button>
        <button onclick="toggleChatWidget()" class="text-gray-400 hover:text-white" title="Закрыть">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>
        
        <div id="chatMessages" class="flex-1 overflow-y-auto p-4 space-y-3">
            <div class="chat-message bot">
                <span class="mr-2">🤖</span>
                <?php echo $t['ai_greeting']; ?>
            </div>
        </div>
        
        <div class="p-4 border-t border-gray-700">
            <div class="flex gap-2">
                <input type="text" id="chatInput" placeholder="<?php echo $t['type_message']; ?>" 
                       class="flex-1 glass-card px-4 py-3 rounded-xl bg-transparent text-sm"
                       onkeypress="if(event.key==='Enter') sendChatMessage()">
            
                <button onclick="sendChatMessage()" class="btn-primary w-12 h-12 rounded-xl flex items-center justify-center">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
        
    </div>
</div>

<button id="chatToggleBtn" onclick="toggleChatWidget()" class="fixed bottom-6 right-6 z-50 w-14 h-14 bg-gradient-to-br from-green-500 to-emerald-600 rounded-full flex items-center justify-center shadow-lg hover:scale-110 transition animate-pulse">
    <i class="fas fa-robot text-white text-xl"></i>
</button>

<style>
#chatWidget { animation: slideUp 0.3s ease; }
@keyframes slideUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</body>
</html>