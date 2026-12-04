const puppeteer = require('puppeteer-core');

const CHROME_PATH = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const URL = 'http://127.0.0.1:8087/';

async function inspect() {
  const browser = await puppeteer.launch({
    executablePath: CHROME_PATH,
    headless: 'new',
    args: ['--no-sandbox', '--disable-setuid-sandbox']
  });

  const page = await browser.newPage();
  await page.setViewport({ width: 1440, height: 900 });

  const failedRequests = [];
  page.on('requestfailed', req => {
    failedRequests.push(`${req.url()} (${req.failure()?.errorText})`);
  });

  const consoleLogs = [];
  page.on('console', msg => consoleLogs.push(msg.text()));

  await page.goto(URL, { waitUntil: 'networkidle2' });

  const result = await page.evaluate(() => {
    const grid = document.querySelector('.contact-dual-grid');
    const input = document.querySelector('#contact_name');
    const textarea = document.querySelector('#contact_message');
    const btn = document.querySelector('#contactSubmitBtn');
    const formCard = document.querySelector('.contact-form-card-editorial');
    const infoCard = document.querySelector('.contact-info-card-editorial');

    const getComp = el => {
      if (!el) return null;
      const s = window.getComputedStyle(el);
      return {
        display: s.display,
        width: s.width,
        height: s.height,
        gridTemplateColumns: s.gridTemplateColumns,
        backgroundColor: s.backgroundColor,
        color: s.color,
        border: `${s.borderWidth} ${s.borderStyle} ${s.borderColor}`,
        borderRadius: s.borderRadius,
        padding: s.padding,
        fontFamily: s.fontFamily,
        fontSize: s.fontSize,
        boxShadow: s.boxShadow,
      };
    };

    // Check style sheets
    const sheets = Array.from(document.styleSheets).map(s => {
      try {
        return {
          href: s.href,
          rulesCount: s.cssRules ? s.cssRules.length : null
        };
      } catch (e) {
        return { href: s.href, error: e.message };
      }
    });

    return {
      sheets,
      grid: getComp(grid),
      input: getComp(input),
      textarea: getComp(textarea),
      btn: getComp(btn),
      formCard: getComp(formCard),
      infoCard: getComp(infoCard),
    };
  });

  console.log('Result:', JSON.stringify(result, null, 2));
  console.log('Failed Requests:', failedRequests);
  console.log('Console Logs:', consoleLogs);

  // Take screenshot of contact section
  const contactEl = await page.$('#contact');
  if (contactEl) {
    await contactEl.screenshot({ path: 'contact_section_current.png' });
    console.log('Screenshot saved to contact_section_current.png');
  }

  await browser.close();
}

inspect().catch(err => {
  console.error(err);
  process.exit(1);
});

