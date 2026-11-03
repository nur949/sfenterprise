// Dev tool: check the gallery lightbox opens, steps and closes without JS errors.
//   node scripts/cdp-gallery.mjs [base url] [width]
import { spawn } from 'node:child_process';
import { mkdtempSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

const BASE = process.argv[2] || 'http://127.0.0.1:8080';
const W = +(process.argv[3] || 1440);
const port = 9400 + Math.floor(Math.random() * 200);
const proc = spawn('C:/Program Files/Google/Chrome/Application/chrome.exe', ['--headless=new', '--disable-gpu', `--remote-debugging-port=${port}`, `--user-data-dir=${mkdtempSync(join(tmpdir(), 'cdp-'))}`, 'about:blank']);
const sleep = ms => new Promise(r => setTimeout(r, ms));
let ws;
for (let i = 0; i < 40; i++) {
  try { const l = await (await fetch(`http://127.0.0.1:${port}/json`)).json(); const p = l.find(t => t.type === 'page'); if (p) { ws = new WebSocket(p.webSocketDebuggerUrl); break; } } catch {}
  await sleep(250);
}
await new Promise(r => ws.addEventListener('open', r));
let id = 0; const pend = new Map(); const errs = [];
ws.addEventListener('message', e => {
  const m = JSON.parse(e.data);
  if (m.id && pend.has(m.id)) { pend.get(m.id)(m); pend.delete(m.id); }
  if (m.method === 'Runtime.exceptionThrown') errs.push(m.params.exceptionDetails.exception?.description);
});
const send = (method, params = {}) => new Promise(r => { const i = ++id; pend.set(i, r); ws.send(JSON.stringify({ id: i, method, params })); });
const ev = async x => (await send('Runtime.evaluate', { expression: x, returnByValue: true })).result?.result?.value;
await send('Page.enable'); await send('Runtime.enable');
await send('Emulation.setDeviceMetricsOverride', { width: W, height: 900, deviceScaleFactor: 1, mobile: W < 700 });
await send('Page.navigate', { url: BASE + '/gallery' }); await sleep(2500);
const shown = () => ev(`getComputedStyle(document.querySelector('.lb')).display !== 'none'`);
console.log('photos:', await ev(`document.querySelectorAll('.gl-item').length`), 'viewer hidden at start:', !(await shown()));
await ev(`document.querySelectorAll('.gl-item')[2].click()`); await sleep(500);
console.log('open:', await shown(), 'counter:', await ev(`document.querySelector('.lb .ct').textContent`), 'src ok:', await ev(`document.querySelector('.lb img').src === document.querySelectorAll('.gl-item')[2].dataset.full`));
await ev(`document.querySelector('.lb .nx').click()`); await sleep(300);
console.log('after next:', await ev(`document.querySelector('.lb .ct').textContent`));
await ev(`window.dispatchEvent(new KeyboardEvent('keydown', {key: 'ArrowLeft'}))`); await sleep(300);
console.log('after left key:', await ev(`document.querySelector('.lb .ct').textContent`));
await ev(`window.dispatchEvent(new KeyboardEvent('keydown', {key: 'Escape'}))`); await sleep(400);
console.log('closed by Esc:', !(await shown()), 'page scroll unlocked:', await ev(`document.documentElement.style.overflow === ''`));
console.log('overflow:', await ev('document.documentElement.scrollWidth > innerWidth'));
console.log(errs.length ? errs.join('\n') : 'no js errors');
ws.close(); proc.kill(); process.exit(0);
