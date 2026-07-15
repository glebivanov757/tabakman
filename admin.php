<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админка — ТАБАКМАН</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --bg: #0f0f0f;
            --bg-light: #1a1a1a;
            --bg-lighter: #2a2a2a;
            --text: #e0e0e0;
            --text-dim: #888;
            --accent: #d63031;
            --accent-hover: #ff4444;
            --border: #333;
            --success: #00b894;
            --error: #d63031;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        .login-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: var(--bg);
        }

        .login-box {
            background: var(--bg-light);
            border: 1px solid var(--border);
            padding: 50px;
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .login-box h1 {
            font-size: 24px;
            letter-spacing: 4px;
            margin-bottom: 10px;
        }

        .login-box p {
            color: var(--text-dim);
            font-size: 13px;
            margin-bottom: 30px;
        }

        .login-box input {
            width: 100%;
            background: var(--bg);
            border: 1px solid var(--border);
            color: var(--text);
            padding: 16px;
            font-size: 14px;
            margin-bottom: 20px;
            outline: none;
        }

        .login-box input:focus {
            border-color: var(--accent);
        }

        .login-box button {
            width: 100%;
            background: var(--accent);
            color: white;
            border: none;
            padding: 16px;
            font-size: 14px;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s;
        }

        .login-box button:hover {
            background: var(--accent-hover);
        }

        .error-msg {
            color: var(--error);
            font-size: 12px;
            margin-top: 15px;
            display: none;
        }

        .admin-layout {
            display: none;
            min-height: 100vh;
        }
        .admin-header {
            background: var(--bg-light);
            border-bottom: 1px solid var(--border);
            padding: 0 40px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .admin-header h1 {
            font-size: 16px;
            letter-spacing: 4px;
        }
        .admin-header h1 span {
            color: var(--text-dim);
            font-size: 11px;
            margin-left: 10px;
        }
        .logout {
            color: var(--text-dim);
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
            transition: color 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .logout:hover {
            color: var(--accent);
        }

        .admin-nav {
            background: var(--bg-light);
            border-bottom: 1px solid var(--border);
            padding: 0 40px;
            display: flex;
            gap: 0;
            flex-wrap: wrap;
        }
        .admin-nav a {
            color: var(--text-dim);
            text-decoration: none;
            padding: 20px 30px;
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            border-bottom: 2px solid transparent;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }
        .admin-nav a:hover {
            color: var(--text);
        }
        .admin-nav a.active {
            color: var(--accent);
            border-bottom-color: var(--accent);
        }

        .admin-main {
            padding: 40px;
            max-width: 1400px;
        }

        .section-title {
            font-size: 24px;
            font-weight: 300;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            font-size: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
        }
        .btn-primary {
            background: var(--accent);
            color: white;
        }
        .btn-primary:hover {
            background: var(--accent-hover);
            transform: translateY(-2px);
        }
        .btn-secondary {
            background: var(--bg-lighter);
            color: var(--text);
            border: 1px solid var(--border);
        }
        .btn-secondary:hover {
            border-color: var(--text);
        }
        .btn-danger {
            background: transparent;
            color: var(--error);
            border: 1px solid var(--error);
        }
        .btn-danger:hover {
            background: var(--error);
            color: white;
        }

        .table-wrap {
            background: var(--bg-light);
            border: 1px solid var(--border);
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        th {
            text-align: left;
            padding: 16px 20px;
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--text-dim);
            border-bottom: 1px solid var(--border);
            font-weight: 400;
        }
        td {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            color: var(--text);
        }
        tr:hover td {
            background: var(--bg-lighter);
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            font-size: 11px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .badge-active {
            background: rgba(0, 184, 148, 0.15);
            color: var(--success);
        }
        .badge-inactive {
            background: rgba(214, 48, 49, 0.15);
            color: var(--error);
        }

        .modal-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 10000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .modal-overlay.active {
            display: flex;
        }
        .modal {
            background: var(--bg-light);
            border: 1px solid var(--border);
            width: 100%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            padding: 40px;
        }
        .modal h2 {
            font-size: 20px;
            font-weight: 300;
            margin-bottom: 30px;
            letter-spacing: 2px;
        }

        .form-group {
            margin-bottom: 24px;
        }
        .form-group label {
            display: block;
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--text-dim);
            margin-bottom: 10px;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            background: var(--bg);
            border: 1px solid var(--border);
            color: var(--text);
            padding: 14px 16px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s;
            font-family: inherit;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--accent);
        }
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .modal-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .toast {
            position: fixed;
            bottom: 40px;
            right: 40px;
            background: var(--success);
            color: white;
            padding: 16px 30px;
            font-size: 13px;
            letter-spacing: 1px;
            z-index: 100000;
            transform: translateX(150%);
            transition: transform 0.4s ease;
        }
        .toast.error {
            background: var(--error);
        }
        .toast.show {
            transform: translateX(0);
        }

        .settings-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .image-preview {
            margin-top: 10px;
            max-width: 100px;
            max-height: 100px;
        }

        @media (max-width: 768px) {
            .admin-nav { overflow-x: auto; }
            .admin-main { padding: 20px; }
            .settings-grid { grid-template-columns: 1fr; }
            .modal { padding: 24px; }
            .admin-header { padding: 0 20px; }
            .admin-nav { padding: 0 20px; }
        }
    </style>
</head>
<body>

<div class="login-container" id="loginContainer">
    <div class="login-box">
        <h1>ТАБАКМАН</h1>
        <p>Вход в панель управления</p>
        <input type="password" id="passwordInput" placeholder="Введите пароль" onkeypress="if(event.key==='Enter') login()">
        <button onclick="login()">ВОЙТИ</button>
        <div class="error-msg" id="loginError">Неверный пароль</div>
    </div>
</div>

<div class="admin-layout" id="adminLayout">
    <header class="admin-header">
        <h1>ТАБАКМАН <span>ADMIN</span></h1>
        <a class="logout" id="logoutBtn"><i class="fas fa-sign-out-alt"></i> Выйти</a>
    </header>
    
    <nav class="admin-nav">
        <a data-tab="categories" class="active"><i class="fas fa-tags"></i> Категории</a>
        <a data-tab="products"><i class="fas fa-box"></i> Товары</a>
        <a data-tab="experts"><i class="fas fa-users"></i> Эксперты</a>
        <a data-tab="settings"><i class="fas fa-cog"></i> Настройки</a>
    </nav>
    
    <main class="admin-main" id="mainContent"></main>
</div>

<div class="modal-overlay" id="modalOverlay">
    <div class="modal" id="modalContent"></div>
</div>

<div class="toast" id="toast"></div>

<script>
const API_BASE = './api/';
let currentTab = 'categories';
let editingId = null;

function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    const div = document.createElement('div');
    div.textContent = String(text);
    return div.innerHTML;
}

async function login() {
    const password = document.getElementById('passwordInput').value;
    const errorEl = document.getElementById('loginError');
    
    if (!password) {
        errorEl.style.display = 'block';
        return;
    }
    
    try {
        const res = await fetch(API_BASE + 'auth.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ password: password })
        });
        
        if (res.ok) {
            document.getElementById('loginContainer').style.display = 'none';
            document.getElementById('adminLayout').style.display = 'block';
            loadTab('categories');
        } else {
            errorEl.style.display = 'block';
        }
    } catch (e) {
        errorEl.style.display = 'block';
    }
}

