document.addEventListener("DOMContentLoaded", () => {
  const body = document.body;
  const mainLogo = document.getElementById("main-logo");
  const dockContainer = document.querySelector(".dock");
  const dockHomeButton = document.getElementById("dock-home-button");
  const scrollThreshold = 50;
  let isAnimating = false;

  // --- Heading & Wave Animations ---
  anime
    .timeline({
      easing: "easeOutExpo",
      duration: 1200,
    })
    .add({
      targets: ".headings-container h1",
      translateY: [20, 0],
      opacity: [0, 1],
      textShadow: ["0 0 2px #0ff", "0 0 15px #0ff"],
      delay: 300,
    })
    .add(
      {
        targets: ".headings-container h3",
        translateY: [20, 0],
        opacity: [0, 1],
      },
      "-=800"
    );

  anime({
    targets: ".wave-text span",
    translateY: ["-0.4em", "0.4em"],
    direction: "alternate",
    loop: true,
    duration: 800,
    delay: anime.stagger(50),
    easing: "easeInOutSine",
  });

  // --- Core Scroll & Dock Logic ---
  const setupFlightAnimation = () => {
    const logoRect = mainLogo.getBoundingClientRect();
    const homeRect = dockHomeButton.getBoundingClientRect();
    const translateX =
      homeRect.left - logoRect.left + (homeRect.width - logoRect.width) / 2;
    const translateY =
      homeRect.top - logoRect.top + (homeRect.height - logoRect.height) / 2;

    let styleSheet = document.getElementById("dynamic-styles");
    if (!styleSheet) {
      styleSheet = document.createElement("style");
      styleSheet.id = "dynamic-styles";
      document.head.appendChild(styleSheet);
    }
    styleSheet.innerHTML = `
            body.scrolled #main-logo {
                transform: translate(${translateX}px, ${translateY}px) scale(0.5);
                opacity: 0;
            }
            body.scrolled .home-icon {
                 background-image: url('${mainLogo.src}');
            }
        `;
  };

  dockHomeButton.addEventListener("click", (e) => {
    e.preventDefault();
    if (!isAnimating) {
      isAnimating = true;
      dockContainer.classList.toggle("expanded");
      setTimeout(() => {
        isAnimating = false;
      }, 500);
    }
  });

  window.addEventListener("scroll", () => {
    if (window.scrollY > scrollThreshold) {
      if (!body.classList.contains("scrolled")) {
        body.classList.add("scrolled");
      }
    } else {
      body.classList.remove("scrolled");
      dockContainer.classList.remove("expanded");
    }
  });

  window.addEventListener("resize", setupFlightAnimation);

  setupFlightAnimation();
  if (window.scrollY > scrollThreshold) {
    body.classList.add("scrolled");
  }

  // --- Intersection Observer for Content ---
  const animatedElements = document.querySelectorAll(".content-block");
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.1 }
  );
  animatedElements.forEach((el) => observer.observe(el));
});
