// Register shortcode for custom slider
function my_shortcode_slider() {
    ob_start();
    ?>
  
<div class="custom-slider">
  <div class="custom-slider-wrapper">
    <div class="slide">[elementor-template id="72"]</div>
    <div class="slide">[elementor-template id="210"]</div>
    <div class="slide">[elementor-template id="211"]</div>
  </div>
</div>

    <?php
    return ob_get_clean();
}
add_shortcode('my_slider', 'my_shortcode_slider');

// Add custom slider JS only on front page in footer
add_action('wp_head', 'custom_slider_js', 20);
function custom_slider_js() {
    if (!is_front_page()) return;
    ?>
    <script nowprocket>
    document.addEventListener("DOMContentLoaded", function () {
        const slides = document.querySelectorAll(".custom-slider .slide");
        const slider = document.querySelector(".custom-slider");
        let current = 0;
        let autoSlide;

        if (!slider || slides.length === 0) return;

        // Create arrows wrapper
const arrowsWrapper = document.createElement("div");
arrowsWrapper.className = "arrows";

// Create buttons
const prevBtn = document.createElement("button");
prevBtn.innerHTML = "&#10094;";
const nextBtn = document.createElement("button");
nextBtn.innerHTML = "&#10095;";

// Append to wrapper
arrowsWrapper.appendChild(prevBtn);
arrowsWrapper.appendChild(nextBtn);

// Add wrapper to slider
slider.appendChild(arrowsWrapper);

        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.style.display = (i === index) ? "block" : "none";
            });
        }

        function nextSlide() {
            current = (current + 1) % slides.length;
            showSlide(current);
        }

        function prevSlide() {
            current = (current - 1 + slides.length) % slides.length;
            showSlide(current);
        }

        // Auto slide every 4s
        function startAutoSlide() {
            autoSlide = setInterval(nextSlide, 5000);
        }
        function stopAutoSlide() {
            clearInterval(autoSlide);
        }

        // Events
        nextBtn.addEventListener("click", () => { nextSlide(); stopAutoSlide(); startAutoSlide(); });
        prevBtn.addEventListener("click", () => { prevSlide(); stopAutoSlide(); startAutoSlide(); });

        // Init
        showSlide(current);
        startAutoSlide();
    });
    </script>

   
    <?php
}
function add_custom_css_to_front_page() {
    if (is_front_page()) {
        echo '<style>
        
/* Wrapper for arrows */
.custom-slider .arrows {
  position: absolute;
  bottom: 20px; /* distance from bottom of slider */
  left: 50%;
  transform: translateX(-50%);
  display: flex;
  gap: 15px;
  z-index: 10;
}

/* Style each arrow */
.custom-slider .arrows button {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  border: none;
  background: rgba(255, 255, 255, 0.8);
  color: #000;
  font-size: 22px;
  cursor: pointer;
  transition: background 0.3s;
}

.custom-slider .arrows button:hover {
  background: rgba(0, 0, 0, 0.8);
  color: #fff;
}
/* Arrows wrapper - centered at bottom */
.custom-slider .arrows {
  position: absolute;
  bottom: 25px; /* adjust distance from bottom */
  left: 50%;
  transform: translateX(-50%);
  display: flex;
  gap: 20px;
  z-index: 10;
}

/* Arrow buttons */
.custom-slider .arrows button {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  border: 2px solid #fff;
  background: rgba(255, 255, 255, 0.9);
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  color: #002f6c; /* dark navy like screenshot */
  font-size: 26px;
  font-weight: bold;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Hover effect */
.custom-slider .arrows button:hover {
  background: #002f6c;
  color: #fff;
  border-color: #002f6c;
}
/* Hide all slides by default */
.slide {
  display: none;
}

/* Only show the first slide on page load */
.slide:first-child {
  display: block;
}

.arrows {
  display: none;
}


body.slider-ready .arrows {
  display: block;
}

        </style>';
    }
}
add_action('wp_head', 'add_custom_css_to_front_page');
