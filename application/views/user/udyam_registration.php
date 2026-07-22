<div class="hero-banner-six pt-100 md-pt-50 position-relative mt-25">
    <div class="container position-relative">
        <div class="row justify-content-between">
            <div class="col-md-6 wow fadeInLeft">
                <div class="pt-20 pb-20">
                    <p style="margin-bottom: 0;"> <span style="color:#1360ac"> Maharashtra's No. 1 </span> Trusted Business License Provider</p>
                    <h1 class="hero-heading text-justify fw-bold fs-1">
                        MSME/Udyam Registration Online
                    </h1>
                    <p class="text-lg lg-pt-30 pb-5 lg-pb-5 fs-5 text-dark text-justify">Apply for a Udyam registration
                        certificate online, MSME registration, or udyog aadhar with expert team and get your certificate
                        in an easy manner.</p>
                    <!--
                    <div class="row pt-0 mt-0">
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-5 text-dark mb-1">Subsidies on Loans</li>
                                        <li class="fs-5 text-dark mb-1">Reduced Interest Rates</li>
                                        <li class="fs-5 text-dark mb-1">Credit Guarantees</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-5 text-dark mb-1">Bank Account Opening</li>
                                        <li class="fs-5 text-dark mb-1">For Government Skill</li>
                                        <li class="fs-5 text-dark mb-1">Registration process is free</li>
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
                                                    <div class="title"> <b>Apply for Udyam Registration</b></div>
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
                                                    <input class="form-control" id="email1" name="email"
                                                        onkeyup="emailvalidation1()"
                                                        placeholder="Email goes here"></input>
                                                    <label for="Email fs-6" style="font-size: 1rem;">Email</label>
                                                    <span class="text-danger fs-5" id="eremail1"></span>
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
                                                        $optio = $this->db->select('*')->from('services_tbl')->where('status',1)->where('webShow',1)->order_by('serial','ASC')->get()->result_array();
                                                    ?>
                                                    <ul class="dropdown-menu w-100" id="serviceList1">
                                                        <?php foreach($optio as $opt){?>
                                                        <li>
                                                            <label class="dropdown-item">
                                                                <input type="checkbox" name="service[]"
                                                                    class="servicess1" <?=$opt['servicesTblId']==5
                                                                    ? 'checked' : '' ?> value="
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
                                <div class="title"> <b>Apply for Udyam Registration</b></div>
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
                                <input class="form-control" id="email" onkeyup="emailvalidation()" name="email"
                                    placeholder="Email goes here"></input>
                                <label for="Email fs-6" style="font-size: 1rem;">Email</label>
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
                                    $optio = $this->db->select('*')->from('services_tbl')->where('status',1)->where('webShow',1)->order_by('serial','ASC')->get()->result_array();
                                ?>
                                <ul class="dropdown-menu w-100" id="serviceList">
                                    <?php foreach($optio as $opt){?>
                                    <li>
                                        <label class="dropdown-item">
                                            <input type="checkbox" name="service[]" class="servicess"
                                                <?=$opt['servicesTblId']==5 ? 'checked' : '' ?> value="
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
        console.log(selectTagOpen1);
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
        let z = document.getElementById('email').value;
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
        if (!z) {
            console.log('Error: Email is required');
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
        let z = document.getElementById('email1').value;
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
        let z = document.getElementById('email1').value;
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
            document.getElementById('eremail1').style.display = "block";
            document.getElementById('eremail1').innerHTML = 'Email is required';
        } else {
            document.getElementById('eremail1').style.display = "none";
        }
        if (!emailPattern.test(z)) {
            console.log('Error: Invalid email format');
            document.getElementById('eremail1').style.display = "block";
            document.getElementById('eremail1').innerHTML = 'Invalid email format';
        } else {
            document.getElementById('eremail1').style.display = "none";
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
<div class="project-details-one position-relative pb-20 mt-30 lg-pb-20">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-md-7">
                <div class="service-details">
                    <iframe 
                        width="100%" 
                        height="315" 
                        src="https://www.youtube.com/embed/ruwXw2Wx3Ak?si=xLS_vmDo_SDnTRtG" 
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
                    <h2 class="hero-heading fw-bold pb-0 mb-0 fs-1 text-dark text-center">MSME/Udyam Registration</h2>
                </div>
                <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">The Ministry of Micro, Small & Medium
                    Enterprises launched the redesigned process for enrolling Micro, Small, and Medium Enterprises (MSMEs) on
                    July 1, 2020. This process is called Udyam Registration, or MSME Registration. The Ministry updated the MSME
                    classification standards at the same time. In this system, an organization is called a "Udyam," and "Udyam
                    Registration" is the name of the related registration process. 
                </p>
            </div>
        </div>
        <p class="fs-5 m-0 mb-1 fst-normal text-justify text-dark" id="what-is-a-private-limited-company">After completing the MSME registration
                    process successfully, businesses are awarded a recognition certificate and a permanent registration number. When it comes
            to optimizing the Udyam Registration procedure, BizRegistro is your trusty partner. Our committed team of
            professionals can assist your business to get its Udyam Registration quickly and easily. They are
            knowledgeable about the difficulties of MSME registration. When it comes to streamlining the Udyam
            Registration procedure, (BN) is your reliable partner. Our committed team of professionals can assist your
            company in obtaining its Udyam Registration quickly and easily. They are knowledgeable about the
            complexities of MSME registration. With our assistance, you can easily handle the documentation and
            compliance requirements, <span id="udyam-registration-certificate"></span> ensuring that your business
            benefits fully from Udyam Registration and gains recognition in the industry. To ensure a smooth path to
            official MSME certification, select BizRegistro."</p>
    </div>
</div>
<div class="service-details mt-10 lg-mt-80 mb-20 lg-mb-40">
    <div class="container">
        <div class="row">
            <div class="col-xxl-9 col-lg-8 order-lg-last">
                <div class="details-meta ps-xxl-5 ps-xl-3">
                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">Udyam Registration Certificate </h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">An online certificate with a dynamic QR code
                        will be sent after the Udyam Registration process is finished. The details of the business are
                        easily accessible with this QR code.</p>
                    <h2 class="fs-3 mb-0" id="udyam-registration-benefits">Renewal of Udyam Registration </h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">There is no requirement for a repeated renewal
                        because the Udyam Registration Number is a permanent identity number.</p>
                    <h2 class="fs-3 mb-0">Udyam Registration Benefits</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">The process of obtaining Udyam Registration is
                        simple and reduces the load of paperwork. Among the advantages of Udyam Registration for your
                        organization are:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mb-1">In government tender procurement, there is a special
                                    preference.</li>
                                <li class="fs-5 text-dark mb-1">Bank Loans Available Without Property or Mortgage.</li>
                                <li class="fs-5 text-dark mb-1">Exemption from 1% Interest Rate on Bank Overdraft (OD).
                                </li>
                                <li class="fs-5 text-dark mb-1">Criteria for a Number of Tax Rebates</li>
                                <li class="fs-5 text-dark mb-1">Government Certification and Licensing Receive Priority
                                    Consideration.</li>
                                <li class="fs-5 text-dark mb-1">Tax, capital, and tariff subsidies are available to
                                    registered Udyam enterprises.</li>
                                <li class="fs-5 text-dark mb-1">Electricity bill discounts.</li>
                                <li class="fs-5 text-dark mb-1">defense against buyers' delayed payments.</li>
                                <li class="fs-5 text-dark mb-1" id="who-is-eligible-to-register-with-udyam">Tax refunds.
                                </li>
                                <li class="fs-5 text-dark mb-1">50% off the government fees associated with filing
                                    patents and trademarks.</li>
                                <li class="fs-5 text-dark mb-1">Quick Resolution of Problems.</li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0">Who Is Eligible to Register with Udyam?</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">A huge number of organizations and people
                        wishing to launch micro, small, or medium-sized enterprises (MSMEs) in India are eligible to
                        register on Udyam. Those who qualify include:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark"> Proprietorships:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Individuals running a business
                                        on their own.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark"> Hindu Undivided Family (HUF):</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">A business entity formed by
                                        members of a Hindu Undivided Family.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark"> Partnership Firm:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Businesses owned and operated
                                        by multiple partners.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark"> One Person Company (OPC): :</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">A single-member company.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Private Limited Company:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"> A company with limited
                                        liability, typically with multiple shareholders.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Public Limited Company:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">A public limited company or
                                        any other limited liability company.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Producer Company:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"> A company primarily engaged
                                        in producing, procuring, and marketing agricultural produce.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Limited Liability Partnership (LLP):</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"> A partnership with limited
                                        liability for its partners.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Any Association of Persons:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1" id="msme-definition"> Groups
                                        of individuals or entities coming together for a common purpose.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Co-operative Societies:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Societies formed by
                                        individuals with common economic and social objectives.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0">MSME definition</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">With the launch of the Atmanirbhar Bharat
                        package, the concept of MSME (Micro, Small, and Medium Enterprises) has experienced important
                        improvements.</p>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">With higher limits, these improvements now
                        take into account a composite set of factors, specifically investment and turnover. Furthermore,
                        the prior division under MSME classification that split the manufacturing and service sectors
                        has been deleted.</p>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">To improve your learning, review the table
                        that is attached:</p>
                    <table class="table border table-hover table-sm table-responsive">
                        <thead>
                            <tr>
                                <th scope="col">SN.</th>
                                <th scope="col">Type of Enterprises</th>
                                <th scope="col">Investment</th>
                                <th scope="col">Turnover</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">1</th>
                                <td>Micro enterprises</td>
                                <td>Less than Rs.1 Crore</td>
                                <td>Less than Rs.5 Crore</td>
                            </tr>
                            <tr id="when-to-consider-udyam-registration">
                                <th scope="row">2</th>
                                <td>Small enterprises</td>
                                <td>Less than Rs.10 Crore</td>
                                <td>Less than Rs.50 Crore</td>
                            </tr>
                            <tr>
                                <th scope="row">3</th>
                                <td>Medium enterprises</td>
                                <td>Less than Rs.20 Crore</td>
                                <td>Less than Rs.100 Crore</td>
                            </tr>
                        </tbody>
                    </table>
                    <h2 class="fs-3 mb-0">When to Consider Udyam Registration?</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify"
                        id="documents-required-for-udyam-registration">For entrepreneurs, submitting an application for
                        MSME Udyam Registration is completely optional and not required. However, in order to take
                        advantage of all the government perks, the majority of enterprises should register as MSME as
                        soon as possible after opening.</p>
                    <h2 class="fs-3 mb-0">Documents Required For UDYAM Registration</h2>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mb-1" id="udyam-registration-faq">PAN Card</li>
                                <li class="fs-5 text-dark mb-1">Aadhaar Card</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-3 col-lg-4 order-lg-first">
                <aside class="md-mt-40">
                    <div class="service-nav-item">
                        <ul class="style-none">
                            <li><a href="#udyam-registration-certificate" class="d-flex align-items-center w-100 active"
                                    title="Udyam Registration Certificate">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_72.svg"
                                        alt="Udyam Registration Certificate" title="Udyam Registration Certificate"
                                        class="lazy-img">
                                    <span class="text-justify">Udyam Registration Certificate</span>
                                </a></li>
                            <li><a href="#renewal-of-udyam-registration" class="d-flex align-items-center w-100 active"
                                    title="Renewal of Udyam Registration">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_73.svg"
                                        alt="Renewal of Udyam Registration" title="Renewal of Udyam Registration"
                                        class="lazy-img">
                                    <span class="text-justify">Renewal of Udyam Registration</span>
                                </a></li>
                            <li><a href="#udyam-registration-benefits" class="d-flex align-items-center w-100 active"
                                    title="Udyam Registration Benefits">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_74.svg"
                                        alt="Udyam Registration Benefits" title="Udyam Registration Benefits"
                                        class="lazy-img">
                                    <span class="text-justify">Udyam Registration Benefits</span>
                                </a></li>
                            <li><a href="#who-is-eligible-to-register-with-udyam"
                                    class="d-flex align-items-center w-100 active"
                                    title="Who Is Eligible to Register with Udyam?">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_75.svg"
                                        alt="Who Is Eligible to Register with Udyam?"
                                        title="Who Is Eligible to Register with Udyam?" class="lazy-img">
                                    <span class="text-justify">Who Is Eligible to Register with Udyam?</span>
                                </a></li>
                            <li><a href="#msme-definition" class="d-flex align-items-center w-100 active"
                                    title="MSME definition">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_77.svg"
                                        alt="MSME definition" title="MSME definition" class="lazy-img">
                                    <span class="text-justify">MSME definition</span>
                                </a></li>
                            <li><a href="#when-to-consider-udyam-registration"
                                    class="d-flex align-items-center w-100 active"
                                    title="When to Consider Udyam Registration?">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="When to Consider Udyam Registration?"
                                        title="When to Consider Udyam Registration?" class="lazy-img">
                                    <span class="text-justify">When to Consider Udyam Registration?</span>
                                </a></li>
                            <li><a href="#documents-required-for-udyam-registration"
                                    class="d-flex align-items-center w-100 active"
                                    title="Documents Required For UDYAM Registration">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Documents Required For UDYAM Registration"
                                        title="Documents Required For UDYAM Registration" class="lazy-img">
                                    <span class="text-justify">Documents Required For UDYAM Registration</span>
                                </a></li>
                            <li><a href="#udyam-registration-faq" class="d-flex align-items-center w-100 active"
                                    title="UDYAM Registration FAQ's">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="UDYAM Registration FAQ's" title="UDYAM Registration FAQ's"
                                        class="lazy-img">
                                    <span class="text-justify">UDYAM Registration FAQ's</span>
                                </a></li>
                        </ul>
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
                                    <div class="title"> <b>Apply for Udyam Registration</b></div>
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
                                <input type="hidden" name="service[]" value="5">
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
<div class="faq-section-three light-bg border-top pt-5 lg-pt-5 pb-45 lg-pb-8">
    <div class="container">
        <div class="tab-content mt-20 lg-mt-40">
            <div class="tab-pane fade show active" role="tabpanel" tabindex="0">
                <div class="title-two">
                    <h2 class="text-center pt-20 fs-3">UDYAM Registration FAQ's</h2>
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
                                Who is eligible for Udyog Aadhar?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">To register with Udyam, one must be a micro, small, or
                                    medium-sized business owner.</p>
                                <div class="service-details">
                                    <div class="details-meta">
                                        <ul class="style-none list-item">
                                            <li class="fs-5 text-dark mb-1">Partnership Firm</li>
                                            <li class="fs-5 text-dark mb-1">One Person Company</li>
                                            <li class="fs-5 text-dark mb-1">Proprietorships</li>
                                            <li class="fs-5 text-dark mb-1">Private Limited Company</li>
                                            <li class="fs-5 text-dark mb-1">Limited Company</li>
                                            <li class="fs-5 text-dark mb-1">Producer Company</li>
                                            <li class="fs-5 text-dark mb-1">Limited Liability Partnership</li>
                                            <li class="fs-5 text-dark mb-1">Any association of persons</li>
                                            <li class="fs-5 text-dark mb-1">Co-operative societies</li>
                                            <li class="fs-5 text-dark mb-1">Any other undertaking</li>
                                            <li class="fs-5 text-dark mb-1">Hindu Undivided Family (HUF)</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                aria-controls="collapseTwo">
                                What are Udyog Aadhar Fees?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">There is no cost to register as an MSME, and the
                                    entire process takes place online using the Udyam Registration Portal. It is not
                                    expensive.</p>
                                <p class="fs-5 mb-5 text-justify">Although the registration procedure might be difficult
                                    and lengthy, BizRegistro can assist you in streamlining it. With our help, you may
                                    easily and swiftly complete your Udyog Aadhar/Udyam Registration with the least
                                    amount of trouble.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false"
                                aria-controls="collapseThree">
                                What is Udyog Aadhar Benefits?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <div class="service-details">
                                    <div class="details-meta">
                                        <ul class="style-none list-item">
                                            <li class="fs-5 mb-2">An organization's permanent registration and primary
                                                identifying number will be its Udyog Aadhar/Udyam Registration.</li>
                                            <li class="fs-5 mb-2">Self-declaration is the foundation of paperless MSME
                                                registration.</li>
                                            <li class="fs-5 mb-2">The Udyam registration is non-renewable and is
                                                permanent.</li>
                                            <li class="fs-5 mb-2">Any activity can be listed in a single Udayam
                                                Registration, whether it be manufacturing, servicing, or both.</li>
                                            <li class="fs-5 mb-5">Businesses can register both through the Udyam
                                                Registration and on the GeM (Government e Portal).</li>
                                            <li class="fs-5 mb-5">MSMEs may sign up for the TReDS Platform themselves.
                                            </li>
                                            <li class="fs-5 mb-5">MSMEs may find it easier to take advantage of the
                                                following Ministry of MSMEs Schemes with the Udyam Registration.</li>
                                            <li class="fs-5 mb-5">Credit Guarantee Program Government Procurement
                                                Guidelines</li>
                                            <li class="fs-5 mb-5">An extra advantage when it comes to government tenders
                                                and payment delay protection.</li>
                                            <li class="fs-5 mb-2">A Udyam registered firm is qualified for bank priority
                                                sector loans.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                aria-controls="collapseFour">
                                What is NIC code for Udyam Registration?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The government provides the NIC code, a business code,
                                    to organizations classified as micro, small, and medium-sized businesses so they can
                                    track their business activities.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                                aria-controls="collapseFive">
                                How many NIC codes can one add to NIC registration?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">For Udyam registration, a maximum of 10 NIC codes may
                                    be added.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false"
                                aria-controls="collapseSix">
                                What is the Udyam Registration?
                            </button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">In an effort to simplify the registration process, the
                                    government introduced Udyam registration on July 1, 2020, for Micro, Small, and
                                    Medium-Sized Enterprises (MSME).</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false"
                                aria-controls="collapseSeven">
                                Who is eligible for Udyam registration?
                            </button>
                        </h2>
                        <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Anyone wishing to start a micro, small, or
                                    medium-sized business can register for Udyam online.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false"
                                aria-controls="collapseEight">
                                Who is eligible to apply for MSME registration?
                            </button>
                        </h2>
                        <div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The following organizations that meet the updated MSME
                                    classification requirements of annual turnover and investment can apply for MSME
                                    registration:</p>
                                <div class="service-details">
                                    <div class="details-meta">
                                        <ul class="style-none list-item">
                                            <li class="fs-5 mb-2">People, new businesses, proprietors, and entrepreneurs
                                            </li>
                                            <li class="fs-5 mb-2">Limited companies, both private and public</li>
                                            <li class="fs-5 mb-2">One-person business</li>
                                            <li class="fs-5 mb-2">Partnership</li>
                                            <li class="fs-5 mb-5">Partnerships with Limited Liability (LLPs)</li>
                                            <li class="fs-5 mb-5">Groups for Self-Help (SHGs)</li>
                                            <li class="fs-5 mb-5">cooperative communities</li>
                                            <li class="fs-5 mb-5">Assurances</li>
                                            <li class="fs-5 mb-5">These organizations that engage in the following
                                                activities are qualified to register with Udyam:</li>
                                            <li class="fs-5 mb-2">Manufacturing Businesses</li>
                                            <li class="fs-5 mb-2">Service-Based Businesses</li>
                                            <li class="fs-5 mb-2">limited distributors or merchants</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false"
                                aria-controls="collapseNine">
                                Are traders eligible for Udyam registration?
                            </button>
                        </h2>
                        <div id="collapseNine" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Before this, only the manufacturing and service
                                    sectors were covered by MSME registration. Trading companies are not covered by the
                                    plan. The wholesale and retail trade, however, can now file for their
                                    wholesale/retail business registration as the government announced in July 2021 that
                                    they will fall under the MSME categorization.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false"
                                aria-controls="collapseTen">
                                Can we make two Udyam registrations?
                            </button>
                        </h2>
                        <div id="collapseTen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">When the enterprises are distinct, i.e., founded under
                                    different names and registered or incorporated separately, the business owner may
                                    apply for MSME registration. However, an enterprise cannot apply for more than one
                                    Udyam Registration. All activities, including production and service, should be
                                    listed or added to a single Udyam registration. Entrepreneurs can add extra actions
                                    to their Udyam Registration by clicking on the 'Update Details' button on the
                                    homepage.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false"
                                aria-controls="collapseEleven">
                                Is the Aadhaar card required for Udyam registration?
                            </button>
                        </h2>
                        <div id="collapseEleven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Yes. Aadhaar card is required to register for Udyam.
                                    If the applicant is not the proprietor, the partner's and director's Aadhaar cards
                                    must be submitted.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwell" aria-expanded="false"
                                aria-controls="collapseTwell">
                                Can I get more than one registration using the same PAN?
                            </button>
                        </h2>
                        <div id="collapseTwell" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">No, you cannot have more than one Udyam registration
                                    on the same PAN.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThirty" aria-expanded="false"
                                aria-controls="collapseThirty">
                                What is the NIC code for Udyam registration?
                            </button>
                        </h2>
                        <div id="collapseThirty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The NIC code is a business code supplied by the
                                    government to track business processes for organizations classified as micro, small,
                                    and medium enterprises. Udyam registration allows for the addition of up to ten NIC
                                    codes.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFourty" aria-expanded="false"
                                aria-controls="collapseFourty">
                                What is the purpose of Udyam Registration?
                            </button>
                        </h2>
                        <div id="collapseFourty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <div class="service-details">
                                    <div class="details-meta">
                                        <ul class="style-none list-item">
                                            <li class="fs-5 mb-2">MSME registration helps in getting government tenders
                                            </li>
                                            <li class="fs-5 mb-2">Under bank loan, 15% import subsidy on fully automatic
                                                machinery</li>
                                            <li class="fs-5 mb-2">It becomes easy to get licenses, approvals, and
                                                registrations, irrespective of the field of business</li>
                                            <li class="fs-5 mb-2">Compensation of ISO certificate expenditure</li>
                                            <li class="fs-5 mb-5">It helps in getting low-interest rates on loans</li>
                                            <li class="fs-5 mb-5">Registered MSMEs get tariff subsidies and tax and
                                                capital subsidies</li>
                                            <li class="fs-5 mb-5">Gets exemption under Direct Tax Laws</li>
                                            <li class="fs-5 mb-5">Concession in electricity Bills</li>
                                            <li class="fs-5 mb-5">Protection against payments (Delayed payments) MSME
                                                Samadhan</li>
                                            <li class="fs-5 mb-2">Technology and quality up-gradation support to MSMEs
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsethirty" aria-expanded="false"
                                aria-controls="collapsethirty">
                                How long does it take to receive Udyam registration?
                            </button>
                        </h2>
                        <div id="collapsethirty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The client must submit the documentation before the
                                    processing may begin.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsefourty" aria-expanded="false"
                                aria-controls="collapsefourty">
                                Is there any danger that Udyam may be rejected?
                            </button>
                        </h2>
                        <div id="collapsefourty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The application will be approved using the information
                                    given by the applicant. To avoid rejection, all documents and facts should be up to
                                    date.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsefifteen" aria-expanded="false"
                                aria-controls="collapsefifteen">
                                Is the MSME/Udyog Aadhar registration being replaced by Udyam registration?
                            </button>
                        </h2>
                        <div id="collapsefifteen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Yes, MSME / Udyog Aadhaar registration has been
                                    replaced by Udyam Registration. According to the MSME notification of June 26, 2020,
                                    Udyam Registration is a new registration method announced by the Ministry of Micro,
                                    Small, and Medium Enterprises, effective July 1, 2020.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsesixteen" aria-expanded="false"
                                aria-controls="collapsesixteen">
                                Do I need to register manufacturing operations in various cities?
                            </button>
                        </h2>
                        <div id="collapsesixteen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">No. The MSME/Udyam Registration Certificate applies to
                                    a single entity, regardless of how many branches or plants it has. However, details
                                    regarding different departments or factories must be provided.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseseventeen" aria-expanded="false"
                                aria-controls="collapseseventeen">
                                Whose Aadhaar number must be submitted when filling out the MSME registration?
                            </button>
                        </h2>
                        <div id="collapseseventeen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">When filling out the MSME registration form, a
                                    company's authorized signatory must supply their PAN and Aadhaar information.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseseighteen" aria-expanded="false"
                                aria-controls="collapseseighteen">
                                Is Aadhar necessary for Udyam registration?
                            </button>
                        </h2>
                        <div id="collapseseighteen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Yes, obtaining Udyam registration requires an Aadhar
                                    number.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseseNinteen" aria-expanded="false"
                                aria-controls="collapseseNinteen">
                                What are the documents required for Udyam registration?
                            </button>
                        </h2>
                        <div id="collapseseNinteen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">For the registration process, the user must supply
                                    their 12-digit Aadhar number, PAN card, and the business's bank account details.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsesTwentyyy" aria-expanded="false"
                                aria-controls="collapsesTwentyyy">
                                What is the validity of the Udyam registration?
                            </button>
                        </h2>
                        <div id="collapsesTwentyyy" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The registration is valid for the duration of the
                                    enterprise's existence, and it does not require renewal.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>