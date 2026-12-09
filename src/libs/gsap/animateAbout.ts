import { animateShowText } from "./animateShowText";
import { gsap } from "./index";

export const animateAbout = (
  tl: gsap.core.Timeline,
  section: HTMLElement,
  time: readonly number[],
) => {
  const head = section.querySelector(".about-head");
  const title1 = section.querySelector(".about-title-1");
  const img = section.querySelector(".about-img img");
  const bgimg = section.querySelector(".about-img .bg-img");
  const description = section.querySelector(".about-description");

  const [start, end] = time;
  const duration = end - start;

  tl.fromTo(
    section,
    {
      yPercent: 100,
    },
    {
      yPercent: 0,
      ease: "none",
      duration: 10,
    },
    start,
  );

  gsap.set(img, {
    clipPath: "inset(100% 0% 0% 0%)",
  });

  // gsap.set(img, { opacity: 0 });

  const showText = animateShowText(section, start + 5);

  if (!showText) return;

  tl.call(() => showText.play(), [], showText.position);

  tl.to(
    [head, title1],
    {
      y: "-100vw",
      duration: 12,
      ease: "none",
    },
    start - 2,
  );

  tl.to(
    bgimg,
    {
      y: "-100vw",
      duration: 10,
      ease: "none",
    },
    start - 2,
  );
  // -tl.set(img, { opacity: 1 }, start);
  tl.to(
    img,
    {
      y: "-100vw",
      duration: 10,
      ease: "none",
    },
    start - 2,
  );

  tl.to(
    img,
    {
      clipPath: "inset(0% 0% 0% 0%)",
      duration: 4,
      ease: "none",
    },
    start - 2,
  );

  // tl.to(
  //   description,
  //   {
  //     y: "-120vw",
  //     ease: "none",
  //     duration: 20,
  //   },
  //   start + 8,
  // );

  tl.fromTo(
    description,
    {
      yPercent: 10,
    },
    {
      yPercent: -100,
      ease: "none",
      duration: 15,
    },
    start + 8,
  );

  tl.to(
    section,
    {
      yPercent: -100,
      ease: "none",
      duration: 10,
    },
    end,
  );
};
