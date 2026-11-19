// Exports services-data.js (the canvas pages' data) to data/services.json so the
// server-rendered PHP pages read the same treatment copy.
//
//   node tools/export-services.mjs
//
// Run it after every edit to services-data.js.

import { writeFileSync, existsSync } from 'node:fs';
import { fileURLToPath, pathToFileURL } from 'node:url';
import { dirname, join } from 'node:path';

const root = join(dirname(fileURLToPath(import.meta.url)), '..');
const { SERVICES } = await import(pathToFileURL(join(root, 'services-data.js')).href);

// '../assets/x.png' → '/assets/x.webp' when a WebP copy exists, else '/assets/x.png'
const toWeb = (p) => {
  if (!p) return null;
  const rel = p.replace(/^(\.\.\/)+/, '');
  const webp = rel.replace(/\.png$/i, '.webp');
  return '/' + (existsSync(join(root, webp)) ? webp : rel);
};

const out = SERVICES.map((s) => ({
  ...s,
  img: toWeb(s.img),
  heroBg: toWeb(s.heroBg),
}));

writeFileSync(join(root, 'data', 'services.json'), JSON.stringify(out, null, 1) + '\n');
console.log(`data/services.json — ${out.length} services`);
