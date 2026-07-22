<div class="hero-banner-six pt-130 md-pt-110 position-relative">
    <div class="container position-relative">
        <div class="row justify-content-between">
            <div class="col-md-6 wow fadeInLeft">
                <div class="pt-20 pb-20">
                    <p style="margin-bottom: 0;"> <span style="color:#1360ac"> Best SEO Company  in Pune </span>– Trusted by Local Businesses for Top Rankings & Real Results</p>
                    <h1 class="hero-heading fw-bold fs-1">
                        Best SEO Company in Pune
                    </h1>
                    <p class="text-lg fs-5 text-dark ">Rank Your Website Top Of The Search Engines.</p>
                    <p class="text-lg fs-5 text-dark ">Higher Ranking, More engagement, More Traffic, More Leads, More Sales – Guaranteed</p>
                    <div class="row pt-0 mt-0">
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-6">  Keywords & Competitor Research</li>
                                        <li class="fs-6">  SEO Audit</li>
                                        <li class="fs-6">  Off-Page</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-6">On-Page</li>
                                        <li class="fs-6"> Reports</li>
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
<div class="project-details-one position-relative pb-20 mt-40" style="padding-top: 0px; padding-bottom: 0px;">
    <div class="container">
        <style>
            .service-details .details-meta .list-item li {
                padding-left: 35px !important;
                margin-bottom: 10px !important;
            }
        </style>
        <div class="row">
            <div class="col-xl-6 col-md-6">
                <div class="service-details">
                    <img src="<?=base_url('uploads/digitalServices/seo/')?>search-engine-optimization.webp" title="search-engine-optimization" alt="search-engine-optimization" style="height:auto;width:100%" class="img-fluid">
                </div>
            </div>
            <div class="col-md-6" style="display: flex;align-content: center;flex-wrap: wrap;">
                <div class="service-details">
                    <h2 class="hero-heading fw-bold pb-0 mb-1 mt-2 fs-1 text-dark text-center" style="color: #044f3b !important;">Rank Your Website Top Of The Search Engines.</h2>
                    <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">Using the Most Innovative SEO techniques with a core ROI focus Leads Generation. SEO is the process of enhancing the presence of a website in terms of ranking on prominent search engines like Google etc.</p>
                    <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">SEO increases your target customer base, and its related services help you achieve this and much more.</p>
                    <div class="details-meta">
                        <ul class="style-none list-item">
                            <li class="fs-6">  211% increase in visitors from search engines</li>
                            <li class="fs-6">  Easy Navigation</li>
                            <li class="fs-6">  224% growth in website page views</li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="project-details-one position-relative mt-20 mb-30" style="padding-top: 0px; padding-bottom: 0px;">
    <div class="container">
        
        <div class="row">
            <div class="col-xl-6 col-md-6 order-lg-2 order-md-1 order-sm-1">
                <div class="service-details">
                    <img src="<?=base_url('uploads/digitalServices/seo/')?>search_engine_optimization-min.webp" title="search_engine_optimization" alt="search_engine_optimization" style="height:auto;width:100%" class="img-fluid">
                </div>
            </div>
            <div class="col-md-6" style="display: flex;align-content: center;flex-wrap: wrap;justify-content: center;">
                <div class="service-details">
                    <h2 class="hero-heading fw-bold pb-0 mb-1 mt-2 fs-1 text-dark text-center" style="color: #044f3b !important;">The Organic SEO Agency In Pune That Provides Everything Your Website Needs And Nothing It Doesn’t</h2>
                    <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">Our aim at improving your organization’s online presence and work towards improving your site’s rankings on Google and other search engines with techniques and tactics proven by Leading SEO Service in Pune.</p>
                    <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">We focus on search engine guidelines and their data-driven strategies to make your website match with the most searched terms in your domain. To add to this, we utilize the latest SEO fundas as well.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .techStack{
        display: flex;
        flex-direction: row;
        align-items: center;
        flex-wrap: wrap;
        justify-content: center;
        align-content: center;
    }
