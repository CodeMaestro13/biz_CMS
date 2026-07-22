<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<div class="hero-banner-six pt-130 md-pt-110 position-relative">
    <div class="container position-relative">
        <div class="row justify-content-between">
            <div class="col-md-6 wow fadeInLeft">
                <div class="pt-20 pb-20">
                    <p style="margin-bottom: 0;"> <span style="color:#1360ac"> Best Web Design Company in Pune </span> – Trusted by Businesses for Stunning Websites & Real Online Growth</p>
                    <h1 class="hero-heading fw-bold fs-1">
                        Best Web Design Company in Pune
                    </h1>
                    <p class="text-lg fs-5 text-dark">Create High-Impact Websites For Your Business</p>
                    <p class="text-lg fs-5 text-dark">
                        Take Your Business Website Further With High Ranking / Impact
                    </p>
                    <div class="row pt-0 mt-0">
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-6">   Responsive Design</li>
                                        <li class="fs-6">   Excellent UI-UX Design</li>
                                        <li class="fs-6">   Transparent Progress</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-6">Unique Content</li>
                                        <li class="fs-6"> Fast Page Speed</li>
                                        <li class="fs-6"> SEO Ready</li>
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
                                                                    <?=$opt['servicesTblId']==17 ? 'checked' : '' ?>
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
                                            <input type="checkbox" name="service[]" <?=$opt['servicesTblId']==17 ? 'checked' : '' ?> class="servicess" value="<?=$opt['servicesTblId']?>">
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
                    <img src="<?=base_url('uploads/digitalServices/seo/')?>web_development_.webp" title="web_development" alt="web_development" style="height:auto;width:100%" class="img-fluid">
                </div>
            </div>
            <div class="col-md-6" style="display: flex;align-content: center;flex-wrap: wrap;">
                <div class="service-details">
                    <h2 class="hero-heading fw-bold pb-0 mb-1 mt-2 fs-1 text-dark text-center" style="color: #044f3b !important;">Business Websites Built to Rank, Convert and Grow Revenue</h2>
                    <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">Engage your visitors with creative visual designs that deliver your message correctly & build specific data, which is crucial to giving your customers the best possible experience.</p>
                    <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">The best Web Development Company in Pune provides the best features for your business website.</p>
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
                    <img src="<?=base_url('uploads/digitalServices/seo/')?>email_marketing2.webp" title="email_marketing" alt="email_marketing" style="height:auto;width:100%" class="img-fluid">
                </div>
            </div>
            <div class="col-md-6" style="display: flex;align-content: center;flex-wrap: wrap;justify-content: center;">
                <div class="service-details">
                    <h2 class="hero-heading fw-bold pb-0 mb-1 mt-2 fs-1 text-dark text-center" style="color: #044f3b !important;">Build a Website That Ranks High and Grows Your Business Fast</h2>
                    <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">When it comes to optimizing your content, keywords and key phrases are the key components of your online success. Our experienced designers & developers are creative, capable, and super-friendly!</p>
                    <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">We are a leading Website Design & Development Company in Pune that brings in all their expertise to build a multi-platform compatible website.</p>
                    <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">You have many technology options to choose from these. We can also advise you as to what would suit you the best, based on the type of your business.</p>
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
        
        <div class="row d-flex justify-content-center">
            
            <div class="col-xl-12 col-md-12">
                    <h2 class="hero-heading fw-bold pb-0 mb-4 mt-2 fs-1 text-dark text-center" style="color: #044f3b !important;">Our Tech Stack</h2>
            </div>
            
            <div class="col-6 col-md-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid p-3" src="<?=base_url('uploads/digitalServices/techStack/html.webp')?>" title="html" alt="html">
                </div>
            </div>
            
            <div class="col-6 col-md-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid p-3" src="<?=base_url('uploads/digitalServices/techStack/css.webp')?>" title="css" alt="css">
                </div>
            </div>
            
            <div class="col-6 col-md-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid p-3" src="<?=base_url('uploads/digitalServices/techStack/bootstrap.webp')?>" title="bootstrap" alt="bootstrap">
                </div>
            </div>
            
            <div class="col-6 col-md-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid p-3" src="<?=base_url('uploads/digitalServices/techStack/JavaScript.webp')?>" title="JavaScript" alt="JavaScript">
                </div>
            </div>

            <div class="col-6 col-md-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid p-3" src="<?=base_url('uploads/digitalServices/techStack/jquery.webp')?>" title="jquery" alt="jquery">
                </div>
            </div>
            
            <div class="col-6 col-md-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid p-3" src="<?=base_url('uploads/digitalServices/techStack/angular.webp')?>" title="angular" alt="angular">
                </div>
            </div>

            <div class="col-6 col-md-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid p-3" src="<?=base_url('uploads/digitalServices/techStack/wordpress.webp')?>" title="wordpress" alt="wordpress">
                </div>
            </div>
            
            <div class="col-6 col-md-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid p-3" src="<?=base_url('uploads/digitalServices/techStack/api.webp')?>" title="api" alt="api">
                </div>
            </div>
            
            <div class="col-6 col-md-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid p-3" src="<?=base_url('uploads/digitalServices/techStack/php.webp')?>" title="php" alt="php">
                </div>
            </div>

            <div class="col-6 col-md-3 mb-2">
                <div class="border shadow techStack">
                    <img class="img-fluid p-3" src="<?=base_url('uploads/digitalServices/techStack/codeigniter.webp')?>" title="codeigniter" alt="codeigniter">
                </div>
            </div>      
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
        <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-center mb-3">Here Are Some Of The Most Prominent Features That You Can Get From Our Website Development Company In Pune.</p>
        <div class="row justify-content-center pb-50">
            <div class="col-md-6 col-lg-4 mb-30">
                <div class="custom-card bg-white serviceBox">
                    <h3 class="fw-bold fs-5">Domain And Hosting Services</h3>
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/favicons/domainhosting_services.webp')?>" alt="domainhosting_services" title="domainhosting_services" />
                    <p class="mt-3 mb-0 fs-5 text-muted text-justify">
                        We provide the best Domain Hosting Service in Pune so you can rest assured of the site.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-30">
                <div class="custom-card bg-white serviceBox">
                    <h3 class="fw-bold fs-5">Unique Content</h3>
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/favicons/Unique_Content.webp')?>" alt="Unique_Content" title="Unique_Content" />
                    <p class="mt-3 mb-0 fs-5 text-justify">
                        Being found on Google fast is half the battle. We provide you a comprehensive copywriting guideline to ensure your text is optimized.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-30">
                <div class="custom-card bg-white serviceBox">
                    <h3 class="fw-bold fs-5">Mobile Friendliness</h3>
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/favicons/Mobilefriendliness.webp')?>" alt="Mobilefriendliness" title="Mobilefriendliness" />
                    <p class="mt-3 mb-0 fs-5 text-justify">
                        All sites built to work on mobile. So your content will look great, and your brand will be represented consistently on Mobile.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-30">
                <div class="custom-card bg-white serviceBox">
                    <h3 class="fw-bold fs-5">Fast Page Speed</h3>
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/favicons/Fastpage_speed.webp')?>" alt="Fastpage_speed" title="Fastpage_speed" />
                    <p class="mt-3 mb-4 fs-5 text-justify">
                        We do everything to make your website faster, from minifying code to optimizing your images and everything in between.
                    </p>
                </div>
            </div>


            <div class="col-md-6 col-lg-4 mb-30">
                <div class="custom-card bg-white serviceBox">
                    <h3 class="fw-bold fs-5">SEO Ready</h3>
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/favicons/SEO_ready.webp')?>" alt="SEO_ready" title="SEO_ready" />
                    <p class="mt-3 mb-0 fs-5 text-justify">
                        As we SEO company in the Pune, delivers SEO friendly sites, including title, meta, heading tags, and image alternate text.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-30">
                <div class="custom-card bg-white serviceBox">
                    <h3 class="fw-bold fs-5">Monthly Reports</h3>
                    <img class="img-fluid" src="<?=base_url('uploads/digitalServices/favicons/MonthlyReports.webp')?>" alt="MonthlyReports" title="MonthlyReports" />
                    <p class="mt-3 mb-0 fs-5 text-justify">
                        We provide you with a monthly summary report. That gives a detailed understanding of your website’s performance.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .card {
        border-radius: 10px;
        box-shadow: 1px 4px 8px rgba(0, 0, 0, 0.1);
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
   <!-- Section -->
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


<style>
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
                                Why Do We Choose DigitizaBrand For Web Designing?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">We are Digitize Brand; a creative team of individuals who are focused on providing the best website designing company in Pune are innovative services to those in demand. With an experience of above 8+ years in this industry, you can rest assured that your website is in safe hands.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                aria-controls="collapseTwo">
                                What Is Web Development?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Web development is the work involved in developing a website for the Internet or an intranet. Web development can range from developing a simple single static page of plain text to complex web-based internet applications, electronic businesses, and social network services.
                                <br/>
                                Our team will be glad to work out a detailed plan on the features and functions to suit your organization.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false"
                                aria-controls="collapseThree">
                                How Much Will It Cost To Make A Website?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The cost of a website varies depending on the site you require. Pricing might vary as per specific requirements like the customized or template-based design. You can request a quote by sending an email to contact@digitizebrand.com with your needs. We provide affordable website designing company in Pune.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                aria-controls="collapseFour">
                                Which Technology Did You Use For Website Development?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The technology used by us entirely depends on your requirements. We work on multiple technologies like Wordpress, HTML, CSS, Javascript, Python, Bootstrap, jQuery, MySQL, SQL Server, API, etc. If you are looking to launch as an online shop, as we Ecommerce development company in Pune, we will use the e-commerce platform.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                                aria-controls="collapseFive">
                                What Is The Process Of Designing A New Website?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">We will start discussing with you to reach a design that you like. you can provide us essential content, or we can write unique plagiarism-free content, and we start developing a website for you. We have a subscription to leading stock photo repositories. How involved you get in the selection of images and choice of design is entirely up to you.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>