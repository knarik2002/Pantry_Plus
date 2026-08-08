<?php
require_once 'config.php';
require_once 'User.php';

$user = new User();
$isLoggedIn = false;

if (isset($_SESSION['session_token'])) {
    $auth = $user->validateSession($_SESSION['session_token']);
    if ($auth['success']) {
        header('Location: dashboard.php');
        exit;
    }
}

$lang = $_SESSION['lang'] ?? 'ru';



$translations = [
    'ru' => [
        'title' => 'PantryPlus - Вход',
         'password_warning' => 'Внимание! Восстановление пароля невозможно. При утере пароля доступ к аккаунту будет потерян навсегда.',
    'password_warning_short' => 'Пароль нельзя восстановить!',
    'no_password_recovery' => 'Функция восстановления пароля отсутствует. Запомните или запишите ваш пароль.',
        'login' => 'Вход',
        'register' => 'Регистрация',
        'email_or_username' => 'Email или имя пользователя',
        'password' => 'Пароль',
        'login_btn' => 'Войти',
        'forgot_password' => 'Забыли пароль?',
        'username' => 'Имя пользователя',
        'register_btn' => 'Зарегистрироваться',
        'password_min' => 'минимум 6 символов',
        'success_login' => ' Вход выполнен успешно!',
        'success_register' => ' Регистрация успешна! Теперь войдите.',
        'error_connection' => 'Ошибка соединения',
        'password_error' => ' Пароль должен быть минимум 6 символов'
    ],
    'en' => [
            'password_warning' => 'Warning! Password recovery is not possible. If you lose your password, access to your account will be permanently lost.',
    'password_warning_short' => 'Password cannot be recovered!',
    'no_password_recovery' => 'Password recovery function is not available. Please remember or write down your password.',
        'title' => 'PantryPlus - Login',
        'login' => 'Login',
        'register' => 'Register',
        'email_or_username' => 'Email or username',
        'password' => 'Password',
        'login_btn' => 'Sign in',
        'forgot_password' => 'Forgot password?',
        'username' => 'Username',
        'register_btn' => 'Sign up',
        'password_min' => 'minimum 6 characters',
        'success_login' => ' Login successful!',
        'success_register' => ' Registration successful! Now log in.',
        'error_connection' => 'Connection error',
        'password_error' => ' Password must be at least 6 characters'
    ],
    'ka' => [
        'title' => 'PantryPlus - შესვლა',
        'login' => 'შესვლა',
        'register' => 'რეგისტრაცია',
        'email_or_username' => 'ელფოსტა ან მომხმარებელი',
        'password' => 'პაროლი',
        'login_btn' => 'შესვლა',
        'forgot_password' => 'დაგავიწყდათ პაროლი?',
        'username' => 'მომხმარებლის სახელი',
        'register_btn' => 'რეგისტრაცია',
        'password_min' => 'მინიმუმ 6 სიმბოლო',
        'success_login' => ' წარმატებით შეხვედით!',
        
        'success_register' => 'რეგისტრაცია დასრულდა!',
        'error_connection' => 'დაკავშირების შეცდომა',
        'password_error' => ' პაროლი უნდა იყოს მინიმუმ 6 სიმბოლო',
         'password_warning' => 'ყურადღება! პაროლის აღდგენა შეუძლებელია. პაროლის დაკარგვის შემთხვევაში ანგარიშზე წვდომა სამუდამოდ დაიკარგება.',
    'password_warning_short' => 'პაროლის აღდგენა შეუძლებელია!',
    'no_password_recovery' => 'პაროლის აღდგენის ფუნქცია არ არის ხელმისაწვდომი. გთხოვთ დაიმახსოვროთ ან ჩაიწეროთ თქვენი პაროლი.',
    ]
];

$t = $translations[$lang];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?php echo $t['title']; ?></title>
    <meta name="theme-color" content="#0d1117">
    <link rel="icon" type="image/x-icon" href="/images/favicon.ico">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            background: linear-gradient(135deg, #0a0e17 0%, #0d1117 100%);
            min-height: 100vh;
            color: #e6edf3;
        }
        .glass-card {
            background: rgba(22, 27, 34, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(48, 54, 61, 0.6);
            border-radius: 24px;
            transition: all 0.3s ease;
        }
        .btn-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
        }
        .input-field {
            background: rgba(13, 17, 23, 0.8);
            border: 1px solid rgba(48, 54, 61, 0.8);
            border-radius: 16px;
            padding: 14px 18px;
            width: 100%;
            color: #e6edf3;
            transition: all 0.2s ease;
        }
        .input-field:focus {
            outline: none;
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }
        .lang-selector {
            display: flex;
            gap: 8px;
            background: rgba(16, 185, 129, 0.1);
            padding: 5px;
            border-radius: 12px;
        }
        .lang-btn {
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
            background: transparent;
            border: none;
            color: #9ca3af;
        }
        .lang-btn.active {
            background: #10b981;
            color: white;
        }
        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 14px 24px;
            border-radius: 12px;
            z-index: 1000;
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>
</head>
<body>
    <!-- Фон -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-green-500 rounded-full opacity-10 blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-emerald-500 rounded-full opacity-10 blur-3xl"></div>
    </div>

    <div class="relative z-10">
        <!-- Header -->
        <header class="container mx-auto px-4 py-6">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-3">
                 <div class="w-12 h-12 rounded-xl flex items-center justify-center shadow-lg overflow-hidden">
    <img src="/images/512.png" alt="Logo" class="w-full h-full object-cover">
