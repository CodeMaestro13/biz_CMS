<div class="hero-banner-six pt-130 md-pt-110 position-relative">
    <div class="container position-relative">
        <div class="row justify-content-between">
            <div class="col-md-6 wow fadeInLeft">
                <div class="pt-20 pb-20">
                    <p style="margin-bottom: 0;"> <span style="color:#1360ac"> Maharashtra's No. 1 </span> Trusted Performance Marketing Services Provider</p>
                    <h1 class="hero-heading fw-bold fs-1">
                        Best Performance Marketing Company in Pune
                    </h1>
                    <p class="text-lg lg-pt-30 pb-10 lg-pb-5 fs-5 text-dark ">Your Business, Supercharged by ROI-Driven Performance Marketing
                        Helping You Grow Faster With Results-First Marketing
                    </p>
                    <!--
                    <div class="row pt-0 mt-0">
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-5 text-dark">Cost-effective</li>
                                        <li class="fs-5 text-dark">Minimal paperwork</li>
                                        <li class="fs-5 text-dark">low set-up costs</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-5 text-dark">Flexible Business Decisions</li>
                                        <li class="fs-5 text-dark">Minimal Compliance</li>
                                        <li class="fs-5 text-dark">Control Over Finances</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    -->
                    <div class="row pt-0 mt-0">
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-6"> Proven Track Record</li>
                                        <li class="fs-6">Data-Driven Strategies</li>
                                        <li class="fs-6">Expertise in Multiple Channels</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-6">Transparent Reporting</li>
                                        <li class="fs-6">Customized Marketing Plans</li>
                                        <li class="fs-6">Cost-Effective Solutions</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap">
                        <a href="<?=base_url('contact-us/')?>" class="btn-eighteen tran3s me-4 mt-10"
                            title="Contact Us">Contact Us</a>
                        <button type="button" data-bs-toggle="modal" data-bs-target="#exampleModal"
                            class="btn-nineteen tran3s mt-10">Let’s Get Started</button>
                        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="<?=base_url()?>Datasave/new" method="post"
                                            enctype="multipart/form-data" onsubmit="return validateForm1()">
                                            <div clsas="row">
                                                <div class="col-md-12 d-flex justify-content-center mb-3">
                                                    <div class="title"> <b>Book a 1 to 1 Digital Marketing Strategy Call</b></div>
                                                </div>
                                                <div class="form-floating col-md-12 mt-2">
                                                    <input class="form-control" id="name1" name="name"
                                                        placeholder="name goes here"></input>
                                                    <label for="name">Name</label>
                                                    <span class="text-danger fs-5" id="ername1"></span>
                                                </div>
                                                <div class="form-floating col-md-12 mt-2">
                                                    <input class="form-control" id="number1" onkeyup="mobileval1()"
                                                        name="number" placeholder="Number goes here"></input>
                                                    <label for="Number fs-6">Phone Number</label>
                                                    <span class="text-danger fs-5" id="ernumber1"></span>
                                                </div>

                                                <div class="form-floating col-md-12 mt-2">
                                                    <input class="form-control" id="email2" onkeyup="emailvalidation()"
                                                        name="email" placeholder="Email goes here"></input>
                                                    <label for="Email fs-6" style="font-size:1rem;">Email</label>
                                                    <span class="text-danger fs-5" id="eremail2"></span>
                                                </div>
                                                <div class="form-floating col-md-12 mt-2">
                                                    <input type="text" class="form-control" id="city2" name="city"
                                                        placeholder="Enter Your City"></input>
                                                    <label for="city1" class="fs-6"> Tell Us About Your Business </label>
                                                    <span class="text-danger fs-5" id="errcity2"></span>
                                                </div>
                                                <div class="dropdown mt-2">
                                                    <button class="btn btn-secondary dropdown-toggle w-100"
                                                        type="button" onclick="showMultipleCheckbox1()"
                                                        aria-expanded="false">
                                                        Select Services
                                                    </button>
                                                    <span class="text-danger fs-5" id="erservice1"></span>
                                                    <?php
                                                        $optio = $this->db->select('*')->from('services_tbl')->where('status',2)->get()->result_array();
                                                    ?>
                                                    <ul class="dropdown-menu w-100" id="serviceList1">
                                                        <?php foreach($optio as $opt){?>
                                                        <li>
                                                            <label class="dropdown-item">
                                                                <input type="checkbox" name="service[]"
                                                                    <?=$opt['servicesTblId']==14 ? 'checked' : '' ?>
                                                                class="servicess1" value="
                                                                <?=$opt['servicesTblId']?>">
                                                                <?=$opt['servicesName']?>
                                                            </label>
                                                        </li>
                                                        <?php } ?>
                                                    </ul>
                                                </div>
                                                <div class="d-grid gap-2 col-12 mx-auto mt-2">
                                                    <button class="btn btn-warning" onclick="submitform1()"> <b> Submit
                                                        </b></button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger"
                                            data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <style>
                .width100 {
                    width: 75%;
                }

                .marginLeft {
                    margin-left: 100px
                }

                @media only screen and (max-width: 768px) {
                    .width100 {
                        width: 95%;
                    }

                    .marginLeft {
                        margin-left: 5px
                    }
                }
            </style>
            <div class="col-md-6 mt-40 justify-content-center wow fadeInRight">
                <div class="position-relative row width100 border shadow-lg p-3 mb-5 bg-body rounded marginLeft">
                    <form action="<?=base_url()?>Datasave/new" method="post" enctype="multipart/form-data"
                        onsubmit="return validateForm()">
                        <div clsas="row">
                            <div class="col-md-12 d-flex justify-content-center mb-3">
                                <div class="title"> <b>Book a 1 to 1 Digital Marketing Strategy Call</b></div>
                            </div>
                            <div class="form-floating col-md-12 mt-2">
                                <input class="form-control" id="name" name="name" placeholder="name goes here"></input>
                                <label for="name" class="fs-6">Name</label>
                                <span class="text-danger fs-5" id="ername"></span>
                            </div>
                            <div class="form-floating col-md-12 mt-2">
                                <input class="form-control" id="number" onkeyup="mobileval()" name="number"
                                    placeholder="Number goes here"></input>
                                <label for="Number" class="fs-6">Phone Number</label>
                                <span class="text-danger fs-5" id="ernumber"></span>
                            </div>

                            <div class="form-floating col-md-12 mt-2">
                                <input class="form-control" id="email" onkeyup="emailvalidation1()" name="email"
                                    placeholder="Email goes here"></input>
                                <label for="Email fs-6" style="font-size:1rem;">Email</label>
                                <span class="text-danger fs-5" id="eremail"></span>
                            </div>
                            <div class="form-floating col-md-12 mt-2">
                                <input type="text" class="form-control" id="city" name="city"
                                    placeholder="Enter Your City"></input>
                                <label for="city" class="fs-6"> Tell us About Your Business </label>
                                <span class="text-danger fs-5" id="errcity"></span>
                            </div>
                            <div class="dropdown mt-2">
                                <button class="btn btn-secondary dropdown-toggle w-100" type="button"
                                    onclick="showMultipleCheckbox()" aria-expanded="false">
                                    Select Services
                                </button>
                                <span class="text-danger fs-5" id="erservice"></span>
                                <?php
                                    $optio = $this->db->select('*')->from('services_tbl')->where('status',2)->get()->result_array();
                                ?>
                                <ul class="dropdown-menu w-100" id="serviceList">
                                    <?php foreach($optio as $opt){?>
                                    <li>
                                        <label class="dropdown-item">
                                            <input type="checkbox" name="service[]" <?=$opt['servicesTblId']==14
                                                ? 'checked' : '' ?> class="servicess" value="
                                            <?=$opt['servicesTblId']?>">
                                            <?=$opt['servicesName']?>
                                        </label>
                                    </li>
                                    <?php } ?>
                                </ul>
                            </div>
                            <div class="d-grid gap-2 col-12 mx-auto mt-2">
                                <button class="btn btn-warning" onclick="submitform()"> <b> Submit </b></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    var selectTagOpen1 = false;
    function showMultipleCheckbox1() {
        var checkboxes1 = document.getElementById("serviceList1");
        if (!selectTagOpen1) {
            checkboxes1.style.display = "block";
            selectTagOpen1 = true;
        } else {
            checkboxes1.style.display = "none";
            selectTagOpen1 = false;
        }
    }
