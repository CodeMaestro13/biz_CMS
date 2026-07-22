<div class="hero-banner-six pt-130 md-pt-110 position-relative">
    <div class="container position-relative">
        <div class="row justify-content-between">
            <div class="col-md-6 wow fadeInLeft">
                <div class="pt-20 pb-20">
                    <p style="margin-bottom: 0;"> <span style="color:#1360ac"> Maharashtra's No. 1 </span> Trusted Business License Provider</p>
                    <h1 class="hero-heading fw-bold fs-1">
                        Proprietorship Registration Online
                    </h1>
                    <p class="text-lg lg-pt-30 pb-10 lg-pb-5 fs-5 text-dark ">Apply for sole proprietorship firm
                        registration in India online with BizRegistro.</p>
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
                                                    <div class="title"> <b>Register Your Company Today</b></div>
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
                                <div class="title"> <b>Register Your Company Today</b></div>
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
                    <h2 class="hero-heading fw-bold pb-0 mb-1 mt-2 fs-1 text-dark text-center">Proprietorship Registration</h2>
                </div>
                <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">One of the earliest and simplest business
                    structures to establish in India is the sole proprietorship. An enterprise known as a proprietorship is one
                    in which the proprietor is the only person with ownership, management, and control. There are relatively few
                    criteria for compliance, and it is quite simple to start up because the proprietorship and proprietor are
                    equivalent.</p>
            </div>
        </div>
        <p class="fs-5 m-0 mb-1 fst-normal text-justify text-dark">A proprietorship is not able to have other partners
            or shareholders because the proprietor and the business are one and the same. Furthermore, the owner of a
            sole proprietorship is not protected from limited responsibility by the commercial operations carried out in
            that capacity. Therefore, small enterprises with no more than five employees are the greatest candidates for
            this sort of corporate structure.</p>
        <p class="fs-5 m-0 mb-1 fst-normal text-justify text-dark">The sole ownership is a straightforward and effective
            business form that is perfect for single proprietors, and BizRegistro will help you register one. Your
            proprietorship can get up and running quickly and easily with our professional advice and simplified
            approach. With our help, launch your sole proprietorship and realize the full potential of your business
            concepts. <span id="Essential_Licenses"></span> </p>
    </div>
