const API = '/api/';

function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    const div = document.createElement('div');
    div.textContent = String(text);
    return div.innerHTML;
}

function confirmAge() {
    localStorage.setItem('tabakman_age_confirmed', 'true');
    document.getElementById('ageGate').classList.add('hidden');
    setTimeout(() => {
        document.getElementById('ageGate').style.display = 'none';
    }, 600);
}

function checkAge() {
    if (localStorage.getItem('tabakman_age_confirmed') === 'true') {
        const gate = document.getElementById('ageGate');
        if (gate) gate.style.display = 'none';
    }
}

const CATEGORIES = [
    {id:1, name:'Одноразовые электронные сигареты', icon:'fa-bolt', active:1},
    {id:2, name:'Вейпы и электронные сигареты', icon:'fa-wind', active:1},
    {id:3, name:'GLO и нагреватели', icon:'fa-fire', active:1},
    {id:4, name:'IQOS и стики', icon:'fa-temperature-high', active:1},
    {id:5, name:'Картриджи и испарители', icon:'fa-fill-drip', active:1},
    {id:6, name:'Жидкости для вейпа', icon:'fa-flask', active:1},
    {id:7, name:'Никотиновые пластинки', icon:'fa-layer-group', active:1},
    {id:8, name:'Кальяны', icon:'fa-wind', active:1},
    {id:9, name:'Кальянные смеси', icon:'fa-leaf', active:1},
    {id:10, name:'Уголь для кальяна', icon:'fa-fire-alt', active:1},
    {id:11, name:'Аксессуары для кальяна', icon:'fa-tools', active:1},
    {id:12, name:'Сигаретный табак', icon:'fa-smoking', active:1},
    {id:13, name:'Трубочный табак', icon:'fa-smoking', active:1},
    {id:14, name:'Жевательный табак', icon:'fa-chew', active:1},
    {id:15, name:'Нюхательный табак', icon:'fa-hand-sparkles', active:1},
    {id:16, name:'Аксессуары для самокруток', icon:'fa-hand-sparkles', active:1},
    {id:17, name:'Сигары и сигариллы', icon:'fa-cigar', active:1},
    {id:18, name:'Сигареты', icon:'fa-smoking', active:1},
    {id:19, name:'Папиросы', icon:'fa-scroll', active:1},
    {id:20, name:'Зажигалки и аксессуары', icon:'fa-fire', active:1},
    {id:21, name:'Импортные напитки', icon:'fa-wine-bottle', active:1},
    {id:22, name:'Курительные трубки', icon:'fa-smoking', active:1}
];

const EXPERTS = [
    {id:1, name:'Михаил', role:'Сигарный сомелье', description:'15 лет опыта, сертифицированный эксперт Habanos S.A.', icon:'fa-user-tie', active:1},
    {id:2, name:'Артур', role:'Кальянный мастер', description:'Чемпион России по кальянному искусству 2023', icon:'fa-user', active:1},
    {id:3, name:'Елена', role:'Табачный блендер', description:'Создаёт уникальные купажи для гурманов', icon:'fa-user-tie', active:1},
    {id:4, name:'Кристина', role:'Администратор', description:'Организует идеальное обслуживание', icon:'fa-user', active:1}
];

function renderCategories() {
    const grid = document.getElementById('categoriesGrid');
    if (!grid) return;
    
    let html = '';
    CATEGORIES.filter(c => c.active == 1).forEach(cat => {
        html += `
            <div class="category-card" onclick="location.href='/catalog.html?category=${cat.id}'" style="cursor:pointer;">
                <i class="fas ${escapeHtml(cat.icon || 'fa-smoking')} category-icon"></i>
                <h3>${escapeHtml(cat.name)}</h3>
            </div>
        `;
    });
    grid.innerHTML = html;
}

