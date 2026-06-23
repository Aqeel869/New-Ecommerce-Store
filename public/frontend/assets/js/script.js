const navbarMenu = document.getElementById("menu");
const burgerMenu = document.getElementById("burger");
const headerMenu = document.getElementById("header");

// Open and closed the navbar menu on click
burgerMenu.addEventListener("click", () => {
  burgerMenu.classList.toggle("is-active");
  navbarMenu.classList.toggle("is-active");

  if (navbarMenu.classList.contains("is-active")) {
    document.body.style.overflow = "hidden";
  } else {
    document.body.style.overflow = "initial";
  }
});

// Remove the navbar menu and set initial overflow
const removeMenu = () => {
  burgerMenu.classList.remove("is-active");
  navbarMenu.classList.remove("is-active");
  document.body.style.overflow = "initial";
};

// Close the navbar menu when link clicked
document.querySelectorAll(".menu-link").forEach((link) => {
  link.addEventListener("click", removeMenu);
});

// Hide and show the sticky navbar menu on-scroll
window.addEventListener(
  "scroll",
  (() => {
    let lastScrollPosition = 0;

    return () => {
      const currentScrollPosition = window.scrollY;

      if (currentScrollPosition > lastScrollPosition) {
        $('#header').addClass("is-sticky");
        // headerMenu.classList.add("is-sticky");
      } else {
        $('#header').removeClass("is-sticky");
        // headerMenu.classList.remove("is-sticky");
      }

      lastScrollPosition = currentScrollPosition;
    };
  })()
);

// Fixed the navbar menu on window resize
window.addEventListener("resize", () => {
  if (window.innerWidth > 1024) {
    if (navbarMenu.classList.contains("is-active")) {
      removeMenu();
    }
  }
});


$(document).ready(function () {
  $('.category-carousel').slick({
    dots: false,
    arrows: false,
    infinite: true,
    speed: 400,
    slidesToShow: 5,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 2500,
    swipe: true,
    touchMove: true,
    centerMode: false,
    pauseOnHover: true,
    responsive: [
      { breakpoint: 1200, settings: { slidesToShow: 3 } },
      { breakpoint: 992, settings: { slidesToShow: 3, slidesToScroll: 1, } },
      { breakpoint: 576, settings: { slidesToShow: 2, slidesToScroll: 1, } }
    ]
  });
});


//Slick slider ends here


$("#owl-1-carousal").owlCarousel({
  loop: true,
  dots: false,
  nav: false,
  mouseDrag: true,
  autoplay: true,
  responsive: {
    0: {
      items: 1
    },
    600: {
      items: 1
    },
    1000: {
      items: 1
    }
  }
});

$("#owl-2-carousal").on('initialized.owl.carousel', function () {
  const $this = $(this);
  const controlsWrapper = $('<div class="owl-controls-wrapper"></div>');

  // move nav and dots into the unified wrapper
  controlsWrapper.append($this.find('.owl-dots'));
  controlsWrapper.append($this.find('.owl-nav'));

  $this.parent().append(controlsWrapper);
});

$(document).ready(function () {
  $("#owl-2-carousal").owlCarousel({
    loop: true,
    nav: true,
    dots: true,
    slideBy: 3.5,
    navText: [
      '<img src="assets/images/icons/arrow-left.svg">',
      '<img src="assets/images/icons/arrow-right.svg">'
    ],
    responsive: {
      0: {
        items: 2.5,
        dots: false,
        nav: false,
      },
      600: {
        items: 3.5,
        dots: false,
        nav: false,
      },
      1000: {
        items: 3.5
      }
    }
  });
});


$('#brands').owlCarousel({
  loop: true,
  margin: 20,
  autoplay: true,
  swipe: true,
  touchMove: true,
  pauseOnHover: true,
  dots: false,
  slideBy: 1,
  responsive: {
    0: {
      items: 2,
    },
    600: {
      items: 3
    },
    1000: {
      items: 5
    }
  }
})


$("#Kundfavouriter").on('initialized.owl.carousel', function () {
  const $this = $(this);
  const controlsWrapper = $('<div class="owl-controls-wrapper"></div>');

  // move nav and dots into the unified wrapper
  controlsWrapper.append($this.find('.owl-dots'));
  controlsWrapper.append($this.find('.owl-nav'));

  $this.parent().append(controlsWrapper);
});

