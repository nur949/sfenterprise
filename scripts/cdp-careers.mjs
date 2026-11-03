// Dev tool: submit the job application form in a real browser (empty, then filled with a CV).
//   node scripts/cdp-careers.mjs <base url> <job slug> <cv file> <screenshot dir>
import { spawn } from 'node:child_process';
import { writeFileSync, mkdtempSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

const [BASE, SLUG, CV, OUT] = process.argv.slice(2);
const port = 9200 + Math.floor(Math.random() * 200);
const proc = spawn('C:/Program Files/Google/Chrome/Application/chrome.exe', ['--headless=new', '--disable-gpu', '--hide-scrollbars', `--remote-debugging-port=${port}`, `--user-data-dir=${mkdtempSync(join(tmpdir(), 'cdp-'))}`, 'about:blank']);
const sleep = ms => new Promise(r => setTimeout(r, ms));
let ws;
for (let i = 0; i < 40; i++) { try { const l = await (await fetch(`http://127.0.0.1:${port}/json`)).json(); const p = l.find(t => t.type === 'page'); if (p) { ws = new WebSocket(p.webSocketDebuggerUrl); break; } } catch {} await sleep(250); }
await new Promise(r => ws.addEventListener('open', r));
let id = 0; const pend = new Map(); const errs = [];
ws.addEventListener('message', e => { const m = JSON.parse(e.data); if (m.id && pend.has(m.id)) { pend.get(m.id)(m); pend.delete(m.id); } if (m.method === 'Runtime.exceptionThrown') errs.push(m.params.exceptionDetails.exception?.description); });
const send = (method, params = {}) => new Promise(r => { const i = ++id; pend.set(i, r); ws.send(JSON.stringify({ id: i, method, params })); });
const ev = async x => (await send('Runtime.evaluate', { expression: x, returnByValue: true })).result?.result?.value;
const shot = async (name, sel) => {
  const b = await ev(`(() => { const r = document.querySelector(${JSON.stringify(sel)}).getBoundingClientRect(); return {y: r.top + scrollY, h: r.height}; })()`);
  const r = await send('Page.captureScreenshot', { format: 'jpeg', quality: 70, captureBeyondViewport: true, clip: { x: 0, y: b.y, width: 1280, height: b.h, scale: 1 } });
  writeFileSync(join(OUT, name), Buffer.from(r.result.data, 'base64'));
};
await send('Page.enable'); await send('Runtime.enable'); await send('DOM.enable');
await send('Emulation.setDeviceMetricsOverride', { width: 1280, height: 900, deviceScaleFactor: 1, mobile: false });

await send('Page.navigate', { url: `${BASE}/careers/${SLUG}` }); await sleep(2500);
await shot('job-page.jpg', '.jd');
await ev(`document.querySelector('.cr-form').submit()`); await sleep(2500);
console.log('after empty submit:', await ev('location.hash'), 'errors shown:', await ev(`document.querySelectorAll('.cr-form .invalid-feedback').length`));
await shot('job-errors.jpg', '#apply');

await ev(`(() => { const f = document.querySelector('.cr-form'); const set = (n, v) => f.querySelector('[name="' + n + '"]').value = v;
  set('name', 'TEST Browser Applicant'); set('phone', '01712345678'); set('email', 'test@example.com'); set('address', 'Mirpur 10, Dhaka');
  set('education', 'Bachelor'); set('experience_years', '3'); f.querySelector('[name=agree]').checked = true; })()`);
const doc = await send('DOM.getDocument');
const node = await send('DOM.querySelector', { nodeId: doc.result.root.nodeId, selector: '#apCv' });
await send('DOM.setFileInputFiles', { nodeId: node.result.nodeId, files: [CV] });
await ev(`document.querySelector('.cr-form').submit()`); await sleep(3000);
console.log('after valid submit:', await ev(`!!document.querySelector('.cr-ok')`) ? 'success message shown' : 'NO success message');
await shot('job-done.jpg', '#apply');
console.log(errs.length ? errs.join('\n') : 'no js errors');
ws.close(); proc.kill(); process.exit(0);
