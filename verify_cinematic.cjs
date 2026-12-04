const puppeteer = require('puppeteer-core');
const path = require('path');
const fs = require('fs');

const chromePath = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const artifactDir = 'C:\\Users\\brije\\.gemini\\antigravity\\brain\\03050d53-88f8-4d1f-9528-076a79041590';
const publicScreenshots = path.resolve('public/screenshots');

if (!fs.existsSync(artifactDir)) fs.mkdirSync(artifactDir, { recursive: true });
if (!fs.existsSync(publicScreenshots)) fs.mkdirSync(publicScreenshots, { recursive: true });

async function verify() {
  console.log('Launching Chrome for cinematic integration verification...');
  const browser = await puppeteer.launch({
    executablePath: chromePath,
    headless: 'new',
    args: ['--no-sandbox', '--disable-setuid-sandbox', '--ignore-certificate-errors']
  });

  const page = await browser.newPage();
  
  const consoleErrors = [];
  const networkErrors = [];

  page.on('console', msg => {
    if (msg.type() === 'error') {
      consoleErrors.push(msg.text());
    }
  });

  page.on('pageerror', err => {
    consoleErrors.push(err.toString());
  });

  page.on('requestfailed', req => {
    const url = req.url();
    if (!url.includes('challenges.cloudflare.com')) {
      networkErrors.push({ url, failure: req.failure() ? req.failure().errorText : 'failed' });
    }
  });

  await page.setViewport({ width: 1440, height: 900 });
  const response = await page.goto('http://127.0.0.1:8087/', { waitUntil: 'networkidle2' });
  console.log('Homepage status:', response.status());

  // 1. Verify all 8 images in sections
  const sectionMapping = await page.evaluate(() => {
    const expected = [
      { id: 'hero', expectedFile: 'bg-hero.webp' },
      { id: 'about', expectedFile: 'bg-about.webp' },
      { id: 'skills', expectedFile: 'bg-skills.webp' },
      { id: 'projects', expectedFile: 'bg-projects.webp' },
      { id: 'experience', expectedFile: 'bg-experience.webp' },
      { id: 'education', expectedFile: 'bg-education.webp' },
      { id: 'terminal', expectedFile: 'bg-terminal.webp' },
      { id: 'contact', expectedFile: 'bg-contact.webp' }
    ];

    return expected.map(item => {
      const sec = document.getElementById(item.id);
      if (!sec) return { id: item.id, found: false, error: 'Section missing' };
      const img = sec.querySelector('.cinematic-bg-img');
      const src = img ? (img.getAttribute('src') || img.currentSrc) : null;
      const overlay = sec.querySelector('.cinematic-gradient-overlay');
      const content = sec.querySelector('.cinematic-content-layer');
      return {
        id: item.id,
        found: true,
        hasImg: !!img,
        src: src,
        matches: src && src.includes(item.expectedFile),
        hasOverlay: !!overlay,
        hasContentLayer: !!content,
        zIndexImg: img ? window.getComputedStyle(img).zIndex : null,
        zIndexOverlay: overlay ? window.getComputedStyle(overlay).zIndex : null,
        zIndexContent: content ? window.getComputedStyle(content).zIndex : null
      };
    });
  });

  console.log('Section Image Verification:');
  console.table(sectionMapping);

  // 2. Test Parallax Rendered Movement
  console.log('\n--- Testing Parallax Scrolling Movement ---');
  const initialTransforms = await page.evaluate(() => {
    return Array.from(document.querySelectorAll('.cinematic-section')).map(sec => {
      const img = sec.querySelector('.cinematic-bg-img');
      return { id: sec.id, transform: img ? window.getComputedStyle(img).transform : null };
    });
  });

  // Scroll down 700px
  await page.evaluate(() => window.scrollTo(0, 700));
  await new Promise(r => setTimeout(r, 200));

  const scrolledTransforms = await page.evaluate(() => {
    return Array.from(document.querySelectorAll('.cinematic-section')).map(sec => {
      const img = sec.querySelector('.cinematic-bg-img');
      return { id: sec.id, transform: img ? window.getComputedStyle(img).transform : null };
    });
  });

  console.log('Initial vs Scrolled Transforms:');
  initialTransforms.forEach((init, idx) => {
    const after = scrolledTransforms[idx];
    const changed = init.transform !== after.transform;
    console.log(`Section #${init.id}: Initial=${init.transform} | AfterScroll=${after.transform} | Changed=${changed}`);
  });

  // 3. Contrast Check
  console.log('\n--- Testing Text Contrast Across Sections ---');
  const contrastCheck = await page.evaluate(() => {
    const checks = [];
    const elements = [
      { sel: '.hero-editorial-headline', sec: 'Hero Headline' },
      { sel: '.hero-description', sec: 'Hero Description' },
      { sel: '#about .section-title', sec: 'About Title' },
      { sel: '#about .about-narrative', sec: 'About Narrative' },
      { sel: '#skills .section-title', sec: 'Skills Title' },
      { sel: '#projects .section-title', sec: 'Projects Title' },
      { sel: '#experience .section-title', sec: 'Experience Title' },
      { sel: '#education .section-title', sec: 'Education Title' },
      { sel: '#terminal .section-title', sec: 'Terminal Title' },
      { sel: '#contact .contact-headline-editorial', sec: 'Contact Headline' },
    ];

    elements.forEach(item => {
      const el = document.querySelector(item.sel);
      if (el) {
        const style = window.getComputedStyle(el);
        checks.push({
          element: item.sec,
          color: style.color,
          fontSize: style.fontSize,
          fontWeight: style.fontWeight
        });
      }
    });
    return checks;
  });
  console.table(contrastCheck);

  // 4. Test 9 Responsive Widths
  console.log('\n--- Testing 9 Responsive Widths ---');
  const widths = [320, 375, 425, 640, 768, 1024, 1280, 1440, 1920];
  const responsiveResults = [];
  for (const w of widths) {
    await page.setViewport({ width: w, height: 900 });
    await new Promise(r => setTimeout(r, 100));
    const overflow = await page.evaluate(() => {
      return document.documentElement.scrollWidth > window.innerWidth;
    });
    responsiveResults.push({ width: w, overflow: overflow, fits: !overflow });
  }
  console.table(responsiveResults);

  // Reset to desktop 1440 for screenshots
  await page.setViewport({ width: 1440, height: 900 });
  await page.evaluate(() => window.scrollTo(0, 0));
  await new Promise(r => setTimeout(r, 600));

  // 5. Capture Screenshots
  console.log('\n--- Capturing Screenshots ---');
  
  // Hero section
  const heroEl = await page.$('#hero');
  if (heroEl) {
    await heroEl.screenshot({ path: path.join(publicScreenshots, 'cinematic_hero.png') });
    await heroEl.screenshot({ path: path.join(artifactDir, 'cinematic_hero.png') });
    console.log('Saved cinematic_hero.png to public and artifact directories');
  }

  // Projects section
  await page.evaluate(() => {
    document.getElementById('projects').scrollIntoView();
  });
  await new Promise(r => setTimeout(r, 600));
  const projectsEl = await page.$('#projects');
  if (projectsEl) {
    await projectsEl.screenshot({ path: path.join(publicScreenshots, 'cinematic_projects.png') });
    await projectsEl.screenshot({ path: path.join(artifactDir, 'cinematic_projects.png') });
    console.log('Saved cinematic_projects.png to public and artifact directories');
  }

  // Contact section
  await page.evaluate(() => {
    document.getElementById('contact').scrollIntoView();
  });
  await new Promise(r => setTimeout(r, 600));
  const contactEl = await page.$('#contact');
  if (contactEl) {
    await contactEl.screenshot({ path: path.join(publicScreenshots, 'cinematic_contact.png') });
    await contactEl.screenshot({ path: path.join(artifactDir, 'cinematic_contact.png') });
    console.log('Saved cinematic_contact.png to public and artifact directories');
  }

  // Full page screenshot
  await page.evaluate(() => window.scrollTo(0, 0));
  await new Promise(r => setTimeout(r, 600));
  await page.screenshot({
    path: path.join(publicScreenshots, 'cinematic_fullpage.png'),
    fullPage: true
  });
  await page.screenshot({
    path: path.join(artifactDir, 'cinematic_fullpage.png'),
    fullPage: true
  });
  console.log('Saved cinematic_fullpage.png to public and artifact directories');

  console.log('\nConsole Errors count:', consoleErrors.length, consoleErrors);
  console.log('Network Errors count:', networkErrors.length, networkErrors);

  await browser.close();
  console.log('Verification completed successfully!');
}

verify().catch(err => {
  console.error('Verification failed:', err);
  process.exit(1);
});

