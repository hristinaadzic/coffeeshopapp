
$(document).ready(function(){
	"use strict";

	var window_width 	 = $(window).width(),
	window_height 		 = window.innerHeight,
	header_height 		 = $(".default-header").height(),
	header_height_static = $(".site-header.static").outerHeight(),
	fitscreen 			 = window_height - header_height;


	$(".fullscreen").css("height", window_height)
	$(".fitscreen").css("height", fitscreen);

     if(document.getElementById("default-select")){
          $('select').niceSelect();
    };

    $('.img-pop-up').magnificPopup({
        type: 'image',
        gallery:{
        enabled:true
        }
    });

    $('.img-pop-home').magnificPopup({
        type: 'image',
        gallery:{
        enabled:true
        }
    });




    $('.play-btn').magnificPopup({
        type: 'iframe',
        mainClass: 'mfp-fade',
        removalDelay: 160,
        preloader: false,
        fixedContentPos: false
    });

    //  Counter Js


    if ($('.single-counter').length) {
      $('.counter').counterUp({
          delay: 10,
          time: 1000
      });
    }

  // Initiate superfish on nav menu
  $('.nav-menu').superfish({
    animation: {
      opacity: 'show'
    },
    speed: 400
  });

  // Mobile Navigation
  if ($('#nav-menu-container').length) {
    var $mobile_nav = $('#nav-menu-container').clone().prop({
      id: 'mobile-nav'
    });
    $mobile_nav.find('> ul').attr({
      'class': '',
      'id': ''
    });
    $('body').append($mobile_nav);
    $('body').prepend('<button type="button" id="mobile-nav-toggle"><i class="lnr lnr-menu"></i></button>');
    $('body').append('<div id="mobile-body-overly"></div>');
    $('#mobile-nav').find('.menu-has-children').prepend('<i class="lnr lnr-chevron-down"></i>');

    $(document).on('click', '.menu-has-children i', function(e) {
      $(this).next().toggleClass('menu-item-active');
      $(this).nextAll('ul').eq(0).slideToggle();
      $(this).toggleClass("lnr-chevron-up lnr-chevron-down");
    });

    $(document).on('click', '#mobile-nav-toggle', function(e) {
      $('body').toggleClass('mobile-nav-active');
      $('#mobile-nav-toggle i').toggleClass('lnr-cross lnr-menu');
      $('#mobile-body-overly').toggle();
    });

    $(document).click(function(e) {
      var container = $("#mobile-nav, #mobile-nav-toggle");
      if (!container.is(e.target) && container.has(e.target).length === 0) {
        if ($('body').hasClass('mobile-nav-active')) {
          $('body').removeClass('mobile-nav-active');
          $('#mobile-nav-toggle i').toggleClass('lnr-cross lnr-menu');
          $('#mobile-body-overly').fadeOut();
        }
      }
    });
  } else if ($("#mobile-nav, #mobile-nav-toggle").length) {
    $("#mobile-nav, #mobile-nav-toggle").hide();
  }

  // Smooth scroll for the menu and links with .scrollto classes
  $('.nav-menu a, #mobile-nav a, .scrollto').on('click', function() {
    if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
      var target = $(this.hash);
      if (target.length) {
        var top_space = 0;

        if ($('#header').length) {
          top_space = $('#header').outerHeight();

          if( ! $('#header').hasClass('header-fixed') ) {
            top_space = top_space;
          }
        }

        $('html, body').animate({
          scrollTop: target.offset().top - top_space
        }, 1500, 'easeInOutExpo');

        if ($(this).parents('.nav-menu').length) {
          $('.nav-menu .menu-active').removeClass('menu-active');
          $(this).closest('li').addClass('menu-active');
        }

        if ($('body').hasClass('mobile-nav-active')) {
          $('body').removeClass('mobile-nav-active');
          $('#mobile-nav-toggle i').toggleClass('lnr-times lnr-bars');
          $('#mobile-body-overly').fadeOut();
        }
        return false;
      }
    }
  });


    $(document).ready(function() {

    $('html, body').hide();

        if (window.location.hash) {

        setTimeout(function() {

        $('html, body').scrollTop(0).show();

        $('html, body').animate({

        scrollTop: $(window.location.hash).offset().top

        }, 1000)

        }, 0);

        }

        else {

        $('html, body').show();

        }

    });

    document.addEventListener("DOMContentLoaded", function() {
        const header = document.querySelector("#header");

        if (header.classList.contains("header-scrolled")) {
            return;
        }

        window.addEventListener("scroll", function() {
            if (window.scrollY > 100) {
                header.classList.add("header-scrolled");
            } else {
                header.classList.remove("header-scrolled");
            }
        });
    });


    $(document).ready(function() {
        const header = $('#header');

        if (header.hasClass('header-scrolled')) {
            return;
        }

        $(window).scroll(function() {
            if ($(this).scrollTop() > 100) {
                header.addClass('header-scrolled');
            } else {
                header.removeClass('header-scrolled');
            }
        });
    });



    $('.active-course-carusel').owlCarousel({
        items:3,
        loop:true,
        margin:30,
        dots: true,
        nav:true,
        navText: ["<span class='lnr lnr-arrow-up'></span>",
        "<span class='lnr lnr-arrow-down'></span>"],
            responsive: {
            0: {
                items: 1
            },
            480: {
                items: 1,
            },
            768: {
                items: 2,
            },
            900: {
                items: 3,
            }

        }
    });

        $('.active-tstimonial-carusel').owlCarousel({
        items:3,
        margin:30,
        autoplay:true,
        loop:true,
        dots: true,
            responsive: {
            0: {
                items: 1
            },
            480: {
                items: 1,
            },
            768: {
                items: 2,
            },
            900: {
                items: 3,
            }

        }
    });




    //  Start Google map

            // When the window has finished loading create our google map below

            if(document.getElementById("map")){

            google.maps.event.addDomListener(window, 'load', init);

            function init() {
                // Basic options for a simple Google Map
                // For more options see: https://developers.google.com/maps/documentation/javascript/reference#MapOptions
                var mapOptions = {
                    // How zoomed in you want the map to start at (always required)
                    zoom: 11,

                    // The latitude and longitude to center the map (always required)
                    center: new google.maps.LatLng(40.6700, -73.9400), // New York

                    // How you would like to style the map.
                    // This is where you would paste any style found on Snazzy Maps.
                    styles: [{"featureType":"water","elementType":"geometry","stylers":[{"color":"#e9e9e9"},{"lightness":17}]},{"featureType":"landscape","elementType":"geometry","stylers":[{"color":"#f5f5f5"},{"lightness":20}]},{"featureType":"road.highway","elementType":"geometry.fill","stylers":[{"color":"#ffffff"},{"lightness":17}]},{"featureType":"road.highway","elementType":"geometry.stroke","stylers":[{"color":"#ffffff"},{"lightness":29},{"weight":0.2}]},{"featureType":"road.arterial","elementType":"geometry","stylers":[{"color":"#ffffff"},{"lightness":18}]},{"featureType":"road.local","elementType":"geometry","stylers":[{"color":"#ffffff"},{"lightness":16}]},{"featureType":"poi","elementType":"geometry","stylers":[{"color":"#f5f5f5"},{"lightness":21}]},{"featureType":"poi.park","elementType":"geometry","stylers":[{"color":"#dedede"},{"lightness":21}]},{"elementType":"labels.text.stroke","stylers":[{"visibility":"on"},{"color":"#ffffff"},{"lightness":16}]},{"elementType":"labels.text.fill","stylers":[{"saturation":36},{"color":"#333333"},{"lightness":40}]},{"elementType":"labels.icon","stylers":[{"visibility":"off"}]},{"featureType":"transit","elementType":"geometry","stylers":[{"color":"#f2f2f2"},{"lightness":19}]},{"featureType":"administrative","elementType":"geometry.fill","stylers":[{"color":"#fefefe"},{"lightness":20}]},{"featureType":"administrative","elementType":"geometry.stroke","stylers":[{"color":"#fefefe"},{"lightness":17},{"weight":1.2}]}]
                };

                // Get the HTML DOM element that will contain your map
                // We are using a div with id="map" seen below in the <body>
                var mapElement = document.getElementById('map');

                // Create the Google Map using our element and options defined above
                var map = new google.maps.Map(mapElement, mapOptions);

                // Let's also add a marker while we're at it
                var marker = new google.maps.Marker({
                    position: new google.maps.LatLng(40.6700, -73.9400),
                    map: map,
                    title: 'Snazzy!'
                });
            }
    }


        $(document).ready(function() {
            $('#mc_embed_signup').find('form').ajaxChimp();
        });

});

