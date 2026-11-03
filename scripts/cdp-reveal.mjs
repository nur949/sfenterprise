// Dev tool: check gallery photos start hidden below the fold and reveal on scroll.
//   node scripts/cdp-reveal.mjs [base url] [width]
import { spawn } from 'node:child_process';
import { mkdtempSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
const BASE = process.argv[2] || 'http://127.0.0.1:8080';
const W = +(process.argv[3] || 1440);
const port = 9300 + Math.floor(Math.random() * 200);
const proc = spawn('C:/Program Files/Google/Chrome/Application/chrome.exe', ['--headless=new', '--disable-gpu', `--remote-debugging-port=${port}`, `--user-data-dir=${mkdtempSync(join(tmpdir(), 'cdp-'))}`, 'about:blank']);
const sleep = ms => new Promise(r => setTimeout(r, ms));
let ws;
for (let i = 0; i < 40; i++) { try { const l = await (await fetch(`http://127.0.0.1:${port}/json`)).json(); const p = l.find(t => t.type === 'page'); if (p) { ws = new WebSocket(p.webSocketDebuggerUrl); break; } } catch {} await sleep(250); }
await new Promise(r => ws.addEventListener('open', r));
let id = 0; const pend = new Map(); const errs = [];
ws.addEventListener('message', e => { const m = JSON.parse(e.data); if (m.id && pend.has(m.id)) { pend.get(m.id)(m); pend.delete(m.id); } if (m.method === 'Runtime.exceptionThrown') errs.push(m.params.exceptionDetails.exception?.description); });
const send = (method, params = {}) => new Promise(r => { const i = ++id; pend.set(i, r); ws.send(JSON.stringify({ id: i, method, params })); });
const ev = async x => (await send('Runtime.evaluate', { expression: x, returnByValue: true })).result?.result?.value;
await send('Page.enable'); await send('Runtime.enable');
await send('Emulation.setDeviceMetricsOverride', { width: W, height: 900, deviceScaleFactor: 1, mobile: W < 700 });
await send('Page.navigate', { url: BASE + '/gallery' }); await sleep(2500);
const count = () => ev(`document.querySelectorAll('[data-rv].rv-in').length + ' / ' + document.querySelectorAll('[data-rv]').length`);
console.log('revealed at top:', await count());
await ev('window.scrollTo(0, document.body.scrollHeight / 2)'); await sleep(1200);
console.log('after scroll to middle:', await count());
await ev('window.scrollTo(0, document.body.scrollHeight)'); await sleep(1200);
console.log('after scroll to end:', await count());
await ev(`document.querySelectorAll('.gl-item')[0].click()`); await sleep(400);
console.log('lightbox still opens:', await ev(`getComputedStyle(document.querySelector('.lb')).display !== 'none'`));
console.log(errs.length ? errs.join('\n') : 'no js errors');
ws.close(); proc.kill(); process.exit(0);