</style>
<div class="project-details-one position-relative mt-10 pb-30" style="padding-top: 0px; padding-bottom: 0px;">
    <div class="container">
        
        <div class="row">
            <div class="col-xl-12 col-md-12">
                    <h2 class="hero-heading fw-bold pb-0 mb-4 mt-2 fs-1 text-dark text-center" style="color: #044f3b !important;">Our Tech Stack</h2>
            </div>
            <div class="col-6 col-md-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/techStack/googlekeywordplanner.webp')?>" title="googlekeywordplanner" alt="googlekeywordplanner">
                </div>
            </div>
            <div class="col-6 col-md-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/techStack/ahrefs.webp')?>" title="ahrefs" alt="ahrefs">
                </div>
            </div>
            <div class="col-6 col-md-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/techStack/moz.webp')?>" title="moz" alt="moz">
                </div>
            </div>
            <div class="col-6 col-md-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/techStack/semrush.webp')?>" title="semrush" alt="semrush">
                </div>
            </div>
            <div class="col-6 col-md-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/techStack/similarweb.webp')?>" title="similarweb" alt="similarweb">
                </div>
            </div>
            <div class="col-6 col-md-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/techStack/ubersuggest.webp')?>" title="ubersuggest" alt="ubersuggest">
                </div>
            </div>
            <div class="col-6 col-md-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/techStack/woorank.webp')?>" title="woorank" alt="woorank">
                </div>
            </div>
            <div class="col-6 col-md-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/techStack/yoast.webp')?>" title="yoast" alt="yoast">
                </div>
            </div>
        </div>
    </div>
</div>


<div class="project-details-one position-relative" style="padding-top: 0px; padding-bottom: 0px;">
    <div class="container">
        
        <div class="row">
            <h2 class="hero-heading fw-bold pb-0 mb-1 mt-2 fs-1 text-dark text-center" style="color: #044f3b !important;">Grow Your Business with Our Proven SEO Expertise</h2>
            <div class="col-xl-6 col-md-6">
                <div class="service-details">
                    <img src="<?=base_url('uploads/digitalServices/seo/')?>search_engine_optimization-min.webp" title="search_engine_optimization" alt="search_engine_optimization" style="height:auto;width:100%" class="img-fluid">
                </div>
            </div>
            <div class="col-md-6" style="display: flex;align-content: center;flex-wrap: wrap;">
                <div class="service-details">
                    <p class="fs-5 m-0 mb-1 fst-normal mt-0 text-justify text-dark"> <b> Successful Track Record</b> - We have assisted companies rank for thousands of competitive keywords on Google.</p>
                    <p class="fs-5 m-0 mb-1 fst-normal mt-0 text-justify text-dark"> <b> Data-Driven Strategy </b> - All SEO decisions are supported by analytics and performance metrics.</p>
                    <p class="fs-5 m-0 mb-1 fst-normal mt-0 text-justify text-dark"> <b> White-Hat SEO Methods </b> - 100% ethical SEO that produces long-term results without the risk of Google penalties.</p>
                    <p class="fs-5 m-0 mb-1 fst-normal mt-0 text-justify text-dark"> <b> Tailored SEO Strategies </b> - No one-size-fits-all. We develop a strategy that suits your business objectives.</p>
                    <p class="fs-5 m-0 mb-1 fst-normal mt-0 text-justify text-dark"> Ready to expand your business with SEO? Let's get you ranked on Google!</p>
                </div>
            </div>
           <!--
            <div class="col-md-12 mt-0 pt-0 techStack mb-5" >
            <button type="button" data-bs-toggle="modal" data-bs-target="#exampleModal"
                        class="btn-nineteen tran3s mt-10" style="width:auto;">Call us now or Request a Free SEO Audit!</button>
            </div>
            -->
        </div>
    </div>
</div>

 <style>
    .custom-card {
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      padding: 2rem;
      padding-bottom:7px;
      text-align: center;
    }
    .custom-card h5 {
      font-weight: bold;
    }
    .custom-card img {
      max-width: 150px;
      margin-bottom: 0rem;
    }
    .custom-card p {
        line-height: normal;
        color:black !important;
    }
    .serviceBox{
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        height: 100%;
        align-items: center;
    }
  </style>

