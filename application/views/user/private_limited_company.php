<div class="hero-banner-six pt-100 md-pt-50 position-relative mt-35">
    <div class="container position-relative">
        <div class="row justify-content-between">
            <div class="col-md-6 wow fadeInLeft">
                <div class="pt-40 pb-20">
                    <p style="margin-bottom: 0;"> <span style="color:#1360ac"> Maharashtra's No. 1 </span> Trusted Business License Provider</p>
                    <h1 class="hero-heading text-justify fw-bold fs-1">
                        Private Limited Company Registration Online
                    </h1>
                    <p class="text-lg lg-pt-30 pb-5 lg-pb-5 fs-5 text-dark text-justify">Company registration can be
                        easily done through Businessgistro. A minimum of two people are required to incorporate a
                        private limited company</p>
                    <!--
                    <div class="row pt-0 mt-0">
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-5 text-dark mb-1">Low income tax</li>
                                        <li class="fs-5 text-dark mb-1">Easy to incorporate</li>
                                        <li class="fs-5 text-dark mb-1">Attractive to investors</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-5 text-dark mb-1">Limited liability</li>
                                        <li class="fs-5 text-dark mb-1">Perpetual Existence</li>
                                        <li class="fs-5 text-dark mb-1">Preferred by banks and Financial Institutions
                                        </li>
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
                                                    <div class="title"> <b>Register Pvt. Ltd Company Today</b></div>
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
                                                        $optio = $this->db->select('*')->from('services_tbl')->where('status',1)->where('webShow',1)->get()->result_array();
                                                    ?>
                                                    <ul class="dropdown-menu w-100" id="serviceList1">
                                                        <?php foreach($optio as $opt){?>
                                                        <li>
                                                            <label class="dropdown-item">
                                                                <input type="checkbox" name="service[]"
                                                                    class="servicess1" <?=$opt['servicesTblId']==4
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
                                <div class="title"> <b>Register Pvt. Ltd Company Today</b></div>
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
                                    $optio = $this->db->select('*')->from('services_tbl')->where('status',1)->where('webShow',1)->get()->result_array();
                                ?>
                                <ul class="dropdown-menu w-100" id="serviceList">
                                    <?php foreach($optio as $opt){?>
                                    <li>
                                        <label class="dropdown-item">
                                            <input type="checkbox" name="service[]" class="servicess"
                                                <?=$opt['servicesTblId']==4 ? 'checked' : '' ?> value="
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
                    <h2 class="hero-heading fw-bold pb-0 mb-0 fs-1 text-dark text-center">Private Limited Company Registration
                    </h2>
                </div>
                <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">When it comes to starting a business in India, a
                    private limited company is often the favored option. This structure provides stockholders with modest
                    liability protection while imposing certain ownership limits. In contrast, an LLP's management is overseen
                    by its partners. Private limited company registration establishes a clear boundary between directors and
                    shareholders. </p>
            </div>
        </div>
        <p class="fs-5 m-0 mb-1 fst-normal text-justify text-dark" id="what-is-a-private-limited-company">
            Businessregistro provides a low-cost solution to help you register a company in India quickly and easily. We
            manage all legal formalities and ensure full adherence to the Ministry of Corporate Affairs (MCA) standards.
        </p>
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
                    <h2 class="fs-3 mb-0">What is a private limited company? </h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">In India, a private limited company is a
                        privately held firm with limited liability and is one of the most popular business structures.
                        This popularity stems mostly from its multiple benefits, including limited liability protection,
                        ease of establishment and maintenance, and position as a separate legal organization. A private
                        limited company is legally separate from its owners and requires at least two members and two
                        directors to operate. The following are the key characteristics of a private limited corporation
                        in India:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Limited Liability Protection:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"> In a private limited
                                        corporation, shareholders are only liable for the amount of their shareholding.
                                        Their assets are protected even when the company suffers financial losses.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Separate Legal Entity:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">A private company possesses
                                        its own distinct legal identity. It can own property, engage in contracts, and
                                        initiate or defend legal actions under its unique name.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Minimum number of shareholders:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">A private business must have
                                        at least two shareholders and no more than 200 stockholders.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Minimum Number of Directors:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">A private limited business
                                        requires at least two directors. At least one of the directors must be an Indian
                                        citizen.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Minimum Share Capital:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">The firm must have a minimum
                                        paid-up capital of Rs. 1 lakh, or a larger amount as indicated.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Name of the Firm:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">The private limited company's
                                        name must end with "Private Limited.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Share Transfer Restrictions:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">The transfer of shares inside
                                        a private limited corporation is restricted. Shares can only be transferred with
                                        the Board of Directors' permission or in accordance with the Company's Articles
                                        of Association.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Public Invitation Prohibition:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Private limited corporations
                                        are not permitted to request public subscriptions for their shares or
                                        debentures.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Compliance Requirements:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Private limited corporations
                                        are required to follow a variety of legal and regulatory requirements, such as
                                        keeping correct financial records, holding annual general meetings, and filing
                                        yearly filings with the ROC.</p>
                                    <span id="types-of-private-limited-companies"></span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <p class="text-justify fw-normal text-dark mb-5 pb-5 fs-5">In conclusion, the characteristics of a
                        private limited company in India make it a popular choice among entrepreneurs due to its
                        beneficial qualities and relatively simple structure.</p>
                    <h2 class="fs-3 mb-0 mt-10">Types of private limited companies</h2>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark"> Company restricted by Shares:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Shareholder liability is
                                        restricted to the nominal share amount specified in the Memorandum of
                                        Association.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark"> Company restricted by Guarantee:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Members' liability is
                                        restricted to the amount of guarantee established in the Memorandum of
                                        Association. This assurance is only invoked during the winding up process.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark" id="advantages-of-a-private-limited-company">
                                        Limitless firms:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Members of limitless firms are
                                        personally liable for the company's debts and commitments. However, they are
                                        still treated as a separate legal body, and individual members cannot be sued.
                                    </p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0 mt-10">Advantages of a Private Limited Company</h2>
                    <p class="text-justify fw-normal text-dark mb-5 pb-5 fs-5">A Private Limited Company is one of
                        India's most common company formats. Let us clarify the advantages.</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Limited Liability:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Shareholders' liability is
                                        limited to the amount of capital they provide, protecting personal assets from
                                        the company's financial commitments and liabilities.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Distinct Legal Identity:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">A Private Limited Company has
                                        an autonomous legal identity apart from its owners. It has the ability to
                                        possess assets, enter into contractual agreements, and start or defend legal
                                        actions in its own name.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Continuous Existence:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">The company's existence
                                        continues regardless of changes in shareholders or directors. Its existence is
                                        not determined by the lifespan of its associates.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Ease of Funding:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Raising funds by issuing
                                        shares to investors, venture capitalists, or angel investors is simpler. This
                                        framework encourages external investment.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Tax Advantages:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Private Limited Companies can
                                        qualify for a variety of tax breaks and exemptions, making them tax-efficient
                                        entities.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark"
                                        id="requirements-for-registering-a-company-in-india">Credibility and
                                        trust:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Customers, suppliers, and
                                        partners are more likely to be confident and trusting when your company name
                                        includes "Pvt. Ltd."</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0 mt-10">Requirements for Registering a Company in India</h2>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Directors and Members:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">A minimum of two directors and
                                        200 members are required for Private Limited Company Registration in India, as
                                        per the Companies Act of 2013.</p>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Directors must have a Director
                                        Identification Number (DIN) issued by the Ministry of Corporate Affairs (MCA).
                                    </p>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">At least one director must be
                                        an Indian resident, having spent 182 days in India in the previous calendar
                                        year.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Company Name:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">When selecting a name for a
                                        private limited company, two factors must be considered:</p>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">The name should reflect the
                                        principal activity of the business.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Address of the Registered Office:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"
                                        id="certificate-of-incorporation">After the company registration process, the
                                        company must provide the permanent address of its registered office to the
                                        company registrar. Business operations occur in this office, and all relevant
                                        company documentation is maintained.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0" id="document-checklist">Certificate Of Incorporation</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">Following satisfactory document verification,
                        the MCA will issue the Certificate of Incorporation (COI), which includes the Company
                        Identification Number (CIN), PAN, and TAN.</p>
                    <h2 class="fs-3 mb-0">Document Checklist</h2>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">For Indian Nationals:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Self-attested PAN card copy,
                                        passport-sized photo, Aadhaar Card, proof of identity, and address proof.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">For Foreign Nationals:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Notarized documents,
                                        passport-sized photo, passport, and address proof.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark" id="post-registration-compliance">Registered
                                        Office Documents:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Proof of business address,
                                        copy of the rent agreement (if applicable), and owner's no objection
                                        certificate.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0" id="documents-required-for-private-limited-company">Post-Registration
                        Compliance</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">Following incorporation, adhering to
                        post-registration company compliances is essential to streamline company operations and define
                        the roles and responsibilities of directors and shareholders.</p>
                    <h2 class="fs-3 mb-0 mt-10">Documents Required For Private Limited Company</h2>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mt-2 mb-2">PAN Card <p
                                        class="fw-normal fs-5 text-dark mb-5 text-justify">PAN is mandatory for Indian
                                        Directors.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">Passport (Foreign Nationals Only) <p
                                        class="fw-normal fs-5 text-dark mb-5 text-justify">Passport is mandatory for
                                        Foreign Directors or Shareholders.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">Aadhaar Card <p
                                        class="fw-normal fs-5 text-dark mb-5 text-justify">Aadhaar is mandatory for
                                        Indian Directors.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2"> Foreign Government - Address Proof <p
                                        class="fw-normal fs-5 text-dark mb-5 text-justify">Any document issued by a
                                        Foreign Government having photo and address of the Director or Shareholder.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2"> Board Resolution Authorising Investment <p
                                        class="fw-normal fs-5 text-dark mb-5 text-justify">Investing Company Address
                                        Proof</p>
                                </li>
                                <li class="fs-5 text-dark mb-2"> Passport Size Photo <p
                                        class="fw-normal fs-5 text-dark mb-5 text-justify">Passport size photo of the
                                        Directors and Individual Shareholders.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2"> Recent Utility Bill <p
                                        class="fw-normal fs-5 text-dark mb-5 text-justify">Business Place</p>
                                </li>
                                <li class="fs-5 text-dark mb-2" id="private-limited-company-faq"> Name Significance
                                    Letter <p class="fw-normal fs-5 text-dark mb-5 text-justify">Specimen</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-3 col-lg-4 order-lg-first">
                <aside class="md-mt-40">
                    <div class="service-nav-item">
                        <ul class="style-none">
                            <li><a href="#what-is-a-private-limited-company"
                                    class="d-flex align-items-center w-100 active"
                                    title="What is a private limited company?">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_72.svg"
                                        alt="What is a private limited company?"
                                        title="What is a private limited company?" class="lazy-img">
                                    <span class="text-justify">What is a private limited company?</span>
                                </a></li>
                            <li><a href="#types-of-private-limited-companies"
                                    class="d-flex align-items-center w-100 active"
                                    title="Types of private limited companies">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_73.svg"
                                        alt="Types of private limited companies"
                                        title="Types of private limited companies" class="lazy-img">
                                    <span class="text-justify">Types of private limited companies</span>
                                </a></li>
                            <li><a href="#advantages-of-a-private-limited-company"
                                    class="d-flex align-items-center w-100 active"
                                    title="Advantages of a Private Limited Company">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_74.svg"
                                        alt="Advantages of a Private Limited Company"
                                        title="Advantages of a Private Limited Company" class="lazy-img">
                                    <span class="text-justify">Advantages of a Private Limited Company</span>
                                </a></li>
                            <li><a href="#requirements-for-registering-a-company-in-india"
                                    class="d-flex align-items-center w-100 active"
                                    title="Requirements for Registering a Company in India">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_75.svg"
                                        alt="Requirements for Registering a Company in India"
                                        title="Requirements for Registering a Company in India" class="lazy-img">
                                    <span class="text-justify">Requirements for Registering a Company in India</span>
                                </a></li>
                            <li><a href="#certificate-of-incorporation" class="d-flex align-items-center w-100 active"
                                    title="Certificate Of Incorporation">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_77.svg"
                                        alt="Certificate Of Incorporation" title="Certificate Of Incorporation"
                                        class="lazy-img">
                                    <span class="text-justify">Certificate Of Incorporation</span>
                                </a></li>
                            <li><a href="#document-checklist" class="d-flex align-items-center w-100 active"
                                    title="Document Checklist">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Document Checklist" title="Document Checklist" class="lazy-img">
                                    <span class="text-justify">Document Checklist</span>
                                </a></li>
                            <li><a href="#post-registration-compliance" class="d-flex align-items-center w-100 active"
                                    title="Post-Registration Compliance">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Post-Registration Compliance" title="Post-Registration Compliance"
                                        class="lazy-img">
                                    <span class="text-justify">Post-Registration Compliance</span>
                                </a></li>
                            <li><a href="#documents-required-for-private-limited-company"
                                    class="d-flex align-items-center w-100 active"
                                    title="Documents Required For Private Limited Company">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Documents Required For Private Limited Company"
                                        title="Documents Required For Private Limited Company" class="lazy-img">
                                    <span class="text-justify">Documents Required For Private Limited Company</span>
                                </a></li>
                            <li><a href="#private-limited-company-faq" class="d-flex align-items-center w-100 active"
                                    title="Private Limited Company FAQ's">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Private Limited Company FAQ's" title="Private Limited Company FAQ's"
                                        class="lazy-img">
                                    <span class="text-justify">Private Limited Company FAQ's</span>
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
                                    <div class="title"> <b>Register Pvt. Ltd Company Today</b></div>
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
                                <input type="hidden" name="service[]" value="4">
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
                    <h2 class="text-center pt-20 fs-3">Private Limited Company FAQ's</h2>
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
                                What is the registration process for a company?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The Ministry of Corporate Affairs (MCA) administers
                                    the company registration procedure in accordance with the Companies Act of 2013.</p>
                                <ol class="list-group-numbered">
                                    <li class="list-group-item text-dark text-justify fs-5">Apply for the Director
                                        Identification Number (DIN).</li>
                                    <li class="list-group-item text-dark text-justify fs-5">Obtain the Director
                                        Identification Number (DIN).</li>
                                    <li class="list-group-item text-dark text-justify fs-5">Apply for the Digital
                                        Signature Certificate (DSC).</li>
                                    <li class="list-group-item text-dark text-justify fs-5">Company Name Approval</li>
                                    <li class="list-group-item text-dark text-justify fs-5">Submit the Company
                                        Incorporation Application </li>
                                    <li class="list-group-item text-dark text-justify fs-5">Obtain a certificate of
                                        incorporation.</li>
                                </ol>
                                <div class="service-details">
                                    <div class="details-meta">
                                        <ul class="style-none list-item">
                                            <li class="fs-5 text-dark mb-1">Number of Directors</li>
                                            <li class="fs-5 text-dark mb-1">Number of Members</li>
                                            <li class="fs-5 text-dark mb-1">Authorized share capital</li>
                                            <li class="fs-5 text-dark mb-1">Professional Fees</li>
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
                                What are the types of registration?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Company registration is mandatory in India to start
                                    any business, so fixing the business structures is crucial. In India, there are
                                    seven different types of company registration:</p>
                                <div class="service-details">
                                    <div class="details-meta">
                                        <ul class="style-none list-item">
                                            <li class="fs-5 mb-2">Sole Proprietorship Registration</li>
                                            <li class="fs-5 mb-2">Partnerships Firm Registration</li>
                                            <li class="fs-5 mb-2">Limited Liability Partnership (LLP) Company
                                                Registration</li>
                                            <li class="fs-5 mb-2">Private Limited Company Registration</li>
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
                                What are the compliances of a Private Limited Company?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">A company is required to maintain certain compliances
                                    once it is incorporated. An auditor needs to be appointed within 30 days and income
                                    tax filing and annual return filing need to be done every year. Apart from these,
                                    mandatory compliances like ‘Commencement of Business’ forms, and DIN eKYC also need
                                    to be done.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                aria-controls="collapseFour">
                                When is the statutory auditor to be appointed?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The Board of Directors is required to appoint a
                                    practicing Chartered Accountant within 30 days of Incorporating a Private Limited
                                    Company.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                                aria-controls="collapseFive">
                                Which form should be used for the ITR filing of a private limited company?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Private limited companies registered in India are
                                    required to file ITR returns in Form ITR 6 each year.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false"
                                aria-controls="collapseSix">
                                Which form should a company use to file its yearly returns?
                            </button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Companies registered in India are required to file the
                                    MCA annual return every year, according to AOC 4 and MGT 7.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false"
                                aria-controls="collapseSeven">
                                How many members are needed to form a Private Limited Company?
                            </button>
                        </h2>
                        <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">A minimum of two members are necessary to form a
                                    Private Limited Company, which can be expanded to 200 members.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false"
                                aria-controls="collapseEight">
                                How may ownership be transferred?
                            </button>
                        </h2>
                        <div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The ownership of a Private Limited Company can be
                                    transferred through shares.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false"
                                aria-controls="collapseNine">
                                How are companies taxed? What is the tax rate?
                            </button>
                        </h2>
                        <div id="collapseNine" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Private limited companies are taxed at 30%, plus any
                                    applicable surcharges and cesses.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false"
                                aria-controls="collapseTen">
                                Who regulates and oversees the operations of a Private Limited Company?
                            </button>
                        </h2>
                        <div id="collapseTen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The MCA and Companies Act, 2013 govern the operation
                                    of a Private Limited Company.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false"
                                aria-controls="collapseEleven">
                                What are the benefits of establishing a Private Limited Company?
                            </button>
                        </h2>
                        <div id="collapseEleven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">There are several benefits to registering as a Private
                                    Limited Company, including limited liability, access to capital, borrowing capacity,
                                    increased capacity, ease of exit, and the potential for multiple options.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwell" aria-expanded="false"
                                aria-controls="collapseTwell">
                                What is the difference between permitted capital and paid-up capital?
                            </button>
                        </h2>
                        <div id="collapseTwell" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The maximum value of equity shares that a corporation
                                    can issue is referred to as its authorized capital. Paid up capital, on the other
                                    hand, is the total number of shares issued by the corporation to its owners. The
                                    authorized capital can be increased at any moment after incorporation in order to
                                    issue new shares to shareholders.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThirty" aria-expanded="false"
                                aria-controls="collapseThirty">
                                What is limited liability protection?
                            </button>
                        </h2>
                        <div id="collapseThirty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Certain liability refers to being legally responsible
                                    only for a certain amount of a company's debts. Unlike proprietorships and
                                    partnerships, shareholder liability for the company's liabilities is limited.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFourty" aria-expanded="false"
                                aria-controls="collapseFourty">
                                How can I open a current account?
                            </button>
                        </h2>
                        <div id="collapseFourty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Once the firm has been incorporated, a current account
                                    in its name must be opened for transactions. Your advisor will walk you through the
                                    process of selecting the bank with which you wish to create an account and obtaining
                                    documentation such as the certificate of incorporation, Memorandum and Articles of
                                    Association, board resolution, copy of PAN allotment letter, and utility bill.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>