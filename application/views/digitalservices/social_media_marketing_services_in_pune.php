<div class="hero-banner-six pt-130 md-pt-110 position-relative">
    <div class="container position-relative">
        <div class="row justify-content-between">
            <div class="col-md-6 wow fadeInLeft">
                <div class="pt-20 pb-20">
                    <p style="margin-bottom: 0;"> <span style="color:#1360ac"> Best SMM Company  in Pune </span>– Trusted by Local Businesses for Top Rankings & Real Results</p>
                    <h1 class="hero-heading fw-bold fs-1">
                        Best Social Media Marketing Company in Pune
                    </h1>
                    <p class="text-lg lg-pt-30 pb-10 lg-pb-5 fs-5 text-dark ">Social Media Marketing To Drive Leads And Engagement.</p>
                    <p class="text-lg lg-pt-30 pb-10 lg-pb-5 fs-5 text-dark ">Maximising Your Brand Value by Combining</p>
                    <div class="row pt-0 mt-0">
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-6">  Social Media Marketing Strategy</li>
                                        <li class="fs-6">  Community Management</li>
                                        <li class="fs-6">  Social Media Audit</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-6">Ad Campaign Management</li>
                                        <li class="fs-6"> Competitive Analysis</li>
                                        <li class="fs-6">  Content Creation</li>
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
                                                    <div class="title text-center"> <b>Book a 1 to 1 Digital Marketing Strategy Call</b></div>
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
                                                    <label for="city1" class="fs-6"> Enter Your City </label>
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
                                                                    <?=$opt['servicesTblId']==15 ? 'checked' : '' ?>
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
                                <div class="title text-center"> <b>Book a 1 to 1 Digital Marketing Strategy Call</b></div>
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
                                <label for="city" class="fs-6"> Enter Your City </label>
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
                                            <input type="checkbox" name="service[]" <?=$opt['servicesTblId']==15 ? 'checked' : '' ?> class="servicess" value="<?=$opt['servicesTblId']?>">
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

        <section class="position-relative">
            <!--wow slideInLeft animated" data-wow-delay="100ms" data-wow-duration="2500ms" style="z-index: 1; width: 100%; height: 617.848px;visibility: visible; animation-duration: 2500ms; animation-delay: 100ms; animation-name: slideInLeft;" style="z-index: 1; width: 100%; height: 617.848px;" -->
            <!-- Background Image -->
            <!--
            <div class="position-absolute top-0 start-0 w-100 h-100" style="z-index: -1;">
                <img src="//www.srvmedia.com/wp-content/uploads/2023/09/black-bg.webp" alt="black-bg" class="img-fluid w-100 h-100" style="object-fit: cover;">
            </div>
            -->
            
            <!-- Content Container -->
            <div class="container position-relative py-1" style="z-index: 2;">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-12 col-sm-12">
                        <div class="text-center">
                            <img src="<?=base_url('uploads/digitalServices/favicons/')?>social_media_marketing.webp" alt="Digital Marketing" class="img-fluid wow slideInLeft animated" data-wow-delay="10ms" data-wow-duration="1000ms" style="max-width: 100%; height: auto;" title="Digital Marketing">
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 wow slideInRight animated">
                        <div class="text-center text-md-center text-lg-left">
                            <h2 class=" wow fadeInUp" data-wow-delay="700ms" style="font-size: 40px; line-height: 1.3;">
                                Get Noticed, Get Engaged, Get Results with Social Media Marketing
                            </h2>
                            <p class="wow fadeInUp animated" data-wow-delay="250ms" style="font-size: 20px;text-align:justify;margin-top: 10px;margin-bottom: 30px;">
                                Imagine the world,  where your brand talks to your potential customers every day—a world where communication is immediate, and interaction is available with just a click of the mouse. That world is brought by Social Media Marketing! With eye-catching visuals, engaging stories, or interactive media, platforms such as Instagram, Facebook, and LinkedIn Twitter enables businesses to establish connections, develop relationships, and increase loyalty. Each post, comment, and advertisement is an opportunity to convert casual followers into loyal customers, keeping your brand top of mind in an oversaturated digital world.   
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <style>
            .cta-one__title-box{
                background-color:black;
                padding:20px;
                text-align:start;
            }
            .cta-one__btn-box{
                
            }
            .techStack {
                display: flex;
                flex-direction: row;
                align-items: center;
                flex-wrap: wrap;
                justify-content: center;
                align-content: center;
                height:100%;
            }
        </style>

        <section class="cta-one d-none">
            <div class="container">
                <div class="cta-one__inner">
                    <div class="cta-one__title-box">
                        <h3 class="cta-one__title text-center" >Start Your Digital Transformation With Us</h3>
                        <div class="cta-one__btn-box">
                        <a href="javascript:void(0)" class="cta-one__btn text-center thm-btn" data-bs-toggle="modal" data-bs-target="#pupupformsuhas">Let's Together Quotes</a>
                        </div>
                    </div>  
                </div>
            </div>
        </section>
        <section>
            <div class="container py-0">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-12 col-sm-12 order-lg-2 order-md-1 order-sm-1" >
                        <div class="text-center">
                            <img src="<?=base_url('uploads/digitalServices/favicons/')?>search_engine_optimization_2.webp" alt="search Engine Optimization" class="img-fluid wow fadeInDown animated" data-wow-delay="40ms" data-wow-duration="1000ms" style="max-width: 100%; height: auto;" title="search Engine Optimization">
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 order-lg-1 order-md-2 order-sm-2">
                        <div class="text-center text-md-center text-lg-left">
                            <h2 class=" wow fadeInUp animated" data-wow-delay="200ms" style="font-size: 40px; line-height: 1.3;">
                                More Reach. More Engagement. More Sales.
                            </h2>
                            <p class="text-dark wow fadeInUp animated" data-wow-delay="200ms" style="font-size: 20px;text-align:justify;margin-top: 10px;margin-bottom: 30px;">
                                We don't just create content at Digitize Brand—we create results. Our carefully crafted social campaigns help businesses thrive by reaching the proper audience, growing brand awareness, and generating more revenue. Our goal is to go beyond following you; we aim to convert them into paying customers. With real-time analytics, continuous optimization, and smart marketing, we provide maximum ROI and sustained success to your brand.
                                <br/>
                                Let social media work for you! 
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="project-details-one position-relative mt-10 pb-30" style="padding-top: 0px; padding-bottom: 0px;">
    <div class="container">
        
        <div class="row d-flex justify-content-center">
            
            <div class="col-xl-12 col-md-12">
                    <h2 class="hero-heading fw-bold pb-0 mb-4 mt-2 fs-1 text-dark text-center" style="color: #044f3b !important;">Social Media Platforms</h2>
            </div>
            
            <div class="col-6 col-md-3 mb-3">
                <div class="border shadow techStack">
                    <img class="img-fluid p-3 " src="<?=base_url('uploads/digitalServices/brands/brand/facebook1.webp')?>" title="facebook1" alt="facebook1">
                </div>
            </div>
            
            <div class="col-6 col-md-3 mb-3">
                <div class="border shadow techStack">
                    <img class="img-fluid p-3" src="<?=base_url('uploads/digitalServices/brands/brand/youtube.webp')?>" title="youtube" alt="youtube">
                </div>
            </div>
            
            <div class="col-6 col-md-3 mb-3">
                <div class="border shadow techStack">
                    <img class="img-fluid p-3" src="<?=base_url('uploads/digitalServices/brands/brand/whatsapp1.webp')?>" title="whatsapp" alt="whatsapp">
                </div>
            </div>
            
            <div class="col-6 col-md-3 mb-3">
                <div class="border shadow techStack">
                    <img class="img-fluid p-3" src="<?=base_url('uploads/digitalServices/brands/brand/twitter1.webp')?>" title="twitter" alt="twitter">
                </div>
            </div>

            <div class="col-6 col-md-3 mb-3">
                <div class="border shadow techStack">
                    <img class="img-fluid p-3" src="<?=base_url('uploads/digitalServices/brands/brand/pinterest_.webp')?>" title="pinterest" alt="pinterest">
                </div>
            </div>
            
            <div class="col-6 col-md-3 mb-3">
                <div class="border shadow techStack">
                    <img class="img-fluid p-3" src="<?=base_url('uploads/digitalServices/brands/brand/linkedin_.webp')?>" title="linkedin" alt="linkedin">
                </div>
            </div>

            <div class="col-6 col-md-3 mb-3">
                <div class="border shadow techStack">
                    <img class="img-fluid p-3" src="<?=base_url('uploads/digitalServices/brands/brand/instagram.webp')?>" title="instagram" alt="instagram">
                </div>
            </div>    
        </div>
    </div>
