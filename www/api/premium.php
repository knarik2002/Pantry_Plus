<?php
require_once '../config.php';
require_once '../Database.php';
require_once '../User.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$user = new User();
$db = Database::getInstance();

$headers = getallheaders();
$sessionToken = $headers['Authorization'] ?? $_GET['token'] ?? '';
$sessionToken = str_replace('Bearer ', '', $sessionToken);

$auth = $user->validateSession($sessionToken);
if (!$auth['success']) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$userId = $auth['user']['id'];
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

function checkPremium($userId) {
    global $db;
    $sub = $db->fetch(
        "SELECT * FROM subscriptions WHERE user_id = ? AND status = 'active' AND plan != 'basic' AND (expires_at IS NULL OR expires_at > NOW())",
        [$userId]
    );
    return !empty($sub) ? $sub : false;
}

if ($method === 'GET') {
    if ($action === 'status') {
        getPremiumStatus($userId);
    } elseif ($action === 'premium_recipes') {
        getPremiumRecipes($userId);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} elseif ($method === 'POST') {
    if ($action === 'activate') {
        activatePremium($userId);
    } elseif ($action === 'ai_chat') {
        handleAIChat($userId);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
}

function getPremiumStatus($userId) {
    $premium = checkPremium($userId);
    
    echo json_encode([
        'success' => true,
        'is_premium' => !empty($premium),
        'plan' => $premium['plan'] ?? 'basic',
        'expires_at' => $premium['expires_at'] ?? null,
        'features' => [
            'unlimited_recipes' => !empty($premium),
            'ai_chat_gpt4' => !empty($premium) && $premium['plan'] == 'pro',
            'meal_planning' => !empty($premium),
            'nutrition_info' => !empty($premium),
            'custom_recipes' => !empty($premium),
            'shopping_list_ai' => !empty($premium),
        ]
    ]);
}

function activatePremium($userId) {
    global $db;
    
    $input = json_decode(file_get_contents('php://input'), true);
    $plan = $input['plan'] ?? 'premium';
    $paymentMethod = $input['payment_method'] ?? 'card';
    $transactionId = $input['transaction_id'] ?? 'TEST_' . uniqid();

    $amount = $plan == 'pro' ? 9.99 : 4.99;
    $duration = $plan == 'pro' ? 365 : 30; // дни
    
    $expiresAt = date('Y-m-d H:i:s', strtotime("+$duration days"));

    $db->execute("UPDATE subscriptions SET status = 'expired' WHERE user_id = ?", [$userId]);

    $db->execute(
        "INSERT INTO subscriptions (user_id, plan, status, expires_at, payment_method, transaction_id, amount) 
         VALUES (?, ?, 'active', ?, ?, ?, ?)",
        [$userId, $plan, $expiresAt, $paymentMethod, $transactionId, $amount]
    );

    $db->execute("UPDATE users SET level = ? WHERE id = ?", [$plan, $userId]);

    addPremiumRecipes();
    
    echo json_encode([
        'success' => true,
        'message' => 'Premium activated successfully!',
        'plan' => $plan,
        'expires_at' => $expiresAt,
        'features_unlocked' => [
            '500+ premium recipes',
            'AI Chat GPT-4',
            'Meal planning',
            'Nutrition info',
            'Custom recipes',
            'AI shopping list'
        ]
    ]);
}

function getPremiumRecipes($userId) {
    $premium = checkPremium($userId);
    
    if (!$premium) {
        echo json_encode(['success' => false, 'message' => 'Premium required']);
        return;
    }
    
    global $db;
    $lang = $_GET['lang'] ?? $_SESSION['lang'] ?? 'ru';
    $nameField = "name_" . $lang;
    $descField = "description_" . $lang;
    $instrField = "instructions_" . $lang;
    $notesField = "chef_notes_" . $lang;
    
    $category = $_GET['category'] ?? '';
    $limit = intval($_GET['limit'] ?? 50);
    
    $sql =  "SELECT id, {$nameField} as name, {$descField} as description,
                   cooking_time, difficulty, category, subcategory, image_url, 
                   ingredients, {$instrField} as instructions, {$notesField} as chef_notes,
                   nutrition_info
            FROM premium_recipes WHERE 1=1";
    $params = [];
    
    if ($category) {
        $sql .= " AND (category = ? OR subcategory = ?)";
        $params[] = $category;
        $params[] = $category;
    }
    
    $sql .= " ORDER BY cooking_time ASC LIMIT ?";
    $params[] = $limit;
    
    $recipes = $db->fetchAll($sql, $params);
    
    foreach ($recipes as &$r) {
        $r['ingredients'] = json_decode($r['ingredients'], true) ?? [];
        $r['nutrition_info'] = json_decode($r['nutrition_info'], true) ?? [];
        $r['is_premium'] = true;
    }
    
    echo json_encode(['success' => true, 'recipes' => $recipes, 'total' => count($recipes)]);
}

function handleAIChat($userId) {
    $premium = checkPremium($userId);
    
    if (!$premium) {
        echo json_encode(['success' => false, 'message' => 'Premium required for AI Chat']);
        return;
    }
    
    global $db;
    $input = json_decode(file_get_contents('php://input'), true);
    $message = $input['message'] ?? '';
    $lang = $input['lang'] ?? 'ru';
    
    if (empty($message)) {
        echo json_encode(['success' => false, 'message' => 'Message required']);
        return;
    }

    $response = generateAIChatResponse($message, $lang, $userId, $premium);
    $db->execute(
        "INSERT INTO ai_chat_history (user_id, message, response, model, tokens_used) VALUES (?, ?, ?, ?, ?)",
        [$userId, $message, $response['text'], $premium['plan'] == 'pro' ? 'gpt4-premium' : 'gpt3-premium', $response['tokens']]
    );
    
    echo json_encode([
        'success' => true,
        'response' => $response['text'],
        'model' => $premium['plan'] == 'pro' ? 'GPT-4 Premium' : 'GPT-3 Premium',
        'tokens_used' => $response['tokens']
    ]);
}

function addPremiumRecipes() {
    global $db;
    
    $count = $db->count('premium_recipes');
    if ($count > 0) return;
    
    $db->execute("ALTER TABLE premium_recipes AUTO_INCREMENT = 100");
    
    $premiumRecipes = [
    [
        'name_ru' => 'Стейк Вагю с трюфельным соусом',
        'name_en' => 'Wagyu Steak with Truffle Sauce',
        'name_ka' => 'ვაგიუს სტეიკი ტრიუფელის სოუსით',
        'description_ru' => 'Премиальный стейк из мраморной говядины Вагю A5 с ароматным трюфельным соусом и карамелизированным луком-шалот',
        'description_en' => 'Premium A5 Wagyu marbled beef steak with aromatic truffle sauce and caramelized shallots',
        'description_ka' => 'პრემიუმ A5 ვაგიუს მარმარილოს ძროხის სტეიკი ტრიუფელის სოუსით და კარამელიზებული შალოტით',
        'cooking_time' => 45,
        'difficulty' => 'hard',
        'category' => 'Горячее',
        'subcategory' => 'Стейки',
        'image_url' => 'images/recipes/wagyu.jpg',
        'youtube_url' => 'https://www.youtube.com/embed/fYse21rRwp0',
        'ingredients' => json_encode([
            'ru' => ['Стейк Вагю A5 - 300 г', 'Трюфельное масло - 30 г', 'Сливочное масло - 50 г', 'Чеснок - 20 г.', 'Тимьян свежий - 5 шт', 'Лук-шалот - 2 шт', 'Морская соль - по вкусу', 'Черный перец свежемолотый - по вкусу', 'Красное вино сухое - 100 мл'],
            'en' => ['Wagyu A5 Steak - 300 g', 'Truffle Oil - 30 g', 'Butter - 50 g', 'Garlic - 20 g', 'Fresh Thyme - 5 pcs', 'Shallots - 2 pcs', 'Sea Salt - to taste', 'Freshly Ground Black Pepper - to taste', 'Dry Red Wine - 100 ml'],
            'ka' => ['ვაგიუ A5 სტეიკი - 300 გ', 'ტრიუფელის ზეთი - 30 გ', 'კარაქი - 50 გ', 'ნიორი - 20 გ', 'ახალი თივა - 5 ც', 'შალოტი - 2 ც', 'ზღვის მარილი - გემოვნებით', 'ახლად დაფქული შავი პილპილი - გემოვნებით', 'მშრალი წითელი ღვინო - 100 მლ']
        ]),
        'instructions_ru' => "1. Достаньте стейк из холодильника за 1 час до приготовления\n2. Промокните бумажным полотенцем, щедро посолите и поперчите\n3. Разогрейте чугунную сковороду до максимальной температуры\n4. Обжарьте стейк по 2-3 минуты с каждой стороны для rare\n5. Убавьте огонь, добавьте сливочное масло, раздавленный чеснок и тимьян\n6. Полейте стейк горячим маслом 2-3 минуты\n7. Достаньте стейк, заверните в фольгу, дайте отдохнуть 5-7 минут\n8. В той же сковороде обжарьте лук-шалот до карамелизации\n9. Деглазируйте сковороду красным вином, добавьте трюфельное масло\n10. Нарежьте стейк против волокон, полейте соусом",
        'instructions_en' => "1. Remove steak from fridge 1 hour before cooking\n2. Pat dry with paper towel, season generously with salt and pepper\n3. Heat cast iron pan to maximum temperature\n4. Sear steak 2-3 minutes each side for rare\n5. Reduce heat, add butter, crushed garlic and thyme\n6. Baste steak with hot butter for 2-3 minutes\n7. Remove steak, wrap in foil, rest for 5-7 minutes\n8. In the same pan, caramelize shallots\n9. Deglaze pan with red wine, add truffle oil\n10. Slice against the grain, pour sauce over",
        'instructions_ka' => "1. გამოიღეთ სტეიკი მაცივრიდან 1 საათით ადრე\n2. შეიმშრალეთ ქაღალდის პირსახოცით, უხვად მოაყარეთ მარილი და პილპილი\n3. გააცხელეთ თუჯის ტაფა მაქსიმუმზე\n4. შეწვით სტეიკი 2-3 წუთი თითო მხარეს\n5. შეამცირეთ ცეცხლი, დაამატეთ კარაქი, ნიორი და თივა\n6. მოასხით ცხელი კარაქი 2-3 წუთი\n7. ამოიღეთ სტეიკი, შეახვიეთ ფოლგაში, დაასვენეთ 5-7 წუთი\n8. იმავე ტაფაზე მოშუშეთ შალოტი\n9. დაამატეთ წითელი ღვინო, ტრიუფელის ზეთი\n10. დაჭერით ბოჭკოების საწინააღმდეგოდ, მოასხით სოუსი",
        'chef_notes_ru' => 'Шеф советует: используйте термометр для мяса. Идеальная температура medium rare - 52°C. Для Wagyu не пережаривайте!',
        'chef_notes_en' => 'Chef tip: use a meat thermometer. Perfect medium rare temp - 52°C. Don\'t overcook Wagyu!',
        'chef_notes_ka' => 'შეფის რჩევა: გამოიყენეთ ხორცის თერმომეტრი. იდეალური ტემპერატურა - 52°C',
        'nutrition_info' => json_encode(['calories' => 450, 'protein' => 35, 'fat' => 32, 'carbs' => 2])
    ],

    [
        'name_ru' => 'Лобстер Термидор',
        'name_en' => 'Lobster Thermidor',
        'name_ka' => 'ლობსტერი ტერმიდორი',
        'description_ru' => 'Классическое французское блюдо - лобстер в сливочном соусе с горчицей и сыром Грюйер',
        'description_en' => 'Classic French dish - lobster in creamy sauce with mustard and Gruyere cheese',
        'description_ka' => 'კლასიკური ფრანგული კერძი - ლობსტერი ნაღების სოუსში მდოგვით და გრიუერის ყველით',
        'cooking_time' => 60,
        'difficulty' => 'hard',
        'category' => 'Горячее',
        'subcategory' => 'Морепродукты',
        'image_url' => 'images/recipes/lobster.jpg',
        'youtube_url' => 'https://www.youtube.com/embed/NWzW08XasxY',
        'ingredients' => json_encode([
            'ru' => ['Лобстер живой - 2 шт (по 500-600 г)', 'Сливки 33% - 200 мл', 'Сыр Грюйер - 100 г', 'Белое сухое вино - 100 мл', 'Дижонская горчица - 30 г.', 'Лук-шалот - 3 шт', 'Сливочное масло - 60 г', 'Петрушка свежая - 1 пучок', 'Лимон - 1 шт', 'Коньяк - 30 мл', 'Соль - по вкусу', 'Перец белый молотый - по вкусу'],
            'en' => ['Live Lobster - 2 pcs (500-600 g each)', 'Heavy Cream 33% - 200 ml', 'Gruyere Cheese - 100 g', 'Dry White Wine - 100 ml', 'Dijon Mustard - 30 g', 'Shallots - 3 pcs', 'Butter - 60 g', 'Fresh Parsley - 1 bunch', 'Lemon - 1 pc', 'Cognac - 30 ml', 'Salt - to taste', 'Ground White Pepper - to taste'],
            'ka' => ['ცოცხალი ლობსტერი - 2 ც (500-600 გ)', 'ნაღები 33% - 200 მლ', 'გრიუერის ყველი - 100 გ', 'თეთრი მშრალი ღვინო - 100 მლ', 'დიჟონის მდოგვი - 30 გ', 'შალოტი - 3 ც', 'კარაქი - 60 გ', 'ახალი ოხრახუში - 1 კონა', 'ლიმონი - 1 ც', 'კონიაკი - 30 მლ', 'მარილი - გემოვნებით', 'თეთრი პილპილი - გემოვნებით']
        ]),
        'instructions_ru' => "1. Отварите лобстеров в подсоленной воде 8 минут\n2. Остудите в ледяной воде, разрежьте пополам вдоль\n3. Аккуратно извлеките мясо из клешней и хвоста\n4. Нарежьте мясо крупными кусочками\n5. Обжарьте мелко нарезанный лук-шалот на сливочном масле до прозрачности\n6. Влейте коньяк, фламбируйте (подожгите)\n7. Добавьте белое вино, выпарите наполовину\n8. Влейте сливки, добавьте горчицу, соль и перец\n9. Варите на медленном огне до загустения соуса\n10. Верните мясо лобстера в соус, прогрейте\n11. Выложите мясо с соусом обратно в панцири\n12. Щедро посыпьте тертым сыром Грюйер\n13. Запекайте в разогретой до 200°C духовке 10-12 минут до золотистой корочки\n14. Украсьте рубленой петрушкой и долькой лимона",
        'instructions_en' => "1. Boil lobsters in salted water for 8 minutes\n2. Cool in ice water, cut in half lengthwise\n3. Carefully remove meat from claws and tail\n4. Cut meat into large pieces\n5. Sauté finely chopped shallots in butter until translucent\n6. Add cognac, flambé (ignite)\n7. Add white wine, reduce by half\n8. Pour in cream, add mustard, salt and pepper\n9. Simmer until sauce thickens\n10. Return lobster meat to sauce, warm through\n11. Place meat with sauce back into shells\n12. Generously sprinkle with grated Gruyere\n13. Bake at 200°C for 10-12 minutes until golden\n14. Garnish with chopped parsley and lemon wedge",
        'instructions_ka' => "1. მოხარშეთ ლობსტერები მარილიან წყალში 8 წუთი\n2. გააგრილეთ ყინულის წყალში, გაჭერით შუაზე სიგრძივად\n3. ფრთხილად ამოიღეთ ხორცი მარწუხებიდან და კუდიდან\n4. დაჭერით ხორცი მსხვილ ნაჭრებად\n5. მოშუშეთ წვრილად დაჭრილი შალოტი კარაქზე\n6. დაასხით კონიაკი, ფლამბირეთ\n7. დაამატეთ თეთრი ღვინო, აორთქლეთ ნახევრამდე\n8. ჩაასხით ნაღები, დაამატეთ მდოგვი, მარილი და პილპილი\n9. ხარშეთ დაბალ ცეცხლზე შესქელებამდე\n10. დააბრუნეთ ლობსტერის ხორცი სოუსში\n11. მოათავსეთ ხორცი სოუსით ნიჟარებში\n12. უხვად მოაყარეთ გახეხილი გრიუერი\n13. გამოაცხვეთ 200°C-ზე 10-12 წუთი\n14. მორთეთ დაჭრილი ოხრახუშით და ლიმონის ნაჭრით",
        'chef_notes_ru' => 'Шеф советует: Для фламбирования коньяк нужно поджечь прямо в сковороде - это придаст блюду неповторимый аромат. Используйте живого лобстера для лучшего вкуса.',
        'chef_notes_en' => 'Chef tip: For flambé, ignite cognac directly in the pan - this gives a unique aroma. Use live lobster for best flavor.',
        'chef_notes_ka' => 'შეფის რჩევა: კონიაკის ფლამბირებისთვის ცეცხლი წაუკიდეთ პირდაპირ ტაფაში. გამოიყენეთ ცოცხალი ლობსტერი.',
        'nutrition_info' => json_encode(['calories' => 520, 'protein' => 40, 'fat' => 35, 'carbs' => 8])
    ],
    
[
    'name_ru' => 'Куриное филе в сливочном соусе с грибами',
    'name_en' => 'Chicken Fillet in Creamy Mushroom Sauce',
    'name_ka' => 'ქათმის ფილე ნაღების სოუსში სოკოთი',
    'description_ru' => 'Нежное куриное филе в сливочном соусе с шампиньонами и чесноком',
    'description_en' => 'Tender chicken fillet in creamy sauce with champignons and garlic',
    'description_ka' => 'ნაზი ქათმის ფილე ნაღების სოუსში შამპინიონებით და ნიორით',
    'cooking_time' => 35,
    'difficulty' => 'easy',
    'category' => 'Горячее',
    'subcategory' => 'Курица',
    'image_url' => 'images/recipes/chicken_cream.jpg',
    'youtube_url' => 'https://www.youtube.com/embed/Y0dJ52OyvsY',
    'ingredients' => json_encode([
        'ru' => ['Куриное филе - 400 г', 'Шампиньоны - 200 г', 'Сливки 20% - 200 мл', 'Чеснок - 10 г', 'Лук - 100 г', 'Сливочное масло - 30 г', 'Соль - 5 г', 'Черный перец - 3 г', 'Петрушка - 10 г'],
        'en' => ['Chicken fillet - 400 g', 'Champignons - 200 g', 'Cream 20% - 200 ml', 'Garlic - 10 g', 'Onion - 100 g', 'Butter - 30 g', 'Salt - 5 g', 'Black pepper - 3 g', 'Parsley - 10 g'],
        'ka' => ['ქათმის ფილე - 400 გ', 'შამპინიონი - 200 გ', 'ნაღები 20% - 200 მლ', 'ნიორი - 10 გ', 'ხახვი - 100 გ', 'კარაქი - 30 გ', 'მარილი - 5 გ', 'პილპილი - 3 გ', 'ოხრახუში - 10 გ']
    ]),
    'instructions_ru' => "1. Нарежьте курицу кусочками\n2. Обжарьте на масле до золотистости\n3. Добавьте нарезанный лук и чеснок\n4. Добавьте грибы, жарьте 5 минут\n5. Влейте сливки, посолите, поперчите\n6. Тушите 10 минут\n7. Посыпьте петрушкой",
    'instructions_en' => "1. Cut chicken into pieces\n2. Fry in butter until golden\n3. Add chopped onion and garlic\n4. Add mushrooms, fry 5 min\n5. Pour cream, season\n6. Simmer 10 minutes\n7. Sprinkle with parsley",
    'instructions_ka' => "1. დაჭერით ქათამი\n2. შეწვით კარაქზე\n3. დაამატეთ ხახვი და ნიორი\n4. დაამატეთ სოკო\n5. ჩაასხით ნაღები\n6. ხარშეთ 10 წუთი\n7. მოაყარეთ ოხრახუში",
    'chef_notes_ru' => 'Для более густого соуса добавьте 1 ст.л. муки',
    'chef_notes_en' => 'For thicker sauce add 1 tbsp flour',
    'chef_notes_ka' => 'უფრო სქელი სოუსისთვის დაამატეთ 1 ს/კ ფქვილი',
    'nutrition_info' => json_encode(['calories' => 380, 'protein' => 35, 'fat' => 22, 'carbs' => 8])
],


    [
        'name_ru' => 'Лосось запеченный с лимоном и укропом',
        'name_en' => 'Baked Salmon with Lemon and Dill',
        'name_ka' => 'გამომცხვარი ორაგული ლიმონით და კამათი',
        'description_ru' => 'Нежное филе лосося запеченное с лимоном, укропом и оливковым маслом',
        'description_en' => 'Tender salmon fillet baked with lemon, dill and olive oil',
        'description_ka' => 'ნაზი ორაგულის ფილე გამომცხვარი ლიმონით, კამათი და ზეითუნის ზეთით',
        'cooking_time' => 25,
        'difficulty' => 'easy',
        'category' => 'Горячее',
        'subcategory' => 'Рыба',
        'image_url' => 'images/recipes/salmon_baked.jpg',
        'youtube_url' => 'https://www.youtube.com/embed/KHwRd2SbfkQ',
        'ingredients' => json_encode([
            'ru' => ['Лосось филе - 400 г', 'Лимон - 1 шт (80 г)', 'Укроп свежий - 15 г', 'Оливковое масло - 30 мл', 'Соль - 5 г', 'Черный перец - 3 г', 'Чеснок - 10 г'],
            'en' => ['Salmon fillet - 400 g', 'Lemon - 1 pc (80 g)', 'Fresh dill - 15 g', 'Olive oil - 30 ml', 'Salt - 5 g', 'Black pepper - 3 g', 'Garlic - 10 g'],
            'ka' => ['ორაგულის ფილე - 400 გ', 'ლიმონი - 1 ც (80 გ)', 'კამა - 15 გ', 'ზეითუნის ზეთი - 30 მლ', 'მარილი - 5 გ', 'პილპილი - 3 გ', 'ნიორი - 10 გ']
        ]),
        'instructions_ru' => "1. Разогрейте духовку до 180°C\n2. Выложите лосось на фольгу\n3. Сбрызните оливковым маслом\n4. Посолите и поперчите\n5. Выложите кружочки лимона и укроп\n6. Добавьте измельченный чеснок\n7. Заверните фольгу\n8. Запекайте 20 минут",
        'instructions_en' => "1. Preheat oven to 180°C\n2. Place salmon on foil\n3. Drizzle with olive oil\n4. Season with salt and pepper\n5. Add lemon slices and dill\n6. Add minced garlic\n7. Wrap foil\n8. Bake 20 minutes",
        'instructions_ka' => "1. გააცხელეთ ღუმელი 180°C-მდე\n2. მოათავსეთ ორაგული ფოლგაზე\n3. მოასხით ზეითუნის ზეთი\n4. მოაყარეთ მარილი და პილპილი\n5. დაამატეთ ლიმონი და კამა\n6. დაამატეთ ნიორი\n7. შეახვიეთ ფოლგა\n8. აცხვეთ 20 წუთი",
        'chef_notes_ru' => 'Не передержите - лосось должен остаться сочным внутри',
        'chef_notes_en' => 'Don\'t overcook - salmon should stay juicy inside',
        'chef_notes_ka' => 'არ გადააცხვეთ - ორაგული უნდა დარჩეს წვნიანი',
        'nutrition_info' => json_encode(['calories' => 350, 'protein' => 32, 'fat' => 22, 'carbs' => 3])
    ],

    [
        'name_ru' => 'Креветки в чесночно-сливочном соусе',
        'name_en' => 'Shrimp in Garlic Cream Sauce',
        'name_ka' => 'კრევეტები ნივრის ნაღების სოუსში',
        'description_ru' => 'Королевские креветки в нежном сливочном соусе с чесноком и петрушкой',
        'description_en' => 'King prawns in delicate creamy sauce with garlic and parsley',
        'description_ka' => 'სამეფო კრევეტები ნაზ ნაღების სოუსში ნიორით და ოხრახუშით',
        'cooking_time' => 20,
        'difficulty' => 'easy',
        'category' => 'Горячее',
        'subcategory' => 'Морепродукты',
        'image_url' => 'images/recipes/shrimp_garlic.jpg',
        'youtube_url' => 'https://www.youtube.com/embed/qP37kMlYp_g',
        'ingredients' => json_encode([
            'ru' => ['Креветки очищенные - 300 г', 'Чеснок - 15 г', 'Сливки 33% - 150 мл', 'Сливочное масло - 30 г', 'Петрушка - 10 г', 'Соль - 3 г', 'Черный перец - 2 г', 'Лимон - 30 г'],
            'en' => ['Peeled shrimp - 300 g', 'Garlic - 15 g', 'Cream 33% - 150 ml', 'Butter - 30 g', 'Parsley - 10 g', 'Salt - 3 g', 'Black pepper - 2 g', 'Lemon - 30 g'],
            'ka' => ['გაწმენდილი კრევეტები - 300 გ', 'ნიორი - 15 გ', 'ნაღები 33% - 150 მლ', 'კარაქი - 30 გ', 'ოხრახუში - 10 გ', 'მარილი - 3 გ', 'პილპილი - 2 გ', 'ლიმონი - 30 გ']
        ]),
        'instructions_ru' => "1. Растопите масло на сковороде\n2. Обжарьте измельченный чеснок 1 минуту\n3. Добавьте креветки, жарьте 3 минуты\n4. Влейте сливки\n5. Посолите и поперчите\n6. Тушите 5 минут\n7. Посыпьте петрушкой\n8. Сбрызните лимонным соком",
        'instructions_en' => "1. Melt butter in pan\n2. Fry minced garlic 1 minute\n3. Add shrimp, cook 3 minutes\n4. Pour cream\n5. Season with salt and pepper\n6. Simmer 5 minutes\n7. Sprinkle with parsley\n8. Drizzle with lemon juice",
        'instructions_ka' => "1. გაადნეთ კარაქი\n2. შეწვით ნიორი 1 წუთი\n3. დაამატეთ კრევეტები\n4. ჩაასხით ნაღები\n5. მოაყარეთ მარილი და პილპილი\n6. ხარშეთ 5 წუთი\n7. მოაყარეთ ოხრახუში\n8. მოასხით ლიმონის წვენი",
        'chef_notes_ru' => 'Не пережарьте креветки - они станут резиновыми',
        'chef_notes_en' => 'Don\'t overcook shrimp - they become rubbery',
        'chef_notes_ka' => 'არ გადაწვათ კრევეტები - გახდება რეზინისებრი',
        'nutrition_info' => json_encode(['calories' => 320, 'protein' => 28, 'fat' => 20, 'carbs' => 4])
    ],


    [
        'name_ru' => 'Плов с бараниной',
        'name_en' => 'Lamb Pilaf',
        'name_ka' => 'ცხვრის ფლავი',
        'description_ru' => 'Ароматный узбекский плов с бараниной, морковью и специями',
        'description_en' => 'Aromatic Uzbek pilaf with lamb, carrots and spices',
        'description_ka' => 'არომატული უზბეკური ფლავი ცხვრის ხორცით, სტაფილოთი და სანელებლებით',
        'cooking_time' => 90,
        'difficulty' => 'medium',
        'category' => 'Горячее',
        'subcategory' => 'Мясо',
        'image_url' => 'images/recipes/pilaf.jpg',
        'youtube_url' => 'https://www.youtube.com/embed/rllQsUw1hFQ',
        'ingredients' => json_encode([
            'ru' => ['Баранина - 500 г', 'Рис - 400 г', 'Морковь - 300 г', 'Лук - 200 г', 'Чеснок - 30 г', 'Растительное масло - 80 мл', 'Соль - 10 г', 'Черный перец - 5 г', 'Тмин - 5 г', 'Барбарис - 10 г'],
            'en' => ['Lamb - 500 g', 'Rice - 400 g', 'Carrots - 300 g', 'Onions - 200 g', 'Garlic - 30 g', 'Vegetable oil - 80 ml', 'Salt - 10 g', 'Black pepper - 5 g', 'Cumin - 5 g', 'Barberry - 10 g'],
            'ka' => ['ცხვრის ხორცი - 500 გ', 'ბრინჯი - 400 გ', 'სტაფილო - 300 გ', 'ხახვი - 200 გ', 'ნიორი - 30 გ', 'მცენარეული ზეთი - 80 მლ', 'მარილი - 10 გ', 'პილპილი - 5 გ', 'კვლიავი - 5 გ']
        ]),
        'instructions_ru' => "1. Нарежьте мясо кубиками\n2. Обжарьте лук до золотистости\n3. Добавьте мясо, жарьте 10 минут\n4. Добавьте морковь соломкой\n5. Залейте водой, варите 30 минут\n6. Добавьте рис, специи\n7. Воткните головку чеснока\n8. Готовьте на медленном огне 25 минут\n9. Перемешайте перед подачей",
        'instructions_en' => "1. Cut meat into cubes\n2. Fry onion until golden\n3. Add meat, cook 10 min\n4. Add carrot strips\n5. Cover with water, cook 30 min\n6. Add rice and spices\n7. Insert whole garlic\n8. Cook on low heat 25 min\n9. Stir before serving",
        'instructions_ka' => "1. დაჭერით ხორცი\n2. შეწვით ხახვი\n3. დაამატეთ ხორცი\n4. დაამატეთ სტაფილო\n5. დაასხით წყალი\n6. დაამატეთ ბრინჯი\n7. ჩააჭედეთ ნიორი\n8. ხარშეთ 25 წუთი\n9. აურიეთ",
        'chef_notes_ru' => 'Рис не перемешивайте во время готовки - иначе будет каша',
        'chef_notes_en' => 'Don\'t stir rice while cooking - or it becomes porridge',
        'chef_notes_ka' => 'არ მოურიოთ ბრინჯი ხარშვისას',
        'nutrition_info' => json_encode(['calories' => 580, 'protein' => 32, 'fat' => 28, 'carbs' => 55])
    ],

    [
        'name_ru' => 'Свинина запеченная с картофелем',
        'name_en' => 'Baked Pork with Potatoes',
        'name_ka' => 'გამომცხვარი ღორის ხორცი კარტოფილით',
        'description_ru' => 'Сочная свинина запеченная с картофелем, луком и специями',
        'description_en' => 'Juicy pork baked with potatoes, onions and spices',
        'description_ka' => 'წვნიანი ღორის ხორცი გამომცხვარი კარტოფილით, ხახვით და სანელებლებით',
        'cooking_time' => 75,
        'difficulty' => 'easy',
        'category' => 'Горячее',
        'subcategory' => 'Мясо',
        'image_url' => 'images/recipes/pork_potato.jpg',
        'youtube_url' => 'https://www.youtube.com/embed/X4SZWFoAAfc',
        'ingredients' => json_encode([
            'ru' => ['Свинина - 500 г', 'Картофель - 600 г', 'Лук - 150 г', 'Чеснок - 15 г', 'Майонез - 50 г', 'Соль - 8 г', 'Черный перец - 4 г', 'Паприка - 5 г', 'Растительное масло - 30 мл'],
            'en' => ['Pork - 500 g', 'Potatoes - 600 g', 'Onion - 150 g', 'Garlic - 15 g', 'Mayonnaise - 50 g', 'Salt - 8 g', 'Black pepper - 4 g', 'Paprika - 5 g', 'Vegetable oil - 30 ml'],
            'ka' => ['ღორის ხორცი - 500 გ', 'კარტოფილი - 600 გ', 'ხახვი - 150 გ', 'ნიორი - 15 გ', 'მაიონეზი - 50 გ', 'მარილი - 8 გ', 'პილპილი - 4 გ', 'პაპრიკა - 5 გ', 'ზეთი - 30 მლ']
        ]),
        'instructions_ru' => "1. Нарежьте мясо кусками\n2. Картофель нарежьте дольками\n3. Лук нарежьте полукольцами\n4. Смешайте майонез со специями\n5. Смажьте мясо и овощи соусом\n6. Выложите в форму\n7. Запекайте при 180°C 60 минут\n8. Проверьте готовность картофеля",
        'instructions_en' => "1. Cut meat into pieces\n2. Cut potatoes into wedges\n3. Slice onion\n4. Mix mayonnaise with spices\n5. Coat meat and vegetables\n6. Place in baking dish\n7. Bake at 180°C for 60 min\n8. Check potato doneness",
        'instructions_ka' => "1. დაჭერით ხორცი\n2. დაჭერით კარტოფილი\n3. დაჭერით ხახვი\n4. აურიეთ მაიონეზი სანელებლებთან\n5. წაუსვით ხორცს\n6. მოათავსეთ ფორმაში\n7. აცხვეთ 180°C 60 წუთი",
        'chef_notes_ru' => 'Для хрустящей корочки - откройте фольгу за 15 минут до готовности',
        'chef_notes_en' => 'For crispy crust - open foil 15 minutes before done',
        'chef_notes_ka' => 'ხრაშუნა ქერქისთვის - გახსენით ფოლგა 15 წუთით ადრე',
        'nutrition_info' => json_encode(['calories' => 520, 'protein' => 30, 'fat' => 32, 'carbs' => 35])
    ],

    [
        'name_ru' => 'Паста с курицей в сливочном соусе',
        'name_en' => 'Chicken Pasta in Cream Sauce',
        'name_ka' => 'პასტა ქათმით ნაღების სოუსში',
        'description_ru' => 'Макароны с куриным филе в нежном сливочном соусе с сыром',
        'description_en' => 'Pasta with chicken fillet in delicate cream sauce with cheese',
        'description_ka' => 'მაკარონი ქათმის ფილეთი ნაზ ნაღების სოუსში ყველით',
        'cooking_time' => 25,
        'difficulty' => 'easy',
        'category' => 'Паста',
        'subcategory' => 'Итальянская',
        'image_url' => 'images/recipes/chicken_pasta.jpg',
        'youtube_url' => 'https://www.youtube.com/embed/hblIsx6K4UI',
        'ingredients' => json_encode([
            'ru' => ['Макароны - 300 г', 'Куриное филе - 250 г', 'Сливки 20% - 200 мл', 'Сыр твердый - 80 г', 'Чеснок - 10 г', 'Сливочное масло - 30 г', 'Соль - 5 г', 'Черный перец - 3 г', 'Базилик сушеный - 3 г'],
            'en' => ['Pasta - 300 g', 'Chicken fillet - 250 g', 'Cream 20% - 200 ml', 'Hard cheese - 80 g', 'Garlic - 10 g', 'Butter - 30 g', 'Salt - 5 g', 'Black pepper - 3 g', 'Dried basil - 3 g'],
            'ka' => ['მაკარონი - 300 გ', 'ქათმის ფილე - 250 გ', 'ნაღები 20% - 200 მლ', 'ყველი - 80 გ', 'ნიორი - 10 გ', 'კარაქი - 30 გ', 'მარილი - 5 გ', 'პილპილი - 3 გ', 'რეჰანი - 3 გ']
        ]),
        'instructions_ru' => "1. Отварите макароны\n2. Нарежьте курицу кубиками\n3. Обжарьте курицу на масле 7 минут\n4. Добавьте чеснок\n5. Влейте сливки\n6. Добавьте тертый сыр\n7. Приправьте специями\n8. Смешайте с пастой",
        'instructions_en' => "1. Cook pasta\n2. Dice chicken\n3. Fry chicken in butter 7 min\n4. Add garlic\n5. Pour cream\n6. Add grated cheese\n7. Season with spices\n8. Mix with pasta",
        'instructions_ka' => "1. მოხარშეთ მაკარონი\n2. დაჭერით ქათამი\n3. შეწვით კარაქზე\n4. დაამატეთ ნიორი\n5. ჩაასხით ნაღები\n6. დაამატეთ ყველი\n7. შეაზავეთ\n8. აურიეთ პასტასთან",
        'chef_notes_ru' => 'Сохраните немного воды от пасты - она сделает соус более нежным',
        'chef_notes_en' => 'Save some pasta water - it makes sauce creamier',
        'chef_notes_ka' => 'შეინახეთ ცოტა პასტის წყალი - სოუსი უფრო ნაზი გახდება',
        'nutrition_info' => json_encode(['calories' => 480, 'protein' => 32, 'fat' => 22, 'carbs' => 45])
    ],

    [
        'name_ru' => 'Пышный омлет с овощами и сыром',
        'name_en' => 'Fluffy Omelette with Vegetables and Cheese',
        'name_ka' => 'ფაფუკი ომლეტი ბოსტნეულით და ყველით',
        'description_ru' => 'Воздушный омлет с помидорами, перцем и расплавленным сыром',
        'description_en' => 'Airy omelette with tomatoes, peppers and melted cheese',
        'description_ka' => 'ჰაეროვანი ომლეტი პომიდვრებით, წიწაკით და გამდნარი ყველით',
        'cooking_time' => 15,
        'difficulty' => 'easy',
        'category' => 'Завтраки',
        'subcategory' => 'Горячее',
        'image_url' => 'images/recipes/omelette.jpg',
        'youtube_url' => 'https://www.youtube.com/embed/OAE6nD3qPTw',
        'ingredients' => json_encode([
            'ru' => ['Яйца - 3 шт', 'Молоко - 50 мл', 'Помидор - 100 г', 'Перец болгарский - 80 г', 'Сыр - 60 г', 'Сливочное масло - 20 г', 'Соль - 3 г', 'Черный перец - 2 г', 'Укроп - 5 г'],
            'en' => ['Eggs - 3 pcs', 'Milk - 50 ml', 'Tomato - 100 g', 'Bell pepper - 80 g', 'Cheese - 60 g', 'Butter - 20 g', 'Salt - 3 g', 'Black pepper - 2 g', 'Dill - 5 g'],
            'ka' => ['კვერცხი - 3 ც', 'რძე - 50 მლ', 'პომიდორი - 100 გ', 'წიწაკა - 80 გ', 'ყველი - 60 გ', 'კარაქი - 20 გ', 'მარილი - 3 გ', 'პილპილი - 2 გ', 'კამა - 5 გ']
        ]),
        'instructions_ru' => "1. Взбейте яйца с молоком\n2. Нарежьте овощи\n3. Растопите масло на сковороде\n4. Обжарьте овощи 3 минуты\n5. Залейте яичной смесью\n6. Посыпьте тертым сыром\n7. Готовьте под крышкой 7 минут\n8. Посыпьте укропом",
        'instructions_en' => "1. Beat eggs with milk\n2. Chop vegetables\n3. Melt butter in pan\n4. Fry vegetables 3 min\n5. Pour egg mixture\n6. Sprinkle with cheese\n7. Cook covered 7 min\n8. Garnish with dill",
        'instructions_ka' => "1. ათქვიფეთ კვერცხი რძით\n2. დაჭერით ბოსტნეული\n3. გაადნეთ კარაქი\n4. შეწვით ბოსტნეული\n5. დაასხით კვერცხი\n6. მოაყარეთ ყველი\n7. ხარშეთ თავდახურული\n8. მოაყარეთ კამა",
        'chef_notes_ru' => 'Для пышности - добавьте щепотку разрыхлителя',
        'chef_notes_en' => 'For extra fluffiness - add a pinch of baking powder',
        'chef_notes_ka' => 'ფაფუკობისთვის - დაამატეთ ცოტა გამაფხვიერებელი',
        'nutrition_info' => json_encode(['calories' => 320, 'protein' => 22, 'fat' => 24, 'carbs' => 6])
    ],

    [
        'name_ru' => 'Рис с овощами по-азиатски',
        'name_en' => 'Asian-style Rice with Vegetables',
        'name_ka' => 'აზიური სტილის ბრინჯი ბოსტნეულით',
        'description_ru' => 'Ароматный рис с овощами, соевым соусом и яйцом',
        'description_en' => 'Aromatic rice with vegetables, soy sauce and egg',
        'description_ka' => 'არომატული ბრინჯი ბოსტნეულით, სოიოს სოუსით და კვერცხით',
        'cooking_time' => 25,
        'difficulty' => 'easy',
        'category' => 'Гарниры',
        'subcategory' => 'Рис',
        'image_url' => 'images/recipes/rice_veg.jpg',
        'youtube_url' => 'https://www.youtube.com/embed/UXofbdG5x68',
        'ingredients' => json_encode([
            'ru' => ['Рис - 300 г', 'Морковь - 100 г', 'Лук - 100 г', 'Перец болгарский - 100 г', 'Чеснок - 10 г', 'Яйца - 2 шт', 'Соевый соус - 30 мл', 'Растительное масло - 30 мл', 'Зеленый лук - 10 г'],
            'en' => ['Rice - 300 g', 'Carrot - 100 g', 'Onion - 100 g', 'Bell pepper - 100 g', 'Garlic - 10 g', 'Eggs - 2 pcs', 'Soy sauce - 30 ml', 'Vegetable oil - 30 ml', 'Green onion - 10 g'],
            'ka' => ['ბრინჯი - 300 გ', 'სტაფილო - 100 გ', 'ხახვი - 100 გ', 'წიწაკა - 100 გ', 'ნიორი - 10 გ', 'კვერცხი - 2 ც', 'სოიოს სოუსი - 30 მლ', 'ზეთი - 30 მლ', 'მწვანე ხახვი - 10 გ']
        ]),
        'instructions_ru' => "1. Отварите рис\n2. Обжарьте лук и чеснок\n3. Добавьте морковь и перец\n4. Влейте взбитые яйца\n5. Добавьте рис\n6. Влейте соевый соус\n7. Перемешайте и прогрейте\n8. Посыпьте зеленым луком",
        'instructions_en' => "1. Cook rice\n2. Fry onion and garlic\n3. Add carrot and pepper\n4. Pour beaten eggs\n5. Add rice\n6. Add soy sauce\n7. Stir and heat through\n8. Top with green onion",
        'instructions_ka' => "1. მოხარშეთ ბრინჯი\n2. შეწვით ხახვი და ნიორი\n3. დაამატეთ სტაფილო\n4. ჩაასხით კვერცხი\n5. დაამატეთ ბრინჯი\n6. დაასხით სოიოს სოუსი\n7. აურიეთ\n8. მოაყარეთ მწვანე ხახვი",
        'chef_notes_ru' => 'Используйте вчерашний рис - он лучше подходит для жарки',
        'chef_notes_en' => 'Use day-old rice - it\'s better for frying',
        'chef_notes_ka' => 'გამოიყენეთ გუშინდელი ბრინჯი - უკეთესია შესაწვავად',
        'nutrition_info' => json_encode(['calories' => 380, 'protein' => 12, 'fat' => 14, 'carbs' => 55])
    ],


    [
        'name_ru' => 'Греческий салат с фетой и оливками',
        'name_en' => 'Greek Salad with Feta and Olives',
        'name_ka' => 'ბერძნული სალათი ფეტათი და ზეთისხილით',
        'description_ru' => 'Классический греческий салат со свежими овощами, сыром фета и оливками',
        'description_en' => 'Classic Greek salad with fresh vegetables, feta cheese and olives',
        'description_ka' => 'კლასიკური ბერძნული სალათი ახალი ბოსტნეულით, ფეტათი და ზეთისხილით',
        'cooking_time' => 15,
        'difficulty' => 'easy',
        'category' => 'Салаты',
        'subcategory' => 'Овощные',
        'image_url' => 'images/recipes/greek_salad.jpg',
        'youtube_url' => 'https://www.youtube.com/embed/dDhOpHcAJGo',
        'ingredients' => json_encode([
            'ru' => ['Помидор - 200 г', 'Огурец - 150 г', 'Перец болгарский - 100 г', 'Лук красный - 50 г', 'Оливки - 80 г', 'Сыр фета - 150 г', 'Оливковое масло - 30 мл', 'Соль - 3 г', 'Орегано - 2 г'],
            'en' => ['Tomato - 200 g', 'Cucumber - 150 g', 'Bell pepper - 100 g', 'Red onion - 50 g', 'Olives - 80 g', 'Feta cheese - 150 g', 'Olive oil - 30 ml', 'Salt - 3 g', 'Oregano - 2 g'],
            'ka' => ['პომიდორი - 200 გ', 'კიტრი - 150 გ', 'წიწაკა - 100 გ', 'წითელი ხახვი - 50 გ', 'ზეთისხილი - 80 გ', 'ფეტა - 150 გ', 'ზეითუნის ზეთი - 30 მლ', 'მარილი - 3 გ', 'ორეგანო - 2 გ']
        ]),
        'instructions_ru' => "1. Нарежьте помидоры и огурцы крупно\n2. Перец нарежьте соломкой\n3. Лук нарежьте полукольцами\n4. Добавьте оливки\n5. Выложите фету кусочками\n6. Заправьте оливковым маслом\n7. Посыпьте орегано",
        'instructions_en' => "1. Cut tomatoes and cucumbers\n2. Slice pepper into strips\n3. Cut onion into rings\n4. Add olives\n5. Add feta pieces\n6. Drizzle with olive oil\n7. Sprinkle oregano",
        'instructions_ka' => "1. დაჭერით პომიდორი და კიტრი\n2. დაჭერით წიწაკა\n3. დაჭერით ხახვი\n4. დაამატეთ ზეთისხილი\n5. დაამატეთ ფეტა\n6. მოასხით ზეთი\n7. მოაყარეთ ორეგანო",
        'chef_notes_ru' => 'Не перемешивайте сильно - фета должна остаться кусочками',
        'chef_notes_en' => 'Don\'t mix too much - feta should stay in pieces',
        'chef_notes_ka' => 'ზედმეტად არ მოურიოთ - ფეტა უნდა დარჩეს ნაჭრებად',
        'nutrition_info' => json_encode(['calories' => 280, 'protein' => 12, 'fat' => 22, 'carbs' => 10])
    ],


    [
        'name_ru' => 'Шарлотка с яблоками и корицей',
        'name_en' => 'Apple Charlotte with Cinnamon',
        'name_ka' => 'ვაშლის შარლოტკა დარიჩინით',
        'description_ru' => 'Нежный яблочный пирог с корицей - классика домашней выпечки',
        'description_en' => 'Delicate apple pie with cinnamon - classic homemade baking',
        'description_ka' => 'ნაზი ვაშლის ღვეზელი დარიჩინით - კლასიკური სახლის ცომეული',
        'cooking_time' => 50,
        'difficulty' => 'easy',
        'category' => 'Десерты',
        'subcategory' => 'Пироги',
        'image_url' => 'images/recipes/charlotte.jpg',
        'youtube_url' => 'https://www.youtube.com/embed/0fxlTZQDII8',
        'ingredients' => json_encode([
            'ru' => ['Яблоки - 500 г', 'Яйца - 3 шт', 'Сахар - 200 г', 'Мука - 200 г', 'Корица - 5 г', 'Разрыхлитель - 5 г', 'Сливочное масло - 20 г'],
            'en' => ['Apples - 500 g', 'Eggs - 3 pcs', 'Sugar - 200 g', 'Flour - 200 g', 'Cinnamon - 5 g', 'Baking powder - 5 g', 'Butter - 20 g'],
            'ka' => ['ვაშლი - 500 გ', 'კვერცხი - 3 ც', 'შაქარი - 200 გ', 'ფქვილი - 200 გ', 'დარიჩინი - 5 გ', 'გამაფხვიერებელი - 5 გ', 'კარაქი - 20 გ']
        ]),
        'instructions_ru' => "1. Очистите яблоки и нарежьте дольками\n2. Взбейте яйца с сахаром до пены\n3. Добавьте муку и разрыхлитель\n4. Смажьте форму маслом\n5. Выложите яблоки\n6. Залейте тестом\n7. Посыпьте корицей\n8. Выпекайте при 180°C 35 минут",
        'instructions_en' => "1. Peel and slice apples\n2. Beat eggs with sugar\n3. Add flour and baking powder\n4. Grease pan with butter\n5. Place apples\n6. Pour batter\n7. Sprinkle cinnamon\n8. Bake at 180°C 35 min",
        'instructions_ka' => "1. გაასუფთავეთ ვაშლი\n2. ათქვიფეთ კვერცხი შაქართან\n3. დაამატეთ ფქვილი\n4. წაუსვით ფორმას კარაქი\n5. მოათავსეთ ვაშლი\n6. დაასხით ცომი\n7. მოაყარეთ დარიჩინი\n8. აცხვეთ 180°C 35 წუთი",
        'chef_notes_ru' => 'Яблоки должны быть кисло-сладкими для идеального вкуса',
        'chef_notes_en' => 'Use sweet-sour apples for perfect taste',
        'chef_notes_ka' => 'გამოიყენეთ ტკბილ-მჟავე ვაშლი იდეალური გემოსთვის',
        'nutrition_info' => json_encode(['calories' => 280, 'protein' => 6, 'fat' => 8, 'carbs' => 48])
    ]
];
    
     $stmt = $db->prepare("
        INSERT INTO premium_recipes (
            name_ru, name_en, name_ka,
            description_ru, description_en, description_ka,
            cooking_time, difficulty, category, subcategory,
            image_url, youtube_url, ingredients,
            instructions_ru, instructions_en, instructions_ka,
            chef_notes_ru, chef_notes_en, chef_notes_ka,
            nutrition_info
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    foreach ($premiumRecipes as $recipe) {
        $stmt->execute([
            $recipe['name_ru'], $recipe['name_en'], $recipe['name_ka'],
            $recipe['description_ru'], $recipe['description_en'], $recipe['description_ka'],
            $recipe['cooking_time'], $recipe['difficulty'], $recipe['category'], $recipe['subcategory'],
            $recipe['image_url'], $recipe['youtube_url'] ?? '', // ДОБАВИТЬ
            $recipe['ingredients'],
            $recipe['instructions_ru'], $recipe['instructions_en'], $recipe['instructions_ka'],
            $recipe['chef_notes_ru'], $recipe['chef_notes_en'], $recipe['chef_notes_ka'],
            $recipe['nutrition_info']
        ]);
    }
}
?>