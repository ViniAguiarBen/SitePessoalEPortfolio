// File: language-switcher.js

import { animate, stagger } from "motion";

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

function fadeOutIn(callback) {
    const content = document.getElementById('content');
    if (!content) return callback();

    content.style.transition = 'opacity 0.4s';
    content.style.opacity = '0';

    setTimeout(() => {
        callback();
        content.style.opacity = '1';
    }, 400);
}

function updateLanguage(lang) {
    fadeOutIn(() => {
        const mapping = [
            { selector: '#nome', key: 'nome' },
            { selector: '#cargo', key: 'cargo' },
            { selector: '#card-bio h3', key: 'nomeCompleto' },
            { selector: '#card-bio p', key: 'bioCurta' },
            { selector: '#card-sobre h3', key: 'sobreTitulo' },
            { selector: '#card-curriculo h3', key: 'curriculoTitulo' },
            { selector: '#card-curriculo a', key: 'verCurriculo' }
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

        const curriculoItems = ['experiencia', 'habilidades', 'formacao'];
        const curriculoParagraphs = document.querySelectorAll('#card-curriculo p.text-lg');
        curriculoParagraphs.forEach((p, i) => {
            if (translations[lang][curriculoItems[i]]) p.textContent = translations[lang][curriculoItems[i]];
        });

        highlightSelectedLanguage(lang);
        localStorage.setItem('selectedLanguage', lang);
    });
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

export function splitText(id, startDelay = 0) {
    const element = document.getElementById(id);
    if (!element) return;

    const text = element.textContent.trim();
    if (!text) return;

    element.innerHTML = "";

    const spans = [...text].map((char) => {
        const span = document.createElement("span");
        span.textContent = char === " " ? "\u00A0" : char;
        span.style.display = "inline-block";
        span.style.opacity = 0;
        element.appendChild(span);
        return span;
    });

    animate(
        spans,
        { opacity: [0, 1], y: [20, 0] },
        {
            delay: stagger(0.05, { start: startDelay }),
            duration: 0.4,
            easing: "ease-out"
        }
    );
}

document.addEventListener('DOMContentLoaded', () => {
    const langPtBtn = document.getElementById('lang-pt');
    const langEnBtn = document.getElementById('lang-en');

    if (langPtBtn) langPtBtn.addEventListener('click', () => updateLanguage('pt'));
    if (langEnBtn) langEnBtn.addEventListener('click', () => updateLanguage('en'));

    const savedLang = localStorage.getItem('selectedLanguage') || 'pt';
    updateLanguage(savedLang);
});
