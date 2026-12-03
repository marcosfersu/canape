import { positions } from "./positions";
import gallery from "@/i18n/gallery.json";

type Section = keyof typeof positions;

export type GalleryImageConfig = {
  src: string;
  section: Section;
  progress: number;
  duration: number;
  x: number;
  width: number;
};

export const galleryImages = [
  // Create
  {
    src: gallery.create[0],
    section: "create",
    progress: 0.1,
    duration: 10,
    x: 18,
    width: 30,
  },
  {
    src: gallery.create[1],
    section: "create",
    progress: 0.2,
    duration: 14,
    x: 55,
    width: 14,
  },
  {
    src: gallery.create[2],
    section: "create",
    progress: 0.3,
    duration: 14,
    x: 65,
    width: 20,
  },
  {
    src: gallery.create[3],
    section: "create",
    progress: 0.35,
    duration: 20,
    x: 20,
    width: 15,
  },
  {
    src: gallery.create[4],
    section: "create",
    progress: 0.52,
    duration: 16,
    x: 60,
    width: 26,
  },
  {
    src: gallery.create[5],
    section: "create",
    progress: 0.63,
    duration: 18,
    x: 25,
    width: 15,
  },
  {
    src: gallery.create[6],
    section: "create",
    progress: 0.7,
    duration: 14,
    x: 65,
    width: 17,
  },

  // About
  {
    src: gallery.about[0],
    section: "about",
    progress: 0.5,
    duration: 9,
    x: 68,
    width: 20,
  },
  {
    src: gallery.about[1],
    section: "about",
    progress: 0.55,
    duration: 10,
    x: 20,
    width: 15,
  },
  {
    src: gallery.about[2],
    section: "about",
    progress: 0.48,
    duration: 16,
    x: 45,
    width: 20,
  },
  {
    src: gallery.about[3],
    section: "about",
    progress: 0.74,
    duration: 17,
    x: 20,
    width: 15,
  },
  {
    src: gallery.about[4],
    section: "about",
    progress: 0.8,
    duration: 20,
    x: 68,
    width: 20,
  },
] satisfies GalleryImageConfig[];

export const galleryImagesMobile = [
  // Create
  {
    src: gallery.create[0],
    section: "create",
    progress: 50,
    duration: 200,
    x: 30,
    width: 65,
  },
  {
    src: gallery.create[1],
    section: "create",
    progress: 90,
    duration: 40,
    x: 60,
    width: 70,
  },
  {
    src: gallery.create[2],
    section: "create",
    progress: 120,
    duration: 40,
    x: 70,
    width: 60,
  },
  {
    src: gallery.create[3],
    section: "create",
    progress: 160,
    duration: 40,
    x: 30,
    width: 55,
  },
  {
    src: gallery.create[4],
    section: "create",
    progress: 200,
    duration: 40,
    x: 40,
    width: 70,
  },
  {
    src: gallery.create[5],
    section: "create",
    progress: 210,
    duration: 40,
    x: 50,
    width: 70,
  },
  {
    src: gallery.create[6],
    section: "create",
    progress: 230,
    duration: 40,
    x: 70,
    width: 80,
  },

  // // Journal
  // {
  //   src: "/images/about-1.webp",
  //   section: "journal",
  //   progress: 10,
  //   duration: 20,
  //   x: 30,
  //   width: 65,
  // },
  // {
  //   src: "/images/about-2.webp",
  //   section: "about",
  //   progress: 0.7,
  //   duration: 8,
  //   x: 25,
  //   width: 35,
  // },
  // {
  //   src: "/images/about-3.webp",
  //   section: "about",
  //   progress: 0.75,
  //   duration: 14,
  //   x: 50,
  //   width: 60,
  // },
  // {
  //   src: "/images/about-4.webp",
  //   section: "about",
  //   progress: 0.9,
  //   duration: 16,
  //   x: 20,
  //   width: 40,
  // },
  // {
  //   src: "/images/about-5.webp",
  //   section: "about",
  //   progress: 0.9,
  //   duration: 20,
  //   x: 75,
  //   width: 35,
  // },
] satisfies GalleryImageConfig[];