<div class="project-details-one position-relative mt-10" style="background:#F7F9FA;padding-top: 0px; padding-bottom: 0px;">
    <div class="container pt-30">
        
        <h2 class="hero-heading fw-bold pb-0 mb-1 mt-2 fs-1 text-center">Service</h2>
        <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-center mb-3">Obtain Top Rankings For Your Desired Keywords And Generate More Quality Traffic, Inbound Leads And Multiply Your Sales.</p>
        <div class="row justify-content-center pb-50">
            <div class="col-md-6 col-lg-4 mb-30">
                <div class="custom-card bg-white serviceBox">
                    <h3 class="fw-bold fs-5">Keywords & Competitor Research</h3>
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/favicons/keyword.webp')?>" alt="keyword" />
                    <p class="mt-3 mb-0 fs-5 text-muted text-justify">
                        Our SEO Service provider selects the right search keywords by analyzing the volume, competition, and value to your business. In short, we make your customers reach you.
                    </p>
                    <p class="fs-5 text-muted text-justify">
                        We provide you with the service of business competitor Analysis & Intelligence as information about the capacity, capabilities, and strategies of present and potential competitors.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-30">
                <div class="custom-card bg-white serviceBox">
                    <h3 class="fw-bold fs-5">SEO Audit</h3>
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/favicons/SEOAudit.webp')?>" alt="SEOAudit" />
                    <p class="mt-3 mb-0 fs-5 text-justify">
                        We, as a leading Digital marketing Service in Pune our website positioning specialists, carry out a thorough search engine optimization audit on your website, competitors, and market competition. Based on this analysis, we make the Top On SEO method for your website and achieve your goal.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-30">
                <div class="custom-card bg-white serviceBox">
                    <h3 class="fw-bold fs-5">Discover</h3>
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/favicons/discover.webp')?>" alt="discover" />
                    <p class="mt-3 mb-0 fs-5 text-justify">
                        To deliver the most accurate solution, We SEO agency in Pune take the time to understand your company, your brand, and how your business works. We spend time understanding your products and services, unique selling points and your goals.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-30">
                <div class="custom-card bg-white serviceBox">
                    <h3 class="fw-bold fs-5">Off-Page</h3>
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/favicons/Off-Page.webp')?>" alt="Off-Page" />
                    <p class="mt-3 mb-4 fs-5 text-justify">
                        Our Off-Page activities include Blog Management, Quality Backlink Building, PR Submission, Forum posting, Business Profile Listings, Blog Comments, RSS Feed Submission, Search Engine Submissions, Social Bookmarking, Directory Sharing, Image Sharing, Classified Ads Posting and more than this TopOnSEO off-page.
                    </p>
                </div>
            </div>


            <div class="col-md-6 col-lg-4 mb-30">
                <div class="custom-card bg-white serviceBox">
                    <h3 class="fw-bold fs-5">On-Page</h3>
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/favicons/On-Page.webp')?>" alt="On-Page" />
                    <p class="mt-3 mb-0 fs-5 text-justify">
                        We are using a wide range of highly effective and innovative on-page optimization techniques. Our On-Page optimization includes looking at meta title tags, meta descriptions, page load, broken links and more.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-30">
                <div class="custom-card bg-white serviceBox">
                    <h3 class="fw-bold fs-5">Reports</h3>
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/favicons/reports.webp')?>" alt="reports" />
                    <p class="mt-3 mb-0 fs-5 text-justify">
                        We show our desire for data by providing you with our regular report detailing the keyword ranking, analytics, and conversions, so the performance of the SEO campaign can be tracked properly.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .card {
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        padding: 20px;
        max-width: 400px;
        width: 100%;
    }
    .logo {
        width: 150px;
        margin-bottom: 20px;
    }
    .results-heading {
        font-size: 1.5rem;
        font-weight: bold;
        color: #333;
        margin-bottom: 20px;
    }
    .metric {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }
    .metric-icon {
        color: #28a745;
        font-size: 1.5rem;
        margin-right: 10px;
    }
    .metric-percentage {
        font-size: 1.5rem;
        font-weight: bold;
        color: #333;
    }
    .metric-description {
        font-size: 0.9rem;
        color: #666;
        line-height: 20px;
    }
