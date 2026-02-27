// Mobile menu
const navBtn = document.getElementById("navBtn");
const navLinks = document.getElementById("navLinks");
if (navBtn && navLinks) {
  navBtn.addEventListener("click", () => navLinks.classList.toggle("open"));
  navLinks.querySelectorAll("a").forEach(a => a.addEventListener("click", () => navLinks.classList.remove("open")));
}

// Dark mode
const modeBtn = document.getElementById("modeBtn");
const savedMode = localStorage.getItem("mode");
if (savedMode === "light") document.body.classList.add("light");
if (modeBtn) {
  modeBtn.addEventListener("click", () => {
    document.body.classList.toggle("light");
    localStorage.setItem("mode", document.body.classList.contains("light") ? "light" : "dark");
  });
}

// Scroll progress
const progress = document.getElementById("progress");
window.addEventListener("scroll", () => {
  const h = document.documentElement;
  const scrolled = (h.scrollTop / (h.scrollHeight - h.clientHeight)) * 100;
  if (progress) progress.style.width = `${scrolled}%`;
});

// Reveal animation
const revealEls = document.querySelectorAll(".reveal");
const io = new IntersectionObserver((entries) => {
  entries.forEach(e => { if (e.isIntersecting) e.target.classList.add("show"); });
}, { threshold: 0.12 });
revealEls.forEach(el => io.observe(el));

// Counters
function animateCount(el) {
  const target = Number(el.dataset.count || 0);
  const duration = 900;
  const start = performance.now();
  function tick(now) {
    const p = Math.min((now - start) / duration, 1);
    el.textContent = Math.floor(target * (0.2 + 0.8 * p)).toString();
    if (p < 1) requestAnimationFrame(tick);
    else el.textContent = target.toString();
  }
  requestAnimationFrame(tick);
}
document.querySelectorAll(".statNum").forEach(el => {
  const obs = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting && !el.dataset.done) {
        el.dataset.done = "1";
        animateCount(el);
      }
    });
  }, { threshold: 0.4 });
  obs.observe(el);
});

// ✅ Startup Roadmap slider (Prev/Next)
const roadmap = document.getElementById("roadmap");
const steps = roadmap ? Array.from(roadmap.querySelectorAll(".step")) : [];
let stepIndex = steps.findIndex(s => s.classList.contains("active"));
if (stepIndex < 0) stepIndex = 0;

function setActive(i) {
  steps.forEach((s, idx) => s.classList.toggle("active", idx === i));
}

const prevStep = document.getElementById("prevStep");
const nextStep = document.getElementById("nextStep");

if (prevStep && nextStep && steps.length) {
  prevStep.addEventListener("click", () => {
    stepIndex = (stepIndex - 1 + steps.length) % steps.length;
    setActive(stepIndex);
  });
  nextStep.addEventListener("click", () => {
    stepIndex = (stepIndex + 1) % steps.length;
    setActive(stepIndex);
  });
}