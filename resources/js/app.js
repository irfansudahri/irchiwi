import { createApp } from 'vue';
import HeroCarousel from './components/HeroCarousel.vue';
import PortfolioShowcase from './components/PortfolioShowcase.vue';
import ContactForm from './components/ContactForm.vue';

const heroEl = document.getElementById('hero-carousel-app');
if (heroEl) {
    const slidesScript = document.getElementById('irchiwi-hero-slides');
    const slides = slidesScript ? JSON.parse(slidesScript.textContent || '[]') : [];
    createApp(HeroCarousel, { slides }).mount(heroEl);
}

const portfolioEl = document.getElementById('portfolio-showcase');
if (portfolioEl) {
    const dataScript = document.getElementById('irchiwi-projects-data');
    const projects = dataScript ? JSON.parse(dataScript.textContent || '[]') : [];
    createApp(PortfolioShowcase, { projects }).mount(portfolioEl);
}

const contactEl = document.getElementById('contact-form-app');
if (contactEl) {
    const servicesScript = document.getElementById('irchiwi-services-data');
    const services = servicesScript ? JSON.parse(servicesScript.textContent || '[]') : [];
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const action = contactEl.dataset.action || '/inquiries';

    createApp(ContactForm, {
        action,
        csrfToken,
        services,
    }).mount(contactEl);
}

// Accessible show/hide password toggle for Blade sign-in form (no inline JS for strict CSP)
const togglePasswordBtn = document.getElementById('toggle-password');
const passwordInput = document.getElementById('password');
if (togglePasswordBtn && passwordInput) {
    togglePasswordBtn.addEventListener('click', () => {
        const isShown = passwordInput.type === 'text';
        passwordInput.type = isShown ? 'password' : 'text';
        togglePasswordBtn.setAttribute('aria-pressed', isShown ? 'false' : 'true');
        togglePasswordBtn.textContent = isShown ? 'Tampilkan' : 'Sembunyikan';
    });
}
