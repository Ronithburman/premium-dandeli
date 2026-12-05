const { execFileSync, execSync } = require('child_process');
const fs = require('fs');
const path = require('path');

const themeRoot = path.resolve(__dirname, '..');
const distDir = path.join(themeRoot, 'dist');

function findPhpBinary() {
  try {
    execSync('php -v', { stdio: 'ignore' });
    return 'php';
  } catch (_) {
    // Fallback to LocalWP lightning-services on Windows
    const appData = process.env.APPDATA;
    if (appData) {
      const lightningDir = path.join(appData, 'Local', 'lightning-services');
      if (fs.existsSync(lightningDir)) {
        const phpDirs = fs.readdirSync(lightningDir)
          .filter((name) => name.startsWith('php-'))
          .sort()
          .reverse();
        for (const dir of phpDirs) {
          const candidate = path.join(lightningDir, dir, 'bin', 'win64', 'php.exe');
          if (fs.existsSync(candidate)) {
            return candidate;
          }
        }
      }
    }
  }
  throw new Error('PHP binary not found on PATH or in LocalWP lightning-services.');
}

function copyDirRecursive(src, dest) {
  fs.mkdirSync(dest, { recursive: true });
  for (const entry of fs.readdirSync(src, { withFileTypes: true })) {
    const srcPath = path.join(src, entry.name);
    const destPath = path.join(dest, entry.name);
    if (entry.isDirectory()) {
      copyDirRecursive(srcPath, destPath);
    } else {
      fs.copyFileSync(srcPath, destPath);
    }
  }
}

function run() {
  console.log('1. Building minified Tailwind CSS...');
  execSync('npm run build:css', { cwd: themeRoot, stdio: 'inherit' });

  console.log('2. Rendering WordPress theme to static HTML...');
  const phpBin = findPhpBinary();
  const renderScript = path.join(__dirname, 'render-wp-static.php');
  const html = execFileSync(phpBin, [renderScript], {
    cwd: themeRoot,
    encoding: 'utf8',
    maxBuffer: 10 * 1024 * 1024,
  });

  if (!html || !html.includes('<!DOCTYPE html>')) {
    throw new Error('Static HTML render failed or returned incomplete output.');
  }

  console.log('3. Assembling dist/ directory for Cloudflare Pages...');
  fs.rmSync(distDir, { recursive: true, force: true });
  fs.mkdirSync(distDir, { recursive: true });

  fs.writeFileSync(path.join(distDir, 'index.html'), html, 'utf8');
  fs.copyFileSync(path.join(themeRoot, 'style.css'), path.join(distDir, 'style.css'));
  copyDirRecursive(path.join(themeRoot, 'assets'), path.join(distDir, 'assets'));

  const headersContent = [
    '/*',
    '  X-Frame-Options: SAMEORIGIN',
    '  X-Content-Type-Options: nosniff',
    '  Referrer-Policy: strict-origin-when-cross-origin',
    '',
    '/assets/*',
    '  Cache-Control: public, max-age=31536000, immutable',
    '',
  ].join('\n');
  fs.writeFileSync(path.join(distDir, '_headers'), headersContent, 'utf8');

  console.log(`Static build complete: ${distDir}`);
}

run();