</script>
<script>
    var selectTagOpen = false;
    function showMultipleCheckbox() {
        var checkboxes = document.getElementById("serviceList");
        if (!selectTagOpen) {
            checkboxes.style.display = "block";
            selectTagOpen = true;
        } else {
            checkboxes.style.display = "none";
            selectTagOpen = false;
        }
    }
</script>
<script>
    function validateForm() {
        let x = document.getElementById('name').value;
        let y = document.getElementById('number').value;
        let z = document.getElementById('email2').value;
        let c = document.getElementById('city').value;
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!x) {
            console.log('Error: Name is required');
            return false;
        }
        if (!y || y.length < 10) {
            console.log('Error: Number must be at least 10 digits');
            return false;
        }
        if (!c) {
            console.log('Error: city')
            return false;
        }
        if (!emailPattern.test(z)) {
            console.log('Error: Invalid email format');
            return false;
        }
        let checkboxes = document.querySelectorAll('.servicess:checked');
        if (checkboxes.length === 0) {
            console.log('Error: Please select at least one service');
            return false;
        }
        return true;
    }
    function validateForm1() {
        let x = document.getElementById('name1').value;
        let y = document.getElementById('number1').value;
        let z = document.getElementById('email2').value;
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        let ad = document.getElementById('city2').value;
        if (!x) {
            console.log('Error: Name is required');
            return false;
        }
        if (!y || y.length < 10) {
            console.log('Error: Number must be at least 10 digits');
            return false;
        }
        if (!ad) {
            console.log('Error: Submit city2');
            return false;
        }

        if (!z) {
            console.log('Error: Email is required');
            return false;
        }
        if (!emailPattern.test(z)) {
            console.log('Error: Invalid email format');
            return false;
        }
        let checkboxes = document.querySelectorAll('.servicess1:checked');
        if (checkboxes.length === 0) {
            console.log('Error: Please select at least one service');
            return false;
        }
        return true;
    }
    function submitform() {
        let x = document.getElementById('name').value;
        let y = document.getElementById('number').value;
        let z = document.getElementById('email').value;
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        let city = document.getElementById('city').value;
        if (!x) {
            console.log('Error: Name is required');
            document.getElementById('ername').style.display = 'block';
            document.getElementById('ername').innerHTML = 'Name is required';

        } else {
            document.getElementById('ername').style.display = 'none';
        }
        if (!y || y.length < 10) {
            console.log('Error: Number must be at least 10 digits');
            document.getElementById('ernumber').style.display = 'block'
            document.getElementById('ernumber').innerHTML = 'Enter Valid Mobile Number';

        } else {
            document.getElementById('ernumber').style.display = 'none'
        }
        if (!z) {
            console.log('Error: Email is required');
            document.getElementById('eremail').style.display = "block";
            document.getElementById('eremail').innerHTML = 'Email is required';
        } else {
            document.getElementById('eremail').style.display = "none";
        }
        if (!emailPattern.test(z)) {
            console.log('Error: Invalid email format');
            document.getElementById('eremail').style.display = "block";
            document.getElementById('eremail').innerHTML = 'Invalid email format';
        } else {
            document.getElementById('eremail').style.display = "none";
        }
        let checkboxes = document.querySelectorAll('.servicess:checked');
        if (checkboxes.length === 0) {
            console.log('Error: Please select at least one service');
            document.getElementById('erservice').style.display = 'block';
            document.getElementById('erservice').innerHTML = 'select at least one service';
        } else {
            document.getElementById('erservice').style.display = 'none';
        }
        if (!city) {
            console.log('errcity');
            let errApp = document.getElementById('errcity');
            errApp.style.display = 'block';
            errApp.innerHTML = 'Enter Your City.'
        } else {
            document.getElementById('errcity').style.display = 'none';
        }
    }
    function submitform1() {
        let x = document.getElementById('name1').value;
        let y = document.getElementById('number1').value;
        let z = document.getElementById('email2').value;
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        let city2 = document.getElementById('city2').value;
        if (!x) {
            console.log('Error: Name is required');
            document.getElementById('ername1').style.display = 'block';
            document.getElementById('ername1').innerHTML = 'Name is required';

        } else {
            document.getElementById('ername1').style.display = 'none';
        }
        if (!y || y.length < 10) {
            console.log('Error: Number must be at least 10 digits');
            document.getElementById('ernumber1').style.display = 'block'
            document.getElementById('ernumber1').innerHTML = 'Enter Valid Mobile Number';

        } else {
            document.getElementById('ernumber1').style.display = 'none'
        }
        if (!city2) {
            console.log('Error: city2')
            document.getElementById('errcity2').style.display = 'block';
            document.getElementById('errcity2').innerHTML = 'Enter Your City.';
        } else {
            console.log('Solve: city2');
            document.getElementById('errcity2').style.display = 'none';
        }
        if (!z) {
            console.log('Error: Email is required');
            document.getElementById('eremail2').style.display = "block";
            document.getElementById('eremail2').innerHTML = 'Email is required';
        } else {
            document.getElementById('eremail2').style.display = "none";
        }
        if (!emailPattern.test(z)) {
            console.log('Error: Invalid email format');
            document.getElementById('eremail2').style.display = "block";
            document.getElementById('eremail2').innerHTML = 'Invalid email format';
        } else {
            document.getElementById('eremail2').style.display = "none";
        }
        let checkboxes = document.querySelectorAll('.servicess1:checked');
        if (checkboxes.length === 0) {
            console.log('Error: Please select at least one service');
            document.getElementById('erservice1').style.display = 'block';
            document.getElementById('erservice1').innerHTML = 'select at least one service';
        } else {
            document.getElementById('erservice1').style.display = 'none';
        }
    }
    function mobileval() {
        var mobile = document.getElementById('number').value;
        if (/^[0]?[789]\d{9}$/.test(mobile) == true) {
            document.getElementById('ernumber').style.display = 'none';
        } else {
            document.getElementById('ernumber').style.display = 'block';
            document.getElementById('ernumber').innerHTML = "Enter Valid Mobile Number";
        }
    }
    function mobileval1() {
        var mobile = document.getElementById('number1').value;
        if (/^[0]?[789]\d{9}$/.test(mobile) == true) {
            document.getElementById('ernumber1').style.display = 'none';
        } else {
            document.getElementById('ernumber1').style.display = 'block';
            document.getElementById('ernumber1').innerHTML = "Enter Valid Mobile Number";
        }
    }
