// Initialize Locomotive Scroll
const scroll = new LocomotiveScroll({
    el: document.querySelector("[data-scroll-container]"),
    smooth: true
  });
  
  // ScrollTrigger + Locomotive Scroll integration
  gsap.registerPlugin(ScrollTrigger);
  
  scroll.on("scroll", ScrollTrigger.update);
  
  ScrollTrigger.scrollerProxy("[data-scroll-container]", {
    scrollTop(value) {
      return arguments.length
        ? scroll.scrollTo(value, 0, 0)
        : scroll.scroll.instance.scroll.y;
    },
    getBoundingClientRect() {
      return {
        top: 0,
        left: 0,
        width: window.innerWidth,
        height: window.innerHeight
      };
    },
    pinType: document.querySelector("[data-scroll-container]").style.transform
      ? "transform"
      : "fixed"
  });
  
  // Refresh ScrollTrigger after window updates
  ScrollTrigger.addEventListener("refresh", () => scroll.update());
  ScrollTrigger.refresh();
  
  // Example animation
  gsap.from(".hero-content", {
    opacity: 0,
    y: 50,
    duration: 1.5,
    ease: "power4.out",
    scrollTrigger: {
      trigger: ".hero-content",
      scroller: "[data-scroll-container]",
      start: "top 80%"
    }
  });
  
  // Animate product cards on scroll
  gsap.utils.toArray(".product-card").forEach(card => {
    gsap.from(card, {
      opacity: 0,
      y: 60,
      duration: 1,
      ease: "power2.out",
      scrollTrigger: {
        trigger: card,
        scroller: "[data-scroll-container]",
        start: "top 85%",
        toggleActions: "play none none none"
      }
    });
  });
  