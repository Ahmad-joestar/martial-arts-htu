const scheduleBtn = document.getElementById('sched-btn');

if (scheduleBtn) {
  scheduleBtn.addEventListener('click', function() {
    window.location.href = 'aboutus.php#timetable';
  });
}

const trainerBtn = document.getElementById('trainer-btn');
if (trainerBtn) {
  trainerBtn.addEventListener('click', function() {
    window.location.href = 'aboutus.php#our-coaches';
  });
}

const links = document.querySelectorAll("nav a");
const currentPage = window.location.pathname.split("/").pop();

links.forEach(link => {
  const linkPage = link.getAttribute("href").split("/").pop();
  if (linkPage === currentPage) {
    link.classList.add("active");
  }
});

const nav = document.querySelector("nav");

window.addEventListener("scroll", function () {
  if (window.scrollY > 80) {
    nav.classList.add("shrink");
  } else {
    nav.classList.remove("shrink");
  }
});
const mem=document.getElementById('membership-btn');
if(inst){
  inst.addEventListener('click',function(){
    window.location.href='membership.php';
  })
}
const inst=document.getElementById('instructor-btn');
if(inst){
  inst.addEventListener('click',function(){
    window.location.href='instructors.php';
  })
}
const classe=document.getElementById('classes-btn');
if(classe){
  inst.addEventListener('click',function(){
    window.location.href='classes.php';
  })
}