$(document).ready(function () {
  $("#Kundfavouriter").owlCarousel({
    loop: true,
    nav: true,
    dots: true,
    slideBy: 4,
    navText: [
      '<img src="assets/images/icons/arrow-left.svg">',
      '<img src="assets/images/icons/arrow-right.svg">'
    ],
    responsive: {
      0: {
        items: 2.5,
        dots: false,
        nav: false,
      },
      600: {
        items: 2,
        dots: false,
        nav: false,
      },
      1000: {
        items: 4
      }
    }
  });
});

function toggleContent() {
  const expandedContent = document.getElementById('expandedContent');
  const introText = document.querySelector('.intro-text');
  const topButton = document.getElementById('topButton');
  expandedContent.classList.toggle('show');
  introText.classList.toggle('expanded');
  topButton.classList.toggle('hidden');
}

function toggleFAQ(element) {
  const answer = element.nextElementSibling;
  const icon = element.querySelector('.faq-toggle-icon');

  // Close other FAQs
  document.querySelectorAll('.faq-answer').forEach(item => {
    if (item !== answer) {
      item.classList.remove('show');
      item.previousElementSibling.querySelector('.faq-toggle-icon').classList.remove('open');
    }
  });

  // Toggle current FAQ
  answer.classList.toggle('show');
  icon.classList.toggle('open');
}



// Filter Modal Functionality
const filterModal = document.getElementById('filterModal');
const openFilterBtn = document.getElementById('openFilterBtn');
const mobileFilterBtn = document.getElementById('mobileFilterBtn');
const closeModalBtn = document.getElementById('closeModalBtn');
const applyFilterBtn = document.getElementById('applyFilterBtn');

function openFilterModal() {
  filterModal.classList.add('show');
  document.body.style.overflow = 'hidden';
}

function closeFilterModal() {
  filterModal.classList.remove('show');
  document.body.style.overflow = '';
}

// Event listeners
if (openFilterBtn) {
  openFilterBtn.addEventListener('click', openFilterModal);
}

if (mobileFilterBtn) {
  mobileFilterBtn.addEventListener('click', openFilterModal);
}

if (closeModalBtn) {
  closeModalBtn.addEventListener('click', closeFilterModal);
}

if (applyFilterBtn) {
  applyFilterBtn.addEventListener('click', closeFilterModal);
}

// Close modal when clicking outside
if ($('#filterModal')[0]) {
  filterModal.addEventListener('click', function (e) {
    if (e.target === filterModal) {
      closeFilterModal();
    }
  });

}

// Size button selection
document.querySelectorAll('.size-btn').forEach(btn => {
  btn.addEventListener('click', function () {
    if (this.textContent !== 'View All') {
      document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('selected'));
      this.classList.add('selected');
    }
  });
});

// Color swatch selection
document.querySelectorAll('.color-swatch').forEach(swatch => {
  swatch.addEventListener('click', function () {
    document.querySelectorAll('.color-swatch').forEach(s => s.classList.remove('selected'));
    this.classList.add('selected');
  });
});



$(document).ready(function () {
  var bigimage = $("#big");
  var thumbs = $("#thumbs");
  //var totalslides = 10;
  var syncedSecondary = true;

  bigimage
    .owlCarousel({
      items: 1,
      slideSpeed: 2000,
      nav: false,
      autoplay: true,
      dots: false,
      loop: true,
      responsiveRefreshRate: 200,
    })
    .on("changed.owl.carousel", syncPosition);

  thumbs
    .on("initialized.owl.carousel", function () {
      thumbs
        .find(".owl-item")
        .eq(0)
        .addClass("current");
    })
    .owlCarousel({
      items: 4,
      dots: false,
      nav: false,
      smartSpeed: 200,
      slideSpeed: 500,
      slideBy: 4,
      responsiveRefreshRate: 100,
      responsive: {
        0: {
          items: 2,
          dots: false,
          nav: false,
        },
        600: {
          items: 3,
          dots: false,
          nav: false,
        },
        1000: {
          items: 4,
          dots: false,
          nav: false,
        }
      }
    })
    .on("changed.owl.carousel", syncPosition2);

  function syncPosition(el) {
    //if loop is set to false, then you have to uncomment the next line
    //var current = el.item.index;

    //to disable loop, comment this block
    var count = el.item.count - 1;
    var current = Math.round(el.item.index - el.item.count / 2 - 0.5);

    if (current < 0) {
      current = count;
    }
    if (current > count) {
      current = 0;
    }
    //to this
    thumbs
      .find(".owl-item")
      .removeClass("current")
      .eq(current)
      .addClass("current");
    var onscreen = thumbs.find(".owl-item.active").length - 1;
    var start = thumbs
      .find(".owl-item.active")
      .first()
      .index();
    var end = thumbs
      .find(".owl-item.active")
      .last()
      .index();

    if (current > end) {
      thumbs.data("owl.carousel").to(current, 100, true);
    }
    if (current < start) {
      thumbs.data("owl.carousel").to(current - onscreen, 100, true);
    }
  }

  function syncPosition2(el) {
    if (syncedSecondary) {
      var number = el.item.index;
      bigimage.data("owl.carousel").to(number, 100, true);
    }
  }

  thumbs.on("click", ".owl-item", function (e) {
    e.preventDefault();
    var number = $(this).index();
    bigimage.data("owl.carousel").to(number, 300, true);
  });
});



