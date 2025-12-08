// ========================================
// HEADER.JS - NAVEGAÇÃO MOVENERGY
// Versão completa com MutationObserver
// Suporta header incluído via HTML e inline
// ========================================

class MovEnergyNav {
  constructor() {
    this.navbar = document.querySelector('header');
    this.hamburger = document.querySelector('.hamburger');
    this.nav = document.querySelector('.nav');
    this.body = document.body;
    this.isMenuOpen = false;
    this.scrollThreshold = 50;
    
    // Dropdowns
    this.dropdowns = document.querySelectorAll('.dropdown');
    this.userDropdown = document.querySelector('.user-dropdown');
    this.userBtn = document.querySelector('.user-btn');
    
    this.init();
  }

  init() {
    this.setupEventListeners();
    this.setActiveLink();
    this.handleScroll();
    this.setupDropdowns();
    this.setupUserMenu();
    this.setupLogoNavigation();
    console.log('✅ MovEnergy Navigation initialized');
  }

  // ========================================
  // EVENT LISTENERS
  // ========================================
  setupEventListeners() {
    // Mobile menu toggle
    if (this.hamburger) {
      this.hamburger.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        this.toggleMobileMenu();
      });
    }

    // Close mobile menu when clicking on links
    const navLinks = document.querySelectorAll('.nav-links a, .dropdown-menu a, .nav-link');
    navLinks.forEach(link => {
      link.addEventListener('click', () => {
        if (this.isMenuOpen) {
          this.closeMobileMenu();
        }
      });
    });

    // Handle scroll effects
    let scrollTimeout;
    window.addEventListener('scroll', () => {
      if (scrollTimeout) {
        window.cancelAnimationFrame(scrollTimeout);
      }
      scrollTimeout = window.requestAnimationFrame(() => {
        this.handleScroll();
      });
    }, { passive: true });

    // Handle resize events
    window.addEventListener('resize', () => {
      if (window.innerWidth > 768 && this.isMenuOpen) {
        this.closeMobileMenu();
      }
      this.handleMobileDropdowns();
    });

    // Handle escape key
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        if (this.isMenuOpen) {
          this.closeMobileMenu();
        }
        this.closeAllDropdowns();
      }
    });

    // Fechar menu ao clicar fora
    document.addEventListener('click', (e) => {
      const isClickInsideNav = this.nav?.contains(e.target);
      const isClickOnHamburger = this.hamburger?.contains(e.target);
      
      if (!isClickInsideNav && !isClickOnHamburger && this.isMenuOpen) {
        this.closeMobileMenu();
      }
    });

    // Smooth scroll for anchor links
    this.setupSmoothScroll();
  }

  // ========================================
  // MOBILE MENU
  // ========================================
  toggleMobileMenu() {
    if (this.isMenuOpen) {
      this.closeMobileMenu();
    } else {
      this.openMobileMenu();
    }
  }

  openMobileMenu() {
    this.isMenuOpen = true;
    this.hamburger?.classList.add('active');
    this.nav?.classList.add('active');
    this.body.classList.add('menu-open');

    // ARIA attributes
    if (this.hamburger) {
      this.hamburger.setAttribute('aria-expanded', 'true');
    }
  }

  closeMobileMenu() {
    this.isMenuOpen = false;
    this.hamburger?.classList.remove('active');
    this.nav?.classList.remove('active');
    this.body.classList.remove('menu-open');

    // ARIA attributes
    if (this.hamburger) {
      this.hamburger.setAttribute('aria-expanded', 'false');
    }
  }

  // ========================================
  // DROPDOWNS
  // ========================================
  setupDropdowns() {
    this.dropdowns.forEach(dropdown => {
      const toggle = dropdown.querySelector('.dropdown-toggle');
      
      if (toggle) {
        // Desktop: hover
        if (window.innerWidth > 768) {
          dropdown.addEventListener('mouseenter', () => {
            this.closeAllDropdowns();
            dropdown.classList.add('active');
          });
          
          dropdown.addEventListener('mouseleave', () => {
            dropdown.classList.remove('active');
          });
        }
        
        // Click (mobile e desktop)
        toggle.addEventListener('click', (e) => {
          e.preventDefault();
          e.stopPropagation();
          
          const isActive = dropdown.classList.contains('active');
          this.closeAllDropdowns();
          
          if (!isActive) {
            dropdown.classList.add('active');
          }
        });
      }
    });

    // Fechar dropdowns ao clicar fora
    document.addEventListener('click', (e) => {
      if (!e.target.closest('.dropdown') && !e.target.closest('.user-dropdown')) {
        this.closeAllDropdowns();
      }
    });
  }

  closeAllDropdowns() {
    this.dropdowns.forEach(dropdown => {
      dropdown.classList.remove('active');
    });
    
    if (this.userDropdown) {
      this.userDropdown.classList.remove('active');
    }
  }

  // ========================================
  // USER MENU
  // ========================================
  setupUserMenu() {
    if (this.userBtn && this.userDropdown) {
      this.userBtn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        
        // Fecha outros dropdowns
        this.dropdowns.forEach(dropdown => {
          dropdown.classList.remove('active');
        });
        
        // Toggle user dropdown
        this.userDropdown.classList.toggle('active');
      });

      // Fechar ao clicar fora
      document.addEventListener('click', (e) => {
        if (!this.userDropdown.contains(e.target)) {
          this.userDropdown.classList.remove('active');
        }
      });
    }
  }

  // ========================================
  // LOGO NAVIGATION
  // ========================================
  setupLogoNavigation() {
    const logo = document.querySelector('.logoMov');
    if (logo) {
      // Navegação por teclado
      logo.addEventListener('keypress', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          
          // Verificar se tem onclick
          const onclickAttr = logo.getAttribute('onclick');
          if (onclickAttr) {
            const match = onclickAttr.match(/location\.href='([^']+)'/);
            if (match) {
              location.href = match[1];
            }
          } else {
            // Fallback para index.html
            location.href = 'index.html';
          }
        }
      });
    }
  }

  // ========================================
  // SCROLL EFFECT
  // ========================================
  handleScroll() {
    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

    if (scrollTop > this.scrollThreshold) {
      this.navbar?.classList.add('scrolled');
    } else {
      this.navbar?.classList.remove('scrolled');
    }
  }

  // ========================================
  // ACTIVE LINK
  // ========================================
  setActiveLink() {
    const currentPath = window.location.pathname;
    const currentPage = currentPath.split('/').pop() || 'index.html';

    const navLinks = document.querySelectorAll('.nav-link, .dropdown-menu a');
    navLinks.forEach(link => {
      link.classList.remove('active');

      const linkPath = link.getAttribute('href');
      if (linkPath === currentPage ||
          linkPath === currentPath ||
          (currentPage === '' && linkPath === 'index.html') ||
          (currentPage === 'dashboard_admin.php' && linkPath === 'dashboard_admin.php') ||
          (currentPage === 'dashboardadmin.php' && linkPath === 'dashboardadmin.php')) {
        link.classList.add('active');
      }
    });
  }

  // ========================================
  // SMOOTH SCROLL
  // ========================================
  setupSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href === '#' || href === '#!') return;
        
        e.preventDefault();
        const target = document.querySelector(href);

        if (target) {
          const headerOffset = 80;
          const elementPosition = target.getBoundingClientRect().top;
          const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

          window.scrollTo({
            top: offsetPosition,
            behavior: 'smooth'
          });
        }
      });
    });
  }

  // ========================================
  // MOBILE DROPDOWNS
  // ========================================
  handleMobileDropdowns() {
    if (window.innerWidth <= 768) {
      this.dropdowns.forEach(dropdown => {
        // Remove hover events
        dropdown.replaceWith(dropdown.cloneNode(true));
      });
      // Re-setup dropdowns for mobile
      this.dropdowns = document.querySelectorAll('.dropdown');
      this.setupDropdowns();
    }
  }

  // ========================================
  // PUBLIC METHODS
  // ========================================
  
  /**
   * Manually set active navigation item
   */
  setActive(href) {
    const navLinks = document.querySelectorAll('.nav-link, .dropdown-menu a');
    navLinks.forEach(link => {
      link.classList.remove('active');
      if (link.getAttribute('href') === href) {
        link.classList.add('active');
      }
    });
  }

  /**
   * Get current navigation state
   */
  getState() {
    return {
      isMenuOpen: this.isMenuOpen,
      isScrolled: this.navbar?.classList.contains('scrolled') || false,
      activeLink: document.querySelector('.nav-link.active, .dropdown-menu a.active')?.getAttribute('href') || null
    };
  }
}

