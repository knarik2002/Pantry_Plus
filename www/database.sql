DROP DATABASE IF EXISTS pantryplus_db;
CREATE DATABASE pantryplus_db;
USE pantryplus_db;




CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    avatar VARCHAR(500) DEFAULT 'https://ui-avatars.com/api/?name=User&background=10b981&color=fff',
    level ENUM('basic', 'premium', 'pro') DEFAULT 'basic',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_email (email),
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE user_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    session_token VARCHAR(255) UNIQUE NOT NULL,
    device_info TEXT,
    ip_address VARCHAR(45),
    last_activity TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_token (session_token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE product_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_ru VARCHAR(50) NOT NULL,
    name_en VARCHAR(50) NOT NULL,
    name_ka VARCHAR(50) NOT NULL,
    icon VARCHAR(500),
    parent_id INT NULL,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (parent_id) REFERENCES product_categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS user_products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_name VARCHAR(100) NOT NULL,
    category_id INT,
    quantity VARCHAR(50) DEFAULT '1 шт',
    expiry_date DATE,
    icon VARCHAR(500) DEFAULT '',
    added_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES product_categories(id) ON DELETE SET NULL,
    INDEX idx_expiry (expiry_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE shopping_list (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    item_name VARCHAR(100) NOT NULL,
    quantity VARCHAR(50) DEFAULT '1 шт',
    checked BOOLEAN DEFAULT FALSE,
    added_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE recipes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_ru VARCHAR(200) NOT NULL,
    name_en VARCHAR(200) NOT NULL,
    name_ka VARCHAR(200) NOT NULL,
    description_ru TEXT,
    description_en TEXT,
    description_ka TEXT,
    cooking_time INT DEFAULT 30,
    difficulty ENUM('easy', 'medium', 'hard') DEFAULT 'medium',
    category VARCHAR(50) NOT NULL,
    subcategory VARCHAR(50),
    image_url VARCHAR(500) DEFAULT 'images/recipes/default.jpg',
    youtube_url VARCHAR(500) DEFAULT NULL,
    ingredients JSON,
    instructions_ru TEXT,
    instructions_en TEXT,
    instructions_ka TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE favorite_recipes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    recipe_id INT NOT NULL,
    added_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON DELETE CASCADE,
    UNIQUE KEY unique_favorite (user_id, recipe_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE meal_plan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    day_of_week VARCHAR(20) NOT NULL,
    meal_type ENUM('breakfast', 'lunch', 'dinner', 'snack') DEFAULT 'dinner',
    recipe_id INT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON DELETE SET NULL,
    UNIQUE KEY unique_plan (user_id, day_of_week, meal_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE recipe_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    recipe_id INT NOT NULL,
    cooked_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    notes TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS recovery_keys (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    recovery_key VARCHAR(6) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_key (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO recovery_keys (user_id, recovery_key)
SELECT id, LPAD(FLOOR(RAND() * 1000000), 6, '0') FROM users;


INSERT INTO product_categories (name_ru, name_en, name_ka, icon, parent_id, sort_order) VALUES
('Фрукты', 'Fruits', 'ხილი', '', NULL, 1),
('Овощи', 'Vegetables', 'ბოსტნეული', '', NULL, 2),
('Мясо', 'Meat', 'ხორცი', '', NULL, 3),
('Рыба', 'Fish', 'თევზი', '', NULL, 4),
('Молочные продукты', 'Dairy', 'რძის პროდუქტები', '', NULL, 5),
('Бакалея', 'Groceries', 'ბაკალეა', '', NULL, 6),
('Напитки', 'Drinks', 'სასმელები', '', NULL, 7),
('Специи', 'Spices', 'სანელებლები', '', NULL, 8),
('Хлебобулочные', 'Bakery', 'საცხობი', '', NULL, 9),
('Консервы', 'Canned', 'კონსერვები', '', NULL, 10);


INSERT INTO product_categories (name_ru, name_en, name_ka, icon, parent_id, sort_order) VALUES
('Яблоки', 'Apples', 'ვაშლი', '', 1, 1),
('Бананы', 'Bananas', 'ბანანი', '', 1, 2),
('Апельсины', 'Oranges', 'ფორთოხალი', '', 1, 3),
('Груши', 'Pears', 'მსხალი', '', 1, 4),
('Клубника', 'Strawberries', 'მარწყვი', '', 1, 5),
('Виноград', 'Grapes', 'ყურძენი', '', 1, 6),
('Лимоны', 'Lemons', 'ლიმონი', '', 1, 7),
('Персики', 'Peaches', 'ატამი', '', 1, 8);


INSERT INTO product_categories (name_ru, name_en, name_ka, icon, parent_id, sort_order) VALUES
('Помидоры', 'Tomatoes', 'პომიდორი', '', 2, 1),
('Огурцы', 'Cucumbers', 'კიტრი', '', 2, 2),
('Лук', 'Onions', 'ხახვი', '', 2, 3),
('Картофель', 'Potatoes', 'კარტოფილი', '', 2, 4),
('Морковь', 'Carrots', 'სტაფილო', '', 2, 5),
('Перец', 'Peppers', 'წიწაკა', '', 2, 6),
('Чеснок', 'Garlic', 'ნიორი', '', 2, 7),
('Капуста', 'Cabbage', 'კომბოსტო', '', 2, 8),
('Брокколи', 'Broccoli', 'ბროკოლი', '', 2, 9);


INSERT INTO product_categories (name_ru, name_en, name_ka, icon, parent_id, sort_order) VALUES
('Курица', 'Chicken', 'ქათამი', '', 3, 1),
('Говядина', 'Beef', 'ძროხის ხორცი', '', 3, 2),
('Свинина', 'Pork', 'ღორის ხორცი', '', 3, 3),
('Баранина', 'Lamb', 'ცხვრის ხორცი', '', 3, 4),
('Индейка', 'Turkey', 'ინდაური', '', 3, 5),
('Фарш', 'Minced meat', 'ფარში', '', 3, 6),
('Колбаса', 'Sausage', 'ძეხვი', '', 3, 7);


INSERT INTO product_categories (name_ru, name_en, name_ka, icon, parent_id, sort_order) VALUES
('Молоко', 'Milk', 'რძე', '', 5, 1),
('Сыр', 'Cheese', 'ყველი', '', 5, 2),
('Йогурт', 'Yogurt', 'იოგურტი', '', 5, 3),
('Сметана', 'Sour cream', 'არაჟანი', '', 5, 4),
('Творог', 'Cottage cheese', 'ხაჭო', '', 5, 5),
('Сливочное масло', 'Butter', 'კარაქი', '', 5, 6),
('Яйца', 'Eggs', 'კვერცხი', '', 5, 7),
('Сливки', 'Cream', 'ნაღები', '', 5, 8);


INSERT INTO product_categories (name_ru, name_en, name_ka, icon, parent_id, sort_order) VALUES
('Рис', 'Rice', 'ბრინჯი', '', 6, 1),
('Макароны', 'Pasta', 'მაკარონი', '', 6, 2),
('Гречка', 'Buckwheat', 'წიწიბურა', '', 6, 3),
('Мука', 'Flour', 'ფქვილი', '', 6, 4),
('Сахар', 'Sugar', 'შაქარი', '', 6, 5),
('Соль', 'Salt', 'მარილი', '', 6, 6),
('Растительное масло', 'Vegetable oil', 'მცენარეული ზეთი', '', 6, 7),
('Овсянка', 'Oatmeal', 'შვრიის ფაფა', '', 6, 8),
('Консервированные', 'Canned goods', 'დაკონსერვებული', '', 6, 9);



INSERT INTO product_categories (name_ru, name_en, name_ka, icon, parent_id, sort_order) VALUES
('Вода', 'Water', 'წყალი', '', 7, 1),
('Соки', 'Juices', 'წვენები', '', 7, 2),
('Газированные напитки', 'Carbonated Drinks', 'გაზიანი სასმელები', '', 7, 3),
('Чай', 'Tea', 'ჩაი', '', 7, 4),
('Кофе', 'Coffee', 'ყავა', '', 7, 5),
('Какао и горячий шоколад', 'Cocoa and Hot Chocolate', 'კაკაო და ცხელი შოკოლადი', '', 7, 6),
('Квас', 'Kvass', 'კვასი', '', 7, 7),
('Компот', 'Compote', 'კომპოტი', '', 7, 8),
('Молочные напитки', 'Milk Drinks', 'რძის სასმელები', '', 7, 9),
('Энергетические напитки', 'Energy Drinks', 'ენერგეტიკული სასმელები', '', 7, 10),
('Спортивные напитки', 'Sports Drinks', 'სპორტული სასმელები', '', 7, 11),
('Лимонад', 'Lemonade', 'ლიმონათი', '', 7, 12);


INSERT INTO product_categories (name_ru, name_en, name_ka, icon, parent_id, sort_order) VALUES
('Перец', 'Pepper', 'პილპილი', '', 8, 1),
('Паприка', 'Paprika', 'პაპრიკა', '', 8, 2),
('Куркума', 'Turmeric', 'კურკუმა', '', 8, 3),
('Корица', 'Cinnamon', 'დარიჩინი', '', 8, 4),
('Ваниль', 'Vanilla', 'ვანილი', '', 8, 5),
('Лавровый лист', 'Bay Leaf', 'დაფნის ფოთოლი', '', 8, 6),
('Сушеные травы', 'Dried Herbs', 'გამხმარი მწვანილი', '', 8, 7),
('Базилик', 'Basil', 'რეჰანი', '', 8, 8),
('Розмарин', 'Rosemary', 'როზმარინი', '', 8, 9),
('Тимьян', 'Thyme', 'თივა', '', 8, 10),
('Кориандр', 'Coriander', 'ქინძი', '', 8, 11),
('Тмин', 'Cumin', 'კვლიავი', '', 8, 12),
('Карри', 'Curry', 'კარი', '', 8, 13),
('Хмели-сунели', 'Khmeli-Suneli', 'ხმელი-სუნელი', '', 8, 14),
('Гвоздика', 'Cloves', 'მიხაკი', '', 8, 15),
('Мускатный орех', 'Nutmeg', 'მუსკატის კაკალი', '', 8, 16),
('Имбирь', 'Ginger', 'ჯანჯაფილი', '', 8, 17),
('Соусы', 'Sauces', 'სოუსები', '', 8, 18),
('Горчица', 'Mustard', 'მდოგვი', '', 8, 19),
('Майонез', 'Mayonnaise', 'მაიონეზი', '', 8, 20),
('Кетчуп', 'Ketchup', 'კეტჩუპი', '', 8, 21),
('Соевый соус', 'Soy Sauce', 'სოიოს სოუსი', '', 8, 22),
('Уксус', 'Vinegar', 'ძმარი', '', 8, 23),
('Томатная паста', 'Tomato Paste', 'ტომატის პასტა', '', 8, 24);


INSERT INTO product_categories (name_ru, name_en, name_ka, icon, parent_id, sort_order) VALUES
('Хлеб белый', 'White Bread', 'თეთრი პური', '', 9, 1),
('Хлеб черный', 'Rye Bread', 'შავი პური', '', 9, 2),
('Хлеб цельнозерновой', 'Whole Grain Bread', 'მთლიანი მარცვლის პური', '', 9, 3),
('Батон', 'Loaf', 'ბატონი', '', 9, 4),
('Булочки', 'Buns', 'ფუნთუშები', '', 9, 5),
('Круассаны', 'Croissants', 'კრუასანები', '', 9, 6),
('Лаваш', 'Lavash', 'ლავაში', '', 9, 7),
('Тортилья', 'Tortilla', 'ტორტილა', '', 9, 8),
('Хлебцы', 'Crispbread', 'ხრაშუნა პური', '', 9, 9),
('Сухари', 'Croutons', 'სუხარი', '', 9, 10),
('Баранки и сушки', 'Bagels and Dry Rings', 'ბარანკები', '', 9, 11),
('Печенье', 'Cookies', 'ორცხობილა', '', 9, 12),
('Пирожные', 'Pastries', 'ნამცხვრები', '', 9, 13),
('Торты', 'Cakes', 'ტორტები', '', 9, 14),
('Кексы и маффины', 'Cupcakes and Muffins', 'კექსები', '', 9, 15),
('Пряники', 'Gingerbread', 'თაფლაკვერი', '', 9, 16),
('Вафли', 'Wafers', 'ვაფლები', '', 9, 17);


INSERT INTO product_categories (name_ru, name_en, name_ka, icon, parent_id, sort_order) VALUES
('Овощные консервы', 'Canned Vegetables', 'ბოსტნეულის კონსერვები', '', 10, 1),
('Фруктовые консервы', 'Canned Fruits', 'ხილის კონსერვები', '', 10, 2),
('Мясные консервы', 'Canned Meat', 'ხორცის კონსერვები', '', 10, 3),
('Рыбные консервы', 'Canned Fish', 'თევზის კონსერვები', '', 10, 4),
('Грибные консервы', 'Canned Mushrooms', 'სოკოს კონსერვები', '', 10, 5),
('Бобовые консервы', 'Canned Legumes', 'პარკოსნების კონსერვები', '', 10, 6),
('Оливки и маслины', 'Olives', 'ზეთისხილი', '', 10, 7),
('Соленья и маринады', 'Pickles and Marinades', 'მწნილები', '', 10, 8),
('Сгущенное молоко', 'Condensed Milk', 'შესქელებული რძე', '', 10, 9),
('Варенье и джемы', 'Jams and Preserves', 'მურაბები', '', 10, 10),
('Мед', 'Honey', 'თაფლი', '', 10, 11),
('Паштеты', 'Pâtés', 'პაშტეტები', '', 10, 12),
('Готовые блюда', 'Ready Meals', 'მზა კერძები', '', 10, 13),
('Соусы консервированные', 'Canned Sauces', 'დაკონსერვებული სოუსები', '', 10, 14),
('Детское питание', 'Baby Food', 'ბავშვის საკვები', '', 10, 15);


INSERT INTO recipes (name_ru, name_en, name_ka, description_ru, description_en, description_ka, cooking_time, difficulty, category, subcategory, image_url,youtube_url, ingredients, instructions_ru, instructions_en, instructions_ka) VALUES
('Борщ классический', 'Classic Borscht', 'კლასიკური ბორში',
'Наваристый украинский борщ со свеклой, капустой и сметаной.',
'Rich Ukrainian borscht with beets, cabbage and sour cream.',
'გემრიელი უკრაინული ბორში ჭარხლით, კომბოსტოთი და არაჟნით.',
90, 'medium', 'Супы', 'Горячие', 'images/recipes/borscht.jpg', 'https://www.youtube.com/embed/9pqj05Z-h44',
'{"ru": ["Говядина на кости - 500 г", "Свекла - 2 шт (300 г)", "Капуста - 300 г", "Картофель - 3 шт", "Морковь - 1 шт", "Лук - 1 шт", "Томатная паста - 2 ст.л.", "Чеснок - 3 зуб.", "Сметана - для подачи"], "en": ["Beef on bone - 500 g", "Beets - 2 pcs", "Cabbage - 300 g", "Potatoes - 3 pcs", "Carrot - 1 pc", "Onion - 1 pc", "Tomato paste - 2 tbsp", "Garlic - 3 cloves", "Sour cream"], "ka": ["ძროხის ხორცი - 500 გ", "ჭარხალი - 2 ც", "კომბოსტო - 300 გ", "კარტოფილი - 3 ც", "სტაფილო - 1 ც", "ხახვი - 1 ც", "ტომატის პასტა - 2 ს/კ", "ნიორი - 3 კბილი", "არაჟანი"]}',
'1. Сварите бульон из говядины (1.5 часа). 2. Свеклу натрите, потушите с уксусом. 3. Обжарьте лук и морковь. 4. Добавьте картофель, капусту, свеклу. 5. Варите до готовности. 6. Подавайте со сметаной.',
'1. Cook beef broth (1.5 hours). 2. Grate beets, stew with vinegar. 3. Fry onion and carrot. 4. Add potatoes, cabbage, beets. 5. Cook until done. 6. Serve with sour cream.',
'1. მოხარშეთ ბულიონი. 2. გახეხეთ ჭარხალი. 3. შეწვით ხახვი და სტაფილო. 4. დაამატეთ ბოსტნეული. 5. ხარშეთ. 6. მიიტანეთ არაჟანთან.');


INSERT INTO recipes (name_ru, name_en, name_ka, description_ru, description_en, description_ka, cooking_time, difficulty, category, subcategory, image_url,youtube_url, ingredients, instructions_ru, instructions_en, instructions_ka) VALUES
('Паста Карбонара', 'Pasta Carbonara', 'პასტა კარბონარა',
'Классическая итальянская паста с яичным соусом и беконом.',
'Classic Italian pasta with egg sauce and bacon.',
'კლასიკური იტალიური პასტა კვერცხის სოუსით და ბეკონით.',
20, 'medium', 'Паста', 'Итальянская', 'images/recipes/carbonara.jpg','https://www.youtube.com/embed/VCiCqjhfUOg',
'{"ru": ["Спагетти - 400 г", "Бекон - 150 г", "Яичные желтки - 3 шт", "Пармезан - 100 г", "Чеснок - 2 зуб.", "Сливки - 100 мл"], "en": ["Spaghetti - 400 g", "Bacon - 150 g", "Egg yolks - 3 pcs", "Parmesan - 100 g", "Garlic - 2 cloves", "Cream - 100 ml"], "ka": ["სპაგეტი - 400 გ", "ბეკონი - 150 გ", "კვერცხის გული - 3 ც", "პარმეზანი - 100 გ", "ნიორი - 2 კბილი", "ნაღები - 100 მლ"]}',
'1. Отварите спагетти. 2. Обжарьте бекон. 3. Смешайте желтки с пармезаном и сливками. 4. Соедините пасту с беконом. 5. Влейте соус, перемешайте. 6. Подавайте сразу!',
'1. Cook spaghetti. 2. Fry bacon. 3. Mix yolks with Parmesan and cream. 4. Combine pasta with bacon. 5. Pour sauce, stir. 6. Serve immediately!',
'1. მოხარშეთ სპაგეტი. 2. შეწვით ბეკონი. 3. აურიეთ გულები პარმეზანთან. 4. შეურიეთ პასტა. 5. მოასხით სოუსი. 6. მიიტანეთ!');


INSERT INTO recipes (name_ru, name_en, name_ka, description_ru, description_en, description_ka, cooking_time, difficulty, category, subcategory, image_url, youtube_url,ingredients, instructions_ru, instructions_en, instructions_ka) VALUES
('Салат Оливье', 'Olivier Salad', 'ოლივიეს სალათი',
'Традиционный праздничный салат с картофелем, морковью, колбасой и майонезом.',
'Traditional holiday salad with potatoes, carrots, sausage and mayonnaise.',
'ტრადიციული სადღესასწაულო სალათი კარტოფილით, სტაფილოთი, ძეხვით და მაიონეზით.',
40, 'easy', 'Салаты', 'Праздничные', 'images/recipes/olivier.jpg','https://www.youtube.com/embed/RnsWwHcpKiY',
'{"ru": ["Картофель - 4 шт", "Морковь - 2 шт", "Яйца - 4 шт", "Колбаса - 300 г", "Огурцы соленые - 4 шт", "Горошек - 1 банка", "Майонез - 200 г"], "en": ["Potatoes - 4 pcs", "Carrots - 2 pcs", "Eggs - 4 pcs", "Sausage - 300 g", "Pickles - 4 pcs", "Peas - 1 can", "Mayonnaise - 200 g"], "ka": ["კარტოფილი - 4 ც", "სტაფილო - 2 ც", "კვერცხი - 4 ც", "ძეხვი - 300 გ", "მწნილი - 4 ც", "ბარდა - 1 ქილა", "მაიონეზი - 200 გ"]}',
'1. Отварите картофель, морковь и яйца. 2. Нарежьте все кубиками. 3. Добавьте горошек. 4. Заправьте майонезом. 5. Перемешайте и охладите.',
'1. Boil potatoes, carrots and eggs. 2. Dice everything. 3. Add peas. 4. Add mayonnaise. 5. Mix and chill.',
'1. მოხარშეთ ბოსტნეული და კვერცხი. 2. დაჭერით კუბებად. 3. დაამატეთ ბარდა. 4. შეაზავეთ მაიონეზით. 5. აურიეთ.');


INSERT INTO recipes (name_ru, name_en, name_ka, description_ru, description_en, description_ka, cooking_time, difficulty, category, subcategory, image_url,youtube_url, ingredients, instructions_ru, instructions_en, instructions_ka) VALUES
('Сырники', 'Cheese Pancakes', 'ხაჭოს ბლინები',
'Нежные творожные сырники со сметаной - идеальный завтрак!',
'Delicate cottage cheese pancakes with sour cream - perfect breakfast!',
'ნაზი ხაჭოს ბლინები არაჟნით - იდეალური საუზმე!',
25, 'easy', 'Завтраки', 'Выпечка', 'images/recipes/syrniki.jpg','https://www.youtube.com/embed/fFBO8AfwK_Y',
'{"ru": ["Творог - 500 г", "Яйцо - 1 шт", "Сахар - 3 ст.л.", "Мука - 5 ст.л.", "Сметана - 150 г"], "en": ["Cottage cheese - 500 g", "Egg - 1 pc", "Sugar - 3 tbsp", "Flour - 5 tbsp", "Sour cream - 150 g"], "ka": ["ხაჭო - 500 გ", "კვერცხი - 1 ც", "შაქარი - 3 ს/კ", "ფქვილი - 5 ს/კ", "არაჟანი - 150 გ"]}',
'1. Смешайте творог, яйцо, сахар. 2. Добавьте муку, замесите тесто. 3. Сформируйте сырники. 4. Обжарьте до золотистой корочки. 5. Подавайте со сметаной.',
'1. Mix cottage cheese, egg, sugar. 2. Add flour, knead dough. 3. Form pancakes. 4. Fry until golden. 5. Serve with sour cream.',
'1. აურიეთ ხაჭო, კვერცხი, შაქარი. 2. დაამატეთ ფქვილი. 3. ჩამოაყალიბეთ. 4. შეწვით. 5. მიიტანეთ არაჟანთან.');


INSERT INTO recipes (name_ru, name_en, name_ka, description_ru, description_en, description_ka, cooking_time, difficulty, category, subcategory, image_url, youtube_url, ingredients, instructions_ru, instructions_en, instructions_ka) VALUES
('Куриный суп с лапшой', 'Chicken Noodle Soup', 'ქათმის წვნიანი ლაფშით',
'Легкий и полезный суп с курицей и домашней лапшой.',
'Light and healthy soup with chicken and homemade noodles.',
'მსუბუქი და ჯანსაღი წვნიანი ქათმით და ლაფშით.',
60, 'easy', 'Супы', 'Куриные', 'images/recipes/chicken_soup.jpg','https://www.youtube.com/embed/O2XXgo_u7b0',
'{"ru": ["Курица - 500 г", "Лапша - 150 г", "Морковь - 1 шт", "Лук - 1 шт", "Чеснок - 2 зуб.", "Зелень"], "en": ["Chicken - 500 g", "Noodles - 150 g", "Carrot - 1 pc", "Onion - 1 pc", "Garlic - 2 cloves", "Herbs"], "ka": ["ქათამი - 500 გ", "ლაფშა - 150 გ", "სტაფილო - 1 ც", "ხახვი - 1 ც", "ნიორი - 2 კბილი", "მწვანილი"]}',
'1. Сварите куриный бульон. 2. Добавьте овощи. 3. Добавьте лапшу. 4. Варите до готовности. 5. Посыпьте зеленью.',
'1. Cook chicken broth. 2. Add vegetables. 3. Add noodles. 4. Cook until done. 5. Sprinkle with herbs.',
'1. მოხარშეთ ბულიონი. 2. დაამატეთ ბოსტნეული. 3. დაამატეთ ლაფშა. 4. ხარშეთ. 5. მოაყარეთ მწვანილი.');




INSERT INTO recipes (name_ru, name_en, name_ka, description_ru, description_en, description_ka, cooking_time, difficulty, category, subcategory, image_url, youtube_url, ingredients, instructions_ru, instructions_en, instructions_ka) VALUES
('Овсяная каша', 'Oatmeal', 'შვრიის ფაფა',
'Полезная овсяная каша с ягодами и медом.',
'Healthy oatmeal with berries and honey.',
'ჯანსაღი შვრიის ფაფა კენკრით და თაფლით.',
10, 'easy', 'Завтраки', 'Каши', 'images/recipes/oatmeal.jpg','https://www.youtube.com/embed/6dtmx65fh9w',
'{"ru": ["Овсяные хлопья - 100 г", "Молоко - 300 мл", "Ягоды - 100 г", "Мед - 2 ст.л.", "Орехи - 30 г"], "en": ["Oatmeal - 100 g", "Milk - 300 ml", "Berries - 100 g", "Honey - 2 tbsp", "Nuts - 30 g"], "ka": ["შვრია - 100 გ", "რძე - 300 მლ", "კენკრა - 100 გ", "თაფლი - 2 ს/კ", "თხილი - 30 გ"]}',
'1. Вскипятите молоко. 2. Добавьте хлопья, варите 5 минут. 3. Добавьте ягоды, мед, орехи.',
'1. Boil milk. 2. Add oatmeal, cook 5 min. 3. Add berries, honey, nuts.',
'1. აადუღეთ რძე. 2. დაამატეთ შვრია. 3. დაამატეთ კენკრა, თაფლი.');


INSERT INTO recipes (name_ru, name_en, name_ka, description_ru, description_en, description_ka, cooking_time, difficulty, category, subcategory, image_url,youtube_url,  ingredients, instructions_ru, instructions_en, instructions_ka) VALUES
('Картофельное пюре', 'Mashed Potatoes', 'კარტოფილის პიურე',
'Нежное картофельное пюре с маслом и молоком.',
'Creamy mashed potatoes with butter and milk.',
'ნაზი კარტოფილის პიურე კარაქით და რძით.',
30, 'easy', 'Гарниры', 'Картофель', 'images/recipes/mashed_potatoes.jpg','https://www.youtube.com/embed/VXiB49xx7K0',
'{"ru": ["Картофель - 1 кг", "Молоко - 200 мл", "Масло сливочное - 50 г", "Соль"], "en": ["Potatoes - 1 kg", "Milk - 200 ml", "Butter - 50 g", "Salt"], "ka": ["კარტოფილი - 1 კგ", "რძე - 200 მლ", "კარაქი - 50 გ", "მარილი"]}',
'1. Отварите картофель. 2. Разомните. 3. Добавьте горячее молоко и масло. 4. Взбейте.',
'1. Boil potatoes. 2. Mash. 3. Add hot milk and butter. 4. Whip.',
'1. მოხარშეთ კარტოფილი. 2. დაჭყლიტეთ. 3. დაამატეთ რძე და კარაქი. 4. ათქვიფეთ.');





CREATE TABLE IF NOT EXISTS subscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    plan ENUM('basic', 'premium', 'pro') DEFAULT 'basic',
    status ENUM('active', 'expired', 'cancelled') DEFAULT 'active',
    started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NULL,
    payment_method VARCHAR(50),
    transaction_id VARCHAR(255),
    amount DECIMAL(10,2) DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_plan (user_id, plan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS premium_recipes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_ru VARCHAR(200) NOT NULL,
    name_en VARCHAR(200) NOT NULL,
    name_ka VARCHAR(200) NOT NULL,
    description_ru TEXT,
    description_en TEXT,
    description_ka TEXT,
    cooking_time INT DEFAULT 30,
    difficulty ENUM('easy', 'medium', 'hard') DEFAULT 'medium',
    category VARCHAR(50) NOT NULL,
    subcategory VARCHAR(50),
    image_url VARCHAR(500),
    youtube_url VARCHAR(500) DEFAULT NULL, 
    ingredients JSON,
    instructions_ru TEXT,
    instructions_en TEXT,
    instructions_ka TEXT,
    chef_notes_ru TEXT,
    chef_notes_en TEXT,
    chef_notes_ka TEXT,
    nutrition_info JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    FULLTEXT idx_premium_search (name_ru, name_en, name_ka, description_ru, description_en, description_ka)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ai_chat_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    response TEXT NOT NULL,
    model VARCHAR(50) DEFAULT 'basic',
    tokens_used INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_chat (user_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
ALTER TABLE recipes ADD FULLTEXT INDEX idx_recipe_search (name_ru, name_en, name_ka, description_ru, description_en, description_ka);
SELECT ' The database has been successfully created!' as status;
SELECT COUNT(*) as total_recipes FROM recipes;
SELECT COUNT(*) as total_categories FROM product_categories;