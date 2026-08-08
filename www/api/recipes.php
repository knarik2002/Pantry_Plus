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

$userId = null;
$isPremium = false;

if ($sessionToken) {
    $auth = $user->validateSession($sessionToken);
    if ($auth['success']) {
        $userId = $auth['user']['id'];
        // Проверяем премиум статус
        $premium = $db->fetch(
            "SELECT * FROM subscriptions WHERE user_id = ? AND status = 'active' AND plan != 'basic' AND (expires_at IS NULL OR expires_at > NOW())",
            [$userId]
        );
        $isPremium = !empty($premium);
    }
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

switch ($method) {
    case 'GET':
        if ($action === 'recommendations') {
            getRecommendations($userId, $isPremium);
        } elseif ($action === 'search') {
            searchRecipes($isPremium);
        } elseif ($action === 'favorites') {
            getFavorites($userId);
        } elseif ($action === 'categories') {
            getRecipeCategories($isPremium);
        } elseif (isset($_GET['id'])) {
            getRecipe($_GET['id'], $userId, $isPremium);
        } else {
            getRecipes($userId, $isPremium);
        }
        break;
        
    case 'POST':
        if ($action === 'favorite') {
            toggleFavorite($userId);
        } elseif ($action === 'cook') {
            markAsCooked($userId);
        } else {
            echo json_encode(['success' => false, 'message' => 'Неизвестное действие']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Метод не поддерживается']);
}


function getRecipes($userId, $isPremium) {
    global $db;
    
    $lang = $_GET['lang'] ?? $_SESSION['lang'] ?? 'ru';
    $nameField = "name_" . $lang;
    $descField = "description_" . $lang;
    $instrField = "instructions_" . $lang;
    
    $category = $_GET['category'] ?? '';
    $limit = intval($_GET['limit'] ?? 50);
    
    $sql = "SELECT 
                id, 
                {$nameField} as name, 
                {$descField} as description,
                cooking_time, difficulty, category, subcategory, 
                image_url, youtube_url, ingredients,
                {$instrField} as instructions,
                'basic' as recipe_type
            FROM recipes WHERE 1=1";
    $params = [];
    
    if ($category) {
        $sql .= " AND (category = ? OR subcategory = ?)";
        $params[] = $category;
        $params[] = $category;
    }
    
    if ($isPremium) {
        $sql .= " UNION ALL SELECT 
                    id, 
                    {$nameField} as name, 
                    {$descField} as description,
                    cooking_time, difficulty, category, subcategory, 
                    image_url, youtube_url, ingredients,
                    {$instrField} as instructions,
                    'premium' as recipe_type
                  FROM premium_recipes WHERE 1=1";
        
        if ($category) {
            $sql .= " AND (category = ? OR subcategory = ?)";
            $params[] = $category;
            $params[] = $category;
        }
    }
    
    $sql .= " ORDER BY recipe_type DESC, cooking_time ASC LIMIT ?";
    $params[] = $limit;
    
    try {
        $recipes = $db->fetchAll($sql, $params);
    } catch (Exception $e) {
        $sql = "SELECT 
                    id, {$nameField} as name, {$descField} as description,
                    cooking_time, difficulty, category, subcategory, 
                    image_url, youtube_url, ingredients, {$instrField} as instructions,
                    'basic' as recipe_type
                FROM recipes WHERE 1=1";
        $params = [];
        if ($category) {
            $sql .= " AND (category = ? OR subcategory = ?)";
            $params[] = $category;
            $params[] = $category;
        }
        $sql .= " ORDER BY cooking_time ASC LIMIT ?";
        $params[] = $limit;
        
        $recipes = $db->fetchAll($sql, $params);
    }

    foreach ($recipes as &$recipe) {
        $recipe['ingredients'] = json_decode($recipe['ingredients'] ?? '[]', true) ?? [];
        
        if (empty($recipe['image_url'])) {
            $recipe['image_url'] = '';
        }

        $recipe['is_premium'] = ($recipe['recipe_type'] === 'premium');

        $recipe['can_cook'] = false;
        $recipe['match_percentage'] = 0;
    }
    
    echo json_encode([
        'success' => true,
        'recipes' => $recipes,
        'total' => count($recipes)
    ], JSON_UNESCAPED_UNICODE);
}

function getRecipe($id, $userId, $isPremium) {
    global $db;
    
    $lang = $_GET['lang'] ?? $_SESSION['lang'] ?? 'ru';
    $nameField = "name_" . $lang;
    $descField = "description_" . $lang;
    $instrField = "instructions_" . $lang;
    
    $recipe = null;
    $recipeType = 'basic';
    
    // Ищем в обычных рецептах
    $recipe = $db->fetch("
        SELECT id, {$nameField} as name, {$descField} as description,
               cooking_time, difficulty, category, subcategory,
               image_url, youtube_url, ingredients,
               {$instrField} as instructions, 'basic' as recipe_type
        FROM recipes WHERE id = ?
    ", [$id]);

    if (!$recipe && $isPremium) {
        $recipe = $db->fetch("
            SELECT id, {$nameField} as name, {$descField} as description,
                   cooking_time, difficulty, category, subcategory,
                   image_url, youtube_url, ingredients,
                   {$instrField} as instructions, 'premium' as recipe_type
            FROM premium_recipes WHERE id = ?
        ", [$id]);
        $recipeType = 'premium';
    }
    
    if (!$recipe) {
        echo json_encode(['success' => false, 'message' => 'Рецепт не найден']);
        return;
    }
    
    $recipe['ingredients'] = json_decode($recipe['ingredients'] ?? '[]', true) ?? [];
    $recipe['is_premium'] = ($recipeType === 'premium');
  
    if ($isPremium && !empty($recipe['youtube_url'])) {
        $recipe['show_video'] = true;
        $recipe['youtube_url'] = $recipe['youtube_url'];
    } else {
        $recipe['show_video'] = false;
        $recipe['youtube_url'] = ''; 
    }
    
    if (empty($recipe['image_url'])) {
        $recipe['image_url'] = '';
    }
    
    echo json_encode(['success' => true, 'recipe' => $recipe], JSON_UNESCAPED_UNICODE);
}



function getRecommendations($userId, $isPremium) {
    global $db;
    
    $lang = $_GET['lang'] ?? $_SESSION['lang'] ?? 'ru';
    $nameField = "name_" . $lang;
    $descField = "description_" . $lang;
    
    $baseSql = "SELECT id, {$nameField} as name, {$descField} as description,
                       cooking_time, difficulty, category, image_url, ingredients,
                       'basic' as recipe_type
                FROM recipes";
    
    $sql = $baseSql;
    
    if ($isPremium) {
        $sql .= " UNION ALL SELECT id, {$nameField} as name, {$descField} as description,
                            cooking_time, difficulty, category, image_url, ingredients,
                            'premium' as recipe_type
                     FROM premium_recipes";
    }
    
    $sql .= " ORDER BY RAND() LIMIT 12";
    
    $recipes = $db->fetchAll($sql);
    
    foreach ($recipes as &$r) {
        $r['ingredients'] = json_decode($r['ingredients'], true) ?? [];
        $r['can_cook'] = false;
        $r['match_percentage'] = 0;
        $r['is_premium'] = ($r['recipe_type'] === 'premium');
        if (empty($r['image_url'])) $r['image_url'] = '';
    }
    
    echo json_encode(['success' => true, 'recipes' => $recipes]);
}

function searchRecipes($isPremium) {
    global $db;
    
    $query = $_GET['q'] ?? '';
    $lang = $_GET['lang'] ?? 'ru';
    
    if (strlen($query) < 2) {
        echo json_encode(['success' => false, 'message' => 'Query too short']);
        return;
    }
    
    $nameField = "name_" . $lang;
    $descField = "description_" . $lang;
    
    // Ищем в обычных рецептах
    $recipes = $db->fetchAll("
        SELECT id, {$nameField} as name, {$descField} as description,
               cooking_time, difficulty, category, image_url, youtube_url, ingredients,
               'basic' as recipe_type, 0 as is_premium_flag
        FROM recipes 
        WHERE {$nameField} LIKE ? OR {$descField} LIKE ?
        LIMIT 30
    ", ["%$query%", "%$query%"]);
    
    // Если премиум - ищем и в премиум
    if ($isPremium) {
        $premiumRecipes = $db->fetchAll("
            SELECT id, {$nameField} as name, {$descField} as description,
                   cooking_time, difficulty, category, image_url, youtube_url, ingredients,
                   'premium' as recipe_type, 1 as is_premium_flag
            FROM premium_recipes 
            WHERE {$nameField} LIKE ? OR {$descField} LIKE ?
            LIMIT 20
        ", ["%$query%", "%$query%"]);
        
        if (!empty($premiumRecipes)) {
            $recipes = array_merge($recipes, $premiumRecipes);
        }
    }
    
    foreach ($recipes as &$r) {
        $r['ingredients'] = json_decode($r['ingredients'] ?? '[]', true) ?? [];
        $r['is_premium'] = ($r['recipe_type'] === 'premium' || $r['is_premium_flag'] == 1);
        if (empty($r['image_url'])) $r['image_url'] = '';
        if (empty($r['youtube_url'])) $r['youtube_url'] = '';
    }
    
    echo json_encode([
        'success' => true,
        'recipes' => $recipes,
        'total' => count($recipes)
    ], JSON_UNESCAPED_UNICODE);
}


function getRecipeCategories($isPremium) {
    global $db;
    
    $sql = "SELECT DISTINCT category FROM recipes";
    
    if ($isPremium) {
        $sql .= " UNION SELECT DISTINCT category FROM premium_recipes";
    }
    
    $sql .= " ORDER BY category";
    
    $categories = $db->fetchAll($sql);
    
    echo json_encode([
        'success' => true,
        'categories' => array_column($categories, 'category')
    ]);
}

function markAsCooked($userId) {
    global $db;
    
    if (!$userId) {
        echo json_encode(['success' => false, 'message' => 'Error']);
        return;
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    $recipeId = $input['recipe_id'] ?? 0;
    $rating = $input['rating'] ?? null;
    $notes = $input['notes'] ?? '';
    
    if (!$recipeId) {
        echo json_encode(['success' => false, 'message' => 'ID ']);
        return;
    }
    
    $exists = $db->fetch(
        "SELECT id FROM recipe_history WHERE user_id = ? AND recipe_id = ?", 
        [$userId, $recipeId]
    );
    
    if ($exists) {
        $db->execute(
            "UPDATE recipe_history SET rating = ?, notes = ?, cooked_date = NOW() WHERE id = ?",
            [$rating, $notes, $exists['id']]
        );
    } else {
        $db->execute(
            "INSERT INTO recipe_history (user_id, recipe_id, rating, notes) VALUES (?, ?, ?, ?)",
            [$userId, $recipeId, $rating, $notes]
        );
    }
    
    echo json_encode(['success' => true, 'message' => '..']);
}
?>