async function logout() {
    await fetch(API_BASE + 'auth.php', { method: 'DELETE' });
    location.reload();
}

async function loadTab(tab) {
    currentTab = tab;
    const main = document.getElementById('mainContent');
    if (!main) return;
    
    try {
        if (tab === 'products') {
            const [prodsRes, catsRes] = await Promise.all([
                fetch(API_BASE + 'products.php?active=0'),
                fetch(API_BASE + 'categories.php')
            ]);
            const prods = await prodsRes.json();
            const cats = await catsRes.json();
            renderProducts(prods, cats);
        } else if (tab === 'categories') {
            const res = await fetch(API_BASE + 'categories.php');
            const cats = await res.json();
            renderCategories(cats);
        } else if (tab === 'experts') {
            const res = await fetch(API_BASE + 'experts.php');
            const experts = await res.json();
            renderExperts(experts);
        } else if (tab === 'settings') {
            const res = await fetch(API_BASE + 'settings.php');
            const settings = await res.json();
            renderSettings(settings);
        }
    } catch (e) {
        main.innerHTML = '<div style="color:var(--error);padding:20px">Ошибка загрузки: ' + e.message + '</div>';
    }
}

function renderProducts(products, categories) {
    const container = document.getElementById('mainContent');
    if (!Array.isArray(products)) products = [];
    if (!Array.isArray(categories)) categories = [];
    
    let html = `
        <div class="section-title">
            Товары
            <button class="btn btn-primary" onclick="openProductModal()"><i class="fas fa-plus"></i> Добавить</button>
        </div>
        <div class="table-wrap">
        <table>
        <thead><tr><th>Название</th><th>Категория</th><th>Цена</th><th>Статус</th><th>Действия</th></tr></thead>
        <tbody>`;
    
    products.forEach(p => {
        const cat = categories.find(c => c.id == p.category_id);
        html += `<tr>
            <td><strong>${escapeHtml(p.name)}</strong><br><span style="color:var(--text-dim);font-size:12px">${escapeHtml((p.description || '').substring(0, 50))}</span></td>
            <td>${escapeHtml(cat ? cat.name : '-')}</td>
            <td>${p.price ? p.price + ' ₽' : '-'}</td>
            <td><span class="badge ${p.active==1?'badge-active':'badge-inactive'}">${p.active==1?'Да':'Нет'}</span></td>
            <td>
                <button class="btn btn-secondary" onclick="editProduct(${p.id})" style="padding:6px 12px;font-size:11px"><i class="fas fa-edit"></i></button>
                <button class="btn btn-danger" onclick="deleteProduct(${p.id})" style="padding:6px 12px;font-size:11px;margin-left:6px"><i class="fas fa-trash"></i></button>
            </td>
        </tr>`;
    });
    
    html += '</tbody></table></div>';
    container.innerHTML = html;
}

