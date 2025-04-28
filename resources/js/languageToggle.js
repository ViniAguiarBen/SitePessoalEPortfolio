const translations = {
    pt: {
        nome: "Vini Aguiar",
        nomeCompleto: "Vinicius de Aguiar Benvinda",
        bioCurta: "Amo música, programação e um bom café.",
        cargo: "Desenvolvedor Full Stack",
        sobreTitulo: "Sobre Mim",
        sobreTexto1: "Sou desenvolvedor Full Stack com foco em resolver problemas com código limpo, soluções escaláveis e entregas eficientes. Tenho mais de 6 anos de experiência com Laravel, Flutter, n8n e APIs como OpenAI e Asaas.",
        sobreTexto2: "Trabalho com sistemas web, automações e apps sob demanda. Também atuo com infraestrutura usando Docker e servidores Linux.",
        sobreTexto3: "Curto transformar ideias em soluções reais, com agilidade, responsabilidade e paixão por tecnologia.",
        curriculoTitulo: "Currículo",
        experiencia: "Experiência",
        habilidades: "Habilidades",
        formacao: "Formação",
        verCurriculo: "Ver Currículo"
    },
    en: {
        nome: "Vini Aguiar",
        nomeCompleto: "Vinicius de Aguiar Benvinda",
        bioCurta: "I love music, coding and a good coffee.",
        cargo: "Full Stack Developer",
        sobreTitulo: "About Me",
        sobreTexto1: "I am a Full Stack Developer focused on solving problems with clean code, scalable solutions, and efficient deliveries. I have over 6 years of experience with Laravel, Flutter, n8n, and APIs like OpenAI and Asaas.",
        sobreTexto2: "I work with web systems, automations, and custom apps. I also handle infrastructure using Docker and Linux servers.",
        sobreTexto3: "I enjoy transforming ideas into real solutions with agility, responsibility, and a passion for technology.",
        curriculoTitulo: "Resume",
        experiencia: "Experience",
        habilidades: "Skills",
        formacao: "Education",
        verCurriculo: "View Resume"
    }
};

function updateLanguage(lang) {
    document.getElementById('nome').textContent = translations[lang].nome;
    document.getElementById('cargo').textContent = translations[lang].cargo;

    // Atualizar Bio
    document.querySelector('#card-bio h3').textContent = translations[lang].nomeCompleto;
    document.querySelector('#card-bio p').textContent = translations[lang].bioCurta;

    // Atualizar Sobre Mim
    document.querySelector('#card-sobre h3').textContent = translations[lang].sobreTitulo;
    const sobreParagraphs = document.querySelectorAll('#card-sobre p');
    sobreParagraphs[0].textContent = translations[lang].sobreTexto1;
    sobreParagraphs[1].textContent = translations[lang].sobreTexto2;
    sobreParagraphs[2].textContent = translations[lang].sobreTexto3;

    // Atualizar Currículo
    document.querySelector('#card-curriculo h3').textContent = translations[lang].curriculoTitulo;
    const curriculoItems = document.querySelectorAll('#card-curriculo p.text-lg');
    curriculoItems[0].textContent = translations[lang].experiencia;
    curriculoItems[1].textContent = translations[lang].habilidades;
    curriculoItems[2].textContent = translations[lang].formacao;
    document.querySelector('#card-curriculo a').textContent = translations[lang].verCurriculo;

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

    langPtBtn.addEventListener('click', () => updateLanguage('pt'));
    langEnBtn.addEventListener('click', () => updateLanguage('en'));

    // Quando a página carregar, verificar se já tem idioma salvo
    const savedLang = localStorage.getItem('selectedLanguage') || 'pt'; // padrão: português
    updateLanguage(savedLang);
});