window.showLoginPopup = function () {
    const el = document.getElementById('loginModal');
    if (!el) {
        console.error('loginModal not found');
        return;
    }
    if (typeof bootstrap === 'undefined') {
        console.error('Bootstrap not loaded');
        return;
    }
    new bootstrap.Modal(el).show();
};

async function ajaxRequest(url, method = 'GET', data = null) {
    const headers = {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
    };

    if (method !== 'GET') {
        headers['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').content;
    }

    let options = { method, headers };

    if (data) {
        options.body = data instanceof FormData ? data : JSON.stringify(data);
        if (!(data instanceof FormData)) {
            headers['Content-Type'] = 'application/json';
        }
    }

    const response = await fetch(url, options);

    if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
    }

    return await response.json();
}

function populateTimePicker(selectId) {
    const select = document.getElementById(selectId);
    if (!select) return;

    for (let h = 0; h < 24; h++) {
        for (let m = 0; m < 60; m += 30) {
            const hour = h.toString().padStart(2, '0');
            const minute = m.toString().padStart(2, '0');
            const value = `${hour}:${minute}`;
            const option = document.createElement('option');
            option.value = value;
            option.textContent = value;
            select.appendChild(option);
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    populateTimePicker('time');
});

function showPopup(type, message) {
    const popup = document.getElementById('global-popup');
    if (!popup) return;

    popup.className = '';
    popup.classList.add(type);
    popup.textContent = message;

    popup.style.display = 'block';

    setTimeout(() => {
        popup.style.display = 'none';
    }, 3000);
}


document.addEventListener('DOMContentLoaded', () => {
    const globalData = document.getElementById('global-popup-data');
    if (globalData) {
        const message = globalData.dataset.message;
        const type = globalData.dataset.type;

        if (message && type) {
            showPopup(type, message);
        }
    }
});

const loginForm = document.querySelector('#loginForm');

if (loginForm) {
    loginForm.addEventListener('submit', function (e) {
        e.preventDefault();

        if (!validateForm(this, {
            email: ['required', 'email'],
            password: ['required']
        })) {
            return;
        }


        ajaxRequest(this.action, 'POST', new FormData(this))
            .then(response => {
                if (response.success) {
                    window.location.href = response.redirect;
                } else {
                    showPopup('error', response.message || 'Login failed.');
                }
            })
            .catch(() => {
                showPopup('error', 'Unexpected error occurred.');
            });
    });
}


document.addEventListener('DOMContentLoaded', function () {
    const registerForm = document.querySelector('#registerForm');

    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            ajaxRequest(this.action, 'POST', formData)
                .then(response => {
                    if (response.success) {
                        //showPopup('success', 'Registration successful! Redirecting...');
                        setTimeout(() => window.location.href = response.redirect, 500);
                    } else if (response.errors) {
                        Object.keys(response.errors).forEach(field => {
                            const input = registerForm.querySelector(`[name="${field}"]`);
                            if (input) {
                                input.classList.add('is-invalid');
                                let feedback = input.nextElementSibling;
                                if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                                    feedback = document.createElement('div');
                                    feedback.classList.add('invalid-feedback');
                                    input.parentNode.insertBefore(feedback, input.nextSibling);
                                }
                                feedback.textContent = response.errors[field][0];
                            }
                        });
                    } else {
                        showPopup('error', response.message || 'Registration failed.');
                    }
                })
                .catch(() => showPopup('error', 'Unexpected error.'));
        });
    }
});

