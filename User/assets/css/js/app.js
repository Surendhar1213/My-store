let index = 0;
const slides = document.querySelectorAll('.slide');
const totalSlides = slides.length;

const showSlide = (n) => {
  if (n >= totalSlides) index = 0;
  else if (n < 0) index = totalSlides - 1;
  document.querySelector('.slider').style.transform = `translateX(-${index * 100}%)`;
};

document.getElementById('next').addEventListener('click', () => {
  index++;
  showSlide(index);
});

document.getElementById('prev').addEventListener('click', () => {
  index--;
  showSlide(index);
});

// Auto slide every 3 sec
setInterval(() => {
  index++;
  showSlide(index);
}, 3000);

// Product Filter Functionality
document.addEventListener('DOMContentLoaded', function() {
  const filterButtons = document.querySelectorAll('.filters button');
  const productCards = document.querySelectorAll('.product-card');

  filterButtons.forEach(button => {
    button.addEventListener('click', function() {
      const category = this.getAttribute('data-cat');
      
      // Remove active class from all buttons
      filterButtons.forEach(btn => btn.classList.remove('active'));
      
      // Add active class to clicked button
      this.classList.add('active');
      
      // Filter products
      productCards.forEach(card => {
        const cardCategory = card.getAttribute('data-cat');
        
        if (category === 'all') {
          card.style.display = 'block';
        } else if (cardCategory === category) {
          card.style.display = 'block';
        } else {
          card.style.display = 'none';
        }
      });
    });
  });
});