document.addEventListener('DOMContentLoaded', function () {
  const slider = {
      container: document.querySelector('#hero .hero-banner'),
      img: document.querySelector('#hero .hero-img'),
      dots: document.querySelectorAll('#hero .dot'),
      arrows: document.querySelectorAll('#hero .arrow-box'),

      images: [
          aimarData.themeUrl + '/img/banner/Финчётко.png',
          aimarData.themeUrl + '/img/banner/1.png',
          aimarData.themeUrl + '/img/banner/2.png'
      ],
      currentIndex: 1,
      interval: null,
      autoPlay: true,
      delay: 5000
  };

  function updateSlide() {
      const imgSrc = slider.images[slider.currentIndex];
      slider.img.src = imgSrc;
      slider.img.alt = `Slide ${slider.currentIndex + 1}`;

      slider.dots.forEach((dot, i) => {
          dot.classList.toggle('active', i === slider.currentIndex);
      });
  }

  function goToSlide(index) {
      slider.currentIndex = index % slider.images.length;
      if (slider.currentIndex < 0) slider.currentIndex += slider.images.length;
      updateSlide();
  }

  function nextSlide() {
      goToSlide(slider.currentIndex + 1);
  }

  function prevSlide() {
      goToSlide(slider.currentIndex - 1);
  }

  function initSlider() {
      updateSlide();

      slider.dots.forEach((dot, index) => {
          dot.addEventListener('click', () => goToSlide(index));
      });

      slider.arrows.forEach((arrow, index) => {
          arrow.addEventListener('click', () => {
              if (index === 0) prevSlide();
              else nextSlide();
          });
      });

      if (slider.autoPlay) {
          slider.interval = setInterval(nextSlide, slider.delay);
      }

      slider.container.addEventListener('mouseenter', () => {
          clearInterval(slider.interval);
      });
      slider.container.addEventListener('mouseleave', () => {
          slider.interval = setInterval(nextSlide, slider.delay);
      });
  }

  // Запуск после DOM загрузки
  initSlider();
});