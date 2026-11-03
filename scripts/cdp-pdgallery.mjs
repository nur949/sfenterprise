// Dev tool: step the product gallery with the arrows and check the counter wraps.
//   node scripts/cdp-pdgallery.mjs <product url> <width> <screenshot>
import { spawn } from 'node:child_process';
import { writeFileSync, mkdtempSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
const [url, W, out] = process.argv.slice(2);
const port = 9100 + Math.floor(Math.random() * 200);
const proc = spawn('C:/Program Files/Google/Chrome/Application/chrome.exe', ['--headless=new', '--disable-gpu', '--hide-scrollbars', `--remote-debugging-port=${port}`, `--user-data-dir=${mkdtempSync(join(tmpdir(), 'cdp-'))}`, 'about:blank']);
const sleep = ms => new Promise(r => setTimeout(r, ms));
let ws;
for (let i = 0; i < 40; i++) { try { const l = await (await fetch(`http://127.0.0.1:${port}/json`)).json(); const p = l.find(t => t.type === 'page'); if (p) { ws = new WebSocket(p.webSocketDebuggerUrl); break; } } catch {} await sleep(250); }
await new Promise(r => ws.addEventListener('open', r));
let id = 0; const pend = new Map(); const errs = [];
ws.addEventListener('message', e => { const m = JSON.parse(e.data); if (m.id && pend.has(m.id)) { pend.get(m.id)(m); pend.delete(m.id); } if (m.method === 'Runtime.exceptionThrown') errs.push(m.params.exceptionDetails.exception?.description); });
const send = (method, params = {}) => new Promise(r => { const i = ++id; pend.set(i, r); ws.send(JSON.stringify({ id: i, method, params })); });
const ev = async x => (await send('Runtime.evaluate', { expression: x, returnByValue: true })).result?.result?.value;
await send('Page.enable'); await send('Runtime.enable');
await send('Emulation.setDeviceMetricsOverride', { width: +W, height: 900, deviceScaleFactor: 1, mobile: +W < 700 });
await send('Page.navigate', { url }); await sleep(3000);
const count = () => ev(`document.querySelector('.pd-count').textContent`);
console.log('start:', await count());
await ev(`document.querySelector('.pd-nav.next').click()`); await sleep(700);
console.log('after next:', await count());
await ev(`document.querySelector('.pd-nav.prev').click()`); await sleep(700);
await ev(`document.querySelector('.pd-nav.prev').click()`); await sleep(900);
console.log('prev from first wraps to:', await count());
await ev(`document.querySelectorAll('.pd-thumb')[5].click()`); await sleep(900);
console.log('thumb 6 picked:', await count(), 'page did not scroll sideways:', await ev('document.documentElement.scrollWidth <= innerWidth'));
const b = await ev(`(() => { const r = document.querySelector('.pd-gallery').getBoundingClientRect(); return {y: r.top + scrollY, h: r.height}; })()`);
const r = await send('Page.captureScreenshot', { format: 'jpeg', quality: 72, captureBeyondViewport: true, clip: { x: 0, y: b.y, width: +W, height: b.h, scale: 1 } });
writeFileSync(out, Buffer.from(r.result.data, 'base64'));
console.log(errs.length ? errs.join('\n') : 'no js errors');
ws.close(); proc.kill(); process.exit(0);
