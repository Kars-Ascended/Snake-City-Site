const canvas = document.getElementById('bg');
const ctx = canvas.getContext('2d');
canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

const W = canvas.width, H = canvas.height;
const hexBase = '#3cac8d';
const triSize = 40;
const contrastLevel = 5;

function hexToRgb(hex) {
    return [parseInt(hex.slice(1,3),16), parseInt(hex.slice(3,5),16), parseInt(hex.slice(5,7),16)];
}

const [r, g, b] = hexToRgb(hexBase);
ctx.fillStyle = hexBase;
ctx.fillRect(0, 0, W, H);

const cols = Math.ceil(W / triSize) + 2;
const rows = Math.ceil(H / (triSize * 0.866)) + 2;

for (let row = -1; row < rows; row++) {
    for (let col = -1; col < cols; col++) {
    const h = triSize * 0.866;
    const x = col * triSize + (row % 2 === 0 ? 0 : triSize / 2);
    const y = row * h;

    for (let t = 0; t < 2; t++) {
        const pts = t === 0
        ? [[x, y+h], [x+triSize/2, y], [x+triSize, y+h]]
        : [[x+triSize, y+h], [x+triSize/2, y+h*2], [x, y+h]];

        const shade = (Math.random() * 2 - 1) * contrastLevel;
        const nr = Math.max(0, Math.min(255, r + shade));
        const ng = Math.max(0, Math.min(255, g + shade));
        const nb = Math.max(0, Math.min(255, b + shade));

        ctx.beginPath();
        ctx.moveTo(pts[0][0], pts[0][1]);
        ctx.lineTo(pts[1][0], pts[1][1]);
        ctx.lineTo(pts[2][0], pts[2][1]);
        ctx.closePath();
        ctx.fillStyle = `rgb(${nr},${ng},${nb})`;
        ctx.fill();
    }
    }
}