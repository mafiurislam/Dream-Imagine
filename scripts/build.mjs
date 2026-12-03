import fs from 'node:fs';
import path from 'node:path';

const buildDir = path.resolve(process.cwd(), 'public', 'build');
fs.mkdirSync(buildDir, { recursive: true });

const manifest = {
  'resources/css/app.css': {
    file: '../css/frontend.css',
    src: 'resources/css/app.css',
    isEntry: true,
  },
  'resources/js/app.js': {
    file: '../js/frontend.js',
    src: 'resources/js/app.js',
    isEntry: true,
  },
};

fs.writeFileSync(
  path.join(buildDir, 'manifest.json'),
  JSON.stringify(manifest, null, 2) + '\n',
  'utf8'
);

console.log('Dream Imagine static assets manifest built successfully.');