function renderCategories(categories) {
    const container = document.getElementById('mainContent');
    if (!Array.isArray(categories)) categories = [];
    
    let html = `
        <div class="section-title">
            Категории
            <button class="btn btn-primary" onclick="openCategoryModal()"><i class="fas fa-plus"></i> Добавить</button>
        </div>
        <div class="table-wrap">
        <table>
        <thead><tr><th>Иконка</th><th>Название</th><th>Порядок</th><th>Статус</th><th>Действия</th></tr></thead>
        <tbody>`;
    
    categories.forEach(c => {
        html += `<tr>
            <td><i class="fas ${escapeHtml(c.icon || 'fa-smoking')}" style="font-size:20px;color:var(--accent)"></i></td>
            <td><strong>${escapeHtml(c.name)}</strong></td>
            <td>${c.sort_order || 0}</td>
            <td><span class="badge ${c.active==1?'badge-active':'badge-inactive'}">${c.active==1?'Да':'Нет'}</span></td>
            <td>
                <button class="btn btn-secondary" onclick="editCategory(${c.id})" style="padding:6px 12px;font-size:11px"><i class="fas fa-edit"></i></button>
                <button class="btn btn-danger" onclick="deleteCategory(${c.id})" style="padding:6px 12px;font-size:11px;margin-left:6px"><i class="fas fa-trash"></i></button>
            </td>
        </tr>`;
    });
    
    html += '</tbody></table></div>';
    container.innerHTML = html;
}

