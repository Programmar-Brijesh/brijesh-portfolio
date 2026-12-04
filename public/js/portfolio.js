/**
 * PROGRAMMER BRIJESH - Public Portfolio Interactions & Terminal Engine
 * Vanilla JavaScript + GSAP (Motion Safe)
 */

document.addEventListener('DOMContentLoaded', function () {
  'use strict';

  /* --------------------------------------------------------------------------
     1. MOBILE NAVIGATION DRAWER & BACKDROP
     -------------------------------------------------------------------------- */
  const mobileMenuBtn = document.getElementById('mobileMenuBtn');
  const mobileDrawer = document.getElementById('mobileDrawer');
  const mobileDrawerClose = document.getElementById('mobileDrawerClose');
  const mobileDrawerBackdrop = document.getElementById('mobileDrawerBackdrop');
  const mobileNavLinks = document.querySelectorAll('.mobile-nav-link');

  function openMobileDrawer() {
    if (mobileDrawer && mobileDrawerBackdrop) {
      mobileDrawer.classList.add('show');
      mobileDrawerBackdrop.classList.add('show');
      mobileDrawer.setAttribute('aria-hidden', 'false');
      if (mobileMenuBtn) {
        mobileMenuBtn.setAttribute('aria-expanded', 'true');
      }
      document.body.style.overflow = 'hidden';
    }
  }

  function closeMobileDrawer() {
    if (mobileDrawer && mobileDrawerBackdrop) {
      mobileDrawer.classList.remove('show');
      mobileDrawerBackdrop.classList.remove('show');
      mobileDrawer.setAttribute('aria-hidden', 'true');
      if (mobileMenuBtn) {
        mobileMenuBtn.setAttribute('aria-expanded', 'false');
      }
      document.body.style.overflow = '';
    }
  }

  if (mobileMenuBtn) {
    mobileMenuBtn.addEventListener('click', openMobileDrawer);
  }

  if (mobileDrawerClose) {
    mobileDrawerClose.addEventListener('click', closeMobileDrawer);
  }

  if (mobileDrawerBackdrop) {
    mobileDrawerBackdrop.addEventListener('click', closeMobileDrawer);
  }

  mobileNavLinks.forEach(function (link) {
    link.addEventListener('click', closeMobileDrawer);
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && mobileDrawer && mobileDrawer.classList.contains('show')) {
      closeMobileDrawer();
    }
  });

  /* --------------------------------------------------------------------------
     2. ACTIVE SCROLL SPY
     -------------------------------------------------------------------------- */
  const sections = document.querySelectorAll('section[id]');
  const desktopLinks = document.querySelectorAll('.desktop-nav-link');

  function updateActiveNav() {
    const scrollPos = window.scrollY + 120;

    sections.forEach(function (sec) {
      const top = sec.offsetTop;
      const height = sec.offsetHeight;
      const id = sec.getAttribute('id');

      if (scrollPos >= top && scrollPos < top + height) {
        desktopLinks.forEach(function (link) {
          if (link.getAttribute('href') === '#' + id) {
            link.classList.add('active');
          } else {
            link.classList.remove('active');
          }
        });

        mobileNavLinks.forEach(function (mLink) {
          if (mLink.getAttribute('href') === '#' + id) {
            mLink.classList.add('active');
          } else {
            mLink.classList.remove('active');
          }
        });
      }
    });
  }

  window.addEventListener('scroll', updateActiveNav, { passive: true });
  updateActiveNav();

  /* --------------------------------------------------------------------------
     2B. CINEMATIC PARALLAX ENGINE (IntersectionObserver + rAF Throttled)
     -------------------------------------------------------------------------- */
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isMobileViewport = window.innerWidth <= 768;

  if (!prefersReducedMotion && !isMobileViewport && 'IntersectionObserver' in window) {
    const cinematicSections = document.querySelectorAll('.cinematic-section');
    const activeSections = new Set();
    let parallaxTicking = false;

    function renderParallax() {
      const windowHeight = window.innerHeight;
      activeSections.forEach(function (sec) {
        const bgImg = sec.querySelector('.cinematic-bg-img');
        if (!bgImg) return;
        const rect = sec.getBoundingClientRect();
        // Progress: 0 when top enters bottom of viewport, 1 when bottom leaves top
        const progress = (windowHeight - rect.top) / (windowHeight + rect.height);
        // Subtle offset range: -35px to +35px
        const offset = Math.round((progress - 0.5) * 70);
        bgImg.style.transform = `translate3d(0, ${offset}px, 0)`;
      });
      parallaxTicking = false;
    }

    function onScrollParallax() {
      if (!parallaxTicking && activeSections.size > 0) {
        window.requestAnimationFrame(renderParallax);
        parallaxTicking = true;
      }
    }

    const parallaxObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          activeSections.add(entry.target);
        } else {
          activeSections.delete(entry.target);
        }
      });
      onScrollParallax();
    }, {
      rootMargin: '100px 0px 100px 0px'
    });

    cinematicSections.forEach(function (sec) {
      parallaxObserver.observe(sec);
    });

    window.addEventListener('scroll', onScrollParallax, { passive: true });
    window.addEventListener('resize', function () {
      if (window.innerWidth <= 768) {
        cinematicSections.forEach(function (sec) {
          const bgImg = sec.querySelector('.cinematic-bg-img');
          if (bgImg) bgImg.style.transform = 'none';
        });
      } else {
        onScrollParallax();
      }
    }, { passive: true });

    // Initial pass
    renderParallax();
  }

  /* --------------------------------------------------------------------------
     3. BACK TO TOP
     -------------------------------------------------------------------------- */
  const backToTopBtn = document.getElementById('backToTopBtn');
  if (backToTopBtn) {
    backToTopBtn.addEventListener('click', function (e) {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* --------------------------------------------------------------------------
     3b. MINIMAL COMPACT TECH STACK CATEGORY TABS
     -------------------------------------------------------------------------- */
  const techTabs = document.querySelectorAll('.tech-tab-btn');
  const techTiles = document.querySelectorAll('.tech-tile');

  if (techTabs.length > 0 && techTiles.length > 0) {
    techTabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        const filter = this.getAttribute('data-filter');

        techTabs.forEach(function (t) {
          t.classList.remove('active');
          t.setAttribute('aria-selected', 'false');
        });
        this.classList.add('active');
        this.setAttribute('aria-selected', 'true');

        techTiles.forEach(function (tile) {
          const category = tile.getAttribute('data-category');
          if (filter === 'all' || category === filter) {
            tile.classList.remove('is-hidden');
            tile.style.opacity = '1';
            tile.style.transform = 'translateY(0)';
          } else {
            tile.classList.add('is-hidden');
            tile.style.opacity = '0';
            tile.style.transform = 'translateY(4px)';
          }
        });
      });
    });
  }

  /* --------------------------------------------------------------------------
     4. INTERACTIVE DEVELOPER TERMINAL EMULATOR
     -------------------------------------------------------------------------- */
  const termDataEl = document.getElementById('portfolio-terminal-data');
  let portfolioData = {};

  if (termDataEl) {
    try {
      portfolioData = JSON.parse(termDataEl.textContent || '{}');
    } catch (err) {
      console.warn('Failed to parse portfolio data for terminal', err);
    }
  }

  const termInput = document.getElementById('termCliInput');
  const termOutput = document.getElementById('termOutputLog');
  const termContainer = document.querySelector('.terminal-body');
  const termQuickBtns = document.querySelectorAll('.btn-term-quick');

  const commandHistory = [];
  let historyIndex = -1;

  function scrollToTerminalBottom() {
    if (termContainer) {
      termContainer.scrollTop = termContainer.scrollHeight;
    }
  }

  function formatOutput(command, content) {
    const entry = document.createElement('div');
    entry.className = 'term-cmd-entry';

    const cmdLine = document.createElement('div');
    cmdLine.className = 'term-cmd-line';
    const rawName = (portfolioData.name || 'developer').toLowerCase().replace(/[^a-z0-9]/g, '');
    const userPrompt = (rawName || 'developer') + '@portfolio:~$';
    cmdLine.innerHTML = '<span class="term-prompt-sign">' + escapeHtml(userPrompt) + '</span> <span class="term-cmd-text">' + escapeHtml(command) + '</span>';

    const respLine = document.createElement('div');
    respLine.className = 'term-response';
    respLine.textContent = content;

    entry.appendChild(cmdLine);
    entry.appendChild(respLine);
    return entry;
  }

  function escapeHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function executeTerminalCommand(rawCmd) {
    const cmd = rawCmd.trim().toLowerCase();
    if (!cmd) return;

    // Record history
    commandHistory.push(rawCmd);
    historyIndex = commandHistory.length;

    if (cmd === 'clear') {
      if (termOutput) {
        termOutput.innerHTML = '';
      }
      if (termInput) {
        termInput.value = '';
      }
      return;
    }

    let response = '';

    switch (cmd) {
      case 'help':
        response = [
          'AVAILABLE TERMINAL COMMANDS:',
          '  about       - Detailed summary of developer background and identity',
          '  skills      - Technical proficiency across backend, frontend, & tools',
          '  projects    - Highlighted real-world portfolio projects',
          '  experience  - Career timeline, employment history, and key milestones',
          '  education   - Academic qualifications and educational history',
          '  contact     - Direct contact methods and professional links',
          '  clear       - Clear the terminal screen',
          '  help        - Show this list of available commands',
        ].join('\n');
        break;

      case 'about': {
        const aboutLines = ['DEVELOPER OVERVIEW:'];
        if (portfolioData.name) aboutLines.push(`Name:         ${portfolioData.name}`);
        if (portfolioData.title) aboutLines.push(`Title:        ${portfolioData.title}`);
        if (portfolioData.location) aboutLines.push(`Location:     ${portfolioData.location}`);
        if (portfolioData.availability) aboutLines.push(`Availability: ${portfolioData.availability}`);
        if (portfolioData.bio) {
          aboutLines.push('');
          aboutLines.push('BIOGRAPHY:');
          aboutLines.push(portfolioData.bio);
        }
        response = aboutLines.join('\n');
        break;
      }

      case 'skills':
        if (Array.isArray(portfolioData.skills) && portfolioData.skills.length > 0) {
          const lines = ['TECHNICAL PROFICIENCIES:'];
          portfolioData.skills.forEach(function (s) {
            lines.push(`  • ${s.name.padEnd(20, ' ')} [${s.category}] - ${s.level} (${s.percentage}%)`);
          });
          response = lines.join('\n');
        } else {
          response = 'No public skills listed at this moment.';
        }
        break;

      case 'projects':
        if (Array.isArray(portfolioData.projects) && portfolioData.projects.length > 0) {
          const lines = ['FEATURED PROJECTS:'];
          portfolioData.projects.forEach(function (p, idx) {
            lines.push(`[${idx + 1}] ${p.title} (${p.category} | ${p.status})`);
            if (p.description) lines.push(`    ${p.description}`);
            if (Array.isArray(p.technologies) && p.technologies.length > 0) {
              lines.push(`    Tech: ${p.technologies.join(', ')}`);
            }
            if (p.demo) lines.push(`    Demo: ${p.demo}`);
            if (p.github) lines.push(`    Repo: ${p.github}`);
            lines.push('');
          });
          response = lines.join('\n');
        } else {
          response = 'No published projects listed at this moment.';
        }
        break;

      case 'experience':
        if (Array.isArray(portfolioData.experience) && portfolioData.experience.length > 0) {
          const lines = ['PROFESSIONAL EXPERIENCE:'];
          portfolioData.experience.forEach(function (e) {
            lines.push(`• ${e.title} @ ${e.company}`);
            lines.push(`  Type: ${e.type} | Mode: ${e.mode} | Period: ${e.period}`);
            if (Array.isArray(e.technologies) && e.technologies.length > 0) {
              lines.push(`  Tech: ${e.technologies.join(', ')}`);
            }
            lines.push('');
          });
          response = lines.join('\n');
        } else {
          response = 'No public experience entries listed at this moment.';
        }
        break;

      case 'education':
        if (Array.isArray(portfolioData.education) && portfolioData.education.length > 0) {
          const lines = ['ACADEMIC HISTORY:'];
          portfolioData.education.forEach(function (ed) {
            lines.push(`• ${ed.degree} in ${ed.field}`);
            lines.push(`  Institution: ${ed.institution} (${ed.level})`);
            lines.push(`  Duration:    ${ed.period}`);
            if (ed.grade) lines.push(`  Grade:       ${ed.grade}`);
            lines.push('');
          });
          response = lines.join('\n');
        } else {
          response = 'No public education entries listed at this moment.';
        }
        break;

      case 'contact': {
        const contactLines = ['GET IN TOUCH:'];
        if (portfolioData.email) contactLines.push(`Email:        ${portfolioData.email}`);
        if (portfolioData.phone) contactLines.push(`Phone:        ${portfolioData.phone}`);
        if (portfolioData.location) contactLines.push(`Location:     ${portfolioData.location}`);
        if (portfolioData.availability) contactLines.push(`Status:       ${portfolioData.availability}`);

        const socialEntries = [];
        if (portfolioData.socials) {
          if (portfolioData.socials.github) socialEntries.push(`GitHub:    ${portfolioData.socials.github}`);
          if (portfolioData.socials.linkedin) socialEntries.push(`LinkedIn:  ${portfolioData.socials.linkedin}`);
          if (portfolioData.socials.instagram) socialEntries.push(`Instagram: ${portfolioData.socials.instagram}`);
          if (portfolioData.socials.youtube) socialEntries.push(`YouTube:   ${portfolioData.socials.youtube}`);
          if (portfolioData.socials.website) socialEntries.push(`Website:   ${portfolioData.socials.website}`);
        }
        if (socialEntries.length > 0) {
          contactLines.push('');
          contactLines.push('SOCIAL LINKS:');
          contactLines.push(...socialEntries);
        }
        response = contactLines.join('\n');
        break;
      }

      default:
        response = `Command not recognized: '${cmd}'. Type 'help' to see available commands.`;
        break;
    }

    if (termOutput) {
      termOutput.appendChild(formatOutput(rawCmd, response));
    }

    if (termInput) {
      termInput.value = '';
    }

    scrollToTerminalBottom();
  }

  if (termInput) {
    termInput.addEventListener('keydown', function (e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        executeTerminalCommand(termInput.value);
      } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        if (commandHistory.length > 0 && historyIndex > 0) {
          historyIndex--;
          termInput.value = commandHistory[historyIndex] || '';
        }
      } else if (e.key === 'ArrowDown') {
        e.preventDefault();
        if (historyIndex < commandHistory.length - 1) {
          historyIndex++;
          termInput.value = commandHistory[historyIndex] || '';
        } else {
          historyIndex = commandHistory.length;
          termInput.value = '';
        }
      }
    });

    // Click anywhere on terminal body to focus input
    if (termContainer) {
      termContainer.addEventListener('click', function () {
        termInput.focus();
      });
    }
  }

  termQuickBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      const cmd = btn.getAttribute('data-cmd');
      if (cmd) {
        executeTerminalCommand(cmd);
      }
    });
  });

  /* --------------------------------------------------------------------------
     5. GSAP ENTRANCE ANIMATIONS (Motion Safe)
     -------------------------------------------------------------------------- */
  if (typeof gsap !== 'undefined' && !prefersReducedMotion) {
    gsap.from('.hero-intro-text', { opacity: 0, y: 15, duration: 0.6, delay: 0.1 });
    gsap.from('.hero-editorial-headline', { opacity: 0, y: 20, duration: 0.8, delay: 0.15 });
    gsap.from('.hero-heading', { opacity: 0, y: 25, duration: 0.8, delay: 0.25 });
    gsap.from('.hero-title-badge', { opacity: 0, y: 20, duration: 0.6, delay: 0.35 });
    gsap.from('.hero-description', { opacity: 0, y: 20, duration: 0.7, delay: 0.45 });
    gsap.from('.hero-actions', { opacity: 0, y: 20, duration: 0.6, delay: 0.55 });
    gsap.from('.portrait-frame-wrapper', { opacity: 0, scale: 0.95, duration: 0.9, delay: 0.3 });
  }

  /* --------------------------------------------------------------------------
     6. PUBLIC CONTACT FORM SUBMISSION FEEDBACK
     -------------------------------------------------------------------------- */
  const contactForm = document.getElementById('publicContactForm');
  const contactBtn = document.getElementById('contactSubmitBtn');
  const contactText = document.getElementById('contactSubmitText');
  const contactIcon = document.getElementById('contactSubmitIcon');

  if (contactForm && contactBtn) {
    contactForm.addEventListener('submit', function () {
      if (contactForm.checkValidity()) {
        contactBtn.disabled = true;
        if (contactText) contactText.textContent = 'Sending Message...';
        if (contactIcon) contactIcon.className = 'spinner-border spinner-border-sm';

        setTimeout(function () {
          if (contactBtn.disabled) {
            contactBtn.disabled = false;
            if (contactText) contactText.textContent = 'Send Message';
            if (contactIcon) contactIcon.className = 'bi bi-send-fill';
          }
        }, 10000);
      }
    });
  }

  /* --------------------------------------------------------------------------
     7. CINEMATIC BACKGROUND SCROLL PARALLAX
     -------------------------------------------------------------------------- */
  const cinematicSections = document.querySelectorAll('.cinematic-section');

  if (cinematicSections.length > 0 && !prefersReducedMotion) {
    let ticking = false;

    function updateParallax() {
      // Disable on mobile viewports (< 768px)
      if (window.innerWidth < 768) {
        cinematicSections.forEach(function (sec) {
          const bgImg = sec.querySelector('.cinematic-bg-img');
          if (bgImg) bgImg.style.transform = '';
        });
        ticking = false;
        return;
      }

      const viewportHeight = window.innerHeight;

      cinematicSections.forEach(function (sec) {
        const rect = sec.getBoundingClientRect();

        // Check if section is within view
        if (rect.bottom >= 0 && rect.top <= viewportHeight) {
          const bgImg = sec.querySelector('.cinematic-bg-img');
          if (bgImg) {
            const centerOffset = (rect.top + rect.height / 2) - (viewportHeight / 2);
            const totalTravel = (viewportHeight + rect.height) / 2;
            const progress = Math.max(-1, Math.min(1, centerOffset / totalTravel));
            const translateY = Math.round(progress * 35);
            bgImg.style.transform = 'translate3d(0, ' + translateY + 'px, 0)';
          }
        }
      });

      ticking = false;
    }

    window.addEventListener('scroll', function () {
      if (!ticking) {
        window.requestAnimationFrame(updateParallax);
        ticking = true;
      }
    }, { passive: true });

    window.addEventListener('resize', function () {
      if (!ticking) {
        window.requestAnimationFrame(updateParallax);
        ticking = true;
      }
    }, { passive: true });

    // Initial calculation
    updateParallax();
  }
});