</div>
<div class="service-details mt-10 lg-mt-80 mb-20 lg-mb-40">
    <div class="container">
        <div class="row">
            <div class="col-xxl-9 col-lg-8 order-lg-last">
                <div class="details-meta ps-xxl-5 ps-xl-3">
                    <h2 class="fs-3 mb-0">Essential Licenses & Registrations for Proprietorships</h2>
                    <p class="fw-bold fs-5 text-dark mb-5 text-justify">In India, a proprietorship requires a number of
                        licenses and registrations, such as:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 fw-normal text-dark mb-2">Obtain an Aadhar card and a Permanent Account
                                    Number (PAN) for business identity</li>
                                <li class="fs-5 fw-normal text-dark mb-2">Enroll in UDYAM to receive government
                                    advantages and have your company recognized as a Micro, Small, or Medium Enterprise
                                    (MSME).</li>
                                <li class="fs-5 fw-normal text-dark mb-2">To collect and pay Goods and Services Tax
                                    (GST), you must register your business if it exceeds certain levels.</li>
                                <li class="fs-5 fw-normal text-dark mb-2">To ensure easy financial management, open a
                                    separate bank account for your company.</li>
                                <li id="Advantages_of_prop" class="fs-5 fw-normal text-dark mb-2">To comply with local
                                    labor laws, register your business under the Shops and Establishment Act of your
                                    state, depending on where it is located.</li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0 mt-10">Advantages of Proprietorship</h2>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark"> Simple registration:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify">Since a sole proprietorship is the
                                        same as a proprietorship, there is no formal incorporation or dissolution
                                        procedure. For compliance with Indian rules and regulations, the owner of a
                                        business may need to secure specific licenses and registrations in order to
                                        operate.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Reduced compliance:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify">Since most proprietorships simply
                                        register with government agencies such as GST and Income Tax, there would be
                                        less work to be done in terms of registration. However, organizations such as
                                        LLPs and companies must register with the Ministry of Corporate Affairs, file a
                                        number of statutory returns, and undergo an annual audit by a chartered
                                        accountant.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Simplicity:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify">The owner can run this company with
                                        less paperwork and permission needs because it doesn't have shareholders,
                                        partners, or directors. Hence, this type of business structure is best suited
                                        for very small businesses.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Business decision:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify">The owner of a proprietorship makes
                                        all business choices. No other person's consent or approval is necessary. As a
                                        result, an owner is typically able to make judgments about his business matters
                                        quickly.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Complete control:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify">The solo proprietor is the only
                                        owner of a sole proprietorship. He or she is in total charge of the company's
                                        resources, earnings, expenses, and daily activities.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h3 class="fs-4 mb-0 mt-10">PAN Card for Proprietorship Firm</h3>
                    <p class="text-justify fw-normal text-dark mb-5 pb-5 fs-5">A proprietorship is not an independent
                        company. Therefore, there is no process for obtaining a PAN card for a proprietorship. For a
                        proprietorship, the business owner's PAN card is utilized.</p>
                    <h3 class="fs-4 mb-0 mt-0">Obtaining GST Registration for Proprietorship</h3>
                    <p class=" fs-5 text-dark mb-5 text-justify">BizRegistro will arrange GST registration for a
                        proprietorship as part of the service. The above-mentioned documentation is needed in order to
                        register for GST:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mb-2 text-justify">The proprietor's Permanent Account Number
                                    (PAN)</li>
                                <li class="fs-5 text-dark mb-2 text-justify">the authorized signatory's digital
                                    signature certificate</li>
                                <li class="fs-5 text-dark mb-2 text-justify">the proprietor's consent to get GST
                                    registration</li>
                                <li class="fs-5 text-dark mb-2 text-justify">A picture of the proprietor and a
                                    designated signatory</li>
                                <li class="fs-5 text-dark mb-2 text-justify">Details of the bank account: an image of a
                                    cancelled check that contains the name, bank account number, MICR, IFSC, and branch
                                    details of the corporate entity.</li>
                                <li class="fs-5 text-dark mb-2 text-justify">Declaration / Permission to Appointed
                                    Signatory</li>
                                <li class="fs-5 text-dark mb-2 text-justify">The rent or lease agreement should be under
                                    the owner's name for business purposes.</li>
                                <li class="fs-5 text-dark mb-2 text-justify">If the address on the ownership document
                                    (Property Tax Receipt, Municipal khata copy, or copy of Electricity Bill) is
                                    incomplete, then additional documents in the name of the owner, such as an Aadhaar
                                    Card, Driver's License, Passport, or Voter ID, should also be provided.</li>
                            </ul>
                        </div>
                    </div>
                    <h3 class="fs-4 mb-0 mt-20 text-justify">Obtaining UDYAM Registration for Proprietorship</h3>
                    <p class="text-justify fw-normal mb-5 pb-5 fs-5 text-dark">Udyam Registration can be obtained online
                        to avail various benefits available for small and medium sized businesses. Once the GST
                        registration is obtained, the BizRegistro team would help obtain UDYAM registration by
                        submitting Aadhaar card, PAN card and GST certificate to Government.</p>
                    <h3 class="fs-4 mb-0 mt-20 text-justify">Bank Account for Proprietorship</h3>
                    <p class="fs-5 text-dark mb-5 text-justify">A proprietorship's bank current account will be opened
                        in the owner's name using his or her PAN. Proof of conducting business will need to be submitted
                        by the business owner. To open a current account in the proprietorship's name rather than a
                        savings account, any two of these documents may be sent:</p>
                    <ol class="list-group-numbered">
                        <li class="list-group-item text-dark text-justify fs-5">Certificate of GST Registration</li>
                        <li class="list-group-item text-dark text-justify fs-5">The Shop & Establishment Act license
                        </li>
                        <li class="list-group-item text-dark text-justify fs-5">license is granted by the registering
                            authority, such as the Indian Medical Council, Food and Drug Control Authorities, Institute
                            of Chartered Accountants of India, Institute of Cost Accountants of India, Institute of
                            Company Secretaries of India, and Certificate of Practice.</li>
                        <li class="list-group-item text-dark text-justify fs-5">In order to open a bank account, banks
                            may also accept the Importer Exporter Code (IEC) that the DGFT office issues to the private
                            firm as identification.</li>
                    </ol>
                    <h3 class="fs-4 mb-0 mt-20 text-justify">Obtaining Shops & Establishment Act License for
                        Proprietorship</h3>
                    <p class="text-justify fw-normal text-dark mb-5 pb-5 fs-5">The procedure for obtaining a Shop and
                        Establishment registration certificate varies from state to state. It can be found both offline
                        and online. Shop and Establishment Act registration can be achieved in two to three weeks in the
                        majority of states.</p>
                    <h3 class="fs-4 mb-0 mt-20 test-justify">Timelines for Sole Proprietorship Registration</h3>
                    <p class="text-justify fw-normal text-dark mb-5 pb-5 fs-5">With BizRegistro, a sole proprietorship
                        can typically be registered in fewer than 15 days in India. However, registration deadlines will
                        differ <span id="Proprietorship_Business_Activities"></span> from instance to instance based on
                        bank and government processing schedules.</p>
                    <h2 class="fs-3 mb-0 mt-10">Proprietorship Business Activities</h2>
                    <p class="text-justify fw-normal mb-5 pb-5 fs-5">Any kind of economic activity that an Indian
                        individual can engage in, across the majority of sectors and industries, can be carried out by a
                        proprietorship. Nonetheless, specific approval is needed for particular activities, such as
                        those in banking, insurance, financial services, lending, defense, and telecommunication. In
                        these situations, it becomes mandatory for a corporation to secure a number of government
                        approvals. <span id="Compliances_for_Proprietorship"></span> Therefore, proprietorship business
                        structures are only effective for small-scale commercial operations.</p>
                    <h2 class="fs-3 mb-0 mt-10">Compliances for Proprietorship</h2>
                    <p class="fs-5 text-dark mb-5 text-justify">Some of the regulations that apply to a sole
                        proprietorship are as follows:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder"> Income Tax Return Filing:</span>
                                    <p class="text-justify fw-normal mb-1">A proprietorship's business owner must use
                                        form ITR-3 or ITR-4 to file their personal income tax return.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder">Business Income: </span>
                                    <p class="text-justify fw-normal mb-1">You can only declare business income on
                                        income tax forms ITR-3 and ITR-4. Thus, in order to comply with income tax laws,
                                        proprietorships must file form ITR-3 or ITR-4.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder">GST Return Filing: </span>
                                    <p class="text-justify fw-normal mb-1">In accordance with the plan under which the
                                        firm is established, a proprietorship that has opted for GST registration is
                                        required to file a GST return on a monthly and quarterly basis.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder">TDS Returns:</span>
                                    <p class="text-justify fw-normal mb-1">Tax has to be withheld at source and TDS
                                        returns have to be submitted if the proprietorship employs people or makes
                                        purchases of goods or services that exceed a specific level.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <p class="fs-5 text-dark mb-5 text-justify fw-normal" id="Documents_Required_For_Proprietorship">In
                        addition to the above, various other compliance requirements maybe applicable to the
                        proprietorship based on industry and location.</p>
                    <h2 class="fs-3 mb-0 mt-10">Documents Required For Proprietorship</h2>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mt-2 mb-2">PAN Card</li>
                                <li class="fs-5 text-dark mb-2">PAN card of the Proprietor.</li>
                                <li class="fs-5 text-dark mb-2">Aadhaar Card</li>
                                <li class="fs-5 text-dark mb-2"> <span id="Proprietorship_FAQ"></span> Aadhaar card of
                                    the Proprietor.</li>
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
                                    title="Essential Licenses & Registrations for Proprietorships">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_72.svg"
                                        alt="Essential Licenses & Registrations for Proprietorships"
                                        title="Essential Licenses & Registrations for Proprietorships" class="lazy-img">
                                    <span class="text-justify">Essential Licenses & Registrations for
                                        Proprietorships</span>
                                </a></li>
                            <li><a href="#Advantages_of_prop" class="d-flex align-items-center w-100 active"
                                    title="Advantages of Proprietorship">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_73.svg"
                                        alt="Advantages of Proprietorship" title="Advantages of Proprietorship"
                                        class="lazy-img">
                                    <span class="text-justify">Advantages of Proprietorship</span>
                                </a></li>
                            <li><a href="#Proprietorship_Business_Activities"
                                    class="d-flex align-items-center w-100 active"
                                    title="Proprietorship Business Activities">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_74.svg"
                                        alt="Proprietorship Business Activities"
                                        title="Proprietorship Business Activities" class="lazy-img">
                                    <span class="text-justify">Proprietorship Business Activities</span>
                                </a></li>
                            <li><a href="#Compliances_for_Proprietorship" class="d-flex align-items-center w-100 active"
                                    title="Compliances for Proprietorship">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_75.svg"
                                        alt="Compliances for Proprietorship" title="Compliances for Proprietorship"
                                        class="lazy-img">
                                    <span class="text-justify">Compliances for Proprietorship</span>
                                </a></li>
                            <li><a href="#Documents_Required_For_Proprietorship"
                                    class="d-flex align-items-center w-100 active"
                                    title="Documents Required For Proprietorship">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_77.svg"
                                        alt="Documents Required For Proprietorship"
                                        title="Documents Required For Proprietorship" class="lazy-img">
                                    <span class="text-justify">Documents Required For Proprietorship</span>
                                </a></li>
                            <li><a href="#Proprietorship_FAQ" class="d-flex align-items-center w-100 active"
                                    title="Proprietorship FAQ's">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Proprietorship FAQ's" title="Proprietorship FAQ's" class="lazy-img">
                                    <span class="text-justify">Proprietorship FAQ's</span>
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
<div class="faq-section-three light-bg border-top pt-5 lg-pt-5 pb-15 lg-pb-8">
    <div class="container">
        <div class="tab-content mt-20 lg-mt-40">
            <div class="tab-pane fade show active" role="tabpanel" tabindex="0">
                <div class="title-two">
                    <h2 class="text-center pt-20 fs-3">Proprietorship FAQ's</h2>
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
                                What is meant by proprietorship firm?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">A proprietorship firm is a form of corporate structure
                                    in which the business is fully owned and operated by one person. All of the
                                    company's duties and debts are directly owed by the owner. In India, proprietorship
                                    firms are a popular option for small businesses and startups due to their ease of
                                    setup and operation.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                aria-controls="collapseTwo">
                                What are the types of proprietorship?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">In India, there are primarily four varieties of
                                    proprietorship:</p>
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
                                What is the difference between proprietorship and firm?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Proprietorship and firm are often used
                                    interchangeably, but there is a subtle difference between the two. Proprietorship
                                    refers to a type of business structure where a single individual owns and manages
                                    the entire business, while a firm refers to a group of individuals who come together
                                    to carry out a business activity. In a firm, the ownership is shared among the
                                    partners, and the profits and losses are also shared among them. In contrast, in
                                    proprietorship, the proprietor has complete control over the business, and all the
                                    profits and losses belong to the proprietor alone.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                aria-controls="collapseFour">
                                Is there any certificate of Incorporation?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">No, there is no certificate of Incorporation given.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                                aria-controls="collapseFive">
                                Are there any compliances for the sole proprietorship?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">As the sole proprietorship and the proprietor are the
                                    same the individual has to just file the Income-tax returns and GST returns filing
                                    for the proprietorship firm.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false"
                                aria-controls="collapseSix">
                                Is there any minimum requirement to start a sole proprietorship?
                            </button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">No, there is no minimum requirement to start a sole
                                    proprietorship in India.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false"
                                aria-controls="collapseSeven">
                                How long does the sole proprietorship exist?
                            </button>
                        </h2>
                        <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The sole proprietorships exist as long as the
                                    proprietor is alive and is desiring to run the business.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false"
                                aria-controls="collapseEight">
                                Is the owner of the sole proprietorship considered to be the same as the sole
                                proprietor?
                            </button>
                        </h2>
                        <div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Yes, a sole proprietor is considered to be the same as
                                    the sole proprietor.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false"
                                aria-controls="collapseNine">
                                What are the licenses required for proprietorship registration?
                            </button>
                        </h2>
                        <div id="collapseNine" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">It generally differs from state to state as in
                                    Maharashtra a Shop and Act license is required and for West Bengal, the trade
                                    license is required.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false"
                                aria-controls="collapseTen">
                                What is the role of the proprietor in sole proprietorship?
                            </button>
                        </h2>
                        <div id="collapseTen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Sole proprietorships are owned, run, and controlled by
                                    its proprietor. He is in total control of the business.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false"
                                aria-controls="collapseEleven">
                                Can I get PAN card for sole proprietorship?
                            </button>
                        </h2>
                        <div id="collapseEleven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">No, a proprietorship cannot receive a PAN card. The
                                    proprietor PAN card and the proprietorship PAN card are identical. A separate PAN
                                    card is not required for sole proprietorship businesses.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwell" aria-expanded="false"
                                aria-controls="collapseTwell">
                                Is it possible to open a bank account under a proprietorship name?
                            </button>
                        </h2>
                        <div id="collapseTwell" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">It is possible to open a proprietorship current
                                    account under the business's name. However, the proprietor's PAN card will be used
                                    for all official and legal purposes. Therefore, the proprietor will be the ultimate
                                    owner and user of the proprietorship bank account.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThirty" aria-expanded="false"
                                aria-controls="collapseThirty">
                                Is it possible for me to run a proprietorship from home?
                            </button>
                        </h2>
                        <div id="collapseThirty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Yes, provided that it conforms with any additional
                                    regulations that may be relevant to your business, you may run a proprietorship out
                                    of your home.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFourty" aria-expanded="false"
                                aria-controls="collapseFourty">
                                What is the proprietorship address proof?
                            </button>
                        </h2>
                        <div id="collapseFourty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Any official document, such as a passport or driver's
                                    license, bearing the proprietor's name, photo, and address can be used as evidence
                                    of address for proprietorship. A utility or EB bill in the proprietor's name may be
                                    supplied in addition to the abovementioned documents.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFifty" aria-expanded="false"
                                aria-controls="collapseFifty">
                                What licenses are required to be obtained in order for a solo proprietorship?
                            </button>
                        </h2>
                        <div id="collapseFifty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Depending on the kind of business activity, a sole
                                    proprietorship will require different permits and registrations.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSixty" aria-expanded="false"
                                aria-controls="collapseSixty">
                                Is it necessary for a sole proprietorship to register for GST?
                            </button>
                        </h2>
                        <div id="collapseSixty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">No, a proprietorship is not required to register for
                                    GST. To conduct a variety of commercial operations, it is advised that
                                    proprietorships be registered with the UDYAM and under the GST.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSiventy" aria-expanded="false"
                                aria-controls="collapseSiventy">
                                A sole proprietorship: what is it?
                            </button>
                        </h2>
                        <div id="collapseSiventy" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">One individual owns, manages, and controls
                                    proprietorships, an unregistered business entity in India. Operating in the
                                    unorganized sector, micro and tiny companies prefer to register as sole
                                    proprietorships.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEighty" aria-expanded="false"
                                aria-controls="collapseEighty">
                                Who is eligible to register as a sole proprietor?
                            </button>
                        </h2>
                        <div id="collapseEighty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">One can register as a sole proprietorship if they are
                                    an Indian citizen and have a current account in the name of their business.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseNinty" aria-expanded="false"
                                aria-controls="collapseNinty">
                                How long does it take to register a business in India as a sole proprietor?
                            </button>
                        </h2>
                        <div id="collapseNinty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">It takes about 8 to 10 days, depending on how the
                                    government processes the paperwork.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>