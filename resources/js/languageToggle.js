// File: language-switcher.js

const translations = {
    pt: {
        nome: "Vini Aguiar",
        nomeCompleto: "Vinicius de Aguiar Benvinda",
        bioCurta: "Amo música, design, programação e um bom café.",
        cargo: "Desenvolvedor & UX/UI Designer",
        sobreTitulo: "Sobre Mim",
        sobreTexto1: "Sou desenvolvedor e UX/UI designer, apaixonado por criar experiências digitais intuitivas e funcionais. Tenho mais de 6 anos de experiência com Laravel, WordPress, Flutter, n8n e APIs como OpenAI e Asaas.",
        sobreTexto2: "Atuo no desenvolvimento de sites, sistemas web, automações e apps sob demanda, com foco em design centrado no usuário. Também trabalho com infraestrutura usando Docker e servidores Linux.",
        sobreTexto3: "Gosto de transformar ideias em soluções reais, unindo tecnologia, criatividade e responsabilidade em cada projeto.",
        arcadeTitulo: "Arcade",
        arcadeSub: "Use as setas do teclado",
        contatosTitulo: "Contatos - Projetos",
        introTitulo: "Clique para Jogar",
        introSub: "Use as setas do teclado",
        gameOverTitulo: "Game Over",
        gameOverSub: "Clique para reiniciar",
    },
    en: {
        nome: "Vini Aguiar",
        nomeCompleto: "Vinicius de Aguiar Benvinda",
        bioCurta: "I love music, design, coding and a good coffee.",
        cargo: "Developer & UX/UI Designer",
        sobreTitulo: "About Me",
        sobreTexto1: "I am a developer and UX/UI designer passionate about creating intuitive and functional digital experiences. I have over 6 years of experience with Laravel, WordPress, Flutter, n8n, and APIs like OpenAI and Asaas.",
        sobreTexto2: "I work on website development, web systems, automations, and custom apps, always focusing on user-centered design. I also handle infrastructure using Docker and Linux servers.",
        sobreTexto3: "I enjoy turning ideas into real solutions, combining technology, creativity, and responsibility in every project.",
        arcadeTitulo: "Arcade",
        arcadeSub: "Use the arrow keys",
        contatosTitulo: "Contacts - Projects",
        introTitulo: "Click to Play",
        introSub: "Use the arrow keys",
        gameOverTitulo: "Game Over",
        gameOverSub: "Click to restart",
    }
};

function updateLanguage(lang) {
    const mapping = [
        { selector: '#nome', key: 'nome' },
        { selector: '#cargo', key: 'cargo' },
        { selector: '#card-bio h3', key: 'nomeCompleto' },
        { selector: '#card-bio p', key: 'bioCurta' },
        { selector: '#card-sobre h3', key: 'sobreTitulo' },
        { selector: '#card-contatos h3', key: 'arcadeTitulo' },
        { selector: '#card-contatos h1', key: 'arcadeSub' },
        { selector: '#card-contatos h4', key: 'contatosTitulo' },
    ];

    mapping.forEach(({ selector, key }) => {
        const element = document.querySelector(selector);
        if (element) element.textContent = translations[lang][key];
    });

    const sobreTexts = ['sobreTexto1', 'sobreTexto2', 'sobreTexto3'];
    const sobreParagraphs = document.querySelectorAll('#card-sobre p');
    sobreParagraphs.forEach((p, i) => {
        if (translations[lang][sobreTexts[i]]) p.textContent = translations[lang][sobreTexts[i]];
    });

    // Atualiza strings do minigame (intro e game over) se expostas globalmente
    try {
        if (window.MINIGAME_I18N && window.MINIGAME_I18N.setTexts) {
            window.MINIGAME_I18N.setTexts({
                introTitle: translations[lang].introTitulo,
                introSub: translations[lang].introSub,
                overTitle: translations[lang].gameOverTitulo,
                overSub: translations[lang].gameOverSub,
            });
        }
    } catch (e) { /* noop */ }

    highlightSelectedLanguage(lang);
    localStorage.setItem('selectedLanguage', lang);
}

function highlightSelectedLanguage(lang) {
    ['pt', 'en'].forEach(code => {
        const btn = document.getElementById(`lang-${code}`);
        if (btn) {
            btn.classList.toggle('bg-black', code === lang);
            btn.classList.toggle('dark:bg-white', code === lang);
            btn.classList.toggle('text-white', code === lang);
            btn.classList.toggle('dark:text-black', code === lang);
            btn.classList.toggle('bg-transparent', code !== lang);
            btn.classList.toggle('text-current', code !== lang);
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const langPtBtn = document.getElementById('lang-pt');
    const langEnBtn = document.getElementById('lang-en');

    if (langPtBtn) langPtBtn.addEventListener('click', () => updateLanguage('pt'));
    if (langEnBtn) langEnBtn.addEventListener('click', () => updateLanguage('en'));

    const savedLang = localStorage.getItem('selectedLanguage') || 'pt';
    updateLanguage(savedLang);
});
