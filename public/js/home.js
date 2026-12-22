(function () {
  const header = document.querySelector("body.sk-home header.sk-header");
  if (!header) return;

  const menuBtn = document.getElementById("skMenuBtn");
  const cats = document.getElementById("skCats");
  if (menuBtn && cats) {
    menuBtn.addEventListener("click", function () {
      cats.classList.toggle("open");
    });
  }

  const photo = document.getElementById("heroPhoto");
  if (!photo) return;

  const images = Array.from(photo.querySelectorAll("img"));
  const dotsWrap = document.getElementById("heroDots");
  const title = document.getElementById("heroTitle");
  const lead = document.getElementById("heroLead");
  const go = document.getElementById("heroGo");
  let index = 0;
  let timer;

  function show(next) {
    if (!images.length) return;
    index = (next + images.length) % images.length;
    images.forEach(function (img, i) {
      img.classList.toggle("active", i === index);
    });
    if (dotsWrap) {
      Array.from(dotsWrap.children).forEach(function (dot, i) {
        dot.classList.toggle("active", i === index);
      });
    }
    const current = images[index];
    if (title && current.dataset.title) title.textContent = current.dataset.title;
    if (lead && current.dataset.lead) lead.textContent = current.dataset.lead;
    if (go && current.dataset.href) go.setAttribute("href", current.dataset.href);
  }

  if (dotsWrap && images.length > 1) {
    images.forEach(function (_, i) {
      const btn = document.createElement("button");
      btn.type = "button";
      btn.setAttribute("aria-label", "Slide " + (i + 1));
      if (i === 0) btn.classList.add("active");
      btn.addEventListener("click", function () {
        show(i);
        restart();
      });
      dotsWrap.appendChild(btn);
    });
  }

  function restart() {
    clearInterval(timer);
    if (images.length > 1) {
      timer = setInterval(function () {
        show(index + 1);
      }, 5000);
    }
  }

  show(0);
  restart();
})();