const  reservationForm = document.querySelector('#reservationForm');

if(reservationForm){
    reservationForm.addEventListener('submit', function (e) {
        e.preventDefault();

        if (!validateForm(this, {
            date: ['required', 'date'],
            time: ['required', 'time'],
            people: ['required', 'integer', 'min:1']
        })) return;


        ajaxRequest(this.action, 'POST', new FormData(this))
            .then(response => {
                if (response.success) {
                    showPopup('success', 'Your reservation is created and awaits confirmation. Check your email!');
                    this.reset();
                } else {
                    showPopup('error', response.message || 'Reservation failed.');
                }
            })
            .catch(() => {
                showPopup('error', 'Unexpected error occurred.');
            });
    });
}


function validateForm(form, rules) {
    let isValid = true;

    form.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
    form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

    for (const [field, fieldRules] of Object.entries(rules)) {
        const input = form.querySelector(`[name="${field}"]`);
        if (!input) continue;

        let value = input.value.trim();
        let errorMessage = '';

        for (let rule of fieldRules) {
            if (rule === 'required' && !value) {
                errorMessage = 'This field is required.';
                break;
            }

            if (rule === 'email') {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (value && !emailRegex.test(value)) {
                    errorMessage = 'Invalid email format.';
                    break;
                }
            }

            if (rule === 'name') {
                const nameRegex = /^[A-Za-zÀ-ÖØ-öø-ÿ\s'-]+$/;
                if (value && !nameRegex.test(value)) {
                    errorMessage = 'Only letters and spaces are allowed.';
                    break;
                }
            }

            if (rule.startsWith('min:')) {
                const min = parseInt(rule.split(':')[1]);
                if (value.length < min) {
                    errorMessage = `Minimum length is ${min} characters.`;
                    break;
                }
            }

            if (rule.startsWith('max:')) {
                const max = parseInt(rule.split(':')[1]);
                if (value.length > max) {
                    errorMessage = `Maximum length is ${max} characters.`;
                    break;
                }
            }

            if (rule === 'phone') {
                const phoneRegex = /^(\+?\d{9,15})$/;
                if (value && !phoneRegex.test(value)) {
                    errorMessage = 'Invalid phone number format.';
                    break;
                }
            }

            if (rule === 'confirmed') {
                const confirmInput = form.querySelector(`[name="${field}_confirmation"]`);
                if (confirmInput && value !== confirmInput.value.trim()) {
                    errorMessage = 'Passwords do not match.';
                    break;
                }
            }
        }

        if (errorMessage) {
            isValid = false;
            input.classList.add('is-invalid');

            const feedback = document.createElement('div');
            feedback.classList.add('invalid-feedback');
            feedback.textContent = errorMessage;

            input.insertAdjacentElement('afterend', feedback);
        }
    }

    return isValid;
}

// Admin Categories AJAX
const categoryForm = document.querySelector('#categoryForm');
if (categoryForm) {
    categoryForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        ajaxRequest(this.action || '/admin/categories', 'POST', formData)
            .then(res => {
                if (res.success) {
                    showPopup('success', res.message);
                    addOrUpdateCategoryRow(res.category);
                    this.reset();
                } else {
                    showPopup('error', res.message || 'Error creating category.');
                }
            })
            .catch(err => showPopup('error', 'Unexpected error.'));
    });
}

