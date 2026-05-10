var timeline = gsap.timeline();

gsap.from("#box", {
  delay: 1.5,
  opacity: 0,
  duration: 1.5,
});

gsap.from(".leftsection h2", {
  delay: 2,
  x: 70,
  opacity: 0,
  duration: 1.5,
});

gsap.from(".leftsection p", {
  delay: 2,
  x: "-70",
  opacity: 0,
  duration: 1.5,
});

gsap.from("#sign", {
  delay: 2,
  x: 70,
  opacity: 0,
  duration: 1.5,
});

gsap.from(".rightsection", {
  delay: 2,
  x: "-70",
  opacity: 0,
  duration: 1.5,
});

