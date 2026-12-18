(function(){
  var b=document.getElementById('menuBtn'),n=document.getElementById('mainNav');
  if(b&&n){b.addEventListener('click',function(){var o=n.classList.toggle('open');b.setAttribute('aria-expanded',o);});}
  var f=document.getElementById('contactForm');
  if(f){f.addEventListener('submit',function(e){
    var m=f.querySelector('[name=email]').value;
    if(!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(m)){e.preventDefault();alert('Please enter a valid email address.');}
  });}
})();