$("#Related-products").on('initialized.owl.carousel', function () {
  const $this = $(this);
  const controlsWrapper = $('<div class="owl-controls-wrapper"></div>');

  // move nav and dots into the unified wrapper
  controlsWrapper.append($this.find('.owl-dots'));
  controlsWrapper.append($this.find('.owl-nav'));

  $this.parent().append(controlsWrapper);
});

$(document).ready(function () {
  $("#Related-products").owlCarousel({
    loop: true,
    nav: true,
    dots: true,
    slideBy: 4,
    navText: [
      '<img src="assets/images/icons/arrow-left.svg">',
      '<img src="assets/images/icons/arrow-right.svg">'
    ],
    responsive: {
      0: {
        items: 2.5,
        dots: false,
        nav: false,
      },
      600: {
        items: 2,
        dots: false,
        nav: false,
      },
      1000: {
        items: 4
      }
    }
  });
});

$(document).on('click', '.products-card', function () { location.assign('product-detail.html') });
$(document).on('click', '.product-card', function () { location.assign('product-detail.html') });
$(document).on('click', '.add-to-cart-btn', function () { location.assign('cart.html') });
$(document).on('click', '.search-button', function () { location.assign('products.html') });

//cart js
document.addEventListener('DOMContentLoaded', function () {
  // Quantity controls
  document.querySelectorAll('.qty-increase').forEach(btn => {
    btn.addEventListener('click', function () {
      const quantityValue = this.parentElement.querySelector('.quantity-value');
      quantityValue.textContent = parseInt(quantityValue.textContent) + 1;
      updateTotals();
    });
  });

  document.querySelectorAll('.qty-decrease').forEach(btn => {
    btn.addEventListener('click', function () {
      const quantityValue = this.parentElement.querySelector('.quantity-value');
      const current = parseInt(quantityValue.textContent);
      if (current > 1) {
        quantityValue.textContent = current - 1;
        updateTotals();
      }
    });
  });

  // Remove button
  document.querySelectorAll('.remove-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      this.closest('.cart-item').remove();
      updateTotals();
    });
  });

  // Update totals
  function updateTotals() {
    let subtotal = 0;
    document.querySelectorAll('.cart-item').forEach(item => {
      const price = parseFloat(item.querySelector('.price').textContent.replace('$', ''));
      const quantity = parseInt(item.querySelector('.quantity-value').textContent);
      const itemTotal = price * quantity;
      item.querySelector('.total').textContent = '$' + itemTotal.toFixed(2);
      subtotal += itemTotal;
    });

    document.querySelectorAll('.summary-value').forEach((el, index) => {
      if (index === 0) {
        el.textContent = '$' + subtotal.toFixed(2);
      }
    });

    document.querySelector('.summary-total span:last-child').textContent = '$' + subtotal.toFixed(2);
  }

  // Coupon button
  document.querySelector('.coupon-btn').addEventListener('click', function () {
    const couponCode = document.querySelector('.coupon-input').value;
    if (couponCode) {
      alert('Coupon code applied: ' + couponCode);
      document.querySelector('.coupon-input').value = '';
    }
  });

  // Update cart button
  document.querySelector('.update-btn').addEventListener('click', function () {
    alert('Cart updated!');
  });

  // Checkout button
  document.querySelector('.checkout-btn').addEventListener('click', function () {
    alert('Proceeding to checkout...');
  });

  // Continue shopping button
  document.querySelector('.continue-shopping-btn').addEventListener('click', function () {
    window.location.href = "products.html";
  });
});



