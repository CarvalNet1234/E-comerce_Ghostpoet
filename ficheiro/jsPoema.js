 
  let index = 0;
  const testimonials = document.querySelectorAll('.testimonial');

  function showTestimonial() {
    testimonials.forEach((testimonial) => {
      testimonial.classList.remove('active');
    });
    testimonials[index].classList.add('active');
  }

  function nextTestimonial() {
    index = (index + 1) % testimonials.length;
    showTestimonial();
  }

  function prevTestimonial() {
    index = (index - 1 + testimonials.length) % testimonials.length;
    showTestimonial();
  }

 
  setInterval(nextTestimonial, 100000);

   
  showTestimonial();
 