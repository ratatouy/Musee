// Le CSS ne cache les évènements que si cette classe est présente :
// sans JavaScript, la timeline reste lisible.
document.querySelectorAll('.event').forEach((event) => event.classList.add('invisible'));

console.log("hello world");

const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    console.log("spawn");
    if (entry.isIntersecting) {
      console.log("spawn1");
      entry.target.classList.remove('invisible');
      entry.target.classList.add('visible');
      observer.unobserve(entry.target); // L'animation ne se joue qu'une fois.
    }
  });
}, { threshold: 0.2 });

document.querySelectorAll('.event').forEach((event) => observer.observe(event));