</div>

        <style>
            .services-three__single {
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                height: 100%;
                align-items: center;
                 border-radius: 10px;
                 box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                 padding:15px;
                 margin:15px;

            }

            .equal-height {
                display: flex;
                flex-wrap: wrap;
            }

            .equal-height > div {
                display: flex;
                flex-direction: column;
            }

            .brand-one__single {
            border: 3px solid #5BA3D0;
            padding: 20px 0px 20px;
            border-radius: 19px;
            }

            .stats-section {
                background-color: #1c2b3a; /* Dark background */
                color: #fff;
                border-radius: 12px;
                padding: 40px 0;
                text-align: center;
            }

            .stat-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 5px;
            }

            .stat-item i {
                font-size: 40px;
                color: #fff;
                margin-bottom: 10px;
            }

            .stat-number {
                font-size: 36px;
                font-weight: 700;
            }

            .stat-label {
                font-size: 16px;
                font-weight: 500;
                color: #ddd;
            }
        </style>
        <div class="container">
            <div class="section-title-three text-center">
                <h2 class="section-title-three__title">Service</h2>
                <p>Our Social Media Marketing Company In Pune Works Along With The Following Activities.</p>
            </div>
            <div class="row  equal-height p-2 mt-2">
                <!--Services Three Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp animated" data-wow-delay="100ms" style="visibility: visible; animation-delay: 100ms; animation-name: fadeInUp;">
                    <div class="services-three__single text-center border shadow">
                        <h3 class="services-three__title"><a href="javascript:void(0)">Social Media Marketing Strategy</a></h3>
                        <img src="<?=base_url('uploads/digitalServices/favicons/')?>Social_Media_Marketing_Strategy.webp" width="150px" alt="Social_Media_Marketing_Strategy" title="Social_Media_Marketing_Strategy">
                        <p class="services-three__text">We can understand your exact needs, outline the roadmap and execute the necessary actions for long term social media success.</p>
                    </div>
                </div>
                <!--Services Three Single End-->
                <!--Services Three Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInDown animated" data-wow-delay="200ms" style="visibility: visible; animation-delay: 200ms; animation-name: fadeInDown;">
                    <div class="services-three__single text-center border shadow">
                        <h3 class="services-three__title"><a href="javascript:void(0)"> Community Management</a></h3>
                        <img src="<?=base_url('uploads/digitalServices/favicons/')?>Community_Management.webp" width="150px" alt="Community_Management" title="Community_Management">
                        <p class="services-three__text">Our team builds a strong community for your brand across all the social networks. We allocate a dedicated community manager to respond to your customer's query instantly and make your brand more trustworthy.</p>
                    </div>
                </div>
                <!--Services Three Single End-->
                <!--Services Three Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp animated" data-wow-delay="300ms" style="visibility: visible; animation-delay: 300ms; animation-name: fadeInUp;">
                    <div class="services-three__single text-center border shadow">
                        <h3 class="services-three__title"><a href="javascript:void(0)">Social Media Audit</a></h3>
                        <img src="<?=base_url('uploads/digitalServices/favicons/')?>Social_Media_Audit.webp" width="150px" alt="Social_Media_Audit" title="Social_Media_Audit">
                        <p class="services-three__text">We review what's working and what's not working and what can be improved in your social media channels by conducting a thorough social media audit.</p>
                    </div>
                </div>
                <!--Services Three Single End-->
                <!--Services Three Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInDown animated" data-wow-delay="400ms" style="visibility: visible; animation-delay: 400ms; animation-name: fadeInDown;">
                    <div class="services-three__single text-center border shadow">
                        <h3 class="services-three__title"><a href="javascript:void(0)">Ad Campaign Management</a></h3>
                        <img src="<?=base_url('uploads/digitalServices/favicons/')?>Ad_Campaign_Management.webp" width="150px" alt="Ad_Campaign_Management" title="Ad_Campaign_Management">
                        <p class="services-three__text">We do paid social media campaigns by targeting the right audience based on location, age, gender, demographics, interests, and behaviors to generate high ROI.</p>
                    </div>
                </div>
                <!--Services Three Single End-->
                <!--Services Three Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInDown animated" data-wow-delay="400ms" style="visibility: visible; animation-delay: 400ms; animation-name: fadeInDown;">
                    <div class="services-three__single text-center border shadow">
                        <h3 class="services-three__title"><a href="javascript:void(0)">Competitive Analysis</a></h3>
                        <img src="<?=base_url('uploads/digitalServices/favicons/')?>Competitive_Analysis.webp" width="150px" alt="Competitive_Analysis" title="Competitive_Analysis">
                        <p class="services-three__text">We do analyze your competitors, evaluate their strengths & weakness and implement a winning strategy to overcome the competition across all the social media channels.</p>
                    </div>
                </div>
                <!--Services Three Single End-->
                <!--Services Three Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInDown animated" data-wow-delay="400ms" style="visibility: visible; animation-delay: 400ms; animation-name: fadeInDown;">
                    <div class="services-three__single text-center border shadow">
                        <h3 class="services-three__title"><a href="javascript:void(0)">Content Creation</a></h3>
                        <img src="<?=base_url('uploads/digitalServices/favicons/')?>Content_Creation.webp" width="150px" alt="Content_Creation" title="Content_Creation">
                        <p class="services-three__text">We create and distribute valuable, relevant and high-quality content that represents your brand to the niche audience across all social media channels.</p>
                    </div>
                </div>
                <!--Services Three Single End-->
            </div>
            <!-- 
                <p class="services-three__bottom-text">You Can Also <a href="services.html" class="all-services">See All
                    Business<span class="icon-right-arrow-11"></span></a> <a href="services.html" class="">Services</a></p>
            -->
        </div>

