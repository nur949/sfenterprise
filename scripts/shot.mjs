// Dev tool: screenshot the first element matching a selector with headless Chrome.
//   node scripts/shot.mjs <url> <out.jpg> <width> <selector>
import { spawn } from 'node:child_process';
import { writeFileSync, mkdtempSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

const [url, out, W, sel] = process.argv.slice(2);
const port = 9800 + Math.floor(Math.random() * 150);
const proc = spawn('C:/Program Files/Google/Chrome/Application/chrome.exe', ['--headless=new', '--disable-gpu', '--hide-scrollbars', `--remote-debugging-port=${port}`, `--user-data-dir=${mkdtempSync(join(tmpdir(), 'cdp-'))}`, 'about:blank']);
const sleep = ms => new Promise(r => setTimeout(r, ms));

let ws;
for (let i = 0; i < 40; i++) {
  try {
    const list = await (await fetch(`http://127.0.0.1:${port}/json`)).json();
    const page = list.find(t => t.type === 'page');
    if (page) { ws = new WebSocket(page.webSocketDebuggerUrl); break; }
  } catch {}
  await sleep(250);
}
await new Promise(r => ws.addEventListener('open', r));
let id = 0; const pending = new Map();
ws.addEventListener('message', e => { const m = JSON.parse(e.data); if (m.id && pending.has(m.id)) { pending.get(m.id)(m); pending.delete(m.id); } });
const send = (method, params = {}) => new Promise(r => { const i = ++id; pending.set(i, r); ws.send(JSON.stringify({ id: i, method, params })); });
const ev = async expr => (await send('Runtime.evaluate', { expression: expr, returnByValue: true })).result?.result?.value;

await send('Page.enable');
await send('Emulation.setDeviceMetricsOverride', { width: +W, height: 900, deviceScaleFactor: 1, mobile: +W < 700 });
await send('Page.navigate', { url });
await sleep(2500);
await ev(`document.querySelectorAll('img[loading=lazy]').forEach(i => i.loading = 'eager')`);
await sleep(2000);
const box = await ev(`(() => { const e = document.querySelector(${JSON.stringify(sel)}); if (!e) return null; const r = e.getBoundingClientRect(); return {y: r.top + scrollY - 10, h: r.height + 20}; })()`);
if (!box) { console.log('no match for', sel); proc.kill(); process.exit(1); }
const overflow = await ev('document.documentElement.scrollWidth > innerWidth');
const r = await send('Page.captureScreenshot', { format: 'jpeg', quality: 72, captureBeyondViewport: true, clip: { x: 0, y: box.y, width: +W, height: box.h, scale: 1 } });
writeFileSync(out, Buffer.from(r.result.data, 'base64'));
console.log(out, 'overflow:', overflow);
ws.close(); proc.kill(); process.exit(0);