// ========================================
// INICIALIZAÇÃO COM MUTATION OBSERVER
// ========================================
function initHeaderWhenReady() {
  // Verificar se o header já existe
  if (document.querySelector('header')) {
    console.log('🎯 Header encontrado! Inicializando...');
    window.movEnergyNav = new MovEnergyNav();
    return true;
  }
  return false;
}

function waitForHeader() {
  // Tentar inicializar imediatamente
  if (initHeaderWhenReady()) {
    return;
  }

  console.log('⏳ Aguardando header ser carregado...');

  // Usar MutationObserver para detectar quando o header for adicionado
  const observer = new MutationObserver((mutations, obs) => {
    if (document.querySelector('header')) {
      console.log('✨ Header detectado pelo Observer!');
      if (initHeaderWhenReady()) {
        obs.disconnect();
      }
    }
  });

  // Observar mudanças no body
  observer.observe(document.body, {
    childList: true,
    subtree: true
  });

  // Timeout de segurança (10 segundos)
  setTimeout(() => {
    observer.disconnect();
    if (!window.movEnergyNav) {
      console.error('❌ Timeout: Header não foi carregado em 10 segundos');
    }
  }, 10000);
}

// ========================================
// INICIALIZAÇÃO GLOBAL
// ========================================
window.__initHeader = function() {
  if (!window.movEnergyNav) {
    window.movEnergyNav = new MovEnergyNav();
  }
  return window.movEnergyNav;
};

// Auto-init baseado no estado do DOM
if (document.readyState === 'loading') {
  // DOM ainda não está pronto
  document.addEventListener('DOMContentLoaded', waitForHeader);
} else {
  // DOM já está pronto
  waitForHeader();
}

// ========================================
// COMPATIBILIDADE COM CÓDIGO LEGADO
// ========================================
// Garantir compatibilidade com código que chama __initHeader diretamente
document.addEventListener('DOMContentLoaded', () => {
  // Se ainda não foi inicializado e o header existe, inicializar
  if (!window.movEnergyNav && document.querySelector('header')) {
    setTimeout(() => {
      if (!window.movEnergyNav) {
        window.__initHeader();
      }
    }, 100);
  }
});

// Exportar para uso em módulos (opcional)
if (typeof module !== 'undefined' && module.exports) {
  module.exports = MovEnergyNav;
}