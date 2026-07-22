<div class="hero-banner-six pt-130 md-pt-110 position-relative">
    <div class="container position-relative">
        <div class="row justify-content-between">
            <div class="col-md-6 wow fadeInLeft">
                <div class="pt-20 pb-20">
                    <p style="margin-bottom: 0;"> <span style="color:#1360ac"> Maharashtra's No. 1 </span> Trusted Business License Provider</p>
                    <h1 class="hero-heading fw-bold fs-1">
                        FSSAI License and FSSAI Registration Online
                    </h1>
                    <p class="text-lg lg-pt-30 pb-10 lg-pb-5 fs-5 text-dark ">Apply now for a food licence with
                        professional help. Registration for Fssai Online. Get it quickly with us</p>
                    <!--
                    <div class="row pt-0 mt-0">
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-5 text-dark">Legal Compliance</li>
                                        <li class="fs-5 text-dark">Quality Control</li>
                                        <li class="fs-5 text-dark">Brand Reputation</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-5 text-dark">International Trade</li>
                                        <li class="fs-5 text-dark">Improved Market Access</li>
                                        <li class="fs-5 text-dark">Consumer Complaint Handling</li>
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
                                                    <div class="title"> <b>Apply for FSSAI Certificate Today</b></div>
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
                                                                    class="servicess1" <?=$opt['servicesTblId']==6
                                                                    ? 'checked' :'' ?> value="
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
                                <div class="title"> <b>Apply for FSSAI Certificate Today</b></div>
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
                                                <?=$opt['servicesTblId']==6 ? 'checked' : '' ?> value="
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
                    <h2 class="hero-heading fw-bold pb-0 mb-0 fs-1 text-dark text-center">FSSAI License and FSSAI Registration
                    </h2>
                </div>
                <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">Any business that produces, distributes, stores,
                    or transports food in India must have an FSSAI License and Registration. The necessity for an FSSAI
                    registration or license may depend on the size and type of the business. The FBO will receive a 14-digit
                    number during the FSSAI Registration process, which must be printed on food packaging. </p>
            </div>
        </div>
        <p class="fs-5 m-0 mb-1 fst-normal text-justify text-dark">Securing an FSSAI license can offer legal advantages to the food industry, foster goodwill, guarantee food safety, raise
                    consumer awareness, and facilitate corporate growth. You can rapidly obtain an FSSAI license wherever in the
                    nation with the assistance of BizRegistro. <span id="governing-law"></span> Additionally, we assist with
                    FSSAI registration. You can get assistance from our specialists in choosing the appropriate food category
                    and license.</p>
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
        // let licenceDate1 = document.getElementById('licenceDate1').value;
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
<div class="service-details mt-10 lg-mt-80 mb-20 lg-mb-40">
    <div class="container">
        <div class="row">
            <div class="col-xxl-9 col-lg-8 order-lg-last">
                <div class="details-meta ps-xxl-5 ps-xl-3">
                    <h2 class="fs-3 mb-0">Governing Law</h2>
                    <p class="fs-5 text-dark mb-5 text-justify">All food business operators (FBO) in India are eligible
                        to apply for a food license from the Food Safety and Standards Authority of India (FSSAI), a
                        legal body.</p>
                    <p class="fs-5 text-dark mb-5 text-justify">Every food business operator in the nation is required
                        by Section 31(1) of the Food Safety and Standards Act, 2006 to hold a license from the Food
                        Safety & Standards Authority of India (FSSAI). The Food Safety & Standards (Licensing and
                        Registration of Food Business) Regulations,<span id="food-business-operators-who"></span> 2011
                        govern the FSSAI licensing and registration process and standards.</p>
                    <h2 class="fs-3 mb-0">Food Business Operators Who Require FSSAI Registration? </h2>
                    <p class="fs-5 text-dark mb-5 text-justify">The FSSAI License/Registration is required for Food
                        Business Operators (FBOs) operating the following types of food businesses:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mb-2">Petty vendors, retail stores, snack shops, bakeries or
                                    confectioneries, etc.</li>
                                <li class="fs-5 text-dark mb-2">The preparation, storage, distribution, and sale of food
                                    items are done at food establishments, temporary stalls, and permanent stalls.</li>
                                <li class="fs-5 text-dark mb-2">Hawkers wander from place to place selling packaged or
                                    freshly prepared meals.</li>
                                <li class="fs-5 text-dark mb-2">Dairy Units: Petty Milkmen, Milk Vendors, and Milk
                                    Chilling Units</li>
                                <li class="fs-5 text-dark mb-2">Processing of fish, meat, and unit in slaughterhouse
                                </li>
                                <li class="fs-5 text-dark mb-2">Every Food Manufacturing facility, comprising
                                    Repackaging food</li>
                                <li class="fs-5 text-dark mb-2">Units for Processing Vegetable Oil</li>
                                <li class="fs-5 text-dark mb-2">Foods that are unique and proprietary</li>
                                <li class="fs-5 text-dark mb-2">Refrigerated or cold storage space</li>
                                <li class="fs-5 text-dark mb-2">Food product transporter with a number of specialized
                                    vehicles, including food trucks, insulated refrigerated vans and wagons, milk
                                    tankers, and others.</li>
                                <li class="fs-5 text-dark mb-2">Food product distributors, suppliers, wholesalers, and
                                    marketers</li>
                                <li class="fs-5 text-dark mb-2">Bars, Hotels, and Restaurants</li>
                                <li class="fs-5 text-dark mb-2">Cafeterias and canteens, which include those for lunch.
                                </li>
                                <li class="fs-5 text-dark mb-2">Food Distributors and Providers</li>
                                <li class="fs-5 text-dark mb-2">Food is available at Dhaba, PG, a banquet facility with
                                    catering services, a home-based canteen, and food stalls at fairs and religious
                                    establishments.</li>
                                <li class="fs-5 text-dark mb-2">Food products and ingredient importers and exporters
                                </li>
                                <li class="fs-5 text-dark mb-2">Online food vendors, such as cloud kitchens</li>
                                <li class="fs-5 text-dark mb-2">Qualifications for Food Industry Registration and
                                    Licensing</li>
                                <li class="fs-5 text-dark mb-2" id="fssai-registration-fssai-License">The requirements
                                    for obtaining a food business license or registration are outlined in the paper that
                                    is attached.</li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0">FSSAI Registration/FSSAI License</h2>
                    <p class="fs-5 text-dark mb-5 text-justify">Depending on the business categories, turnover, and
                        production capacity, FSSAI registration is granted. FBOs can obtain essential, central, and
                        state licenses based on installed capacity and turnover.</p>
                    <h3 class="fs-3 mb-0">FSSAI Registration</h3>
                    <p class="fs-5 text-dark mb-5 text-justify">Petty food makers or FBOs with less than Rs. 1.5 crores in
                        revenue must register with the FSSAI unless they are exempt from compulsory licensing.</p>
                    <p class="fs-5 text-dark mb-5 text-justify">An FSSAI registration certificate must be obtained by
                        petty FBOs who produce or sell food goods, hawkers, small retailers, itinerant vendors,
                        temporary stall owners, and small-scale businesses related to the food business that meet the
                        requirements listed below.</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mb-2">There is no annual turnover more than Rs. 1.5 crore.</li>
                                <li class="fs-5 text-dark mb-2">Up to 100 liters or kg of food products can be produced
                                    each day (apart from milk and milk products and meat and meat products).</li>
                                <li class="fs-5 text-dark mb-2">Purchasing, handling, and gathering up to 500 liters of
                                    milk each day or 50 chicken birds, ten small animals, or two huge animals can all be
                                    slaughtered.</li>
                                <li class="fs-5 text-dark mb-2">distributes food, excluding catering, at any social or
                                    religious event</li>
                            </ul>
                        </div>
                    </div>
                    <h3 class="fs-3 mb-0">FSSAI License</h3>
                    <p class="fs-5 text-dark mb-5 text-justify">FSSAI License is mandatory for businesses having a
                        turnover of more than 1.5 crore or by the FBO engaged in food processing and manufacturing. The
                        FSSAI License is categorized into two types Central and State License. FSSAI license carries 14
                        digits, wherein the first digit starts with 1. FBOs need to get the state license or the central
                        license depending on the size of their business.</p>
                    <h3 class="fs-3 mb-0">State license</h3>
                    <p class="fs-5 text-dark mb-5 text-justify">Manufacturers, merchants, marketers, transporters, and
                        processors of medium size must get an FSSAI state license from the state.</p>
                    <p class="fs-5 text-dark md-5 text-justify">The FBO is classified as a medium-sized FBO and needs to
                        have a state license if its yearly turnover is more than Rs. 1.5 crore but not more than Rs. 50
                        crore.</p>
                    <p class="fs-5 text-dark md-5 text-justify">When the FBO's yearly revenue exceeds Rs. 50 crore, it
                        is required to obtain a central license.</p>
                    <h3 class="fs-3 mb-0">Central license</h3>
                    <p class="fs-5 text-dark mb-5 text-justify">A large-scale company that processes, transports,
                        manufactures, or engages in international trading in food goods must apply for an FSSAI central
                        license. A FBO that generates more than Rs.<span
                            id="difference-between-fssai-registration-and-fssai-license"></span> 50 crore in revenue
                        annually qualifies as a large business and needs to apply for an FSSAI central license from the
                        Central Government.</p>
                    <h2 class="fs-3 mb-0">Difference between FSSAI Registration and FSSAI License</h2>
                    <table class="table table-responsive table-striped table-hover">
                        <thead>
                            <tr>
                                <th scope="col">Particulars</th>
                                <th scope="col">FSSAI Registration</th>
                                <th scope="col">FSSAI License</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fs-5 text-justify">Turnover Limit</td>
                                <td class="fs-5 text-justify">Businesses having an annual turnover not exceeding Rs. 1.5 crore</td>
                                <td class="fs-5 text-justify">Companies having an annual turnover of more than Rs. 1.5 crore</td>
                            </tr>
                            <tr>
                                <td class="fs-5 text-justify">Types</td>
                                <td class="fs-5 text-justify">Basic Registration</td>
                                <td class="fs-5 text-justify">FSSAI Central License and FSSAI State License</td>
                            </tr>
                            <tr>
                                <td class="fs-5 text-justify">Size of Business</td>
                                <td class="fs-5 text-justify">Petty food business operators</td>
                                <td class="fs-5 text-justify">Medium and large-sized food business operators and food
                                    businesses</td>
                            </tr>
                            <tr>
                                <td class="fs-5 text-justify">Duration</td>
                                <td class="fs-5 text-justify">Duration depends on the applicability of the registration
                                </td>
                                <td class="fs-5 text-justify">Issued for a period of a minimum of one year and a maximum
                                    of five years</td>
                            </tr>
                            <tr>
                                <td class="fs-5 text-justify">Application</td>
                                <td class="fs-5 text-justify">Form A</td>
                                <td class="fs-5 text-justify">Form B</td>
                            </tr>
                            <tr>
                                <td class="fs-5 text-justify">Fees for Registration/License</td>
                                <td class="fs-5 text-justify">Fixed at Rs.100 per year.</td>
                                <td class="fs-5 text-justify">It varies from Rs.5000 to Rs.7500 per year, depending on
                                    the criteria and type of license.</td>
                            </tr>
                            <tr>
                                <td class="fs-5 text-justify">Publication</td>
                                <td class="fs-5 text-justify">The FBO should display the FSSAI registration on the
                                    office premises, and the registered number should be displayed on the product
                                    package.</td>
                                <td class="fs-5 text-justify">The exporter, importer, traders, and producers have to
                                    mandatorily publish the FSSAI license number on the <span
                                        id="benefits-of-procuring-fssai-food-license"></span> package of the products.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <h2 class="fs-3 mb-0">Benefits of Procuring FSSAI Food License</h2>
                    <p class="fs-5 text-dark mb-5 text-justify">The food industry may profit from having an FSSAI
                        license in the following ways:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 mb-2">Legal benefit</li>
                                <li class="fs-5 mb-5">Make sure the food is safe.</li>
                                <li class="fs-5 mb-5">Develop charity</li>
                                <li class="fs-5 mb-5">Raise customer awareness</li>
                                <li class="fs-5 mb-5">It aids in the production, distribution, storage, manufacturing,
                                    and sale of imported food.</li>
                                <li class="fs-5 mb-5">An FSSAI license makes it simple for an entrepreneur to raise
                                    money from investors.</li>
                                <li class="fs-5 mb-5">Food products bearing FSSAI seals guarantee the customers'
                                    satisfaction with the products' quality.</li>
                            </ul>
                        </div>
                    </div>
                    <p class="fs-5 text-dark mb-5 text-justify" id="validity-of-fssai-license-registration">The food
                        premises' compliance with quality and hygienic standards is indicated by the registration number
                        that is prominently displayed on the premises.</p>
                    <h2 class="fs-3 mb-0">Validity of FSSAI License/Registration</h2>
                    <p class="fs-5 text-dark mb-5 text-justify">The Food Business Operator shall determine the duration
                        of the FSSAI License / Registration, which will be valid from the date of issue for a period of
                        1 to 5 years. The FBO has to submit a renewal application 30 days prior to the <span
                            id="documents-required"></span> existing request's validity.</p>
                    <h2 class="fs-3 mb-0 mt-10">Documents Required</h2>
                    <p class="fs-5 text-dark mb-5 text-justify">The above-mentioned documents is required for FSSAI
                        registration:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mt-2 mb-2">Photo of the Food Business Operator</li>
                                <li class="fs-5 text-dark mb-2">Government-issued Photo ID, including AADHAAR, PAN,
                                    Voter ID, etc.</li>
                                <li class="fs-5 text-dark mb-2">Proof of the business activity address (required if the
                                    address differs from what is stated in the Photo ID card).</li>
                                <li class="fs-5 text-dark mb-2">Electricity Bill</li>
                                <li class="fs-5 text-dark mb-2">Rental agreement</li>
                                <li class="fs-5 text-dark mb-2">Proof of premises Eb Bill or Rent Agreement Or Property
                                    Tax Receipt - Business Place</li>
                                <li class="fs-5 text-dark mb-2">Incorporation Certificate</li>
                                <li class="fs-5 text-dark mb-2"
                                    id="consequences-for-conducting-business-without-an-fssai-registration">Partnership
                                    Agreement</li>
                                <li class="fs-5 text-dark mb-2">PAN of Company / LLP</li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0">Consequences for Conducting Business Without an FSSAI Registration</h2>
                    <p class="fs-5 text-dark mb-5 text-justify">Except for those who are excluded under sub-section (2)
                        of section 31 of this Act, engaging in any food-related business without a valid FSSAI
                        registration or license, either directly or through a representative, may result in penalties.
                        These activities may include manufacturing, selling, storing, distributing, or importing food
                        products without the necessary authorization.</p>
                    <p class="fs-5 text-dark mb-5 text-justify">The potential penalty for such activities can include a
                        prison sentence of up to 6 months and a fine of up to 5 lakh rupees. <span
                            id="fssai-registration-faq"></span> </p>
                </div>
            </div>
            <div class="col-xxl-3 col-lg-4 order-lg-first">
                <aside class="md-mt-40">
                    <div class="service-nav-item">
                        <ul class="style-none">
                            <li><a href="#governing-law" class="d-flex align-items-center w-100 active"
                                    title="Governing Law">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_72.svg" alt="Icon"
                                        title="Icon" class="lazy-img">
                                    <span class="text-justify">Governing Law</span>
                                </a></li>
                            <li><a href="#food-business-operators-who" class="d-flex align-items-center w-100 active"
                                    title="Food Business Operators Who Require FSSAI Registration">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_72.svg" alt="Icon"
                                        title="Icon" class="lazy-img">
                                    <span class="text-justify">Food Business Operators Who Require FSSAI Registration?
                                    </span>
                                </a></li>
                            <li><a href="#fssai-registration-fssai-License"
                                    class="d-flex align-items-center w-100 active"
                                    title="FSSAI Registration/FSSAI License">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_72.svg" alt="Icon"
                                        title="Icon" class="lazy-img">
                                    <span class="text-justify">FSSAI Registration/FSSAI License</span>
                                </a></li>
                            <li><a href="#difference-between-fssai-registration-and-fssai-license"
                                    class="d-flex align-items-center w-100 active"
                                    title="Difference between FSSAI Registration and FSSAI License">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_72.svg" alt="Icon"
                                        title="Icon" class="lazy-img">
                                    <span class="text-justify">Difference between FSSAI Registration and FSSAI
                                        License</span>
                                </a></li>
                            <li><a href="#benefits-of-procuring-fssai-food-license"
                                    class="d-flex align-items-center w-100 active"
                                    title="Benefits of Procuring FSSAI Food License">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_72.svg" alt="Icon"
                                        title="Icon" class="lazy-img">
                                    <span class="text-justify">Benefits of Procuring FSSAI Food License</span>
                                </a></li>
                            <li><a href="#validity-of-fssai-license-registration"
                                    class="d-flex align-items-center w-100 active"
                                    title="Validity of FSSAI License/Registration">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_73.svg" alt="Icon"
                                        title="Icon" class="lazy-img">
                                    <span class="text-justify">Validity of FSSAI License/Registration</span>
                                </a></li>
                            <li><a href="#documents-required" class="d-flex align-items-center w-100 active"
                                    title="Documents Required">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_74.svg" alt="Icon"
                                        title="Icon" class="lazy-img">
                                    <span class="text-justify">Documents Required</span>
                                </a></li>
                            <li><a href="#consequences-for-conducting-business-without-an-fssai-registration"
                                    class="d-flex align-items-center w-100 active"
                                    title="Consequences for Conducting Business Without an FSSAI Registration">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_75.svg" alt="Icon"
                                        title="Icon" class="lazy-img">
                                    <span class="text-justify">Consequences for Conducting Business Without an FSSAI
                                        Registration</span>
                                </a></li>
                            <li><a href="#fssai-registration-faq" class="d-flex align-items-center w-100 active"
                                    title="FSSAI Registration FAQ's">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_77.svg" alt="Icon"
                                        title="Icon" class="lazy-img">
                                    <span class="text-justify">FSSAI Registration FAQ's</span>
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
                                    <div class="title"> <b>Apply for FSSAI Certificate Today</b></div>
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
                                <input type="hidden" name="service[]" value="6">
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
                                // Regular expression for email validation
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
                    <h2 class="text-center pt-20 fs-3">FSSAI Registration FAQ's</h2>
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
                                Who needs an FSSAI License?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Any firm that produces, distributes, transports, or
                                    keeps food in India must have a license and registration. The necessity for an FSSAI
                                    license or registration may depend on the size and type of the business.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                aria-controls="collapseTwo">
                                Who are exempted from FSSAI registration?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">According to the Indian Partnership Act, the following
                                    individuals or entities are entitled to become partners in a partnership firm:</p>
                                <div class="service-details">
                                    <div class="details-meta">
                                        <ul class="style-none list-item">
                                            <li class="fs-6 mb-2">Individuals working from home as home-based food
                                                manufacturers or entrepreneurs for a government-registered cooperative
                                                society, self-help group, Mahila Udyog, Gruh Udyog, or other equivalent
                                                organization</li>
                                            <li class="fs-6 mb-2">The Direct Selling entity has granted its Direct
                                                Sellers formal permission to take responsibility for them, and it is
                                                willing to do so.</li>
                                            <li class="fs-6 mb-2">A milkman/vendor sells all of his milk production to a
                                                cooperative society after registering with it.</li>
                                            <li class="fs-6 mb-2">The person who drives a food cart, delivers food,
                                                works as a direct sales representative, or owns a food vending machine
                                                or water vending machine.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false"
                                aria-controls="collapseThree">
                                Can we start a business without FSSAI?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">No. Every food business establishment must obtain a
                                    license from the FSSAI in order to guarantee the quality and safety of the food it
                                    serves to consumers. Obtaining a 14-digit FSSAI License Number and printing it on
                                    all of their food items is crucial for all food business operators.</p>
                                <p class="fs-5 mb-5 text-justify">to learn more about the effects of launching a company
                                    under the Food Safety Norms without an FSSAI license.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                aria-controls="collapseFour">
                                Which products need an FSSAI license?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The Business with the following type of products must
                                    have FSSAI License/Registration:</p>
                                <div class="service-details">
                                    <div class="details-meta">
                                        <ul class="style-none list-item">
                                            <li class="fs-6 mb-2">Dairy products and substitutes</li>
                                            <li class="fs-6 mb-2">Oils and fats, as well as fat emulsions</li>
                                            <li class="fs-6 mb-2">Ice that is edible, such as sorbet and sherbet</li>
                                            <li class="fs-6 mb-2">Seaweed, nuts, seeds, aloe vera, fresh pulses and
                                                legumes, fungus, roots, and tubers are examples of fruits and
                                                vegetables.</li>
                                            <li class="fs-6 mb-2">Sweets</li>
                                            <li class="fs-6 mb-2">Fish and their byproducts, such as mollusks, crabs,
                                                and echinoderms</li>
                                            <li class="fs-6 mb-2">Products used in baking and sweeteners, such as honey
                                            </li>
                                            <li class="fs-6 mb-2">Cereals and cereal items made from cereal grains,
                                                legumes, roots, tubers, and the soft core or pith of palm trees, with
                                                the exception of food category bakery goods</li>
                                            <li class="fs-6 mb-2">flesh and items made from meat, Products made from
                                                eggs</li>
                                            <li class="fs-6 mb-2">Seasonings, oils, soups, salad dressings, and protein
                                                items</li>
                                            <li class="fs-6 mb-2">Foods designed with specific nutritional purposes in
                                                mind formulas for infants, follow-up formulas, and formulas for specific
                                                medical needs</li>
                                            <li class="fs-6 mb-2">Drinks, excluding dairy (drinks without alcohol)</li>
                                            <li class="fs-6 mb-2">Food Additives: Permitted and standardized under the
                                                2011 and 2016 FSS (Food Products Standards and Food Additives)
                                                Regulations, as well as their preparations, are all food additives.</li>
                                            <li class="fs-6 mb-2">The forms and contents of nutrients</li>
                                            <li class="fs-6 mb-2">Micronutrients listed in the FSSR and their
                                                preparations/premixes, Microbial Preparations and Functional
                                                Ingredients, and Fortified Rice Kernel Microorganisms</li>
                                            <li class="fs-6 mb-2">Standardized Food those—that is, those not included in
                                                categories 1–14</li>
                                            <li class="fs-6 mb-2">Indian confections as well as Indian snacks and savory
                                                items</li>
                                            <li class="fs-6 mb-2">Seed Products and Hemp Seeds</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                                aria-controls="collapseFive">
                                Is GST required for FSSAI?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">In a notice dated July 27, 2022, FSSAI stated that GST
                                    would be charged at the established rate on all services provided by the
                                    organization, including central licensing, food safety mitra fees, product approval
                                    fees, import clearance fees, and so on.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false"
                                aria-controls="collapseSix">
                                What is the validity of FSSAI registration?
                            </button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Depending on the amount paid to the government, the
                                    validity of an FSSAI license or registration might range from one to five years.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false"
                                aria-controls="collapseSeven">
                                Do I need an FSSAI registration if I am running a home kitchen?
                            </button>
                        </h2>
                        <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Yes, anyone in India running a home bakery or kitchen
                                    must register with the FSSAI.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false"
                                aria-controls="collapseEight">
                                Can FSSAI registration or License be obtained online?
                            </button>
                        </h2>
                        <div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Yes, the full FSSAI registration and license process
                                    is done online. The candidate is not required to visit any offices.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false"
                                aria-controls="collapseNine">
                                Should I mention the FSSAI number in the invoice?
                            </button>
                        </h2>
                        <div id="collapseNine" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">All food enterprises are required by the FSSAI to
                                    include their FSSAI license number or registration on their invoices and bills
                                    starting of October 1, 2021.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false"
                                aria-controls="collapseTen">
                                My food company unit needs to be relocated. Can I keep the current license number for
                                the new location?
                            </button>
                        </h2>
                        <div id="collapseTen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Yes, when a food business operator changes their
                                    premise address, they can keep their existing FSSAI License/Registration number by
                                    submitting a Modification application on the FoSCoS Portal and paying the requisite
                                    modification charge.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false"
                                aria-controls="collapseEleven">
                                Who are the small food business owners? What is the eligibility criteria for the FSSAI
                                registration certificate?
                            </button>
                        </h2>
                        <div id="collapseEleven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Petty Food Business Operators (FBO) include those who
                                    manufacture or sell food, as well as petty retailers, hawkers, itinerant vendors,
                                    temporary stall holders, small-scale or cottage industries, and tiny food business
                                    operators with an annual turnover of up to Rs. 1.5 crores and </p>
                                <div class="service-details">
                                    <div class="details-meta">
                                        <ui class="style-none list-item">
                                            <li class="fs-6 mb-2">• The production capacity of food products does not
                                                exceed 100 kg or liters per day</li>
                                            <li class="fs-6 mb-2">• Procurement or handling and collection of milk is up
                                                to 500 liters of milk per day, </li>
                                            <li class="fs-6 mb-2">• Slaughtering capacity is two large animals or ten
                                                small animals, or 50 poultry birds per day or less</li>
                                        </ui>
                                    </div>
                                </div>
                                <p class="fs-5 text-justify">These FBOs are required to obtain FSSAI Registration
                                    Certificate by applying for Food Safety Compliance System or Food Safety Connect
                                    app. This Registration Certificate is embedded with a QR code and has the image of
                                    FBO with a 14-digit Registration number starting with 2 (2xxxxxxxxxxxxx).</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwell" aria-expanded="false"
                                aria-controls="collapseTwell">
                                My license was cancelled. Can I apply for a new license?
                            </button>
                        </h2>
                        <div id="collapseTwell" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">After three months from the date of cancellation, the
                                    Food Business Operator may reapply for a license with the relevant authorities if
                                    all of the observations mentioned in the improvement notice have been met.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThirty" aria-expanded="false"
                                aria-controls="collapseThirty">
                                Are physical papers necessary at Regional/State Offices for Licensing after filing an
                                online application?
                            </button>
                        </h2>
                        <div id="collapseThirty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">No, there is no requirement to provide physical
                                    documents at Regional/State offices for Central/State FSSAI licences.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFourty" aria-expanded="false"
                                aria-controls="collapseFourty">
                                I have closed down my food business. How to surrender the FSSAI License/Registration?
                            </button>
                        </h2>
                        <div id="collapseFourty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">You need to apply online to surrender the License or
                                    Registration by login into the Food Safety Compliance System (FoSCoS) account from
                                    which the license/registration application was filed. After approval of the
                                    concerned authority, it will be considered surrendered.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFifty" aria-expanded="false"
                                aria-controls="collapseFifty">
                                How can you transfer an FSSAI license from one owner FBO to another in the event of the
                                owner's death?
                            </button>
                        </h2>
                        <div id="collapseFifty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">In the event that the license owner dies, the FSSAI
                                    License can be transferred by submitting an online transfer application. The
                                    transfer of a license requires proof of legal ownership and a death certificate.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSixty" aria-expanded="false"
                                aria-controls="collapseSixty">
                                How do I renew my FSSAI license or registration once it expires?
                            </button>
                        </h2>
                        <div id="collapseSixty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Beginning October 1, 2021, all food businesses must
                                    include their FSSAI registration or license number on invoices and bills. Food
                                    Business Operators can renew their FSSAI License/Registration even after it has
                                    expired, with the following penalties: Three times the existing yearly
                                    license/registration charge from the first to the 90th day following the original
                                    expiry date. Additional two times the existing yearly license/registration charge
                                    (for a total of five times) from the 91st to the 180th day after the original
                                    expiration date.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSiventy" aria-expanded="false"
                                aria-controls="collapseSiventy">
                                What documents are necessary for the FSSAI license? Where can I obtain the essential
                                documentation for the FSSAI license?
                            </button>
                        </h2>
                        <div id="collapseSiventy" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Documents are classified according to the type of food
                                    business. The list of documents is available on the FSSAI's Food Safety Compliance
                                    System (FoSCoS) homepage under 'Documents Required.'</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEighty" aria-expanded="false"
                                aria-controls="collapseEighty">
                                Is it possible to determine the type of an FSSAI license/registration based on its
                                number?
                            </button>
                        </h2>
                        <div id="collapseEighty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The FSSAI License number is 14 digits and begins with
                                    '1', whilst the FSSAI Registration number is also 14 digits and begins with '2'.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseninteen" aria-expanded="false"
                                aria-controls="collapseninteen">
                                Do I have to file an annual return for my food business?
                            </button>
                        </h2>
                        <div id="collapseninteen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Manufacturing FBOs (including repackaging and
                                    relabeling, i.e., those who have their food items made by third-party manufacturers)
                                    and importing FBOs must file Annual Returns in Form D1 through the FoSCoS Portal by
                                    May 31st of each prior fiscal year.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsTwenteen" aria-expanded="false"
                                aria-controls="collapsTwenteen">
                                Is there a penalty for failing to submit yearly returns on time?
                            </button>
                        </h2>
                        <div id="collapsTwenteen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Any delay in filing the Food Business Annual Return
                                    after May 31st of each year would result in a penalty of Rs.100 per day until the
                                    date of filing the return. The maximum penalty shall not exceed five times the
                                    annual license payments.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwenteone" aria-expanded="false"
                                aria-controls="collapseTwenteone">
                                What are the different types of licenses?
                            </button>
                        </h2>
                        <div id="collapseTwenteone" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">According to the FSS (Licensing & Registration)
                                    Regulations, 2011, FBOs are awarded licenses and registrations using a three-tier
                                    system: registration, state license, and central license. FSSAI
                                    licenses/registrations are granted based on business type, turnover, and production
                                    capacity.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwenteTwo" aria-expanded="false"
                                aria-controls="collapseTwenteTwo">
                                Which FSSAI license is required for operating a food business in more than two states?
                            </button>
                        </h2>
                        <div id="collapseTwenteTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">A food business operator operating in more than two
                                    states must obtain a Central License for their registered office/head office and
                                    separate licenses/registrations for each unit based on capacity/turnover.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwenteThree" aria-expanded="false"
                                aria-controls="collapseTwenteThree">
                                How can I obtain an FSSAI license online?
                            </button>
                        </h2>
                        <div id="collapseTwenteThree" class="accordion-collapse collapse"
                            data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">FBOs can apply for an FSSAI license in India through
                                    BizRegistro. BizRegistro assists food company operators in applying for FSSAI
                                    licenses through the FoSCoS and monitoring their registrations.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwenteFour" aria-expanded="false"
                                aria-controls="collapseTwenteFour">
                                Is it required to obtain an FSSAI license in India?
                            </button>
                        </h2>
                        <div id="collapseTwenteFour" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Any person or company that makes, processes, stores,
                                    distributes, or sells food must get an FSSAI registration or license. Failure to get
                                    an FSSAI license might result in sanctions and imprisonment.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwenteFive" aria-expanded="false"
                                aria-controls="collapseTwenteFive">
                                How long does it take to obtain the FSSAI registration?
                            </button>
                        </h2>
                        <div id="collapseTwenteFive" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">FSSAI registration can be completed in less than five
                                    days online with BizRegistro.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>