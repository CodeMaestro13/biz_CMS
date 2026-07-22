<div class="hero-banner-six pt-130 md-pt-110 position-relative">
    <div class="container position-relative">
        <div class="row justify-content-between">
            <div class="col-md-6 wow fadeInLeft">
                <div class="pt-20 pb-20">
                    <p style="margin-bottom: 0;"> <span style="color:#1360ac"> Maharashtra's No. 1 </span> Trusted Partner for Business Licensing & Digital Marketing Services</p>
                    <h1 class="hero-heading fw-bold fs-1">
                        Best Digital Marketing Company in Pune
                    </h1>
                    <p class="text-lg lg-pt-30 pb-10 lg-pb-5 fs-5 text-dark ">360° Digital Marketing Solutions for Your Business Growth</p>
                    <p class="text-lg lg-pt-30 pb-10 lg-pb-5 fs-5 text-dark ">More engagement, More Traffic, More Leads, More Sales Guaranteed</p>
                    <div class="row pt-0 mt-0">
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-6"> Proven Track Record</li>
                                        <li class="fs-6"> Data-Driven Strategies</li>
                                        <li class="fs-6"> Expertise in Multiple Channels</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-6">Transparent Reporting</li>
                                        <li class="fs-6"> Customized Marketing Plans</li>
                                        <li class="fs-6"> Cost-Effective Solutions</li>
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
                                                                    <?=$opt['servicesTblId']==13 ? 'checked' : '' ?>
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
                                            <input type="checkbox" name="service[]" <?=$opt['servicesTblId']==13 ? 'checked' : '' ?> class="servicess" value="<?=$opt['servicesTblId']?>">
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
<div class="project-details-one position-relative pb-20 mt-40" style="background-color: #C5C0E0; padding-top: 0px; padding-bottom: 0px;">
    <div class="container">
        
        <div class="row">
            <div class="col-xl-6 col-md-6">
                <div class="service-details">
                    <img src="<?=base_url('uploads/digitalServices/digitalMarketing/')?>digital-marketing.webp" title="digital-marketing" alt="digital-marketing" style="height:auto;width:100%" class="img-fluid">
                </div>
            </div>
            <div class="col-md-6" style="display: flex;align-content: center;flex-wrap: wrap;">
                <div class="service-details">
                    <h2 class="hero-heading fw-bold pb-0 mb-1 mt-2 fs-1 text-dark text-center" style="color: #044f3b !important;">Digital Marketing</h2>
                    <h3 class="text-center hero-heading fs-2">The Future of Your Brand Starts Here</h3>
                    <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">Imagine your brand being seen by thousands of potential customers every day. Our digital marketing strategies ensure you reach the right people at the right time with the right message. We combine creativity with data-driven insights to craft campaigns that increase brand awareness, drive traffic, and boost conversions. Whether it’s content marketing, email marketing, PPC, or influencer collaborations, we tailor our approach to your business goals—so your brand doesn’t just exist online; it thrives.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="project-details-one position-relative" style="background-color: #BA9DE0; padding-top: 0px; padding-bottom: 0px;">
    <div class="container">
        
        <div class="row">
            <div class="col-xl-6 col-md-6 order-lg-2 order-md-1 order-sm-1">
                <div class="service-details">
                    <img src="<?=base_url('uploads/digitalServices/digitalMarketing/')?>performance-marketing.webp" title="performance-marketing" alt="performance-marketing" style="height:auto;width:100%" class="img-fluid">
                </div>
            </div>
            <div class="col-md-6" style="display: flex;align-content: center;flex-wrap: wrap;justify-content: center;">
                <div class="service-details">
                    <h2 class="hero-heading fw-bold pb-0 mb-1 mt-2 fs-1 text-dark text-center" style="color: #044f3b !important;">Performance Marketing</h2>
                    <h3 class="text-center hero-heading fs-2">More Leads, More Sales, More Success</h3>
                    <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">We take the guesswork out of marketing. With data-driven strategies, targeted ads, and conversion-focused tactics, we ensure your business grows efficiently while you only pay for results. Our expertise in PPC and retargeting ensures that your ad spend is optimized for the highest return. From identifying the right audience to refining ad creatives and optimizing landing pages, we handle every aspect to make sure you’re getting the best bang for your buck.</p>
                </div>
                <button data-bs-toggle="modal" onclick="window.location = '<?=base_url('performance-marketing-services/')?>'" style="border:3px solid;" class="btn-nineteen tran3s mt-10">know More</button>
            </div>
        </div>
    </div>
</div>

