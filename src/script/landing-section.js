const observerOptions = {
 threshold: 0.2,
 rootMargin: '0px 0px -100px 0px'
};
const observer = new IntersectionObserver((entries) => {
 entries.forEach(entry => {
 if (entry.isIntersecting) {
 entry.target.style.opacity = '1';
 entry.target.style.transform = 'translateY(0)';
 }
 });
}, observerOptions);
// Seleciona todos os elementos que devem ter animação
document.querySelectorAll('.comparison-card, .mini-stat,.learn-more-card').forEach(el => {
 el.style.opacity = '0';
 el.style.transform = 'translateY(30px)';
 el.style.transition = 'all 0.6s ease';
 observer.observe(el);
});
// Opcional: Log para debug (remover em produção)
console.log('✅ Landing Sections: Animações carregadas');