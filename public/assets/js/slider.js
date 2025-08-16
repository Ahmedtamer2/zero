// Slider Functionality
document.addEventListener('DOMContentLoaded', () => {
  const slides = document.querySelectorAll('.slide');
  const dots = document.querySelectorAll('.dot');
  const prevBtn = document.querySelector('.prev-btn');
  const nextBtn = document.querySelector('.next-btn');
  
  if (!slides.length) return;
  
  let currentSlide = 0;
  let slideInterval;
  const autoSlideDelay = 5000; // Auto-slide every 5 seconds
  
  // Function to show a specific slide
  const showSlide = (index) => {
    // Hide all slides
    slides.forEach(slide => {
      slide.classList.remove('active');
    });
    
    // Remove active class from all dots
    dots.forEach(dot => {
      dot.classList.remove('active');
    });
    
    // Show active slide and dot
    slides[index].classList.add('active');
    dots[index].classList.add('active');
    
    // Update current slide index
    currentSlide = index;
  };
  
  // Function to advance to the next slide
  const nextSlide = () => {
    let next = currentSlide + 1;
    if (next >= slides.length) {
      next = 0;
    }
    showSlide(next);
  };
  
  // Function to go to the previous slide
  const prevSlide = () => {
    let prev = currentSlide - 1;
    if (prev < 0) {
      prev = slides.length - 1;
    }
    showSlide(prev);
  };
  
  // Setup slide interval
  const startSlideInterval = () => {
    slideInterval = setInterval(nextSlide, autoSlideDelay);
  };
  
  // Event Listeners
  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      prevSlide();
      resetInterval();
    });
  }
  
  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      nextSlide();
      resetInterval();
    });
  }
  
  // Add event listeners to dots for direct slide access
  dots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
      showSlide(index);
      resetInterval();
    });
  });
  
  // Reset the interval timer when user interacts with slider
  const resetInterval = () => {
    clearInterval(slideInterval);
    startSlideInterval();
  };
  
  // Pause autoplay on hover
  const slider = document.querySelector('.slider');
  if (slider) {
    slider.addEventListener('mouseenter', () => {
      clearInterval(slideInterval);
    });
    
    slider.addEventListener('mouseleave', () => {
      startSlideInterval();
    });
  }
  
  // Keyboard navigation
  document.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft') {
      nextSlide(); // RTL layout, so left is next
      resetInterval();
    } else if (e.key === 'ArrowRight') {
      prevSlide(); // RTL layout, so right is previous
      resetInterval();
    }
  });
  
  // Initialize slider
  showSlide(0);
  startSlideInterval();
  
  // Add touch swipe functionality for mobile
  let touchStartX = 0;
  let touchEndX = 0;
  
  if (slider) {
    slider.addEventListener('touchstart', (e) => {
      touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });
    
    slider.addEventListener('touchend', (e) => {
      touchEndX = e.changedTouches[0].screenX;
      handleSwipe();
    }, { passive: true });
  }
  
  function handleSwipe() {
    const swipeThreshold = 50;
    if (touchEndX - touchStartX > swipeThreshold) {
      // Swiped right in RTL = previous
      prevSlide();
      resetInterval();
    } else if (touchStartX - touchEndX > swipeThreshold) {
      // Swiped left in RTL = next
      nextSlide();
      resetInterval();
    }
  }
});