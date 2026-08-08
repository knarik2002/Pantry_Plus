<?php
require_once '../config.php';
require_once '../Database.php';
require_once '../User.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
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
    echo json_encode(['success' => false, 'message' => 'error']);
    exit;
}

$userId = $auth['user']['id'];
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// Обработка запросов
if ($method === 'GET' && $action === 'categories') {
    getCategories();
} elseif ($method === 'GET' && $action === 'category_products') {
    getCategoryProducts();
} elseif ($method === 'GET') {
    getProducts($userId);
} elseif ($method === 'POST') {
    addProduct($userId);
} elseif ($method === 'DELETE') {
    deleteProduct($userId);
} else {
    echo json_encode(['success' => false, 'message' => 'error']);
}


function getCategories() {
    global $db;
    
    $lang = $_GET['lang'] ?? $_SESSION['lang'] ?? 'ru';
    $nameField = "name_" . $lang;
    
    $sql = "SELECT id, {$nameField} as name, icon, sort_order 
            FROM product_categories 
            WHERE parent_id IS NULL 
            ORDER BY sort_order";
    
    $categories = $db->fetchAll($sql);
    
    echo json_encode(['success' => true, 'categories' => $categories], JSON_UNESCAPED_UNICODE);
}


function getCategoryProducts() {
    global $db;
    
    $categoryId = intval($_GET['category_id'] ?? 0);
    $lang = $_GET['lang'] ?? 'ru';
    
    if (!$categoryId) {
        echo json_encode(['success' => false, 'products' => []]);
        return;
    }
    
   $productsMap = [
    1 => [
        'ru' => [
            ['name' => 'Яблоко', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Банан', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Апельсин', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Груша', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Клубника', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Виноград', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Лимон', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Киви', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Мандарин', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Персик', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Ананас', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Манго', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Арбуз', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Дыня', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Слива', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Гранат', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Хурма', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Авокадо', 'icon' => '', 'defaultUnit' => 'шт'],
        ],
        'en' => [
            ['name' => 'Apple', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Banana', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Orange', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Pear', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Strawberry', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Grapes', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Lemon', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Kiwi', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Mandarin', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Peach', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Pineapple', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Mango', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Watermelon', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Melon', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Plum', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Pomegranate', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Persimmon', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Avocado', 'icon' => '', 'defaultUnit' => 'pcs'],
        ],
        'ka' => [
            ['name' => 'ვაშლი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'ბანანი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'ფორთოხალი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'მსხალი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'მარწყვი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ყურძენი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ლიმონი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'კივი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'მანდარინი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'ატამი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'ანანასი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'მანგო', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'საზამთრო', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ნესვი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ქლიავი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ბროწეული', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'ხურმა', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ავოკადო', 'icon' => '', 'defaultUnit' => 'ც'],
        ]
    ],
    2 => [
        'ru' => [
            ['name' => 'Помидор', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Огурец', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Лук', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Картофель', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Морковь', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Перец болгарский', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Чеснок', 'icon' => '', 'defaultUnit' => 'головка'],
            ['name' => 'Капуста', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Брокколи', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Кабачок', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Баклажан', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Свекла', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Редис', 'icon' => '', 'defaultUnit' => 'пучок'],
            ['name' => 'Сельдерей', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Шпинат', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Тыква', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Кукуруза', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Зелень', 'icon' => '', 'defaultUnit' => 'пучок'],
        ],
        'en' => [
            ['name' => 'Tomato', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Cucumber', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Onion', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Potato', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Carrot', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Bell Pepper', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Garlic', 'icon' => '', 'defaultUnit' => 'head'],
            ['name' => 'Cabbage', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Broccoli', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Zucchini', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Eggplant', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Beetroot', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Radish', 'icon' => '', 'defaultUnit' => 'bunch'],
            ['name' => 'Celery', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Spinach', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Pumpkin', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Corn', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Herbs', 'icon' => '', 'defaultUnit' => 'bunch'],
        ],
        'ka' => [
            ['name' => 'პომიდორი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'კიტრი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'ხახვი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'კარტოფილი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'სტაფილო', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ბულგარული წიწაკა', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'ნიორი', 'icon' => '', 'defaultUnit' => 'თავი'],
            ['name' => 'კომბოსტო', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ბროკოლი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'ყაბაყი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'ბადრიჯანი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'ჭარხალი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ბოლოკი', 'icon' => '', 'defaultUnit' => 'კონა'],
            ['name' => 'ნიახური', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'ისპანახი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'გოგრა', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'სიმინდი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'მწვანილი', 'icon' => '', 'defaultUnit' => 'კონა'],
        ]
    ],

    3 => [
        'ru' => [
            ['name' => 'Курица', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Говядина', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Свинина', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Баранина', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Индейка', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Фарш', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Колбаса', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Сосиски', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Бекон', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Ветчина', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Куриное филе', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Куриные крылья', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Стейк', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Шашлык', 'icon' => '', 'defaultUnit' => 'кг'],
        ],
        'en' => [
            ['name' => 'Chicken', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Beef', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Pork', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Lamb', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Turkey', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Minced Meat', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Sausage', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Sausages', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Bacon', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Ham', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Chicken Fillet', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Chicken Wings', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Steak', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Kebab Meat', 'icon' => '', 'defaultUnit' => 'kg'],
        ],
        'ka' => [
            ['name' => 'ქათამი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ძროხის ხორცი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ღორის ხორცი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ცხვრის ხორცი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ინდაური', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ფარში', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ძეხვი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'სოსისები', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'ბეკონი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'შაშხი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ქათმის ფილე', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ქათმის ფრთები', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'სტეიკი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'მწვადის ხორცი', 'icon' => '', 'defaultUnit' => 'კგ'],
        ]
    ],

    4 => [
        'ru' => [
            ['name' => 'Лосось', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Тунец', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Скумбрия', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Сельдь', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Форель', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Треска', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Креветки', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Кальмары', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Мидии', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Краб', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Крабовые палочки', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Рыбное филе', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Икра красная', 'icon' => '', 'defaultUnit' => 'банка'],
        ],
        'en' => [
            ['name' => 'Salmon', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Tuna', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Mackerel', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Herring', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Trout', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Cod', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Shrimp', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Squid', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Mussels', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Crab', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Crab Sticks', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Fish Fillet', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Red Caviar', 'icon' => '', 'defaultUnit' => 'can'],
        ],
        'ka' => [
            ['name' => 'ორაგული', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'თინუსი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'სკუმბრია', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ქაშაყი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'კალმახი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ვირთევზა', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'კრევეტები', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'კალმარი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'მიდიები', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'კრაბი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'კრაბის ჩხირები', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'თევზის ფილე', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'წითელი ხიზილალა', 'icon' => '', 'defaultUnit' => 'ქილა'],
        ]
    ],
    5 => [
        'ru' => [
            ['name' => 'Молоко', 'icon' => '', 'defaultUnit' => 'л'],
            ['name' => 'Сыр', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Йогурт', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Сметана', 'icon' => '', 'defaultUnit' => 'г'],
            ['name' => 'Творог', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Яйца', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Масло сливочное', 'icon' => '', 'defaultUnit' => 'г'],
            ['name' => 'Кефир', 'icon' => '', 'defaultUnit' => 'л'],
            ['name' => 'Сливки', 'icon' => '', 'defaultUnit' => 'мл'],
            ['name' => 'Ряженка', 'icon' => '', 'defaultUnit' => 'л'],
            ['name' => 'Простокваша', 'icon' => '', 'defaultUnit' => 'л'],
            ['name' => 'Сыр плавленый', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Сыр творожный', 'icon' => '', 'defaultUnit' => 'г'],
            ['name' => 'Масло топленое', 'icon' => '', 'defaultUnit' => 'г'],
        ],
        'en' => [
            ['name' => 'Milk', 'icon' => '', 'defaultUnit' => 'L'],
            ['name' => 'Cheese', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Yogurt', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Sour Cream', 'icon' => '', 'defaultUnit' => 'g'],
            ['name' => 'Cottage Cheese', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Eggs', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Butter', 'icon' => '', 'defaultUnit' => 'g'],
            ['name' => 'Kefir', 'icon' => '', 'defaultUnit' => 'L'],
            ['name' => 'Cream', 'icon' => '', 'defaultUnit' => 'ml'],
            ['name' => 'Ryazhenka', 'icon' => '', 'defaultUnit' => 'L'],
            ['name' => 'Sour Milk', 'icon' => '', 'defaultUnit' => 'L'],
            ['name' => 'Processed Cheese', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Cream Cheese', 'icon' => '', 'defaultUnit' => 'g'],
            ['name' => 'Ghee', 'icon' => '', 'defaultUnit' => 'g'],
        ],
        'ka' => [
            ['name' => 'რძე', 'icon' => '', 'defaultUnit' => 'ლ'],
            ['name' => 'ყველი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'იოგურტი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'არაჟანი', 'icon' => '', 'defaultUnit' => 'გ'],
            ['name' => 'ხაჭო', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'კვერცხი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'კარაქი', 'icon' => '', 'defaultUnit' => 'გ'],
            ['name' => 'კეფირი', 'icon' => '', 'defaultUnit' => 'ლ'],
            ['name' => 'ნაღები', 'icon' => '', 'defaultUnit' => 'მლ'],
            ['name' => 'რიაჟენკა', 'icon' => '', 'defaultUnit' => 'ლ'],
            ['name' => 'მაწონი', 'icon' => '', 'defaultUnit' => 'ლ'],
            ['name' => 'გადამუშავებული ყველი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'კრემის ყველი', 'icon' => '', 'defaultUnit' => 'გ'],
            ['name' => 'ერბო', 'icon' => '', 'defaultUnit' => 'გ'],
        ]
    ],
    6 => [
        'ru' => [
            ['name' => 'Рис', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Макароны', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Гречка', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Мука', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Сахар', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Соль', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Масло растительное', 'icon' => '', 'defaultUnit' => 'л'],
            ['name' => 'Хлеб', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Овсянка', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Манка', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Пшено', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Чечевица', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Горох', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Фасоль', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Крахмал', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Разрыхлитель', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Дрожжи', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Желатин', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Какао', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Шоколад', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Орехи грецкие', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Миндаль', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Изюм', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Мед', 'icon' => '', 'defaultUnit' => 'г'],
            ['name' => 'Варенье', 'icon' => '', 'defaultUnit' => 'банка'],
        ],
        'en' => [
            ['name' => 'Rice', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Pasta', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Buckwheat', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Flour', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Sugar', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Salt', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Vegetable Oil', 'icon' => '', 'defaultUnit' => 'L'],
            ['name' => 'Bread', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Oatmeal', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Semolina', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Millet', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Lentils', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Peas', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Beans', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Starch', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Baking Powder', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Yeast', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Gelatin', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Cocoa', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Chocolate', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Walnuts', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Almonds', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Raisins', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Honey', 'icon' => '', 'defaultUnit' => 'g'],
            ['name' => 'Jam', 'icon' => '', 'defaultUnit' => 'can'],
        ],
        'ka' => [
            ['name' => 'ბრინჯი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'მაკარონი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'წიწიბურა', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ფქვილი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'შაქარი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'მარილი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'მცენარეული ზეთი', 'icon' => '', 'defaultUnit' => 'ლ'],
            ['name' => 'პური', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'შვრია', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'სემოლინა', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ფეტვი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ოსპი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ბარდა', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ლობიო', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'სახამებელი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'გამაფხვიერებელი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'საფუარი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'ჟელატინი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'კაკაო', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'შოკოლადი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'ნიგოზი', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ნუში', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'ქიშმიში', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'თაფლი', 'icon' => '', 'defaultUnit' => 'გ'],
            ['name' => 'მურაბა', 'icon' => '', 'defaultUnit' => 'ქილა'],
        ]
    ],

    7 => [
        'ru' => [
            ['name' => 'Вода', 'icon' => '', 'defaultUnit' => 'л'],
            ['name' => 'Сок апельсиновый', 'icon' => '', 'defaultUnit' => 'л'],
            ['name' => 'Сок яблочный', 'icon' => '', 'defaultUnit' => 'л'],
            ['name' => 'Газировка', 'icon' => '', 'defaultUnit' => 'л'],
            ['name' => 'Чай черный', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Чай зеленый', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Кофе растворимый', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Кофе зерновой', 'icon' => '', 'defaultUnit' => 'кг'],
            ['name' => 'Какао напиток', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Квас', 'icon' => '', 'defaultUnit' => 'л'],
            ['name' => 'Компот', 'icon' => '', 'defaultUnit' => 'л'],
            ['name' => 'Лимонад', 'icon' => '', 'defaultUnit' => 'л'],
            ['name' => 'Энергетик', 'icon' => '', 'defaultUnit' => 'шт'],
        ],
        'en' => [
            ['name' => 'Water', 'icon' => '', 'defaultUnit' => 'L'],
            ['name' => 'Orange Juice', 'icon' => '', 'defaultUnit' => 'L'],
            ['name' => 'Apple Juice', 'icon' => '', 'defaultUnit' => 'L'],
            ['name' => 'Soda', 'icon' => '', 'defaultUnit' => 'L'],
            ['name' => 'Black Tea', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Green Tea', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Instant Coffee', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Coffee Beans', 'icon' => '', 'defaultUnit' => 'kg'],
            ['name' => 'Cocoa Drink', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Kvass', 'icon' => '', 'defaultUnit' => 'L'],
            ['name' => 'Compote', 'icon' => '', 'defaultUnit' => 'L'],
            ['name' => 'Lemonade', 'icon' => '', 'defaultUnit' => 'L'],
            ['name' => 'Energy Drink', 'icon' => '', 'defaultUnit' => 'pcs'],
        ],
        'ka' => [
            ['name' => 'წყალი', 'icon' => '', 'defaultUnit' => 'ლ'],
            ['name' => 'ფორთოხლის წვენი', 'icon' => '', 'defaultUnit' => 'ლ'],
            ['name' => 'ვაშლის წვენი', 'icon' => '', 'defaultUnit' => 'ლ'],
            ['name' => 'გაზიანი სასმელი', 'icon' => '', 'defaultUnit' => 'ლ'],
            ['name' => 'შავი ჩაი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'მწვანე ჩაი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'ხსნადი ყავა', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'ყავის მარცვლები', 'icon' => '', 'defaultUnit' => 'კგ'],
            ['name' => 'კაკაოს სასმელი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'კვასი', 'icon' => '', 'defaultUnit' => 'ლ'],
            ['name' => 'კომპოტი', 'icon' => '', 'defaultUnit' => 'ლ'],
            ['name' => 'ლიმონათი', 'icon' => '', 'defaultUnit' => 'ლ'],
            ['name' => 'ენერგეტიკი', 'icon' => '', 'defaultUnit' => 'ც'],
        ]
    ],

    8 => [
        'ru' => [
            ['name' => 'Перец черный', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Перец красный', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Паприка', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Куркума', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Корица', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Ваниль', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Лавровый лист', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Укроп сушеный', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Петрушка сушеная', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Базилик', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Розмарин', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Тимьян', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Кориандр', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Тмин', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Карри', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Хмели-сунели', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Горчица', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Майонез', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Кетчуп', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Соевый соус', 'icon' => '', 'defaultUnit' => 'шт'],
        ],
        'en' => [
            ['name' => 'Black Pepper', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Red Pepper', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Paprika', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Turmeric', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Cinnamon', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Vanilla', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Bay Leaf', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Dried Dill', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Dried Parsley', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Basil', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Rosemary', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Thyme', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Coriander', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Cumin', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Curry', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Khmeli-Suneli', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Mustard', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Mayonnaise', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Ketchup', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Soy Sauce', 'icon' => '', 'defaultUnit' => 'pcs'],
        ],
        'ka' => [
            ['name' => 'შავი პილპილი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'წითელი წიწაკა', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'პაპრიკა', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'კურკუმა', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'დარიჩინი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'ვანილი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'დაფნის ფოთოლი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'გამხმარი კამა', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'გამხმარი ოხრახუში', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'რეჰანი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'როზმარინი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'თივა', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'ქინძი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'კვლიავი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'კარი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'ხმელი-სუნელი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'მდოგვი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'მაიონეზი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'კეტჩუპი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'სოიოს სოუსი', 'icon' => '', 'defaultUnit' => 'ც'],
        ]
    ],

    9 => [
        'ru' => [
            ['name' => 'Хлеб белый', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Хлеб черный', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Батон', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Булочки', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Круассан', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Лаваш', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Тортилья', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Хлебцы', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Сухари', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Баранки', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Печенье', 'icon' => '', 'defaultUnit' => 'упак'],
            ['name' => 'Пирожное', 'icon' => '', 'defaultUnit' => 'шт'],
            ['name' => 'Торт', 'icon' => '', 'defaultUnit' => 'шт'],
        ],
        'en' => [
            ['name' => 'White Bread', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Rye Bread', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Loaf', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Buns', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Croissant', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Lavash', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Tortilla', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Crispbread', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Croutons', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Bagels', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Cookies', 'icon' => '', 'defaultUnit' => 'pack'],
            ['name' => 'Pastry', 'icon' => '', 'defaultUnit' => 'pcs'],
            ['name' => 'Cake', 'icon' => '', 'defaultUnit' => 'pcs'],
        ],
        'ka' => [
            ['name' => 'თეთრი პური', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'შავი პური', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'ბატონი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'ფუნთუშები', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'კრუასანი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'ლავაში', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'ტორტილა', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'ხრაშუნა პური', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'სუხარი', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'ბარანკები', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'ორცხობილა', 'icon' => '', 'defaultUnit' => 'შეკვრა'],
            ['name' => 'ნამცხვარი', 'icon' => '', 'defaultUnit' => 'ც'],
            ['name' => 'ტორტი', 'icon' => '', 'defaultUnit' => 'ც'],
        ]
    ],
    10 => [
        'ru' => [
            ['name' => 'Горошек консервированный', 'icon' => '', 'defaultUnit' => 'банка'],
            ['name' => 'Кукуруза консервированная', 'icon' => '', 'defaultUnit' => 'банка'],
            ['name' => 'Оливки', 'icon' => '', 'defaultUnit' => 'банка'],
            ['name' => 'Маслины', 'icon' => '', 'defaultUnit' => 'банка'],
            ['name' => 'Тушенка', 'icon' => '', 'defaultUnit' => 'банка'],
            ['name' => 'Рыбные консервы', 'icon' => '', 'defaultUnit' => 'банка'],
            ['name' => 'Помидоры консервированные', 'icon' => '', 'defaultUnit' => 'банка'],
            ['name' => 'Огурцы соленые', 'icon' => '', 'defaultUnit' => 'банка'],
            ['name' => 'Фасоль консервированная', 'icon' => '', 'defaultUnit' => 'банка'],
            ['name' => 'Грибы консервированные', 'icon' => '', 'defaultUnit' => 'банка'],
            ['name' => 'Ананасы консервированные', 'icon' => '', 'defaultUnit' => 'банка'],
            ['name' => 'Персики консервированные', 'icon' => '', 'defaultUnit' => 'банка'],
            ['name' => 'Сгущенка', 'icon' => '', 'defaultUnit' => 'банка'],
            ['name' => 'Варенье', 'icon' => '', 'defaultUnit' => 'банка'],
            ['name' => 'Джем', 'icon' => '', 'defaultUnit' => 'банка'],
            ['name' => 'Мед', 'icon' => '', 'defaultUnit' => 'банка'],
        ],
        'en' => [
            ['name' => 'Canned Peas', 'icon' => '', 'defaultUnit' => 'can'],
            ['name' => 'Canned Corn', 'icon' => '', 'defaultUnit' => 'can'],
            ['name' => 'Olives', 'icon' => '', 'defaultUnit' => 'can'],
            ['name' => 'Black Olives', 'icon' => '', 'defaultUnit' => 'can'],
            ['name' => 'Stewed Meat', 'icon' => '', 'defaultUnit' => 'can'],
            ['name' => 'Canned Fish', 'icon' => '', 'defaultUnit' => 'can'],
            ['name' => 'Canned Tomatoes', 'icon' => '', 'defaultUnit' => 'can'],
            ['name' => 'Pickles', 'icon' => '', 'defaultUnit' => 'can'],
            ['name' => 'Canned Beans', 'icon' => '', 'defaultUnit' => 'can'],
            ['name' => 'Canned Mushrooms', 'icon' => '', 'defaultUnit' => 'can'],
            ['name' => 'Canned Pineapple', 'icon' => '', 'defaultUnit' => 'can'],
            ['name' => 'Canned Peaches', 'icon' => '', 'defaultUnit' => 'can'],
            ['name' => 'Condensed Milk', 'icon' => '', 'defaultUnit' => 'can'],
            ['name' => 'Jam', 'icon' => '', 'defaultUnit' => 'can'],
            ['name' => 'Marmalade', 'icon' => '', 'defaultUnit' => 'can'],
            ['name' => 'Honey', 'icon' => '', 'defaultUnit' => 'can'],
        ],
        'ka' => [
            ['name' => 'დაკონსერვებული ბარდა', 'icon' => '', 'defaultUnit' => 'ქილა'],
            ['name' => 'დაკონსერვებული სიმინდი', 'icon' => '', 'defaultUnit' => 'ქილა'],
            ['name' => 'ზეთისხილი', 'icon' => '', 'defaultUnit' => 'ქილა'],
            ['name' => 'შავი ზეთისხილი', 'icon' => '', 'defaultUnit' => 'ქილა'],
            ['name' => 'შუშხუნა', 'icon' => '', 'defaultUnit' => 'ქილა'],
            ['name' => 'თევზის კონსერვები', 'icon' => '', 'defaultUnit' => 'ქილა'],
            ['name' => 'დაკონსერვებული პომიდორი', 'icon' => '', 'defaultUnit' => 'ქილა'],
            ['name' => 'მწნილი კიტრი', 'icon' => '', 'defaultUnit' => 'ქილა'],
            ['name' => 'დაკონსერვებული ლობიო', 'icon' => '', 'defaultUnit' => 'ქილა'],
            ['name' => 'დაკონსერვებული სოკო', 'icon' => '', 'defaultUnit' => 'ქილა'],
            ['name' => 'დაკონსერვებული ანანასი', 'icon' => '', 'defaultUnit' => 'ქილა'],
            ['name' => 'დაკონსერვებული ატამი', 'icon' => '', 'defaultUnit' => 'ქილა'],
            ['name' => 'შესქელებული რძე', 'icon' => '', 'defaultUnit' => 'ქილა'],
            ['name' => 'მურაბა', 'icon' => '', 'defaultUnit' => 'ქილა'],
            ['name' => 'ჯემი', 'icon' => '', 'defaultUnit' => 'ქილა'],
            ['name' => 'თაფლი', 'icon' => '', 'defaultUnit' => 'ქილა'],
        ]
    ],
];
    
    $products = [];
    if (isset($productsMap[$categoryId])) {
        $products = $productsMap[$categoryId][$lang] ?? $productsMap[$categoryId]['ru'];
    }
    
    if (empty($products)) {
        $products = [['name' => 'Продукт', 'icon' => '', 'defaultUnit' => 'шт']];
    }
    
    echo json_encode(['success' => true, 'products' => $products], JSON_UNESCAPED_UNICODE);
}



function getProducts($userId) {
    global $db;
    
    $categoryId = $_GET['category_id'] ?? null;
    $lang = $_GET['lang'] ?? $_SESSION['lang'] ?? 'ru';
    
    $sql = "SELECT p.*, pc.name_ru as category_name, pc.icon as category_icon,
                   DATEDIFF(p.expiry_date, CURDATE()) as days_until_expiry
            FROM user_products p
            LEFT JOIN product_categories pc ON p.category_id = pc.id
            WHERE p.user_id = ?";
    $params = [$userId];
    
    if ($categoryId) {
        $sql .= " AND p.category_id = ?";
        $params[] = $categoryId;
    }
    
    $sql .= " ORDER BY p.expiry_date ASC";
    
    $products = $db->fetchAll($sql, $params);
    
    $productTranslations = [
        'Яблоко' => ['en' => 'Apple', 'ka' => 'ვაშლი'],
        'Банан' => ['en' => 'Banana', 'ka' => 'ბანანი'],
        'Апельсин' => ['en' => 'Orange', 'ka' => 'ფორთოხალი'],
        'Груша' => ['en' => 'Pear', 'ka' => 'მსხალი'],
        'Клубника' => ['en' => 'Strawberry', 'ka' => 'მარწყვი'],
        'Виноград' => ['en' => 'Grapes', 'ka' => 'ყურძენი'],
        'Лимон' => ['en' => 'Lemon', 'ka' => 'ლიმონი'],
        'Киви' => ['en' => 'Kiwi', 'ka' => 'კივი'],
        

        'Помидор' => ['en' => 'Tomato', 'ka' => 'პომიდორი'],
        'Огурец' => ['en' => 'Cucumber', 'ka' => 'კიტრი'],
        'Лук' => ['en' => 'Onion', 'ka' => 'ხახვი'],
        'Картофель' => ['en' => 'Potato', 'ka' => 'კარტოფილი'],
        'Морковь' => ['en' => 'Carrot', 'ka' => 'სტაფილო'],
        'Перец' => ['en' => 'Pepper', 'ka' => 'წიწაკა'],
        'Чеснок' => ['en' => 'Garlic', 'ka' => 'ნიორი'],
        'Капуста' => ['en' => 'Cabbage', 'ka' => 'კომბოსტო'],
        'Брокколи' => ['en' => 'Broccoli', 'ka' => 'ბროკოლი'],
        'Кабачок' => ['en' => 'Zucchini', 'ka' => 'ყაბაყი'],
        'Баклажан' => ['en' => 'Eggplant', 'ka' => 'ბადრიჯანი'],
        'Свекла' => ['en' => 'Beetroot', 'ka' => 'ჭარხალი'],
        

        'Курица' => ['en' => 'Chicken', 'ka' => 'ქათამი'],
        'Говядина' => ['en' => 'Beef', 'ka' => 'ძროხის ხორცი'],
        'Свинина' => ['en' => 'Pork', 'ka' => 'ღორის ხორცი'],
        'Баранина' => ['en' => 'Lamb', 'ka' => 'ცხვრის ხორცი'],
        'Индейка' => ['en' => 'Turkey', 'ka' => 'ინდაური'],
        'Фарш' => ['en' => 'Minced meat', 'ka' => 'ფარში'],
        'Колбаса' => ['en' => 'Sausage', 'ka' => 'ძეხვი'],
        'Сосиски' => ['en' => 'Sausages', 'ka' => 'სოსისები'],
        'Бекон' => ['en' => 'Bacon', 'ka' => 'ბეკონი'],
        'Ветчина' => ['en' => 'Ham', 'ka' => 'შაშხი'],
        

        'Молоко' => ['en' => 'Milk', 'ka' => 'რძე'],
        'Сыр' => ['en' => 'Cheese', 'ka' => 'ყველი'],
        'Йогурт' => ['en' => 'Yogurt', 'ka' => 'იოგურტი'],
        'Сметана' => ['en' => 'Sour cream', 'ka' => 'არაჟანი'],
        'Творог' => ['en' => 'Cottage cheese', 'ka' => 'ხაჭო'],
        'Кефир' => ['en' => 'Kefir', 'ka' => 'კეფირი'],
        'Сливки' => ['en' => 'Cream', 'ka' => 'ნაღები'],
        'Масло сливочное' => ['en' => 'Butter', 'ka' => 'კარაქი'],
        'Яйца' => ['en' => 'Eggs', 'ka' => 'კვერცხი'],
        'Ряженка' => ['en' => 'Ryazhenka', 'ka' => 'რიაჟენკა'],
        

        'Рис' => ['en' => 'Rice', 'ka' => 'ბრინჯი'],
        'Макароны' => ['en' => 'Pasta', 'ka' => 'მაკარონი'],
        'Гречка' => ['en' => 'Buckwheat', 'ka' => 'წიწიბურა'],
        'Мука' => ['en' => 'Flour', 'ka' => 'ფქვილი'],
        'Сахар' => ['en' => 'Sugar', 'ka' => 'შაქარი'],
        'Соль' => ['en' => 'Salt', 'ka' => 'მარილი'],
        'Масло растительное' => ['en' => 'Vegetable oil', 'ka' => 'მცენარეული ზეთი'],
        'Хлеб' => ['en' => 'Bread', 'ka' => 'პური'],
        'Чай' => ['en' => 'Tea', 'ka' => 'ჩაი'],
        'Кофе' => ['en' => 'Coffee', 'ka' => 'ყავა'],
        'Овсянка' => ['en' => 'Oatmeal', 'ka' => 'შვრიის ფაფა'],
        

        'Лосось' => ['en' => 'Salmon', 'ka' => 'ორაგული'],
        'Тунец' => ['en' => 'Tuna', 'ka' => 'თინუსი'],
        'Скумбрия' => ['en' => 'Mackerel', 'ka' => 'სკუმბრია'],
        'Сельдь' => ['en' => 'Herring', 'ka' => 'ქაშაყი'],
        'Форель' => ['en' => 'Trout', 'ka' => 'კალმახი'],
        'Треска' => ['en' => 'Cod', 'ka' => 'ვირთევზა'],
        'Креветки' => ['en' => 'Shrimp', 'ka' => 'კრევეტები'],
        'Кальмары' => ['en' => 'Squid', 'ka' => 'კალმარი'],
        'Мидии' => ['en' => 'Mussels', 'ka' => 'მიდიები'],
        'Краб' => ['en' => 'Crab', 'ka' => 'კრაბი'],
    ];
    
    foreach ($products as &$p) {
        if (empty($p['icon'])) {
            $p['icon'] = $p['category_icon'] ?? '';
        }
        

        if ($lang != 'ru' && isset($productTranslations[$p['product_name']])) {
            $translated = $productTranslations[$p['product_name']][$lang] ?? null;
            if ($translated) {
                $p['product_name_original'] = $p['product_name']; 
                $p['product_name'] = $translated; 
            }
        }
    }
    
    echo json_encode(['success' => true, 'products' => $products], JSON_UNESCAPED_UNICODE);
}


function addProduct($userId) {
    global $db;
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (empty($input['product_name'])) {
        echo json_encode(['success' => false, 'message' => 'Product name is required.']);
        return;
    }
    
    $icon = '';
    if (!empty($input['category_id'])) {
        $cat = $db->fetch("SELECT icon FROM product_categories WHERE id = ?", [$input['category_id']]);
        if ($cat) $icon = $cat['icon'];
    }
    
    $expiryDate = !empty($input['expiry_date']) ? $input['expiry_date'] : date('Y-m-d', strtotime('+7 days'));
    
    $sql = "INSERT INTO user_products (user_id, product_name, category_id, quantity, expiry_date, icon) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    if ($db->execute($sql, [$userId, $input['product_name'], $input['category_id'] ?? null, 
                            $input['quantity'] ?? '1 шт', $expiryDate, $icon])) {
        echo json_encode(['success' => true, 'message' => 'Product added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add the product.']);
    }
}


function deleteProduct($userId) {
    global $db;
    
    $productId = $_GET['id'] ?? 0;
    
    if ($db->execute("DELETE FROM user_products WHERE id = ? AND user_id = ?", [$productId, $userId])) {
        echo json_encode(['success' => true, 'message' => 'product deleted']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error']);
    }
}
?>