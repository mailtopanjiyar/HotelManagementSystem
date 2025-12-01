<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RP Hotel - ROOMS</title>
    <?php require("inc/links.php");?>
    
</head>
<body class="bg-light">
        
          <!--Header-->
          <?php require('inc/header.php');?>

          <!--Body-->
          <div class="my-5 px-4">
                <h2 class="fw-bold h-font text-center">OUR ROOMS</h2>
                <div class="h-line bg-dark">
                </div></br>
               
                <div class="container">
                  <div class="row">
                      <div class="col-lg-3 col-md-12 mb-lg-0 mb-4 px-lg-0">
                              <nav class="navbar navbar-expand-lg navbar-light bg-white rounded shadow">
                                <div class="container-fluid flex-lg-column align-items-stretch">
                                  <h4 class="mt-2">FILTERS</h4>
                                  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#filterDropDown" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                                    <span class="navbar-toggler-icon"></span>
                                  </button>
                                  <div class="collapse navbar-collapse flex-column align-items-stretch mt-2" id="filterDropDown">
                                    <div class="border bg-light p-3 rounded mb-3">
                                      <h3 class="mb-3" style="font-size: 18px;">CHECK AVAILABILITY</h3>
                                      <label class="form-label">Check-In</label>
                                      <input type="date" class="form-control shadow-none mb-3">
                                      <label class="form-label">Check-Out</label>
                                      <input type="date" class="form-control shadow-none mb-3">
                                    </div>
                                    <div class="border bg-light p-3 rounded mb-3">
                                      <h3 class="mb-3" style="font-size: 18px;">FACILITIES</h3>
                                      <div class="mb-2">
                                        <input type="checkbox" id="f1"class="form-check-input shadow-none me-1">
                                        <label class="form-check-label" for="f1">Facilities one</label>
                                      </div>
                                      <div class="mb-2">
                                        <input type="checkbox" id="f2"class="form-check-input shadow-none me-1">
                                        <label class="form-check-label" for="f2">Facilities two</label>
                                      </div>
                                      <div class="mb-2">
                                        <input type="checkbox" id="f3"class="form-check-input shadow-none me-1">
                                        <label class="form-check-label" for="f3">Facilities three</label>
                                      </div>
                                    </div>
                                    <div class="border bg-light p-3 rounded mb-3">
                                      <h3 class="mb-3" style="font-size: 18px;">GUESTS</h3>
                                      <div class="d-flex">
                                          <div class="me-3">
                                            <lable class="form-label">Adults</lable>
                                            <input type="text" class="form-control shadow-none">
                                          </div>
                                          <div>
                                            <lable class="form-label">Children</lable>
                                            <input type="text" class="form-control shadow-none">
                                          </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </nav>

                      </div>
                      <div class="col-lg-9 col-md-12 px-4">
                        <div class="card mb-4 border-0 shadow">
                          <div class="row g-0 p-3 align-items-center">
                            <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                              <img src="images\rooms\1.jpg" class="img-fluid rounded">
                            </div>
                            <div class="col-md-5 px-lg-3 px-md-3 px-0">
                                <h5 class="mb-3">Simple Room Name</h5>
                                <div class="features mb-3">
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
                                <div class="facilities mb-3">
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
                                <div class="guests">
                                          <h6 class="mb-1">Guests</h6>
                                          <span class="badge rounded-pill bg-light text-dark text-wrap">
                                            5 Adults
                                          </span>
                                          <span class="badge rounded-pill bg-light text-dark text-wrap">
                                            4 Children
                                          </span>
                                </div>  
                            </div>
                            <div class="col-md-2 text-center">
                                <h6 class="mb-4">₹500 per night</h6>
                                <div class="d-flex justify-contant-evenly mb-2"></div>
                                <a href="#" class="btn btn-sn w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
                                <a href="#" class="btn btn-sn w-100 btn-outline-dark shadow-none">More details</a>          
                            </div>
                          </div>
                        </div>
                        <div class="card mb-4 border-0 shadow">
                          <div class="row g-0 p-3 align-items-center">
                            <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                              <img src="images\rooms\2.jpg" class="img-fluid rounded">
                            </div>
                            <div class="col-md-5 px-lg-3 px-md-3 px-0">
                                <h5 class="mb-3">Simple Room Name</h5>
                                <div class="features mb-3">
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
                                <div class="facilities mb-3">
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
                                <div class="guests">
                                          <h6 class="mb-1">Guests</h6>
                                          <span class="badge rounded-pill bg-light text-dark text-wrap">
                                            5 Adults
                                          </span>
                                          <span class="badge rounded-pill bg-light text-dark text-wrap">
                                            4 Children
                                          </span>
                                </div>  
                            </div>
                            <div class="col-md-2 text-center">
                                <h6 class="mb-4">₹500 per night</h6>
                                <div class="d-flex justify-contant-evenly mb-2"></div>
                                <a href="#" class="btn btn-sn w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
                                <a href="#" class="btn btn-sn w-100 btn-outline-dark shadow-none">More details</a>          
                            </div>
                          </div>
                        </div>
                        <div class="card mb-4 border-0 shadow">
                          <div class="row g-0 p-3 align-items-center">
                            <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                              <img src="images\rooms\3.jpg" class="img-fluid rounded">
                            </div>
                            <div class="col-md-5 px-lg-3 px-md-3 px-0">
                                <h5 class="mb-3">Simple Room Name</h5>
                                <div class="features mb-3">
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
                                <div class="facilities mb-3">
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
                                <div class="guests">
                                          <h6 class="mb-1">Guests</h6>
                                          <span class="badge rounded-pill bg-light text-dark text-wrap">
                                            5 Adults
                                          </span>
                                          <span class="badge rounded-pill bg-light text-dark text-wrap">
                                            4 Children
                                          </span>
                                </div>  
                            </div>
                            <div class="col-md-2 text-center">
                                <h6 class="mb-4">₹500 per night</h6>
                                <div class="d-flex justify-contant-evenly mb-2"></div>
                                <a href="#" class="btn btn-sn w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
                                <a href="#" class="btn btn-sn w-100 btn-outline-dark shadow-none">More details</a>          
                            </div>
                          </div>
                        </div>
                        <div class="card mb-4 border-0 shadow">
                          <div class="row g-0 p-3 align-items-center">
                            <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                              <img src="images\rooms\1.jpg" class="img-fluid rounded">
                            </div>
                            <div class="col-md-5 px-lg-3 px-md-3 px-0">
                                <h5 class="mb-3">Simple Room Name</h5>
                                <div class="features mb-3">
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
                                <div class="facilities mb-3">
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
                                <div class="guests">
                                          <h6 class="mb-1">Guests</h6>
                                          <span class="badge rounded-pill bg-light text-dark text-wrap">
                                            5 Adults
                                          </span>
                                          <span class="badge rounded-pill bg-light text-dark text-wrap">
                                            4 Children
                                          </span>
                                </div>  
                            </div>
                            <div class="col-md-2 text-center">
                                <h6 class="mb-4">₹500 per night</h6>
                                <div class="d-flex justify-contant-evenly mb-2"></div>
                                <a href="#" class="btn btn-sn w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
                                <a href="#" class="btn btn-sn w-100 btn-outline-dark shadow-none">More details</a>          
                            </div>
                          </div>
                        </div>
                        <div class="card mb-4 border-0 shadow">
                          <div class="row g-0 p-3 align-items-center">
                            <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                              <img src="images\rooms\2.jpg" class="img-fluid rounded">
                            </div>
                            <div class="col-md-5 px-lg-3 px-md-3 px-0">
                                <h5 class="mb-3">Simple Room Name</h5>
                                <div class="features mb-3">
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
                                <div class="facilities mb-3">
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
                                <div class="guests">
                                          <h6 class="mb-1">Guests</h6>
                                          <span class="badge rounded-pill bg-light text-dark text-wrap">
                                            5 Adults
                                          </span>
                                          <span class="badge rounded-pill bg-light text-dark text-wrap">
                                            4 Children
                                          </span>
                                </div>  
                            </div>
                            <div class="col-md-2 text-center">
                                <h6 class="mb-4">₹500 per night</h6>
                                <div class="d-flex justify-contant-evenly mb-2"></div>
                                <a href="#" class="btn btn-sn w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
                                <a href="#" class="btn btn-sn w-100 btn-outline-dark shadow-none">More details</a>          
                            </div>
                          </div>
                        </div>
                      </div>
                  </div>
                </div>
          </div>

          <!--footer-->
          <?php require("inc/footer.php");?>       

    </body>
</html>