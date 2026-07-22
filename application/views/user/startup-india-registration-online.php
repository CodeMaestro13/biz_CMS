<div class="hero-banner-six pt-130 md-pt-110 position-relative">
    <div class="container position-relative">
        <div class="row justify-content-between">
            <div class="col-md-6 wow fadeInLeft">
                <div class="pt-20 pb-20">
                    <p style="margin-bottom: 0;"> <span style="color:#1360ac"> Maharashtra's No. 1 </span> Trusted Business License Provider</p>
                    <h1 class="hero-heading fw-bold fs-1">
                        Startup India Registration
                    </h1>
                    <p class="text-lg lg-pt-30 pb-10 lg-pb-5 fs-5 text-dark ">Apply for Startup India Registration online with BizRegistro and unlock government benefits for your innovative business.</p>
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
                                        <li class="fs-6">50,000+ Licenses Delivered with Frame</li>
                                        <li class="fs-6">Affordable Price</li>
                                        <li class="fs-6">100% Digitalised</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-6">Dedicated Account Manager</li>
                                        <li class="fs-6">All Types of Services</li>
                                        <li class="fs-6">No More time taking Paperwork</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap">
                        <a href="<?=base_url('contact-us/')?>" class="btn-eighteen tran3s me-4 mt-10"
                            title="Contact Us">Contact Us</a>
                        <button type="button" data-bs-toggle="modal" data-bs-target="#exampleModal"
                            class="btn-nineteen tran3s mt-10">Let's Get Started</button>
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
                                                    <div class="title"> <b>Register Your Startup Today</b></div>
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
                                                        $optio = $this->db->select('*')->from('services_tbl')->where('status',1)->where('webShow',1)->get()->result_array();
                                                    ?>
                                                    <ul class="dropdown-menu w-100" id="serviceList1">
                                                        <?php foreach($optio as $opt){?>
                                                        <li>
                                                            <label class="dropdown-item">
                                                                <input type="checkbox" name="service[]"
                                                                    <?=$opt['servicesTblId']==1 ? 'checked' : '' ?>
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
                                <div class="title"> <b>Register Your Startup Today</b></div>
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
                                    $optio = $this->db->select('*')->from('services_tbl')->where('status',1)->where('webShow',1)->get()->result_array();
                                ?>
                                <ul class="dropdown-menu w-100" id="serviceList">
                                    <?php foreach($optio as $opt){?>
                                    <li>
                                        <label class="dropdown-item">
                                            <input type="checkbox" name="service[]" <?=$opt['servicesTblId']==1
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
                <div class="service-details">
                    <iframe 
                        width="100%" 
                        height="315" 
                        src="https://www.youtube.com/embed/ruwXw2Wx3Ak?si=xLS_vmDo_SDnTRtG " 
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
                    <h2 class="hero-heading fw-bold pb-0 mb-1 mt-2 fs-1 text-dark text-center">Startup India Registration</h2>
                </div>
                <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">Startup India Registration is an initiative introduced by the Department for Promotion of Industry and Internal Trade (DPIIT) to encourage innovation and support emerging businesses across India. Under this scheme, eligible startups can receive official recognition, unlocking valuable benefits and opportunities for growth.</p>
            </div>
        </div>
        <p class="fs-5 m-0 mb-1 fst-normal text-justify text-dark">At Bizregistro, we make Startup India Registration straightforward and hassle-free. Our expert team helps startups secure DPIIT recognition quickly and correctly, guiding you through every step of the application process.</p>
        <p class="fs-5 m-0 mb-1 fst-normal text-justify text-dark">Startup India Registration (formerly known as DIPP registration) is a government recognition given to innovative business entities incorporated in India. Only companies structured as Private Limited Company, Limited Liability Partnership (LLP), or Registered Partnership Firm are eligible to apply. These entities must demonstrate innovation, scalability, and the potential to create wealth or employment. <span id="Essential_Licenses"></span> </p>
    </div>
</div>
<div class="service-details mt-10 lg-mt-80 mb-20 lg-mb-40">
    <div class="container">
        <div class="row">
            <div class="col-xxl-9 col-lg-8 order-lg-last">
                <div class="details-meta ps-xxl-5 ps-xl-3">
                    <h2 class="fs-3 mb-0">Why Choose Bizregistro for Your Startup India Registration?</h2>
                    <p class="fw-bold fs-5 text-dark mb-5 text-justify">At Bizregistro, we go beyond simple form filing — we provide end-to-end support to ensure a smooth registration experience. Our services include:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 fw-normal text-dark mb-2">Dedicated startup specialists to assist you at every step</li>
                                <li class="fs-5 fw-normal text-dark mb-2">Preparation and submission of the DPIIT application</li>
                                <li class="fs-5 fw-normal text-dark mb-2">Drafting a compelling innovation summary to strengthen your case</li>
                                <li class="fs-5 fw-normal text-dark mb-2">Creation of your Startup India portal login</li>
                                <li id="Advantages_of_prop" class="fs-5 fw-normal text-dark mb-2">Expert help in responding to any government queries</li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0 mt-10">Benefits of Startup India Registration</h2>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark"> Tax Exemptions:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify">Recognised startups can apply for income tax exemptions under Section 80 IAC of the Income Tax Act for up to three years within the first ten years of incorporation.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Angel Tax Relief:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify">Funds raised through angel investments are tax-exempt provided the post-investment total paid-up capital doesn't exceed ₹25 crore.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Intellectual Property Benefits:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify">Startups can claim rebates on government fees when filing for trademarks and patents — significantly lowering the cost of protecting innovation.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Self-Certification Compliance:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify">Recognised startups can self-certify compliance under certain Labour and Environmental laws for up to five years.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Government Tenders & Marketplace Access:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify">Startups are exempt from Earnest Money Deposit (EMD) requirements and can participate in government tenders. They can also register on Government e-Marketplace (GeM) to sell products or services.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h3 class="fs-4 mb-0 mt-10">Funding Support & Faster Exit</h3>
                    <p class="text-justify fw-normal text-dark mb-5 pb-5 fs-5">Under initiatives like the Fund of Funds for Startups, recognised startups can raise capital more easily. Startups eligible for fast-track winding-up under the Insolvency and Bankruptcy Code (IBC) can simplify exit procedures if needed.</p>
                    <h3 class="fs-4 mb-0 mt-0">Documents Required for DPIIT Recognition</h3>
                    <p class=" fs-5 text-dark mb-5 text-justify">To apply for Startup India Registration with Bizregistro, you need to submit the following key documents:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mb-2 text-justify">Certificate of Incorporation / Registration Certificate</li>
                                <li class="fs-5 text-dark mb-2 text-justify">PAN Card of the Entity</li>
                                <li class="fs-5 text-dark mb-2 text-justify">Statutory Documents (MOA/AOA or Partnership Deed)</li>
                                <li class="fs-5 text-dark mb-2 text-justify">List of Directors / Partners with Contact Details</li>
                                <li class="fs-5 text-dark mb-2 text-justify">Social Links & Website URL</li>
                                <li class="fs-5 text-dark mb-2 text-justify">Investment Details (if funds received)</li>
                                <li class="fs-5 text-dark mb-2 text-justify">IPR Information</li>
                                <li class="fs-5 text-dark mb-2 text-justify">Awards or Recognition Certificates</li>
                                <li class="fs-5 text-dark mb-2 text-justify">Financial Statements / ITR (if applicable)</li>
                            </ul>
                        </div>
                    </div>
                    <h3 class="fs-4 mb-0 mt-20 text-justify">Eligibility Criteria</h3>
                    <p class="text-justify fw-normal mb-5 pb-5 fs-5 text-dark">Before applying, ensure your startup meets the key eligibility standards. Your business must be a Private Limited Company, LLP, or Registered Partnership Firm. Annual turnover must not have exceeded ₹100 crore in any financial year. Your entity must be innovative, working on new or improved products/services. The startup should not be more than 10 years old. Bizregistro helps ensure that your business qualifies before starting the application.</p>
                    <h3 class="fs-4 mb-0 mt-20 text-justify">How Bizregistro Helps You Through the Process</h3>
                    <p class="fs-5 text-dark mb-5 text-justify">Our comprehensive Startup India Registration process involves:</p>
                   <div class="list-group">
                        <div class="list-group-item text-dark text-justify fs-5"><strong>Step 1. Quick Questionnaire:</strong> Fill a short form with basic details and upload your documents.</div>
                        <div class="list-group-item text-dark text-justify fs-5"><strong>Step 2. Expert Assistance:</strong> A dedicated specialist will review your information, prepare your application, and submit it through the official Startup India portal.</div>
                        <div class="list-group-item text-dark text-justify fs-5"><strong>Step 3. Recognition Certificate:</strong> Once the government processes your application, you receive your official DPIIT recognition number — opening the door to all associated benefits.</div>
                    </div>
                    <h3 class="fs-4 mb-0 mt-20 text-justify">Timelines for Startup India Registration</h3>
                    <p class="text-justify fw-normal text-dark mb-5 pb-5 fs-5">With BizRegistro, Startup India Registration can typically be completed within 15-20 working days in India. However, registration deadlines will differ <span id="Proprietorship_Business_Activities"></span> from instance to instance based on government processing schedules and query responses.</p>
                    <h2 class="fs-3 mb-0 mt-10">Startup India Business Activities</h2>
                    <p class="text-justify fw-normal mb-5 pb-5 fs-5">Any kind of innovative economic activity that an Indian entity can engage in, across the majority of sectors and industries, can be carried out by a registered startup. Nonetheless, specific approval is needed for particular activities, such as those in banking, insurance, financial services, lending, defense, and telecommunication. In these situations, it becomes mandatory for a corporation to secure a number of government approvals. <span id="Compliances_for_Proprietorship"></span> Therefore, startup business structures are most effective for innovative and scalable commercial operations.</p>
                    <h2 class="fs-3 mb-0 mt-10">Compliances for Registered Startups</h2>
                    <p class="fs-5 text-dark mb-5 text-justify">Some of the regulations that apply to a registered startup are as follows:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder"> Income Tax Return Filing:</span>
                                    <p class="text-justify fw-normal mb-1">A startup's business must use appropriate forms to file their income tax returns and claim exemptions under Section 80 IAC.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder">GST Return Filing: </span>
                                    <p class="text-justify fw-normal mb-1">In accordance with the plan under which the firm is established, a startup that has opted for GST registration is required to file a GST return on a monthly and quarterly basis.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder">Self-Certification: </span>
                                    <p class="text-justify fw-normal mb-1">Recognised startups can self-certify compliance under certain Labour and Environmental laws for up to five years, reducing regulatory burden.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder">Annual Compliance:</span>
                                    <p class="text-justify fw-normal mb-1">Startups must maintain proper books of accounts and comply with statutory requirements as per their entity structure (Pvt Ltd, LLP, or Partnership).</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <p class="fs-5 text-dark mb-5 text-justify fw-normal" id="Documents_Required_For_Proprietorship">In addition to the above, various other compliance requirements maybe applicable to the startup based on industry and location.</p>
                    <h2 class="fs-3 mb-0 mt-10">Documents Required For Startup India Registration</h2>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mt-2 mb-2">Certificate of Incorporation / Registration Certificate</li>
                                <li class="fs-5 text-dark mb-2">PAN Card of the Entity</li>
                                <li class="fs-5 text-dark mb-2">Statutory Documents (MOA/AOA or Partnership Deed)</li>
                                <li class="fs-5 text-dark mb-2"> <span id="Proprietorship_FAQ"></span> List of Directors / Partners with Contact Details</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-3 col-lg-4 order-lg-first">
                <aside class="md-mt-40">
                    <div class="service-nav-item">
                        <ul class="style-none">
                            <li><a href="#Essential_Licenses" class="d-flex align-items-center w-100 active"
                                    title="Why Choose Bizregistro">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_72.svg"
                                        alt="Why Choose Bizregistro"
                                        title="Why Choose Bizregistro" class="lazy-img">
                                    <span class="text-justify">Why Choose Bizregistro</span>
                                </a></li>
                            <li><a href="#Advantages_of_prop" class="d-flex align-items-center w-100 active"
                                    title="Benefits of Startup India Registration">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_73.svg"
                                        alt="Benefits of Startup India Registration" title="Benefits of Startup India Registration"
                                        class="lazy-img">
                                    <span class="text-justify">Benefits of Registration</span>
                                </a></li>
                            <li><a href="#Proprietorship_Business_Activities"
                                    class="d-flex align-items-center w-100 active"
                                    title="Startup India Business Activities">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_74.svg"
                                        alt="Startup India Business Activities"
                                        title="Startup India Business Activities" class="lazy-img">
                                    <span class="text-justify">Startup Business Activities</span>
                                </a></li>
                            <li><a href="#Compliances_for_Proprietorship" class="d-flex align-items-center w-100 active"
                                    title="Compliances for Registered Startups">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_75.svg"
                                        alt="Compliances for Registered Startups" title="Compliances for Registered Startups"
                                        class="lazy-img">
                                    <span class="text-justify">Compliances for Startups</span>
                                </a></li>
                            <li><a href="#Documents_Required_For_Proprietorship"
                                    class="d-flex align-items-center w-100 active"
                                    title="Documents Required For Startup India Registration">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_77.svg"
                                        alt="Documents Required For Startup India Registration"
                                        title="Documents Required For Startup India Registration" class="lazy-img">
                                    <span class="text-justify">Documents Required</span>
                                </a></li>
                            <li><a href="#Proprietorship_FAQ" class="d-flex align-items-center w-100 active"
                                    title="Startup India FAQ's">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Startup India FAQ's" title="Startup India FAQ's" class="lazy-img">
                                    <span class="text-justify">Startup India FAQ's</span>
                                </a></li>
                        </ul>
                    </div>
                    <div class="contact-banner text-center mt-40 lg-mt-20">
                        <h3 class="mb-20">Any Questions? Let's talk</h3>
                        <a href="tel:+919766090315" class="tran3s fw-500" title="Let's Talk">Let's Talk</a>
                    </div>
                    <div class="position-relative row border shadow-lg p-3 mb-5 ml-20 mr-20 mt-20 bg-body rounded">
                        <form action="<?=base_url()?>Datasave" method="post" enctype="multipart/form-data"
                            onsubmit="return validateForm2()">
                            <div clsas="row">
                                <div class="col-md-12 d-flex justify-content-center mb-3">
                                    <div class="title"> <b>Start Startup Registration</b></div>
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
<div class="faq-section-three light-bg border-top pt-5 lg-pt-5 pb-15 lg-pb-8">
    <div class="container">
        <div class="tab-content mt-20 lg-mt-40">
            <div class="tab-pane fade show active" role="tabpanel" tabindex="0">
                <div class="title-two">
                    <h2 class="text-center pt-20 fs-3">Startup India FAQ's</h2>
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
                                What is a Startup India Recognition?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Startup India Recognition is an official certification from DPIIT that allows startups to access special benefits under the government's Startup India initiative.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                aria-controls="collapseTwo">
                                Who is eligible to apply for Startup India Registration?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Only businesses registered as a Private Limited Company, LLP, or Registered Partnership Firm can apply for DPIIT recognition.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false"
                                aria-controls="collapseThree">
                                Can any eligible entity apply for Startup India Registration?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Yes — as long as the business demonstrates innovation, is within 10 years of incorporation, and hasn't exceeded ₹100 crore in turnover.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                aria-controls="collapseFour">
                                What is DPIIT?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">DPIIT stands for Department for Promotion of Industry and Internal Trade — the government body responsible for Startup India recognition.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                                aria-controls="collapseFive">
                                Is a One Person Company (OPC) eligible?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Yes — an OPC can be recognised as a startup if it meets the necessary conditions.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false"
                                aria-controls="collapseSix">
                                My entity was formed by converting a firm to an LLP. Is it eligible?
                            </button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">No — entities formed solely through splitting up or restructuring existing businesses are not eligible for Startup India Registration.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false"
                                aria-controls="collapseSeven">
                                Is logging into the Startup India portal the same as getting DPIIT recognition?
                            </button>
                        </h2>
                        <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">No — creating an account does not equate to DPIIT recognition. Only after submission and approval of the recognition certificate is your startup officially recognised.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false"
                                aria-controls="collapseEight">
                                Can the application be filed physically?
                            </button>
                        </h2>
                        <div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">No — Startup India applications must be submitted online.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false"
                                aria-controls="collapseNine">
                                If I select "No" for tax benefits during application, can I claim them later?
                            </button>
                        </h2>
                        <div id="collapseNine" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Yes — you can choose to avail tax benefits later by applying through your Startup India portal login after recognition.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false"
                                aria-controls="collapseTen">
                                Can tax benefits be availed as soon as I get the certificate?
                            </button>
                        </h2>
                        <div id="collapseTen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Recognition makes your startup eligible to apply for tax exemptions, but you must submit a separate application on the portal to claim them.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>