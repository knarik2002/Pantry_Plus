<?php
require_once 'config.php';
$lang = $_SESSION['lang'] ?? 'ru';
$step = $_GET['step'] ?? 1;
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang == 'ru' ? 'Восстановление пароля' : ($lang == 'en' ? 'Password Recovery' : 'პაროლის აღდგენა'); ?> - PantryPlus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: linear-gradient(135deg, #0a0e17 0%, #0d1117 100%); min-height: 100vh; color: #e6edf3; }
        .glass-card { background: rgba(22, 27, 34, 0.95); backdrop-filter: blur(10px); border: 1px solid rgba(48, 54, 61, 0.6); border-radius: 24px; }
        .input-field { background: rgba(13, 17, 23, 0.8); border: 1px solid rgba(48, 54, 61, 0.8); border-radius: 16px; padding: 14px 18px; width: 100%; color: #e6edf3; }
        .input-field:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1); }
        .btn-primary { background: linear-gradient(135deg, #10b981 0%, #059669 100%); transition: all 0.3s; cursor: pointer; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(16, 185, 129, 0.4); }
        .toast { position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%); background: #10b981; color: white; padding: 12px 24px; border-radius: 12px; z-index: 1000; }
        .toast.error { background: #ef4444; }
    </style>
</head>
<body>
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="glass-card p-8 w-full max-w-md">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-key text-white text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold">
                    <?php echo $lang == 'ru' ? 'Восстановление пароля' : ($lang == 'en' ? 'Password Recovery' : 'პაროლის აღდგენა'); ?>
                </h2>
            </div>
            
            <?php if ($step == 1): ?>
            <!-- Шаг 1: Ввод логина/email и ключа -->
            <form id="step1Form" class="space-y-4">
                <div>
                    <label class="block text-sm text-gray-400 mb-2">
                        <?php echo $lang == 'ru' ? 'Логин или Email' : ($lang == 'en' ? 'Username or Email' : 'ლოგინი ან ელფოსტა'); ?>
                    </label>
                    <input type="text" id="loginEmail" class="input-field" placeholder="user@example.com" required>
                </div>
                
                <div>
                    <label class="block text-sm text-gray-400 mb-2">
                        <?php echo $lang == 'ru' ? 'Ключ восстановления (6 цифр)' : ($lang == 'en' ? 'Recovery key (6 digits)' : 'აღდგენის გასაღები (6 ციფრი)'); ?>
                    </label>
                    <input type="text" id="recoveryKey" class="input-field text-center text-2xl tracking-widest font-mono" 
                           placeholder="000000" maxlength="6" pattern="[0-9]{6}" required>
                </div>
                
                <div class="bg-yellow-500/10 border border-yellow-500/20 rounded-lg p-3">
                    <p class="text-yellow-500 text-xs">
                        <?php echo $lang == 'ru' ? 'Ключ восстановления находится в вашем профиле. Без него восстановить пароль невозможно!' : ($lang == 'en' ? 'Recovery key is in your profile. Without it, password recovery is impossible!' : 'აღდგენის გასაღები თქვენს პროფილშია. მის გარეშე პაროლის აღდგენა შეუძლებელია!'); ?>
                    </p>
                </div>
                
                <button type="submit" id="verifyBtn" class="btn-primary w-full py-4 rounded-xl font-semibold text-white text-lg">
                    <i class="fas fa-check mr-2"></i>
                    <?php echo $lang == 'ru' ? 'Проверить' : ($lang == 'en' ? 'Verify' : 'შემოწმება'); ?>
                </button>
                
                <a href="index.php" class="block text-center text-gray-400 hover:text-white transition text-sm">
                    ← <?php echo $lang == 'ru' ? 'Вернуться ко входу' : ($lang == 'en' ? 'Back to login' : 'შესვლაზე დაბრუნება'); ?>
                </a>
            </form>
            <?php endif; ?>
            
            <?php if ($step == 2): ?>
            <form id="step2Form" class="space-y-4">
                <input type="hidden" id="resetToken" value="<?php echo htmlspecialchars($_GET['token'] ?? ''); ?>">
                
                <div class="bg-green-500/10 border border-green-500/20 rounded-lg p-3 mb-4">
                    <p class="text-green-500 text-sm">
                        <?php echo $lang == 'ru' ? 'Ключ подтвержден! Введите новый пароль.' : ($lang == 'en' ? 'Key verified! Enter new password.' : 'გასაღები დადასტურებულია! შეიყვანეთ ახალი პაროლი.'); ?>
                    </p>
                </div>
                
                <div>
                    <label class="block text-sm text-gray-400 mb-2">
                        <?php echo $lang == 'ru' ? 'Новый пароль' : ($lang == 'en' ? 'New password' : 'ახალი პაროლი'); ?>
                    </label>
                    <input type="password" id="newPassword" class="input-field" placeholder="<?php echo $lang == 'ru' ? 'Минимум 6 символов' : ($lang == 'en' ? 'Minimum 6 characters' : 'მინიმუმ 6 სიმბოლო'); ?>" minlength="6" required>
                </div>
                
                <div>
                    <label class="block text-sm text-gray-400 mb-2">
                        <?php echo $lang == 'ru' ? 'Повторите пароль' : ($lang == 'en' ? 'Repeat password' : 'გაიმეორეთ პაროლი'); ?>
                    </label>
                    <input type="password" id="confirmPassword" class="input-field" placeholder="••••••" minlength="6" required>
                </div>
                
                <button type="submit" id="resetBtn" class="btn-primary w-full py-4 rounded-xl font-semibold text-white text-lg">
                    <i class="fas fa-save mr-2"></i>
                    <?php echo $lang == 'ru' ? 'Сохранить пароль' : ($lang == 'en' ? 'Save password' : 'პაროლის შენახვა'); ?>
                </button>
            </form>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
    const BASE_URL = '';
    
    function showToast(msg, isError = false) {
        const toast = document.createElement('div');
        toast.className = 'toast' + (isError ? ' error' : '');
        toast.textContent = msg;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }

    const step1Form = document.getElementById('step1Form');
    if (step1Form) {
        step1Form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const btn = document.getElementById('verifyBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Checking...';
            
            const login = document.getElementById('loginEmail').value.trim();
            const key = document.getElementById('recoveryKey').value.trim();
            
            
            try {
                const res = await fetch(BASE_URL + 'api/recovery.php?action=verify', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ login, recovery_key: key })
                });
                
                
                const data = await res.json();
                
                if (data.success) {
                    window.location.href = BASE_URL + 'forgot_password.php?step=2&token=' + data.token;
                } else {
                    showToast(data.message || 'Error', true);
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-check mr-2"> Check</i>;
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('Error con.: ' + error.message, true);
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-check mr-2"></i> ';
            }
        });
    }
    
    const step2Form = document.getElementById('step2Form');
    if (step2Form) {
        step2Form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const btn = document.getElementById('resetBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2">Saving...</i> ';
            
            const token = document.getElementById('resetToken').value;
            const password = document.getElementById('newPassword').value;
            const confirm = document.getElementById('confirmPassword').value;
            
            if (password !== confirm) {
                showToast('<?php echo $lang == 'ru' ? "Пароли не совпадают" : ($lang == 'en' ? "Passwords dont match" : "პაროლები არ ემთხვევა"); ?>', true);
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-save mr-2"></i> Save password';
                return;
            }
            
            if (password.length < 6) {
                showToast('<?php echo $lang == 'ru' ? "Минимум 6 символов" : ($lang == 'en' ? "Minimum 6 characters" : "მინიმუმ 6 სიმბოლო"); ?>', true);
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-save mr-2"></i>Save password';
                return;
            }
            
            try {
                const res = await fetch(BASE_URL + 'api/recovery.php?action=reset', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ token, new_password: password })
                });
                
                const data = await res.json();
                
                if (data.success) {
                    showToast('<?php echo $lang == 'ru' ? "Пароль изменен! Перенаправление..." : ($lang == 'en' ? "Password changed! Redirecting..." : "პაროლი შეცვლილია! გადამისამართება..."); ?>');
                    setTimeout(() => window.location.href = BASE_URL + 'index.php', 1500);
                } else {
                    showToast(data.message || 'Error', true);
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-save mr-2"></i> Save password';
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('Error con.', true);
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-save mr-2"></i> Save password';
            }
        });
    }
    </script>
</body>
</html>