</style>
<div class="faq-section-three light-bg border-top pt-5 lg-pt-5 pb-15 lg-pb-8">
    <div class="container">
        <div class="row mb-5">
            <h2 class="hero-heading fw-bold text-center fs-1 mb-2 pb-4 pt-4">Result Delivered</h2>
            <div class="col-md-4">
                <div class="card">
                    <!-- Logo -->
                    <img src="https://digitizebrand.com/assets/images/brand/digital-trainee.webp" alt="Global Indian International School" class="logo d-block mx-auto" title="Global Indian International School">

                    
                    <!-- Results Section -->
                    <div class="results-heading">Results</div>
                    
                    <!-- Metric 1 -->
                    <div class="metric">
                        <span class="metric-icon">↑</span>
                        <div>
                            <div class="metric-percentage">85%</div>
                            <div class="metric-description"> <strong class="text-dark"> Ranked Keywords </strong> (Top 10)<br>Growth in Keywords ranking In The Top 10 Search Results</div>
                        </div>
                    </div>
                    
                    <!-- Metric 2 -->
                    <div class="metric">
                        <span class="metric-icon">↑</span>
                        <div>
                            <div class="metric-percentage">51%</div>
                            <div class="metric-description"> <strong class="text-dark"> Traffic Growth </strong> <br>Increase in OrganicTraffic By 51%</div>
                        </div>
                    </div>
                    
                    <!-- Metric 3 -->
                    <div class="metric">
                        <span class="metric-icon">↑</span>
                        <div>
                            <div class="metric-percentage">217%</div>
                            <div class="metric-description"><strong class="text-dark"> Appointment Booking </strong><br>Increased The No. Of Appointment booking by 217%</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <!-- Logo -->
                    <img src="https://digitizebrand.com/assets/images/brand/Speakengly.webp" alt="Global Indian International School" style="transform: scale(1.5);" class="logo d-block mx-auto" title="Global Indian International School">

                    
                    <!-- Results Section -->
                    <div class="results-heading">Results</div>
                    
                    <!-- Metric 1 -->
                    <div class="metric">
                        <span class="metric-icon">↑</span>
                        <div>
                            <div class="metric-percentage">214%</div>
                            <div class="metric-description"><strong class="text-dark"> Traffic </strong><br>Improved organic traffic for the schools’ website</div>
                        </div>
                    </div>
                    
                    <!-- Metric 2 -->
                    <div class="metric">
                        <span class="metric-icon">↑</span>
                        <div>
                            <div class="metric-percentage">82%</div>
                            <div class="metric-description"><strong class="text-dark"> Leads</strong> <br>Bolstered leads from organic channels</div>
                        </div>
                    </div>
                    
                    <!-- Metric 3 -->
                    <div class="metric">
                        <span class="metric-icon">↑</span>
                        <div>
                            <div class="metric-percentage">6108%</div>
                            <div class="metric-description"><strong class="text-dark"> Blog Traffic</strong> <br>Increased blog traffic using an event-specific keywords strategy</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <!-- Logo -->
                    <img src="https://digitizebrand.com/assets/images/brand/BizRegistro.webp" alt="Global Indian International School" style="transform: scale(1.5);" class="logo d-block mx-auto" title="Global Indian International School">


                    
                    <!-- Results Section -->
                    <div class="results-heading">Results</div>
                    
                    <!-- Metric 1 -->
                    <div class="metric">
                        <span class="metric-icon">↑</span>
                        <div>
                            <div class="metric-percentage">280%</div>
                            <div class="metric-description"><strong class="text-dark"> Traffic </strong> <br> Improved organic traffic by 280% for Bajaj Finserv's gold loan offering. </div>
                        </div>
                    </div>
                    
                    <!-- Metric 2 -->
                    <div class="metric">
                        <span class="metric-icon">↑</span>
                        <div>
                            <div class="metric-percentage">3.8X</div>
                            <div class="metric-description"> <strong class="text-dark"> 3.8X Growth </strong> <br>3.8x growth in overall website traffic.</div>
                        </div>
                    </div>
                    
                    <!-- Metric 3 -->
                    <div class="metric">
                        <span class="metric-icon">↑</span>
                        <div>
                            <div class="metric-percentage">70%</div>
                            <div class="metric-description"><strong class="text-dark"> 70% Growth </strong> <br>70% organic growth in leads.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="faq-section-three light-bg border-top pb-30">
    <div class="container">

        <div class="tab-content mt-20 lg-mt-40">
            <div class="tab-pane fade show active" role="tabpanel" tabindex="0">
                <div class="title-two">
                    <h2 class="text-center pt-20 fs-3">SEO Services FAQs</h2>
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
                                Why is SEO important for my business?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">SEO helps improve your online visibility, drives organic traffic, builds trust with your audience, and increases conversions. Without SEO, your competitors could easily outrank you on search engines.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                aria-controls="collapseTwo">
                                How long does it take to see SEO results?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">SEO is a long-term strategy. Typically, you may start seeing noticeable improvements in 3 to 6 months, depending on your industry, competition, and how optimized your site is currently.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false"
                                aria-controls="collapseThree">
                                Will you guarantee a #1 ranking on Google?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">No ethical SEO agency can guarantee a #1 ranking, but we do guarantee to use proven, white-hat strategies to help you achieve significant, sustainable ranking improvements.</p>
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
                                How do you track SEO performance?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">We provide detailed reports on keyword rankings, organic traffic growth, backlink profiles, and conversion metrics using tools like Google Analytics, Google Search Console, and premium SEO platforms.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>