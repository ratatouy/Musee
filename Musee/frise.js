// Le CSS ne cache les évènements que si cette classe est présente :
// sans JavaScript, la timeline reste lisible.
document.querySelectorAll('.event').forEach((event) => {event.classList.add('invisible');});

timeline = document.querySelector('.timeline');

timeline.addEventListener("click",function(){
  document.querySelectorAll('.event').forEach((event) => {event.classList.toggle('invisible'); event.classList.toggle('visible');});
  timeline.classList.toggle("invisible");
})


//document.querySelectorAll('.event').forEach((event) => {event.classList.remove('invisible'); event.classList.add('visible');});