</script>
<div class="project-details-one position-relative pb-20 mt-40 lg-pb-20">
    <div class="container">
        
        <div class="row">
            <div class="col-xl-6 col-md-7">
            <br>
                <div class="service-details">
                 <br>
                    <iframe 
                        width="100%" 
                        height="315" 
                        src="https://www.youtube.com/embed/RT5yCaQ2ESo?si=WqJFcY9r6AXr-Z5U" 
                        title="YouTube video player" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                        referrerpolicy="strict-origin-when-cross-origin" 
                        allowfullscreen 
                        onload="this.style.height = (window.innerWidth <= 768) ? '208px' : '315px';">
                    </iframe>
                </div>
            </div>
            <div class="col-md-6">
                <div>
                    <h2 class="hero-heading fw-bold pb-0 mb-1 mt-2 fs-1 text-dark text-center" style="#044f3b !important">Higher ROI, Higher Revenue with Performance Marketing</h2>
                </div>
                <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">Think of an ad strategy where you only pay when you achieve results. 
                That's performance marketing. With Google Ads, Meta Ads, and programmatic advertising, companies can monitor every rupee they spend and
                optimize their strategies for maximum effectiveness. As India's digital consumer base surpasses 1 billion users, performance marketing will
                be the force driving profitable and sustainable digital growth. It assists companies grow efficiently by reducing wasted expenses and increasing ROI.
                Monitor, enhance, and develop with certainty! Start today and get your spending to work harder!.</p>
            </div>
            
        </div>
    </div>