function renderExperts(experts) {
    const container = document.getElementById('mainContent');
    if (!Array.isArray(experts)) experts = [];
    
    let html = `
        <div class="section-title">
            Эксперты
            <button class="btn btn-primary" onclick="openExpertModal()"><i class="fas fa-plus"></i> Добавить</button>
        </div>
        <div class="table-wrap">
        <table>
        <thead><tr><th>Иконка</th><th>Имя</th><th>Должность</th><th>Статус</th><th>Действия</th></tr></thead>
        <tbody>`;
    
    experts.forEach(e => {
        html += `<tr>
            <td><i class="fas ${escapeHtml(e.icon || 'fa-user')}" style="font-size:20px;color:var(--accent)"></i></td>
            <td><strong>${escapeHtml(e.name)}</strong></td>
            <td>${escapeHtml(e.role || '-')}</td>
            <td><span class="badge ${e.active==1?'badge-active':'badge-inactive'}">${e.active==1?'Да':'Нет'}</span></td>
            <td>
                <button class="btn btn-secondary" onclick="editExpert(${e.id})" style="padding:6px 12px;font-size:11px"><i class="fas fa-edit"></i></button>
                <button class="btn btn-danger" onclick="deleteExpert(${e.id})" style="padding:6px 12px;font-size:11px;margin-left:6px"><i class="fas fa-trash"></i></button>
            </td>
        </tr>`;
    });
    
    html += '</tbody></table></div>';
    container.innerHTML = html;
}

function renderSettings(settings) {
    const container = document.getElementById('mainContent');
    if (!settings || typeof settings !== 'object') settings = {};
    
    container.innerHTML = `
        <div class="section-title">Настройки сайта</div>
        <form id="settingsForm">
            <div class="settings-grid">
                <div class="form-group"><label>Название сайта</label><input type="text" name="site_title" value="${escapeHtml(settings.site_title || '')}"></div>
                <div class="form-group"><label>Телефон</label><input type="text" name="phone" value="${escapeHtml(settings.phone || '')}"></div>
                <div class="form-group"><label>Telegram</label><input type="text" name="telegram" value="${escapeHtml(settings.telegram || '')}"></div>
                <div class="form-group"><label>Адрес</label><input type="text" name="address" value="${escapeHtml(settings.address || '')}"></div>
                <div class="form-group"><label>Режим работы</label><input type="text" name="work_hours" value="${escapeHtml(settings.work_hours || '')}"></div>
                <div class="form-group"><label>Заголовок Hero (строка 1)</label><input type="text" name="hero_title_line1" value="${escapeHtml(settings.hero_title_line1 || '')}"></div>
                <div class="form-group"><label>Заголовок Hero (строка 2)</label><input type="text" name="hero_title_line2" value="${escapeHtml(settings.hero_title_line2 || '')}"></div>
                <div class="form-group" style="grid-column:1/-1"><label>Описание Hero</label><textarea name="hero_desc">${escapeHtml(settings.hero_desc || '')}</textarea></div>
                <div class="form-group" style="grid-column:1/-1"><label>Плашка заказа</label><input type="text" name="order_badge" value="${escapeHtml(settings.order_badge || '')}"></div>
                <div class="form-group" style="grid-column:1/-1"><label>Подзаголовок заказа</label><input type="text" name="order_subtitle" value="${escapeHtml(settings.order_subtitle || '')}"></div>
            </div>
            <div class="modal-actions"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Сохранить</button></div>
        </form>`;
    
    document.getElementById('settingsForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const data = Object.fromEntries(new FormData(e.target));
        await fetch(API_BASE + 'settings.php', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        showToast('Сохранено');
    });
}

function openModal() { document.getElementById('modalOverlay').classList.add('active'); }
function closeModal() { document.getElementById('modalOverlay').classList.remove('active'); editingId = null; }