// Edit & Toggle
document.querySelectorAll('#categoriesTable').forEach(table => {
    table.addEventListener('click', function(e) {
        const tr = e.target.closest('tr');
        const id = tr.dataset.id;

        if (e.target.classList.contains('toggle-btn')) {
            ajaxRequest(`/admin/categories/${id}/toggle`, 'PATCH')
                .then(res => {
                    if (res.success) {
                        showPopup('success', res.message);
                        setTimeout(() => {
                            location.reload();
                        }, 300)
                    } else {
                        showPopup('error', res.message || 'Error toggling category.');
                    }
                });
        }
    });
});

// Otvori modal i popuni formu
document.querySelectorAll('.edit-btn').forEach(button => {
    button.addEventListener('click', function () {
        const id = this.dataset.id;

        ajaxRequest(`/admin/categories/${id}`, 'GET')
            .then(response => {
                if (response.success) {
                    document.getElementById('editCategoryId').value = response.data.id;
                    document.getElementById('editCategoryName').value = response.data.name;
                    document.getElementById('editCategoryActive').checked = response.data.is_active;

                    // otvori modal
                    let modal = new bootstrap.Modal(document.getElementById('editCategoryModal'));
                    modal.show();
                } else {
                    showPopup('error', response.message || 'Failed to fetch category.');
                }
            })
            .catch(() => {
                showPopup('error', 'Unexpected error occurred.');
            });
    });
});

// Submit forme za edit
const editCategoryForm= document.getElementById('editCategoryForm');
if(editCategoryForm){
    editCategoryForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const id = document.getElementById('editCategoryId').value;
        const formData = new FormData(this);

        ajaxRequest(`/admin/categories/${id}`, 'POST', formData) // Laravel traži POST + _method=PUT
            .then(response => {
                if (response.success) {
                    showPopup('success', response.message);
                    setTimeout(() => location.reload(), 500);
                } else {
                    showPopup('error', response.message || 'Update failed.');
                }
            })
            .catch(() => {
                showPopup('error', 'Unexpected error occurred.');
            });
    });
}


