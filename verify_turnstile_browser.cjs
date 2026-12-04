const puppeteer = require('puppeteer-core');
const path = require('path');
const fs = require('fs');

const chromePath = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';

async function main() {
  const browser = await puppeteer.launch({
    executablePath: chromePath,
    headless: 'new',
    args: ['--no-sandbox', '--disable-setuid-sandbox']
  });

  const page = await browser.newPage();
  const screenshotDir = path.resolve('public/screenshots');
  if (!fs.existsSync(screenshotDir)) {
    fs.mkdirSync(screenshotDir, { recursive: true });
  }

  console.log('--- 1. Testing Admin Login Page (/admin/login) ---');
  await page.setViewport({ width: 1440, height: 900 });
  const adminRes = await page.goto('http://127.0.0.1:8087/admin/login', { waitUntil: 'networkidle2' });
  console.log(`Admin Login Status: ${adminRes.status()}`);

  const adminDom = await page.evaluate(() => {
    const script = document.querySelector('script[src*="turnstile/v0/api.js"]');
    const widget = document.querySelector('.cf-turnstile');
    return {
      hasScript: !!script,
      scriptSrc: script ? script.src : null,
      hasWidget: !!widget,
      siteKey: widget ? widget.getAttribute('data-sitekey') : null,
      theme: widget ? widget.getAttribute('data-theme') : null,
    };
  });
  console.log('Admin Login Turnstile DOM:', adminDom);

  await page.screenshot({ path: path.join(screenshotDir, 'turnstile_admin_desktop.png') });

  // Mobile viewport on Admin Login
  await page.setViewport({ width: 375, height: 812 });
  await new Promise(r => setTimeout(r, 500));
  await page.screenshot({ path: path.join(screenshotDir, 'turnstile_admin_mobile.png') });

  // Submit without captcha to test error display
  await page.type('#email', 'admin@programmerbrijesh.com');
  await page.type('#password', 'WrongPassword123');
  await page.click('#loginSubmitBtn');
  await page.waitForNavigation({ waitUntil: 'networkidle2' });

  const adminError = await page.evaluate(() => {
    const errorEl = document.querySelector('.form-error-feedback');
    return {
      hasError: !!errorEl,
      errorText: errorEl ? errorEl.innerText.trim() : null,
    };
  });
  console.log('Admin Login Validation Error on missing captcha:', adminError);

  console.log('\n--- 2. Testing Public Contact Form (/#contact) ---');
  await page.setViewport({ width: 1440, height: 900 });
  const publicRes = await page.goto('http://127.0.0.1:8087/#contact', { waitUntil: 'networkidle2' });
  console.log(`Homepage Status: ${publicRes.status()}`);

  const contactDom = await page.evaluate(() => {
    const script = document.querySelector('script[src*="turnstile/v0/api.js"]');
    const widget = document.querySelector('#publicContactForm .cf-turnstile');
    return {
      hasScript: !!script,
      scriptSrc: script ? script.src : null,
      hasWidget: !!widget,
      siteKey: widget ? widget.getAttribute('data-sitekey') : null,
      theme: widget ? widget.getAttribute('data-theme') : null,
    };
  });
  console.log('Public Contact Turnstile DOM:', contactDom);

  const contactSection = await page.$('#contact');
  if (contactSection) {
    await contactSection.screenshot({ path: path.join(screenshotDir, 'turnstile_contact_desktop.png') });
  }

  // Mobile viewport on Contact Form
  await page.setViewport({ width: 375, height: 812 });
  await new Promise(r => setTimeout(r, 500));
  if (contactSection) {
    await contactSection.screenshot({ path: path.join(screenshotDir, 'turnstile_contact_mobile.png') });
  }

  // Submit without captcha to test contact error display
  await page.type('#contact_name', 'Brijesh Verma Tester');
  await page.type('#contact_email', 'test@example.com');
  await page.type('#contact_subject', 'Architecture Inquiry');
  await page.type('#contact_message', 'Verifying Cloudflare Turnstile error handling on public contact form.');
  await page.click('#contactSubmitBtn');
  await page.waitForNavigation({ waitUntil: 'networkidle2' });

  const contactError = await page.evaluate(() => {
    const errorEl = document.querySelector('#contact .editorial-invalid-feedback');
    return {
      hasError: !!errorEl,
      errorText: errorEl ? errorEl.innerText.trim() : null,
      namePreserved: document.querySelector('#contact_name')?.value,
    };
  });
  console.log('Contact Form Validation Error on missing captcha:', contactError);

  await browser.close();
  console.log('Browser verification completed successfully.');
}

main().catch(err => {
  console.error('Browser verification failed:', err);
  process.exit(1);
});

