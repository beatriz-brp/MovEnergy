// Footer Accordion - Compatível com carregamento dinâmico de HTML
let footerInitialized = false;

function initFooter() {
  
  // Previne inicialização múltipla
  if (footerInitialized) return;
  
  // ============================================
  // ACCORDION MOBILE
  // ============================================
  const footerSections = document.querySelectorAll('.footer-section[data-accordion]');
  
  if (footerSections.length === 0) return;
  
  footerSections.forEach((section) => {
    const toggle = section.querySelector('.footer-accordion-toggle');
    
    if (toggle) {
      // Remove listeners antigos (se existirem)
      const newToggle = toggle.cloneNode(true);
      toggle.parentNode.replaceChild(newToggle, toggle);
      
      newToggle.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        
        const isActive = section.classList.contains('active');
        
        // Fecha todas as seções
        footerSections.forEach(sec => {
          sec.classList.remove('active');
        });
        
        // Abre a seção clicada se não estava ativa
        if (!isActive) {
          section.classList.add('active');
        }
      });
    }
  });

  // ============================================
  // NEWSLETTER FORM
  // ============================================
  const newsletterForm = document.getElementById('newsletterForm');
  
  if (newsletterForm) {
    newsletterForm.addEventListener('submit', function(e) {
      e.preventDefault();
      
      const input = this.querySelector('.newsletter-input');
      const button = this.querySelector('.newsletter-btn');
      const email = input.value.trim();
      
      // Validação básica
      if (!email || !email.includes('@')) {
        input.focus();
        return;
      }
      
      // Feedback visual de sucesso
      const originalHTML = button.innerHTML;
      button.innerHTML = '<i class="fa-solid fa-check"></i>';
      button.style.background = 'linear-gradient(135deg, #10B981, #059669)';
      button.disabled = true;
      
      // Reset após 2 segundos
      setTimeout(() => {
        button.innerHTML = originalHTML;
        button.style.background = '';
        button.disabled = false;
        input.value = '';
      }, 2000);
    });
  }

  // ============================================
  // SMOOTH SCROLL PARA LINKS INTERNOS
  // ============================================
  const allLinks = document.querySelectorAll('.footer-links a, .footer-icon-grid a, .footer-bottom-links a');
  
  allLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      const href = this.getAttribute('href');
      
      // Se for âncora interna (#)
      if (href && href.startsWith('#') && href.length > 1) {
        e.preventDefault();
        
        const targetElement = document.querySelector(href);
        
        if (targetElement) {
          targetElement.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      }
    });
  });

  // ============================================
  // FECHA ACCORDIONS AO REDIMENSIONAR PARA DESKTOP
  // ============================================
  let lastWidth = window.innerWidth;
  
  window.addEventListener('resize', () => {
    const currentWidth = window.innerWidth;
    
    // Se mudou de mobile para desktop
    if (lastWidth <= 768 && currentWidth > 768) {
      footerSections.forEach(section => {
        section.classList.remove('active');
      });
    }
    
    lastWidth = currentWidth;
  });

  // ============================================
  // ACESSIBILIDADE - NAVEGAÇÃO POR TECLADO
  // ============================================
  footerSections.forEach(section => {
    const toggle = section.querySelector('.footer-accordion-toggle');
    
    if (toggle) {
      toggle.addEventListener('keydown', (e) => {
        // Enter ou Espaço para toggle
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          toggle.click();
        }
      });
    }
  });

  footerInitialized = true;
}

// ============================================
// INICIALIZAÇÃO - Aguarda carregamento do footer
// ============================================

const observer = new MutationObserver(() => {
  if (footerInitialized) return;
  
  const footerExists = document.querySelector('.footer-section[data-accordion]');
  if (footerExists) {
    setTimeout(initFooter, 200);
    observer.disconnect();
  }
});

// Começa a observar o body quando disponível
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => {
    if (document.body) {
      observer.observe(document.body, {
        childList: true,
        subtree: true
      });
    }
  });
} else {
  if (document.body) {
    observer.observe(document.body, {
      childList: true,
      subtree: true
    });
  }
  
  // Também tenta inicializar direto caso o footer já esteja presente
  const footerExists = document.querySelector('.footer-section[data-accordion]');
  if (footerExists) {
    setTimeout(initFooter, 100);
  }
}