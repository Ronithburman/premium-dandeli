const sharp = require('sharp');
const fs = require('fs');
const path = require('path');

const imgDir = path.join(__dirname, '..', 'assets', 'images');

async function run() {
  console.log('--- Starting WebP Image Optimization ---');

  const fullBleedImages = [
    { src: 'hero-bg.jpg', dest: 'hero-bg.webp', maxW: 1920, q: 82 },
    { src: 'interlude-pool.jpg', dest: 'interlude-pool.webp', maxW: 1920, q: 82 }
  ];

  const contentImages = [
    { src: 'activity-water.jpg', dest: 'activity-water.webp', maxW: 1200, q: 82 },
    { src: 'activity-jungle.jpg', dest: 'activity-jungle.webp', maxW: 1200, q: 82 },
    { src: 'activity-nightlife.jpg', dest: 'activity-nightlife.webp', maxW: 1200, q: 82 },
    { src: 'room-suite.jpg', dest: 'room-suite.webp', maxW: 1200, q: 82 },
    { src: 'room-bath.jpg', dest: 'room-bath.webp', maxW: 1200, q: 82 },
    { src: 'room-tent.jpg', dest: 'room-tent.webp', maxW: 1200, q: 82 },
  ];

  for (let i = 1; i <= 10; i++) {
    contentImages.push({
      src: `gallery${i}.jpeg`,
      dest: `gallery${i}.webp`,
      maxW: 1200,
      q: 80
    });
  }

  const allImages = [...fullBleedImages, ...contentImages];

  for (const img of allImages) {
    const inputPath = path.join(imgDir, img.src);
    const outputPath = path.join(imgDir, img.dest);

    if (!fs.existsSync(inputPath)) {
      console.warn(`Source not found: ${img.src}`);
      continue;
    }

    const metadata = await sharp(inputPath).metadata();
    let transform = sharp(inputPath);

    if (metadata.width > img.maxW) {
      transform = transform.resize({ width: img.maxW, withoutEnlargement: true });
    }

    await transform
      .webp({ quality: img.q, effort: 6 })
      .toFile(outputPath);

    const stat = fs.statSync(outputPath);
    console.log(`Converted: ${img.src} -> ${img.dest} (${(stat.size / 1024).toFixed(1)} KB)`);
  }

  console.log('\n--- Generating Social Open Graph Preview Image (og-preview.jpg) ---');
  const heroInput = path.join(imgDir, 'hero-bg.jpg');
  const ogOutput = path.join(imgDir, 'og-preview.jpg');

  await sharp(heroInput)
    .resize(1200, 630, { fit: 'cover', position: 'center' })
    .jpeg({ quality: 80, mozjpeg: true })
    .toFile(ogOutput);

  const ogStat = fs.statSync(ogOutput);
  console.log(`Created: og-preview.jpg (${(ogStat.size / 1024).toFixed(1)} KB, limit 250 KB)`);

  console.log('\n--- Generating Golden Peacock Favicon Suite ---');
  const logoPath = path.join(imgDir, 'logo.png');
  const trimmedEmblemBuffer = await sharp(logoPath).trim().toBuffer();

  // 1. Apple Touch Icon (180x180 PNG: #0C130F background, centered emblem)
  const appleIconPath = path.join(imgDir, 'apple-touch-icon.png');
  const emblem120 = await sharp(trimmedEmblemBuffer)
    .resize(130, 130, { fit: 'inside' })
    .toBuffer();

  await sharp({
    create: {
      width: 180,
      height: 180,
      channels: 4,
      background: { r: 12, g: 19, b: 15, alpha: 1 } // #0C130F
    }
  })
    .composite([{ input: emblem120, gravity: 'center' }])
    .png()
    .toFile(appleIconPath);
  console.log('Created: apple-touch-icon.png (180x180)');

  // 2. Favicon 32x32 PNG
  const fav32Path = path.join(imgDir, 'favicon-32x32.png');
  const emblem24 = await sharp(trimmedEmblemBuffer)
    .resize(24, 24, { fit: 'inside' })
    .toBuffer();

  await sharp({
    create: {
      width: 32,
      height: 32,
      channels: 4,
      background: { r: 12, g: 19, b: 15, alpha: 1 } // #0C130F
    }
  })
    .composite([{ input: emblem24, gravity: 'center' }])
    .png()
    .toFile(fav32Path);
  console.log('Created: favicon-32x32.png (32x32)');

  // 3. Favicon SVG (Scalable vector container with #0C130F background and gold peacock emblem)
  const favSvgPath = path.join(imgDir, 'favicon.svg');
  const emblemBase64 = (await sharp(trimmedEmblemBuffer).resize(360, 360, { fit: 'inside' }).png().toBuffer()).toString('base64');
  
  const svgContent = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="512" height="512">
  <rect width="512" height="512" rx="64" fill="#0C130F"/>
  <circle cx="256" cy="256" r="236" fill="none" stroke="#C8A45D" stroke-width="6" stroke-opacity="0.3"/>
  <image href="data:image/png;base64,${emblemBase64}" x="76" y="76" width="360" height="360"/>
</svg>`;

  fs.writeFileSync(favSvgPath, svgContent, 'utf8');
  console.log('Created: favicon.svg');

  console.log('\n--- Build Complete! ---');
}

run().catch(console.error);