async function openProductModal(id = null) {
    editingId = id;
    let data = { name: '', description: '', price: '', category_id: '', image: '', sort_order: 0, active: 1 };
    let catOptions = '<option value="">Без категории</option>';
    
    try {
        const cats = await fetch(API_BASE + 'categories.php').then(r => r.json());
        if (Array.isArray(cats)) {
            catOptions += cats.map(c => `<option value="${c.id}">${escapeHtml(c.name)}</option>`).join('');
        }
        if (id) {
            const res = await fetch(API_BASE + 'products.php?id=' + id);
            const loaded = await res.json();
            if (loaded && loaded.id) data = loaded;
        }
    } catch(e) { console.error(e); }
    
    const modalContent = document.getElementById('modalContent');
    modalContent.innerHTML = `
        <h2>${id ? 'Редактировать' : 'Добавить'} товар</h2>
        <form id="itemForm">
            <div class="form-group"><label>Название *</label><input type="text" name="name" value="${escapeHtml(data.name)}" required></div>
            <div class="form-group"><label>Описание</label><textarea name="description">${escapeHtml(data.description || '')}</textarea></div>
            <div class="form-group"><label>Цена</label><input type="number" name="price" step="0.01" value="${data.price || ''}"></div>
            <div class="form-group"><label>Категория</label><select name="category_id">${catOptions}</select></div>
            <div class="form-group"><label>Фото URL</label><input type="text" name="image" value="${escapeHtml(data.image || '')}" placeholder="https://..."></div>
            <div class="form-group"><label>Порядок</label><input type="number" name="sort_order" value="${data.sort_order || 0}"></div>
            <div class="form-group"><label><input type="checkbox" name="active" ${data.active == 1 ? 'checked' : ''}> Активен</label></div>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Отмена</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Сохранить</button>
            </div>
        </form>`;
    
    if (data.category_id) {
        const sel = document.querySelector('[name="category_id"]');
        if (sel) sel.value = data.category_id;
    }
    
    document.getElementById('itemForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData(e.target);
        const payload = {
            name: fd.get('name'),
            description: fd.get('description'),
            price: fd.get('price') ? parseFloat(fd.get('price')) : null,
            category_id: fd.get('category_id') || null,
            image: fd.get('image') || null,
            sort_order: parseInt(fd.get('sort_order')) || 0,
            active: fd.get('active') ? 1 : 0
        };
        if (editingId) payload.id = editingId;
        
        const res = await fetch(API_BASE + 'products.php', {
            method: editingId ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        if (res.ok) { closeModal(); showToast('Сохранено'); loadTab('products'); }
    });
    openModal();
}

async function openCategoryModal(id = null) {
    editingId = id;
    let data = { name: '', icon: 'fa-smoking', sort_order: 0, active: 1 };
    if (id) {
        try {
            const res = await fetch(API_BASE + 'categories.php?id=' + id);
            const loaded = await res.json();
            if (loaded && loaded.id) data = loaded;
        } catch(e) {}
    }
    
    const modalContent = document.getElementById('modalContent');
    modalContent.innerHTML = `
        <h2>${id ? 'Редактировать' : 'Добавить'} категорию</h2>
        <form id="itemForm">
            <div class="form-group"><label>Название *</label><input type="text" name="name" value="${escapeHtml(data.name)}" required></div>
            <div class="form-group"><label>Иконка (fa-*)</label><input type="text" name="icon" value="${escapeHtml(data.icon)}" placeholder="fa-smoking"></div>
            <div class="form-group"><label>Порядок</label><input type="number" name="sort_order" value="${data.sort_order || 0}"></div>
            <div class="form-group"><label><input type="checkbox" name="active" ${data.active == 1 ? 'checked' : ''}> Активна</label></div>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Отмена</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Сохранить</button>
            </div>
        </form>`;
    
    document.getElementById('itemForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData(e.target);
        const payload = {
            name: fd.get('name'),
            icon: fd.get('icon'),
            sort_order: parseInt(fd.get('sort_order')) || 0,
            active: fd.get('active') ? 1 : 0
        };
        if (editingId) payload.id = editingId;
        
        const res = await fetch(API_BASE + 'categories.php', {
            method: editingId ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        if (res.ok) { closeModal(); showToast('Сохранено'); loadTab('categories'); }
    });
    openModal();
}

async function openExpertModal(id = null) {
    editingId = id;
    let data = { name: '', role: '', description: '', icon: 'fa-user', sort_order: 0, active: 1 };
    if (id) {
        try {
            const res = await fetch(API_BASE + 'experts.php?id=' + id);
            const loaded = await res.json();
            if (loaded && loaded.id) data = loaded;
        } catch(e) {}
    }
    
    const modalContent = document.getElementById('modalContent');
    modalContent.innerHTML = `
        <h2>${id ? 'Редактировать' : 'Добавить'} эксперта</h2>
        <form id="itemForm">
            <div class="form-group"><label>Имя *</label><input type="text" name="name" value="${escapeHtml(data.name)}" required></div>
            <div class="form-group"><label>Должность</label><input type="text" name="role" value="${escapeHtml(data.role || '')}"></div>
            <div class="form-group"><label>Описание</label><textarea name="description">${escapeHtml(data.description || '')}</textarea></div>
            <div class="form-group"><label>Иконка (fa-*)</label><input type="text" name="icon" value="${escapeHtml(data.icon)}" placeholder="fa-user"></div>
            <div class="form-group"><label><input type="checkbox" name="active" ${data.active == 1 ? 'checked' : ''}> Активен</label></div>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Отмена</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Сохранить</button>
            </div>
        </form>`;
    
    document.getElementById('itemForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData(e.target);
        const payload = {
            name: fd.get('name'),
            role: fd.get('role') || '',
            description: fd.get('description') || '',
            icon: fd.get('icon') || 'fa-user',
            sort_order: 0,
            active: fd.get('active') ? 1 : 0
        };
        if (editingId) payload.id = editingId;
        
        const res = await fetch(API_BASE + 'experts.php', {
            method: editingId ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        if (res.ok) { closeModal(); showToast('Сохранено'); loadTab('experts'); }
    });
    openModal();
}

function editProduct(id) { openProductModal(id); }
function editCategory(id) { openCategoryModal(id); }
function editExpert(id) { openExpertModal(id); }

async function deleteProduct(id) {
    if (!confirm('Удалить товар?')) return;
    await fetch(API_BASE + 'products.php?id=' + id, { method: 'DELETE' });
    showToast('Удалено');
    loadTab('products');
}

async function deleteCategory(id) {
    if (!confirm('Удалить категорию? Убедитесь, что в ней нет товаров.')) return;
    const res = await fetch(API_BASE + 'categories.php?id=' + id, { method: 'DELETE' });
    const data = await res.json();
    if (data.error) { showToast(data.error, true); return; }
    showToast('Удалено');
    loadTab('categories');
}

async function deleteExpert(id) {
    if (!confirm('Удалить эксперта?')) return;
    await fetch(API_BASE + 'experts.php?id=' + id, { method: 'DELETE' });
    showToast('Удалено');
    loadTab('experts');
}

function showToast(msg, isError = false) {
    const toast = document.getElementById('toast');
    toast.textContent = msg;
    toast.className = 'toast' + (isError ? ' error' : '');
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3000);
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.admin-nav a').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            document.querySelectorAll('.admin-nav a').forEach(l => l.classList.remove('active'));
            link.classList.add('active');
            loadTab(link.dataset.tab);
        });
    });
    
    document.getElementById('modalOverlay').addEventListener('click', (e) => {
        if (e.target === e.currentTarget) closeModal();
    });
    
    document.getElementById('logoutBtn').addEventListener('click', logout);
    
    fetch(API_BASE + 'auth.php')
        .then(res => res.json())
        .then(data => {
            if (data.auth) {
                document.getElementById('loginContainer').style.display = 'none';
                document.getElementById('adminLayout').style.display = 'block';
                loadTab('categories');
            }
        })
        .catch(() => {});
});
</script>
</body>
</html>