</div>

<!-- style tag for banner  -->
<style>
    .cta-banner {
  background-color: #1e2a3a; /* dark navy background */
  color: white;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 40px 80px;
  font-family: 'Segoe UI', sans-serif;
  background-size: cover;
}

.cta-banner h2 {
  font-size: 36px;
  color:white;
  font-weight: bold;
  margin: 0;
}

.cta-button {
  background-color: #ffca2c; /* light blue */
  color: white;
  padding: 18px 32px;
  text-decoration: none;
  font-weight: bold;
  border-radius: 8px;
  transition: background-color 0.3s ease;
}

.cta-button:hover {
  background-color: #4fa3d1;
}

.techStack{
        display: flex;
        flex-direction: row;
        align-items: center;
        flex-wrap: wrap;
        justify-content: center;
        align-content: center;
    }

</style>

<div class="cta-banner">
  <h2>Start Your Digital Transformation With Us</h2>
  <a href="#" class="cta-button">Schedule a Free Consultation</a>
</div>
<div class="service-details mt-10 lg-mt-80 mb-20 lg-mb-40">
    <div class="container">
        <div class="row">
            <div class="col-xxl-12 col-lg-12 order-lg-last">
                <div class="details-meta ps-xxl-5 ps-xl-3">
                <br>
                    <h2 class="hero-heading fw-bold pb-0 mb-1 mt-2 fs-1 text-dark text-center " style="#044f3b !important ">Grow Smarter, Not Harder:</h2> 
                    <p class="fw-bold fs-5 text-dark mb-5 text-center">Performance Marketing That Turns Clicks into Loyal Customers</p>
                    <div class="service-details row">
                        <div class="details-meta row ">
                            <p class="col-md-6 mt-7">Your business is designed to scale—and so is our marketing strategy.
                             With performance marketing, we build campaigns specifically designed to drive ROI—no gimmicks,
                             no wasted money—just data-driven tactics engineered to drive actual business results.
                             From developing quality leads to driving e-commerce sales, every step we take is intended to
                              convert browsers into buyers and clicks into repeat customers.</p>
                          <div class=" col-md-6">
                            <img src="https://bizregistro.com/uploads/digitalServices/favicons/clicks-to-cust.webp" alt="click-to cust" title="click-to cust" >
                          </div>
                        </div>
                    </div>
                </div>   
            <div class="d-none col-xxl-3 col-lg-4 order-lg-first">
                <aside class="md-mt-40">
                    <div class="service-nav-item">
                    </div>
                    <div class="contact-banner text-center mt-40 lg-mt-20">
                        <h3 class="mb-20">Any Questions? Let’s talk</h3>
                        <a href="tel:+919766090315" class="tran3s fw-500" title="Let’s Talk">Let’s Talk</a>
                    </div>
                    <div class="position-relative row border shadow-lg p-3 mb-5 ml-20 mr-20 mt-20 bg-body rounded">
                        <form action="<?=base_url()?>Datasave" method="post" enctype="multipart/form-data"

                            onsubmit="return validateForm2()">
                            <div clsas="row">
                                <div class="col-md-12 d-flex justify-content-center mb-3">
                                    <div class="title"> <b>Start Company Registration</b></div>
                                </div>
                                <div class="form-floating col-md-12 mt-2">
                                    <input class="form-control" id="name2" required name="name"
                                        placeholder="name goes here"></input>
                                    <label for="name">name</label>
                                    <span class="text-danger fs-6" id="ername2"></span>
                                </div>
                                <div class="form-floating col-md-12 mt-2">
                                    <input class="form-control" id="number2" type="number" pattren="^[1-9]+[0-9]*$"
                                        required name="number" placeholder="Number goes here"></input>
                                    <label for="Number">Number</label>
                                    <span class="text-danger fs-6" id="ernumber2"></span>
                                </div>
                                <div class="form-floating col-md-12 mt-2">
                                    <input class="form-control" id="Email2" type="email" required name="email"
                                        pattern="[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}$"
                                        placeholder="E-mail goes here"></input>

                                    <label for="E-mail">E-mail</label>
                                    <span class="text-danger fs-6" id="eremail2"></span>
                                </div>
                                <input type="hidden" name="service[]" value="1">
                                <div class="d-grid gap-2 col-12 mx-auto mt-2">
                                    <button class="btn btn-warning" onclick="submitform2()"> <b> Get-Started
                                        </b></button>
                                </div>
                            </div>
                        </form>
                        <script>
                            function validateForm2() {
                                let x = document.getElementById('name2').value;
                                let y = document.getElementById('number2').value;
                                let z = document.getElementById('Email2').value;
                                let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                                if (!x) {
                                    console.log('Error: Name is required');
                                    return false;
                                }
                                if (!y || y.length < 10) {
                                    console.log('Error: Number must be at least 10 digits');
                                    return false;
                                }
                                if (!z) {
                                    console.log('Error: Email is required');
                                    return false;
                                }
                                if (!emailPattern.test(z)) {
                                    console.log('Error: Invalid email format');
                                    return false;
                                }
                                return true;
                            }
                            function submitform2() {
                                let x = document.getElementById('name2').value;
                                let y = document.getElementById('number2').value;
                                let z = document.getElementById('Email2').value;
                                let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                                if (!x) {
                                    console.log('Error: Name is required');
                                    document.getElementById('ername2').style.display = 'block';
                                    document.getElementById('ername2').innerHTML = 'Name is required';

                                } else {
                                    document.getElementById('ername2').style.display = 'none';
                                }
                                if (!y || y.length < 10) {
                                    console.log('Error: Number must be at least 10 digits');
                                    document.getElementById('ernumber2').style.display = 'block'
                                    document.getElementById('ernumber2').innerHTML = 'Enter Valid Mobile Number';

                                } else {
                                    document.getElementById('ernumber2').style.display = 'none'
                                }
                                if (!z) {
                                    console.log('Error: Email is required');
                                    document.getElementById('eremail2').style.display = "block";
                                    document.getElementById('eremail2').innerHTML = 'Email is required';
                                } else {
                                    document.getElementById('eremail2').style.display = "none";
                                }
                                if (!emailPattern.test(z)) {
                                    console.log('Error: Invalid email format');
                                    document.getElementById('eremail2').style.display = "block";
                                    document.getElementById('eremail2').innerHTML = 'Invalid email format';
                                } else {
                                    document.getElementById('eremail2').style.display = "none";
                                }
                            }
                        </script>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</div>
 <div class="container">
        
        <div class="row">
            <div class="col-xl-12 col-md-12">
                    <h2 class="hero-heading fw-bold pb-0 mb-4 mt-2 fs-1 text-dark text-center" style="color: #044f3b !important;">Our Tech Stack</h2>
            </div>
            <div class="col-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/techStack/googlekeywordplanner.webp')?>" title="googlekeywordplanner" alt="googlekeywordplanner">
                </div>
            </div>
            <div class="col-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/techStack/ahrefs.webp')?>" title="ahrefs" alt="ahrefs">
                </div>
            </div>
            <div class="col-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/techStack/moz.webp')?>" title="moz" alt="moz">
                </div>
            </div>
            <div class="col-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/techStack/semrush.webp')?>" title="semrush" alt="semrush">
                </div>
            </div>
            <div class="col-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/techStack/similarweb.webp')?>" title="similarweb" alt="similarweb">
                </div>
            </div>
            <div class="col-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/techStack/ubersuggest.webp')?>" title="ubersuggest" alt="ubersuggest">
                </div>
            </div>
            <div class="col-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/techStack/woorank.webp')?>" title="woorank" alt="woorank">
                </div>
            </div>
            <div class="col-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/techStack/yoast.webp')?>" title="yoast" alt="yoast">
                </div>
            </div>
        </div>
    </div>
 <section class="services-three" style="padding: 50px 0 50px;">
            <div class="container">
                <div class="section-title-three text-center" style="margin-bottom: 20px;">
                    <h2 class="section-title-three__title">Why Choose Us For Performance Marketing</h2>
                </div>
                <div class="row align-items-center mb-5">
                    <div class="col-lg-6 col-md-12 col-sm-12 order-lg-1 order-md-1 order-sm-1">
                        <div class="text-center">
                            <img src="https://digitizebrandnew.mydt.in/assets/images/favicons/why-choose-us.webp" alt="Why Choose Us" class="img-fluid wow fadeInDown animated animated" data-wow-delay="40ms" data-wow-duration="1000ms" style="max-width: 100%; height: auto; visibility: visible; animation-duration: 1000ms; animation-delay: 40ms; animation-name: fadeInDown;" title="Why Choose Us">
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 order-lg-2 order-md-2 order-sm-2">
                        <div class="text-center text-md-center text-lg-left">
                            <!-- <h2 class=" wow fadeInUp animated animated" data-wow-delay="200ms" style="font-size: 40px; line-height: 1.3; visibility: visible; animation-delay: 200ms; animation-name: fadeInUp;">
                                The Organic SEO Agency In Pune That Provides Everything Your Website Needs And Nothing It Doesnâ€™t
                            </h2> -->
                            <p class="text-dark wow fadeInUp animated animated" data-wow-delay="200ms" style="font-size: 20px; text-align: justify; margin-top: 10px; margin-bottom: 10px;">
                                <strong> Results-Driven Strategy - </strong>We're interested in driving results, not traffic. Our campaigns are designed around your business objectives.
                            </p>
                            <p class="text-dark wow fadeInUp animated animated" data-wow-delay="200ms" style="font-size: 20px; text-align: justify; margin-top: 10px; margin-bottom: 10px;">
                                <strong> ROI-Minded Mindset - </strong> Each choice we make is intended to enhance your return on ad spend and increase your bottom line.
                            </p>
                            <p class="text-dark wow fadeInUp animated animated" data-wow-delay="200ms" style="font-size: 20px; text-align: justify; margin-top: 10px; margin-bottom: 10px;">
                                <strong> Seasoned Team - </strong> Our performance marketers are certified professionals in Google Ads, Meta Ads, programmatic purchasing, and more.
                            </p>
                            <p class="text-dark wow fadeInUp animated animated" data-wow-delay="200ms" style="font-size: 20px; text-align: justify; margin-top: 10px; margin-bottom: 10px;">
                                <strong> Full-Funnel Strategy - </strong> We handle the whole customer journey from awareness to conversion through action-driving strategies.
                            </p>
                            <p class="text-dark wow fadeInUp animated animated" data-wow-delay="200ms" style="font-size: 20px; text-align: justify; margin-top: 10px; margin-bottom: 10px;">
                                <strong> Transparency & Reporting - </strong>  You receive transparent, data-driven reporting and ongoing updates on campaign performance.
                            </p>
                            <p class="text-dark wow fadeInUp animated animated" data-wow-delay="200ms" style="font-size: 20px; text-align: justify; margin-top: 10px; margin-bottom: 10px;">
                                <strong> Continuous Optimization - </strong> We never "set and forget." Your campaigns are always monitored and optimized for peak performance.
                            </p>

                        </div>
                    </div>
                    <!--
                    <div class="col-lg-12 col-md-12 col-sm-12 order-lg-3 order-md-3 order-sm-3 text-center">
                        <button class="thm-btn appointment-one__btn" data-bs-toggle="modal" data-bs-target="#pupupformsuhas">Contact Our Performance Experts</button>
                    </div>
                    --> 
                </div>
                <style>
                    .serviceBox{
                        display: flex;
                        flex-direction: column;
                        justify-content: flex-start;
                        height: 100%;
                        align-items: center;
                    }
                </style>
                
                <div class="section-title-three text-center">
                    <h2 class="section-title-three__title">Our Proven Process for <br/> Performance Marketing Success</h2>
                    <p>Your Roadmap to Measurable Growth: From Strategy to Scaling</p>
                </div>
                <div class="row  equal-height" style="justify-content: center">
                    <!--Services Three Single Start-->
                    <div class="mb-3 col-xl-4 col-lg-6 col-md-6 wow fadeInUp animated" data-wow-delay="100ms" style="visibility: visible; animation-delay: 100ms; animation-name: fadeInUp;">
                        <div class="services-three__single serviceBox border shadow p-3 text-center">
                            <h3 class="services-three__title"><a href="javascript:void(0)">Understanding Your Business & Goals</a></h3>
                            
                            <img src="<?=base_url('uploads/digitalServices/favicons/')?>understanding-business.webp" width="150px" alt="understanding-business" title="understanding-business">
                            <p class="services-three__text">We begin with in-depth consultations to understand your objectives, target market, and KPIs.</p>
                        </div>
                    </div>
                    <!--Services Three Single End-->
                    <!--Services Three Single Start-->
                    <div class="mb-3 col-xl-4 col-lg-6 col-md-6 wow fadeInDown animated" data-wow-delay="200ms" style="visibility: visible; animation-delay: 200ms; animation-name: fadeInDown; box-sizing:"border-box">
                        <div class="services-three__single serviceBox border shadow p-3 text-center">
                            <h3 class="services-three__title"><a href="javascript:void(0)"> Competitor & Market Research</a>
                            </h3>
                            <img src="<?=base_url('uploads/digitalServices/favicons/')?>market-research.webp" width="150px" alt="market-research" title="market-research">
                            <p class="services-three__text">We analyze your industry, competitors, and customer behavior to develop actionable insights.</p>
                        </div>
                    </div>
                    <!--Services Three Single End-->
                    <!--Services Three Single Start-->
                    <div class="mb-3 col-xl-4 col-lg-6 col-md-6 wow fadeInUp animated" data-wow-delay="300ms" style="visibility: visible; animation-delay: 300ms; animation-name: fadeInUp;">
                        <div class="services-three__single serviceBox border shadow p-3 text-center">
                            <h3 class="services-three__title"><a href="javascript:void(0)">Campaign Strategy & Planning</a></h3>
                            <img src="<?=base_url('uploads/digitalServices/favicons/')?>planning.webp" width="150px" alt="planning" title="planning">
                            <p class="services-three__text">Our team designs a custom performance marketing blueprint tailored to your unique business needs.</p>
                        </div>
                    </div>
                    <!--Services Three Single End-->
                    <!--Services Three Single Start-->
                    <div class="mb-3 col-xl-4 col-lg-6 col-md-6 wow fadeInDown animated" data-wow-delay="400ms" style="visibility: visible; animation-delay: 400ms; animation-name: fadeInDown;">
                        <div class="services-three__single serviceBox border shadow p-3 text-center">
                            <h3 class="services-three__title"><a href="javascript:void(0)">Audience Targeting & Ad Creation</a></h3>
                            <img src="<?=base_url('uploads/digitalServices/favicons/')?>targeting.webp" width="150px" alt="targeting" title="targeting">
                            <p class="services-three__text">We create compelling, high-performing ad creatives and segment audiences for precision targeting.</p>
                        </div>
                    </div>
                    <!--Services Three Single End-->
                    <!--Services Three Single Start-->
                    <div class="mb-3 col-xl-4 col-lg-6 col-md-6 wow fadeInDown animated" data-wow-delay="400ms" style="visibility: visible; animation-delay: 400ms; animation-name: fadeInDown;">
                        <div class="services-three__single serviceBox border shadow p-3 text-center">
                            <h3 class="services-three__title"><a href="javascript:void(0)">Channel Selection & Campaign Launch</a></h3>
                            <img src="<?=base_url('uploads/digitalServices/favicons/')?>launch.webp" width="150px" alt="launch" title="launch">
                            <p class="services-three__text">Whether itâ€™s Google Ads, Meta Ads we deploy campaigns on platforms that matter most.</p>
                        </div>
                    </div>
                    <!--Services Three Single End-->
                    <!--Services Three Single Start-->
                    <div class="mb-3 col-xl-4 col-lg-6 col-md-6 wow fadeInDown animated" data-wow-delay="400ms" style="visibility: visible; animation-delay: 400ms; animation-name: fadeInDown;">
                        <div class="services-three__single serviceBox border shadow p-3 text-center">
                            <h3 class="services-three__title"><a href="javascript:void(0)">Conversion Rate Optimization (CRO)</a></h3>
                            <img src="<?=base_url('uploads/digitalServices/favicons/')?>optimization.webp" width="150px" alt="optimization" title="optimization">
                            <p class="services-three__text">We continuously optimize your landing pages, ads, and funnels to maximize conversions and ROI.</p>
                        </div>
                    </div>
                    <!--Services Three Single End-->

                    <!--Services Three Single Start-->
                    <div class="mb-3 col-xl-4 col-lg-6 col-md-6 wow fadeInDown animated" data-wow-delay="400ms" style="visibility: visible; animation-delay: 400ms; animation-name: fadeInDown;">
                        <div class="services-three__single serviceBox border shadow p-3 text-center">
                            <h3 class="services-three__title"><a href="javascript:void(0)">Performance Tracking & Reporting</a></h3>
                            <img src="<?=base_url('uploads/digitalServices/favicons/')?>reporting.webp" width="150px" alt="reporting" title="reporting">
                            <p class="services-three__text">Get full transparency with real-time analytics, KPI dashboards, and detailed performance reports.</p>
                        </div>
                    </div>
                    <!--Services Three Single End-->

                    <!--Services Three Single Start-->
                    <div class="mb-3 col-xl-4 col-lg-6 col-md-6 wow fadeInDown animated" data-wow-delay="400ms" style="visibility: visible; animation-delay: 400ms; animation-name: fadeInDown;">
                        <div class="services-three__single serviceBox border shadow p-3 text-center">
                            <h3 class="services-three__title"><a href="javascript:void(0)">Ongoing Optimization & Scaling</a></h3>
                            <img src="<?=base_url('uploads/digitalServices/favicons/')?>scaling.webp" width="150px" alt="scaling" title="scaling">
                            <p class="services-three__text">Based on data and insights, we refine campaigns, scale winning strategies, and eliminate inefficiencies.</p>
                        </div>
                    </div>
                    <!--Services Three Single End-->

                </div>
                <!-- 
                    <p class="services-three__bottom-text">You Can Also <a href="services.html" class="all-services">See All
                        Business<span class="icon-right-arrow-11"></span></a> <a href="services.html" class="">Services</a></p>
                -->
            </div>
        </section>