function renderExperts() {
    const grid = document.getElementById('expertsGrid');
    if (!grid) return;
    
    let html = '';
    EXPERTS.filter(e => e.active == 1).forEach(exp => {
        html += `
            <div class="expert-card">
                <i class="fas ${escapeHtml(exp.icon || 'fa-user')} expert-icon"></i>
                <div class="expert-name">${escapeHtml(exp.name)}</div>
                <div class="expert-role">${escapeHtml(exp.role || '')}</div>
                <div class="expert-desc">${escapeHtml(exp.description || '')}</div>
            </div>
        `;
    });
    grid.innerHTML = html;
}

async function loadData() {
    checkAge();
    
    renderCategories();
    renderExperts();
    
    initAnimations();
}

function initAnimations() {
    gsap.registerPlugin(ScrollTrigger);
    
    const preloaderTl = gsap.timeline();
    preloaderTl
        .to('.preloader-text span', { y: 0, duration: 0.6, stagger: 0.05, ease: 'power3.out', delay: 0.3 })
        .to('.preloader-line', { scaleX: 1, duration: 0.8, ease: 'power2.inOut' }, '-=0.3')
        .to('.preloader', { yPercent: -100, duration: 0.8, ease: 'power3.inOut', delay: 0.3 });
    
    preloaderTl
        .from('.hero-title .line span', { y: '100%', duration: 1, stagger: 0.15, ease: 'power4.out' }, '-=0.2')
        .to('.hero-desc', { y: 0, opacity: 1, duration: 0.8, ease: 'power3.out' }, '-=0.6')
        .to('.hero-buttons', { y: 0, opacity: 1, duration: 0.8, ease: 'power3.out' }, '-=0.6')
        .to('.hero-visual', { scale: 1, opacity: 1, duration: 1, ease: 'power3.out' }, '-=1')
        .to('.scroll-indicator', { opacity: 1, duration: 0.6 }, '-=0.4');
    
    document.querySelectorAll('.section-header').forEach(header => {
        gsap.fromTo(header, { y: 30, opacity: 0 }, {
            scrollTrigger: { trigger: header, start: 'top 85%', onEnter: () => header.classList.add('visible') },
            y: 0, opacity: 1, duration: 0.8, ease: 'power3.out'
        });
    });
    
    gsap.fromTo('.category-card', { y: 30, opacity: 0 }, {
        scrollTrigger: { trigger: '.categories-grid', start: 'top 80%' },
        y: 0, opacity: 1, duration: 0.5, stagger: 0.03, ease: 'power3.out'
    });
    
    gsap.fromTo('.expert-card', { y: 40, opacity: 0 }, {
        scrollTrigger: { trigger: '.experts-grid', start: 'top 80%' },
        y: 0, opacity: 1, duration: 0.6, stagger: 0.1, ease: 'power3.out'
    });
    
    document.querySelectorAll('.benefit-card').forEach((card, index) => {
        gsap.fromTo(card, { x: index % 2 === 0 ? -30 : 30, opacity: 0 }, {
            scrollTrigger: { trigger: card, start: 'top 85%' },
            x: 0, opacity: 1, duration: 0.8, ease: 'power3.out'
        });
    });
    
    gsap.fromTo('.order-subtitle', { y: 20, opacity: 0 }, {
        scrollTrigger: { trigger: '.order-section', start: 'top 70%' },
        y: 0, opacity: 1, duration: 0.8, delay: 0.2, ease: 'power3.out'
    });
    
    gsap.fromTo('.order-features', { opacity: 0 }, {
        scrollTrigger: { trigger: '.order-features', start: 'top 85%' },
        opacity: 1, duration: 0.6, delay: 0.4
    });
    
    gsap.fromTo('.order-btn', { y: 20, opacity: 0 }, {
        scrollTrigger: { trigger: '.order-btn', start: 'top 90%' },
        y: 0, opacity: 1, duration: 0.8, delay: 0.6, ease: 'power3.out'
    });
    
    gsap.fromTo('.contact-item', { x: -20, opacity: 0 }, {
        scrollTrigger: { trigger: '.contacts-info', start: 'top 75%' },
        x: 0, opacity: 1, duration: 0.6, stagger: 0.15, ease: 'power3.out'
    });
    
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                const offset = target.offsetTop - 80;
                window.scrollTo({ top: offset, behavior: 'smooth' });
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', loadData);