<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RP Hotel - Home</title>
    <?php require("inc/links.php");?>

    <style>
        .availability-form{
          margin-top: -50px;
          z-index: 2;
          position: relative;
        }
        @media screen and (max-width: 575px) {
        .availability-form{
          margin-top: 25px;
          padding: 0 35px;
        }
    </style>
</head>
<body class="bg-light">

          <?php require('inc/header.php');?>

      <div class="container-fluid px-lg-4 mt-4">
        <div class="swiper mySwiper1">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <img src="images/carousal/1.jpg" class="w-100 d-block"/>
                </div>
                <div class="swiper-slide">
                    <img src="images/carousal/2.jpg" class="w-100 d-block"/>
                </div><div class="swiper-slide">
                    <img src="images/carousal/3.jpg" class="w-100 d-block"/>
                </div><div class="swiper-slide">
                    <img src="images/carousal/4.jpg" class="w-100 d-block"/>
                </div><div class="swiper-slide">
                    <img src="images/carousal/5.jpg" class="w-100 d-block"/>
                </div><div class="swiper-slide">
                    <img src="images/carousal/6.jpg" class="w-100 d-block"/>
                </div>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination"></div>
        </div>
      </div>
       <!-- check availibity form -->
        <div class="conatiner px-lg-4 mt-4 availability-form">
            <div class="row">
              <div class="col-lg-12 bg-white shadow p-4 rounded">
                <h5 class="mb-4">Check Booking Availability</5>
                <form action="" method="post">
                  <div class="row align-items-center" >
                    <div class="col-lg-3 mb-3">
                      <label class="form-label" style="font-weight: 500;">Check-in</label>
                      <input type="date" class="form-control shadow-none">    
                    </div>
                    <div class="col-lg-3 mb-3">
                      <label class="form-label" style="font-weight: 500;">Check-out</label>
                      <input type="date" class="form-control shadow-none">    
                    </div>
                    <div class="col-lg-3 mb-3">
                      <label class="form-label" style="font-weight: 500;">Adult</label>
                      <select class="form-select shadow-none">
                        <option selected>Open this select menu</option>
                        <option value="1">One</option>
                        <option value="2">Two</option>
                        <option value="3">Three</option>
                      </select>
                    </div>
                    <div class="col-lg-2 mb-3">
                      <label class="form-label" style="font-weight: 500;">Children</label>
                      <select class="form-select shadow-none">
                        <option selected>Open this select menu</option>
                        <option value="1">One</option>
                        <option value="2">Two</option>
                        <option value="3">Three</option>
                      </select>
                    </div>
                    <div class="col-lg-1 mb-lg-3 mt-2">
                      <button type="submit" class="btn text-white shadow-none custom-bg">Submit</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>  
        </div>
        <!-- check availibity form -->
          <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">OUR ROOMS</h2>
          <div class="container">
              <div class="row">
                  <div class="col-lg-4 col-md-6 my-3">
                                <div class="card border-0 shadow- style="max-width: 350px; margin: auto;">
                                  <img src="images/rooms/1.jpg" class="card-img-top" alt="...">
                                    <div class="card-body">
                                      <h5>Simple Room</h5>
                                      <h6 class="mb-4">₹500 per night</h6>
                                      <div class="features mb-4">
                                          <h6 class="mb-1">Features</h6>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                          2 Rooms
                                        </span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                          1 Bathroom
                                        </span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                          1 Balcony
                                        </span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                          3 Sofa
                                        </span>
                                      </div>
                                    <div class="facilities mb-4">
                                        <h6 class="mb-1">Facilities</h6>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                          WiFi
                                        </span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                          Television
                                        </span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                          AC
                                        </span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                          Room Heater
                                        </span>
                                   </div>
                                        <div class="rating mb-4">   
                                            <h6 class="mb-1">Facilities</h6>
                                            <span class="badge rounded-pill bg-1">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            </span>
                                        </div>
                                        <div class="guests mb-4">
                                          <h6 class="mb-1">Guests</h6>
                                          <span class="badge rounded-pill bg-light text-dark text-wrap">
                                            5 Adults
                                          </span>
                                          <span class="badge rounded-pill bg-light text-dark text-wrap">
                                            4 Children
                                          </span>
                                        </div> 
                                        <div class="d-flex justify-contant-evenly mb-2"></div>
                                          <a href="#" class="btn btn-sn text-white custom-bg shadow-none">Book Now</a>
                                          <a href="#" class="btn btn-sn btn-outline-dark shadow-none">More details</a>
                                    
                                        </div>
                                </div>
                    </div>

                    <!--2nd cards-->

                  <div class="col-lg-4 col-md-6 my-3">
                                <div class="card border-0 shadow- style="max-width: 350px; margin: auto;">
                                  <img src="images/rooms/2.jpg" class="card-img-top" alt="...">
                                    <div class="card-body">
                                      <h5>Simple Room</h5>
                                      <h6 class="mb-4">₹500 per night</h6>
                                      <div class="features mb-4">
                                          <h6 class="mb-1">Features</h6>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                          2 Rooms
                                        </span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                          1 Bathroom
                                        </span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                          1 Balcony
                                        </span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                          3 Sofa
                                        </span>
                                      </div>
                                      <div class="facilities mb-4">
                                          <h6 class="mb-1">Facilities</h6>
                                          <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                            WiFi
                                          </span>
                                          <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                            Television
                                          </span>
                                          <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                            AC
                                          </span>
                                          <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                            Room Heater
                                          </span>
                                      </div>
                                        <div class="rating mb-4">   
                                            <h6 class="mb-1">Rating</h6>
                                            <span class="badge rounded-pill bg-1">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            </span>
                                        </div>
                                        <div class="guests mb-4">
                                          <h6 class="mb-1">Guests</h6>
                                          <span class="badge rounded-pill bg-light text-dark text-wrap">
                                            5 Adults
                                          </span>
                                          <span class="badge rounded-pill bg-light text-dark text-wrap">
                                            4 Children
                                          </span>
                                        </div>  
                                        <div class="d-flex justify-contant-evenly mb-2"></div>
                                          <a href="#" class="btn btn-sn text-white custom-bg shadow-none">Book Now</a>
                                          <a href="#" class="btn btn-sn btn-outline-dark shadow-none">More details</a>
                                    
                                        </div>
                                </div>
                    </div>
                    <div class="col-lg-4 col-md-6 my-3">
                                <div class="card border-0 shadow- style="max-width: 350px; margin: auto;">
                                  <img src="images/rooms/3.jpg" class="card-img-top" alt="...">
                                    <div class="card-body">
                                      <h5>Simple Room</h5>
                                      <h6 class="mb-4">₹500 per night</h6>
                                      <div class="features mb-4">
                                          <h6 class="mb-1">Features</h6>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                          2 Rooms
                                        </span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                          1 Bathroom
                                        </span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                          1 Balcony
                                        </span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                          3 Sofa
                                        </span>
                                      </div>
                                    <div class="facilities mb-4">
                                        <h6 class="mb-1">Facilities</h6>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                          WiFi
                                        </span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                          Television
                                        </span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                          AC
                                        </span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap lh-base">
                                          Room Heater
                                        </span>
                                    </div>
                                        <div class="rating mb-4">   
                                            <h6 class="mb-1">Facilities</h6>
                                            <span class="badge rounded-pill bg-1">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            </span>
                                        </div>
                                        <div class="guests mb-4">
                                          <h6 class="mb-1">Guests</h6>
                                          <span class="badge rounded-pill bg-light text-dark text-wrap">
                                            5 Adults
                                          </span>
                                          <span class="badge rounded-pill bg-light text-dark text-wrap">
                                            4 Children
                                          </span>
                                        </div> 
                                        <div class="d-flex justify-contant-evenly mb-2"></div>
                                          <a href="#" class="btn btn-sn text-white custom-bg shadow-none">Book Now</a>
                                          <a href="#" class="btn btn-sn btn-outline-dark shadow-none">More details</a>
                                    
                                        </div>
                                </div>
                    </div>
                  
                  
                  
                    <div class="col-lg-12 text-center mt-5">
                      <a href="#" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none"> More Rooms >>></a>
                  </div>
                  
              </div>
          </div>
          <!--Map-->
          
          <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">REACH US</h2>
          <div class="container">
              <div class="row">
                  <div class="col-lg-8 col-md-8 p-4 mb-lg-0 mb-3 bg-white rounded ">
                      <iframe clss="w-100 rounded" width="700" height="300" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d28018.32263169085!2d77.06992527512166!3d28.621059464858007!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d04ba6b064d0f%3A0xf609cdf712fe603e!2sJanakpuri%2C%20New%20Delhi%2C%20Delhi!5e0!3m2!1sen!2sin!4v1764230727429!5m2!1sen!2sin" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                  </div>
                  <div class="col-lg-4 col-md-4">
                      <div class="bg-white p-4 rounded mb-4">
                          <h5>Call Us</h5>
                            <a href="tel:+917706605500" class="d-inline-block mb-2 text-decoration-none text-dark">
                              <i class="bi bi-telephone-fill"></i>+91-7706605500
                            </a></br>
                            <a href="tel:+917706605500" class="d-inline-block mb-2 text-decoration-none text-dark">
                              <i class="bi bi-telephone-fill"></i>+91-9906605500
                            </a>
                      </div>
                      
                      <div class="bg-white p-4 rounded mb-4">
                          <h5>Follow Us</h5>
                            <a href="#" class="d-inline-block mb-3">
                              <span clss="badge bg-light text-dark fs-6 p-2">
                                <i class="bi bi-twitter-x"></i>Twitter
                              </span>
                            </a></br>
                            <a href="#" class="d-inline-block mb-3">
                              <span clss="badge bg-light text-dark fs-6 p-2">
                                <i class="bi bi-facebook"></i>Facebook
                              </span>
                            </a></br>
                            <a href="#" class="d-inline-block mb-3">
                              <span clss="badge bg-light text-dark fs-6 p-2">
                                <i class="bi bi-instagram"></i>instagram
                              </span>
                            </a></br>
                      </div>
                     
                  </div>
              </div>
          </div>

          <!--footer-->
          <?php require("inc/footer.php");?>       

          <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
          <!-- Initialize Swiper -->
          <script>
                var swiper = new Swiper(".mySwiper1", {
                  spaceBetween: 30,
                  effect: "fade",
                  navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                  },
                  pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                    },
                 });
              </script>
    </body>
</html>