<style>

.services-three__single {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 100%;
    border-radius:10px;
    align-items: center;
}
.service-grid {
  display: grid;
  gap: 24px;
}

.service-card {
  background-color: #fff;
  border-radius: 12px;
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.06);
  text-align: center;
  padding: 24px;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.service-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 20px rgba(0, 0, 0, 0.1);
}

.service-card h3 {
  font-size: 20px;
  font-weight: 700;
  color: #111;
  margin-bottom: 16px;
}

.service-card img {
  width: 60px;
  height: auto;
  margin-bottom: 16px;
}

.service-card p {
  font-size: 15px;
  color: #555;
  line-height: 1.5;
}

</style>
<div class="faq-section-three light-bg border-top pt-5 lg-pt-5 pb-15 lg-pb-8">
    <div class="container">
        <div class="tab-content mt-20 lg-mt-40">
            <div class="tab-pane fade show active" role="tabpanel" tabindex="0">
                <div class="title-two">
                    <h2 class="text-center pt-20 fs-3"> FAQ's</h2>
                </div>
                <style>
                    .faqsize {
                        margin-bottom: -15px;
                        margin-top: -15px;
                    }
                </style>
                <div class="accordion accordion-style-one">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false"
                                aria-controls="collapseOne">
                                Why should I invest in PPC advertising?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">PPC offers fast and measurable results. 
                                It’s perfect if you want to quickly drive qualified traffic to your website and
                                generate leads while maintaining control over your ad spend.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                aria-controls="collapseTwo">
                                How much should I spend on PPC ads?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Your budget will depend on your industry, target market, and goals. 
                                We will analyze your business and recommend a budget that balances ROI with your desired growth objectives.</p>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="service-details">
                                            <div class="details-meta">
                                                <ul class="style-none list-item">
                                                    <li class="fs-5 text-dark mb-2">
                                                        Ownership by Oneself
                                                    </li>
                                                    <li class="fs-5 text-dark mb-2">
                                                        Individual Firm/ One Person Company (OPC)
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="service-details">
                                            <div class="details-meta">
                                                <ul class="style-none list-item">
                                                    <li class="fs-5 text-dark mb-2">
                                                        Licensed Ownership
                                                    </li>
                                                    <li class="fs-5 text-dark mb-2">
                                                        Unregistered Business Ownership
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <p class="fs-5 mb-5 text-justify">Every kind of proprietorship has benefits and
                                    drawbacks, and the needs, objectives, and available resources of the owner will
                                    determine which business structure is best.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false"
                                aria-controls="collapseThree">
                                How quickly will I see results from PPC?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Unlike SEO, PPC can deliver immediate results.
                                You can start seeing traffic and leads as soon as your ads go live and are approved by the
                                ad platforms.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                aria-controls="collapseFour">
                                How will I know if my PPC campaigns are successful?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">You’ll receive transparent reporting on key metrics such as clicks,
                                conversions, cost per acquisition (CPA), and return on ad spend (ROAS), so you can track campaign success.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>