<div class="faq-section-three light-bg border-top pt-5 lg-pt-5 pb-15 lg-pb-8">
   
    <div class="container my-5">
        <div class="row stats-section">

            <div class="col-6 col-md-3 stat-item">
                <i class="fas fa-file-contract"></i>
                <div class="stat-number">164</div>
                <div class="stat-label">Project Completed</div>
            </div>

            <div class="col-6 col-md-3 stat-item">
                <i class="fas fa-user-friends"></i>
                <div class="stat-number">84</div>
                <div class="stat-label">Happy Clients</div>
            </div>

            <div class="col-6 col-md-3 stat-item mt-4 mt-md-0">
                <i class="fas fa-bullseye"></i>
                <div class="stat-number">106</div>
                <div class="stat-label">Sites Developed</div>
            </div>

            <div class="col-6 col-md-3 stat-item mt-4 mt-md-0">
                <i class="fas fa-user-astronaut"></i>
                <div class="stat-number">124</div>
                <div class="stat-label">Brands Developed</div>
            </div>

        </div>
    </div>
</div>

<div class="faq-section-three light-bg border-top pb-30">
    <div class="container">

        <div class="tab-content mt-20 lg-mt-40">
            <div class="tab-pane fade show active" role="tabpanel" tabindex="0">
                <div class="title-two">
                    <h2 class="text-center pt-20 fs-3">Frequently Asked Questions</h2>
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
                                What Is Social Media And Its Importance?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">We are Digitize Brand; Interactive forms of Internet-enabled technology platforms that allow audiences and businesses to post, engage and communicate interests, content, and visuals are referred to as social media. Social media can be of varied kinds, Like LinkedIn, Facebook, Instagram,
                                 and Pinterest are platforms that are highly popular and allow users to interact and engage.
                                 Social media is important because it allows you to reach people locally, regionally, nationally and even internationally.
                                 If you understand the characteristics of your target audience, you will be able to personalize your messages to resonate with that 
                                 audience more appropriately.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                aria-controls="collapseTwo">
                                What Is The Use Of Social Media?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">In business, social media is used to market products, promote brands, connect to current customers and foster new business.
                                 Social media analytics is the practice of gathering data from blogs and social media websites and analyzing that data to make business decisions.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false"
                                aria-controls="collapseThree">
                                What Includes In Social Media Marketing?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">
                                Social media marketing includes activities like posting text and image updates, videos, and other content that drives audience engagement,
                                as well as paid social media advertising. With these tips, you can begin developing your own social media marketing expert plan.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                aria-controls="collapseFour">
                               Social Media Is Exploding Everywhere. How Can I Use Social Media For My Business?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Yes, social media is exploding everywhere, and everyone we know is on one social media platform or another. 
                                The total user of a base of many social media platforms combined is in the billions. Therefore, as a digital marketing company in Pune,
                                we believe not using social media would be a waste of good marketing potential. You can use social media for your business,
                                by identifying your target audience and building your brand's personality through posts and activities.
                                But the most important value add that social media can give you is a direct mode to engage with your audience and respond to their queries,
                                needs and even feedback.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                                aria-controls="collapseFive">
                                How Can I Reach My Target Audience On Social Media?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Social media platforms carry a wealth of information in terms of users, interest, demographics, relationships, professional capacities and more.
                                 Hence it is easier to reach a certain targeted audience via Social Media advertising.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                                aria-controls="collapseFive">
                                Can I Get Leads When I Run Social Media Campaigns?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Yes, you can, The ads are targeted for visibility, engagement or leads – pick your choice of desired results and you will achieve them.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>