</div>
                    <h1 class="text-2xl font-bold">
                        Pantry<span class="text-green-500">Plus</span>
                    </h1>
                </div>
                
                <div class="lang-selector">
                    <button class="lang-btn <?php echo $lang == 'ru' ? 'active' : ''; ?>" onclick="setLanguage('ru')">RU</button>
                    <button class="lang-btn <?php echo $lang == 'en' ? 'active' : ''; ?>" onclick="setLanguage('en')">EN</button>
                    <button class="lang-btn <?php echo $lang == 'ka' ? 'active' : ''; ?>" onclick="setLanguage('ka')">GE</button>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto px-4 py-8">
            <div class="max-w-md mx-auto">
                <div class="glass-card p-8">
                    <!-- Табы -->
                    <div class="flex gap-2 mb-8">
                        <button id="loginTab" class="flex-1 py-3 px-4 rounded-xl font-semibold transition-all bg-green-500 text-white">
                           <i class="fas fa-sign-in-alt mr-2"></i> <?php echo $t['login']; ?>
                        </button>
                        <button id="registerTab" class="flex-1 py-3 px-4 rounded-xl font-semibold transition-all bg-transparent text-gray-400 hover:text-white">
                            <i class="fas fa-user-plus mr-2"></i> <?php echo $t['register']; ?>
                        </button>
                    </div>

                    <!-- Форма входа -->
                    <form id="loginForm" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2"><?php echo $t['email_or_username']; ?></label>
                            <input type="text" id="loginEmail" class="input-field" placeholder="user@example.com" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2"><?php echo $t['password']; ?></label>
                            <input type="password" id="loginPassword" class="input-field" placeholder="••••••••" required>
                        </div>
                        <a href="forgot_password.php" class="text-sm text-gray-400 hover:text-green-500 transition">
    <?php echo $t['forgot_password']; ?>
</a>
                        <button type="submit" class="btn-primary w-full py-4 rounded-xl font-semibold text-white text-lg">
                            <i class="fas fa-sign-in-alt mr-2"></i> <?php echo $t['login_btn']; ?>
                        </button>
                    </form>
                    
                    <!-- Форма регистрации -->
                    <form id="registerForm" class="space-y-4 hidden">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2"><?php echo $t['username']; ?></label>
                            <input type="text" id="regUsername" class="input-field" placeholder="username" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Email</label>
                            <input type="email" id="regEmail" class="input-field" placeholder="Email" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2"><?php echo $t['password']; ?></label>
                            <input type="password" id="regPassword" class="input-field" placeholder="<?php echo $t['password_min']; ?>"required>
                        </div>
                        <div class="bg-yellow-500/10 border border-yellow-500/20 rounded-lg p-3 mb-4">
    <p class="text-yellow-500 text-sm">
        <i class="fas fa-exclamation-triangle mr-2"></i>
        <?php echo $t['password_warning']; ?>
    </p>
</div>
                        <button type="submit" class="btn-primary w-full py-4 rounded-xl font-semibold text-white text-lg">
                            <i class="fas fa-user-plus mr-2"></i> <?php echo $t['register_btn']; ?>
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>
<script>
const LANG = <?php echo json_encode($t); ?>;
</script>
    <script>
        const loginTab = document.getElementById('loginTab');
        const registerTab = document.getElementById('registerTab');
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');
        
        loginTab.addEventListener('click', () => {
            loginTab.className = 'flex-1 py-3 px-4 rounded-xl font-semibold transition-all bg-green-500 text-white';
            registerTab.className = 'flex-1 py-3 px-4 rounded-xl font-semibold transition-all bg-transparent text-gray-400 hover:text-white';
            loginForm.classList.remove('hidden');
            registerForm.classList.add('hidden');
        });
        
        registerTab.addEventListener('click', () => {
            registerTab.className = 'flex-1 py-3 px-4 rounded-xl font-semibold transition-all bg-green-500 text-white';
            loginTab.className = 'flex-1 py-3 px-4 rounded-xl font-semibold transition-all bg-transparent text-gray-400 hover:text-white';
            registerForm.classList.remove('hidden');
            loginForm.classList.add('hidden');
        });
        
        async function login(email, password) {
            try {
                const response = await fetch('auth.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'login', email, password })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showToast(LANG.success_login);
                    setTimeout(() => window.location.href = 'dashboard.php', 1000);
                } else {
                    showToast(data.message, true);
                }
            } catch (error) {
                showToast(LANG.error_connection, true);
            }
        }
        
        async function register(username, email, password) {
            try {
                const response = await fetch('auth.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'register', username, email, password })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showToast(LANG.success_register);
                    loginTab.click();
                } else {
                    showToast(data.message, true);
                }
            } catch (error) {
               showToast(LANG.error_connection, true);
            }
        }
        
        function setLanguage(lang) {
            fetch('set_lang.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ lang })
            }).then(() => window.location.reload());
        }
        
        function showToast(message, isError = false) {
            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.style.background = isError ? 'linear-gradient(135deg, #ef4444, #dc2626)' : 'linear-gradient(135deg, #10b981, #059669)';
            toast.innerHTML = message;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }
        
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            login(email, password);
        });
        
        registerForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const username = document.getElementById('regUsername').value;
            const email = document.getElementById('regEmail').value;
            const password = document.getElementById('regPassword').value;
            
            if (password.length < 6) {
                showToast(LANG.password_error, true);
                return;
            }
            
            register(username, email, password);
        });
    </script>
</body>
</html>