//color and size js
$(document).on('click', '#moreBtn', function () {
  $('.extra-caps').show();
  $('#moreBtn').hide();
});



// Handle more button
const moreBtn = document.getElementById('moreBtn');

// Handle size dropdown toggle
$(document).ready(function() {
  const $sizeDropdown = $('#sizeDropdown');
  const $sizeSection = $('.size-section');
  const $chevron = $('#chevron');

  $sizeSection.on('click', function() {
    $sizeDropdown.toggleClass('open');
    $chevron.toggleClass('open');
  });
});

// Handle cap item selection
document.querySelectorAll('.cap-item:not(.more)').forEach(item => {
  item.addEventListener('click', function () {
    document.querySelectorAll('.cap-item:not(.more)').forEach(i => i.classList.remove('active'));
    this.classList.add('active');

    // Update color display
    const colorName = this.getAttribute('data-color');
    document.getElementById('colorDisplay').textContent = colorName;
  });
});

// Handle size selection
document.querySelectorAll('.size-option').forEach(option => {
  option.addEventListener('click', function () {
    document.querySelectorAll('.size-option').forEach(o => {
      o.querySelector('input[type="radio"]').checked = false;
    });
    this.querySelector('input[type="radio"]').checked = true;
  });
});







// Mobile Dropdown Toggle
        const dropdownBtn = document.getElementById('dropdownBtn');
        const dropdownList = document.getElementById('dropdownList');

        dropdownBtn.addEventListener('click', function() {
            dropdownList.classList.toggle('show');
            dropdownBtn.classList.toggle('active');
        });

        // Category Navigation
        document.querySelectorAll('.faq-category-item').forEach(item => {
            item.addEventListener('click', function() {
                const category = this.getAttribute('data-category');
                
                // Update active category
                document.querySelectorAll('.faq-category-item').forEach(cat => {
                    cat.classList.remove('active');
                });
                this.classList.add('active');

                // Update dropdown button text on mobile
                if (window.innerWidth <= 768) {
                    dropdownBtn.textContent = this.textContent + ' ';
                    const icon = document.createElement('i');
                    icon.className = 'fas fa-chevron-down';
                    dropdownBtn.appendChild(icon);
                    dropdownList.classList.remove('show');
                    dropdownBtn.classList.remove('active');
                }
                
                // Show/hide FAQ categories
                document.querySelectorAll('.faq-category').forEach(faq => {
                    faq.style.display = 'none';
                });
                
                // Find and show the correct category
                const targetCategory = document.querySelector(`.faq-category[data-category="${category}"]`);
                if (targetCategory) {
                    targetCategory.style.display = 'block';
                    
                    // Reset accordion for this category
                    targetCategory.querySelectorAll('.faq-question').forEach(q => {
                        q.classList.remove('active');
                        q.querySelector('.faq-toggle').classList.remove('active');
                        q.nextElementSibling.classList.remove('show');
                    });
                    
                    // Open first question
                    const firstQuestion = targetCategory.querySelector('.faq-question');
                    if (firstQuestion) {
                        firstQuestion.classList.add('active');
                        firstQuestion.querySelector('.faq-toggle').classList.add('active');
                        firstQuestion.nextElementSibling.classList.add('show');
                    }
                }
            });
        });

        // Accordion Functionality
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', function() {
                const answer = this.nextElementSibling;
                const toggle = this.querySelector('.faq-toggle');
                
                // Close other questions in the same category
                const category = this.closest('.faq-category');
                category.querySelectorAll('.faq-question').forEach(q => {
                    if (q !== this) {
                        q.classList.remove('active');
                        q.querySelector('.faq-toggle').classList.remove('active');
                        q.nextElementSibling.classList.remove('show');
                    }
                });
                
                // Toggle current question
                this.classList.toggle('active');
                toggle.classList.toggle('active');
                answer.classList.toggle('show');
            });
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.categories-sidebar')) {
                dropdownList.classList.remove('show');
                dropdownBtn.classList.remove('active');
            }
        });