import { readFileSync, existsSync } from 'node:fs';
const required = ['APP_ENV','BACKEND_URL','DB_CONNECTION','DB_HOST','DB_DATABASE','REDIS_HOST','INTEGRATIONS_MODE'];
const file = existsSync('.env') ? '.env' : '.env.example';
const vars = Object.fromEntries(readFileSync(file,'utf8').split('\n').filter(l=>l.includes('=')&&!l.startsWith('#')).map(l=>{const i=l.indexOf('=');return [l.slice(0,i).trim(),l.slice(i+1).trim()];}));
const missing = required.filter(k=>!vars[k]);
if (vars.INTEGRATIONS_MODE==='mock' && vars.APP_ENV==='production') { console.error('FAIL: mock integrations must never run in production'); process.exit(1); }
if (missing.length) { console.error(`FAIL: missing required env vars in ${file}: ${missing.join(', ')}`); process.exit(1); }
console.log(`OK: environment valid (${file}, APP_ENV=${vars.APP_ENV}, INTEGRATIONS_MODE=${vars.INTEGRATIONS_MODE})`);
