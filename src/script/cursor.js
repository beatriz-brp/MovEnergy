const cursor = document.getElementById('cursor'); 
 
let mouse = { x: window.innerWidth / 2, y: window.innerHeight / 2 }; 
let pos  = { x: mouse.x, y: mouse.y }; 
const ease = 0.18; // lower = more trailing 
 
// update mouse position on pointer move 
window.addEventListener('pointermove', (e) => { 
  mouse.x = e.clientX; 
  mouse.y = e.clientY; 
}); 
 
// basic hover and click reactions using data attributes or classes 
document.querySelectorAll('a, button, .hover-target').forEach(el => { 
  el.addEventListener('pointerenter', () => cursor.classList.add('is-hover')); 
  el.addEventListener('pointerleave', () => cursor.classList.remove('is-hover')); 
  el.addEventListener('pointerdown', () => cursor.classList.add('is-down')); 
  el.addEventListener('pointerup', () => cursor.classList.remove('is-down')); 
}); 
 
// animation loop: lerp towards mouse position and set transform 
function rafLoop() { 
  pos.x += (mouse.x - pos.x) * ease; 
  pos.y += (mouse.y - pos.y) * ease; 
 
  // translate with subpixel transforms for smoother movement 
  cursor.style.transform = `translate(${pos.x}px, ${pos.y}px) translate(-50%, -50%)`; 
 
  requestAnimationFrame(rafLoop); 
} 
requestAnimationFrame(rafLoop); 
