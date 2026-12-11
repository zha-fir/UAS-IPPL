const { chromium } = require('playwright');
const fs = require('fs');
const path = require('path');

const BASE_URL = 'http://127.0.0.1:8000';
const OUT_DIR = path.join(__dirname);

const cases = [
  { id: 'BB-01', deadline: '2026-12-13', sisa: 2, harapan: 'Mendesak' },
  { id: 'BB-02', deadline: '2026-12-14', sisa: 3, harapan: 'Mendesak' },
  { id: 'BB-03', deadline: '2026-12-15', sisa: 4, harapan: 'Aman' },
];

(async () => {
  const browser = await chromium.launch({
    headless: true,
    executablePath: process.env.CHROME_PATH || undefined,
  });
  const context = await browser.newContext({ viewport: { width: 1440, height: 900 } });
  const page = await context.newPage();
  page.on('dialog', (d) => d.accept());

  const results = [];

  for (const c of cases) {
    const res = { ...c, aktual: null, error: null, screenshot: `${c.id}.png` };
    try {
      await page.goto(BASE_URL, { waitUntil: 'networkidle' });

      // Buka modal tambah tugas
      await page.locator('.fab-tambah').click();
      await page.locator('#modalTambahTugas').waitFor({ state: 'visible' });

      await page.fill('#mata_kuliah', 'IPPL');
      await page.fill('#judul', 'Uji BVA');
      await page.selectOption('#kesulitan', '2');
      await page.fill('#deadline', c.deadline);

      await Promise.all([
        page.waitForLoadState('networkidle'),
        page.locator('#modalTambahTugas button[type="submit"]').click(),
      ]);

      // Baris tugas uji
      const row = page.locator('tr', { has: page.locator('.task-title', { hasText: /^Uji BVA$/ }) }).first();
      await row.waitFor({ state: 'visible', timeout: 10000 });
      const badge = row.locator('td[data-label="Status"] .badge-status');
      res.aktual = (await badge.innerText()).replace(/\s+/g, ' ').trim();
      res.rowText = (await row.innerText()).replace(/\s+/g, ' ').trim();

      await page.screenshot({ path: path.join(OUT_DIR, `${c.id}.png`), fullPage: true });
    } catch (e) {
      res.error = e.message;
    } finally {
      // Hapus hanya tugas uji (judul "Uji BVA")
      try {
        const rows = page.locator('tr', { has: page.locator('.task-title', { hasText: /^Uji BVA$/ }) });
        let n = await rows.count();
        while (n > 0) {
          const target = rows.first();
          await Promise.all([
            page.waitForLoadState('networkidle'),
            target.locator('button[title="Hapus tugas"]').click(),
          ]);
          n = await rows.count();
        }
        res.deleted = true;
      } catch (e) {
        res.deleted = false;
        res.deleteError = e.message;
      }
    }
    results.push(res);
  }

  const meta = {
    url: BASE_URL,
    tanggal: null,
    browser: `Chromium ${browser.version()}`,
    results,
  };
  fs.writeFileSync(path.join(OUT_DIR, 'results.json'), JSON.stringify(meta, null, 2));
  console.log(JSON.stringify(meta, null, 2));
  await browser.close();
})();