<div class="project-details-one position-relative" style="background-color: #FFD4EE; padding-top: 0px; padding-bottom: 0px;">
    <div class="container">
        
        <div class="row">
            <div class="col-xl-6 col-md-6">
                <div class="service-details">
                    <img src="<?=base_url('uploads/digitalServices/digitalMarketing/')?>seo.webp" title="seo service" alt="seo service" style="height:auto;width:100%" class="img-fluid">
                </div>
            </div>
            <div class="col-md-6" style="display: flex;align-content: center;flex-wrap: wrap;justify-content: center;">
                <div class="service-details">
                    <h2 class="hero-heading fw-bold pb-0 mb-1 mt-2 fs-1 text-dark text-center" style="color: #044f3b !important;">SEO</h2>
                    <h3 class="text-center hero-heading fs-2">Dominate Search Results & Stay Ahead</h3>
                    <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">Google’s first page isn’t just a dream—it’s a goal we help you achieve. Our SEO strategies increase your online presence, helping you stay ahead of competitors and attract more organic traffic. We focus on keyword research, technical SEO, on-page and off-page optimizations, and high-quality content that search engines love. Whether you’re a startup or an established brand, our customized SEO solutions help you build long-term visibility and sustainable growth.</p>
                </div>
                <button data-bs-toggle="modal" onclick="window.location = '<?=base_url('seo-services-in-pune/')?>'" style="border:3px solid;" class="btn-nineteen tran3s mt-10">know More</button>
            </div>
        </div>
    </div>
</div>


<div class="project-details-one position-relative" style="background-color: #0fafff; padding-top: 0px; padding-bottom: 0px;">
    <div class="container">
        
        <div class="row">
            <div class="col-xl-6 col-md-6 order-lg-2 order-md-1 order-sm-1">
                <div class="service-details">
                    <img src="<?=base_url('uploads/digitalServices/digitalMarketing/')?>social-media-marketing.webp" title="social-media-marketing" alt="social-media-marketing" style="height:auto;width:100%" class="img-fluid">
                </div>
            </div>
            <div class="col-md-6" style="display: flex;align-content: center;flex-wrap: wrap;">
                <div class="service-details">
                    <h2 class="hero-heading fw-bold pb-0 mb-1 mt-2 fs-1 text-dark text-center" style="color: #044f3b !important;">Social Media Marketing</h2>
                    <h3 class="text-center hero-heading fs-2">Your Brand, Your Story, Amplified</h3>
                    <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">Social media isn’t just about likes—it’s about connections. We create content that resonates, campaigns that engage, and strategies that turn your audience into brand advocates. From Instagram Reels to LinkedIn thought leadership posts, we tailor content for each platform to maximize impact. Our team tracks trends, analyzes performance metrics, and refines strategies to ensure your brand remains relevant and engaging. Let’s transform your social media presence into a powerful growth engine.</p>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="project-details-one position-relative" style="background-color: #5C4084; padding-top: 0px; padding-bottom: 0px;">
    <div class="container">
        
        <div class="row">
            <div class="col-xl-6 col-md-6">
                <div class="service-details">
                    <img src="<?=base_url('uploads/digitalServices/digitalMarketing/')?>web-design-and-development.webp" title="web-design-and-development" alt="web-design-and-development" style="height:auto;width:100%" class="img-fluid">
                </div>
            </div>
            <div class="col-md-6" style="display: flex;align-content: center;flex-wrap: wrap;">
                <div class="service-details">
                    <h2 class="hero-heading fw-bold pb-0 mb-1 mt-2 fs-1 text-white text-center">Web Design & Development</h2>
                    <h3 class="text-center fs-2 hero-heading text-white">Websites That Speak, Sell, and Succeed</h3>
                    <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-white">A great website isn’t just about aesthetics—it’s about functionality, user experience, and performance. We craft stunning websites that tell your brand’s story while driving sales and engagement. Our designs are mobile-friendly, SEO-optimized, and built to convert visitors into customers. Whether you need an eCommerce platform, a sleek corporate site, or a high-performance landing page, we ensure that your digital presence stands out. From UI/UX design to website maintenance, we provide end-to-end solutions that keep your site running smoothly.</p>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="faq-section-three light-bg border-top pt-5 lg-pt-5 pb-15 lg-pb-8">
    <div class="container">
        <div class="tab-content mt-20 lg-mt-40">
            <div class="tab-pane fade show active" role="tabpanel" tabindex="0">
                <div class="title-two">
                    <h2 class="text-center pt-20 fs-3">Digital Marketing FAQ's</h2>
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
                               Why do I need digital marketing for my business?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Digital marketing helps increase brand awareness, drive traffic, generate leads, and boost sales by reaching the right audience at the right time.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                aria-controls="collapseTwo">
                               What makes your agency different from others?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">We focus on data-driven strategies, personalized marketing solutions, and measurable results to ensure maximum ROI for our clients.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false"
                                aria-controls="collapseThree">
                               Do you offer package deals or custom services?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">We offer both! You can choose from our pre-designed packages or request a custom marketing plan based on your specific needs.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                aria-controls="collapseFour">
                                How do I know which service is right for me?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">If you're unsure, we’ll assess your business needs and recommend the best combination of services during a consultation.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                                aria-controls="collapseFive">
                                Can I make changes to my marketing plan once it starts?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Absolutely! Digital marketing is flexible, and we regularly optimize strategies based on performance data and your business needs.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>