async function loadReservations(page = 1, status = 'all') {
    ajaxRequest(`/admin/reservations/list?page=${page}&status=${status}`, 'GET')
        .then(response => {
            const tbody = document.querySelector('#reservations-table tbody');
            tbody.innerHTML = '';

            response.data.forEach(r => {
                tbody.innerHTML += `
                    <tr>
                        <td>${r.id}</td>
                        <td>${r.user ? r.user.first_name + ' ' + r.user.last_name : 'Guest'}</td>
                        <td>${r.guests}</td>
                        <td>${r.reservation_time}</td>
                        <td><span class="badge bg-${r.status === 'confirmed' ? 'success' : r.status === 'rejected' ? 'danger' : 'warning'}">${r.status}</span></td>
                        <td>${r.created_at}</td>
                        <td>
                            <select class="form-select form-select-sm update-status" data-id="${r.id}">
                                <option value="pending" ${r.status === 'pending' ? 'selected' : ''}>Pending</option>
                                <option value="confirmed" ${r.status === 'confirmed' ? 'selected' : ''}>Confirmed</option>
                                <option value="rejected" ${r.status === 'rejected' ? 'selected' : ''}>Rejected</option>
                            </select>
                        </td>
                    </tr>
                `;
            });

            // paginacija
            const pagination = document.querySelector('#pagination');
            pagination.innerHTML = '';
            for (let i = 1; i <= response.last_page; i++) {
                pagination.innerHTML += `<li class="page-item ${i === response.current_page ? 'active' : ''}">
                    <a class="page-link" href="#" data-page="${i}">${i}</a>
                </li>`;
            }
        });
}

// document.addEventListener('DOMContentLoaded', function () {
//     loadReservations();
//
//     document.querySelector('#filter-status').addEventListener('change', function () {
//         loadReservations(1, this.value);
//     });
//
//     document.querySelector('#pagination').addEventListener('click', function (e) {
//         if (e.target.dataset.page) {
//             e.preventDefault();
//             loadReservations(parseInt(e.target.dataset.page), document.querySelector('#filter-status').value);
//         }
//     });
//
//     document.querySelector('#reservations-table').addEventListener('change', function (e) {
//         if (e.target.classList.contains('update-status')) {
//             const id = e.target.dataset.id;
//             const status = e.target.value;
//             ajaxRequest(`/admin/reservations/${id}/status`, 'PATCH', { status })
//                 .then(res => {
//                     showPopup('success', res.message);
//                     loadReservations(1, document.querySelector('#filter-status').value);
//                 });
//         }
//     });
// });

document.addEventListener('click', function(e) {
    if (e.target.matches('.cancel-reservation')) {
        const id = e.target.dataset.id;
        if (!confirm('Are you sure you want to cancel this reservation?')) return;

        ajaxRequest(`/reservations/${id}/cancel`, 'POST', new FormData())
            .then(res => {
                if(res.success){
                    showPopup('success', res.message);
                    // Ažuriraj status u tabeli
                    const row = e.target.closest('tr');
                    row.querySelector('.status-badge').textContent = 'cancelled';
                    row.querySelector('.status-badge').className = 'badge bg-danger status-badge';
                } else {
                    showPopup('error', res.message);
                }
            })
            .catch(() => showPopup('error', 'Unexpected error.'));
    }
});

// document.querySelectorAll('.update-status-form').forEach(form => {
//     form.querySelector('.update-btn').addEventListener('click', async () => {
//         const reservationId = form.dataset.id;
//         const status = form.querySelector('select[name="status"]').value;
//         const token = form.querySelector('input[name="_token"]').value;
//
//         try {
//             const res = await fetch(`/admin/reservations/${reservationId}/status`, {
//                 method: 'POST',
//                 headers: {
//                     'X-CSRF-TOKEN': token,
//                     'Accept': 'application/json',
//                     'Content-Type': 'application/json',
//                 },
//                 body: JSON.stringify({ status })
//             });
//             const data = await res.json();
//
//             if (data.success) {
//                 showPopup('success', data.message || 'Status updated.');
//             } else {
//                 showPopup('error', data.message || 'Update failed.');
//             }
//         } catch (err) {
//             showPopup('error', 'Unexpected error.');
//         }
//     });
// });

document.querySelectorAll('.status-dropdown').forEach(dropdown => {
    dropdown.addEventListener('change', function () {
        const form = this.closest('form');
        const url = form.action; // npr. /admin/reservations/3/status
        const token = form.querySelector('input[name="_token"]').value;

        const formData = new FormData();
        formData.append('_token', token);
        formData.append('status', this.value);

        fetch(url, {
            method: 'POST',
            body: formData,
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showPopup('success', data.message);
                } else {
                    showPopup('error', data.message || 'Error updating reservation.');
                }
            })
            .catch(() => {
                showPopup('error', 'Unexpected error occurred.');
            });
    });
});

