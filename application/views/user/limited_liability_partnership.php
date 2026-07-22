<div class="hero-banner-six pt-100 md-pt-50 position-relative">
    <div class="container position-relative">
        <div class="row justify-content-between">
            <div class="col-md-6 wow fadeInLeft">
                <div class="pt-20 pb-20">
                    <p style="margin-bottom: 0;"> <span style="color:#1360ac"> Maharashtra's No. 1 </span> Trusted Business License Provider</p>
                    <h1 class="hero-heading fw-bold fs-1">
                        Limited Liability Partnerships (LLP)
                    </h1>
                    <p class="text-lg lg-pt-30 pb-10 lg-pb-5 fs-5 text-dark ">Incorporate your Limited Liability
                        Partnership seamlessly. Understand eligibility, view required documents</p>
                    <!--
                    <div class="row pt-0 mt-0">
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-5 text-dark">Own Legal Identity</li>
                                        <li class="fs-5 text-dark">Saves Money and Time</li>
                                        <li class="fs-5 text-dark">Flexibility in Management</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-5 text-dark">Tax benefits</li>
                                        <li class="fs-5 text-dark">Increased Credibility</li>
                                        <li class="fs-5 text-dark">No Fixed Money Needed</li>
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
                                                    <div class="title"> <b>Apply for LLP Registration</b></div>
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
                                                                    class="servicess1" <?=$opt['servicesTblId']==3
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
                                <div class="title"> <b>Apply for LLP Registration</b></div>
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
                                            <input type="checkbox" name="service[]" <?=$opt['servicesTblId']==3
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
<div class="project-details-one position-relative pb-20 mt-20 lg-pb-20">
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
                    <h2 class="hero-heading fw-bold pb-0 mb-0 fs-1 text-dark text-center">Limited Liability Partnerships (LLP)
                    </h2>
                </div>
                <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">Limited Liability Partnerships (LLPs) are a
                    modern and advantageous company form. An LLP combines the benefits of partnership dynamics with the security
                    of limited liability, providing a diverse platform for entrepreneurs to collaborate and create with
                    confidence. </p>
            </div>
        </div>
        <p class="fs-5 m-0 mb-1 fst-normal text-justify text-dark">BizRegistro makes it simple to form a limited
            liability partnership in India. Many businesses depend on us to assist them register their Limited Liability
            Partnerships and ensure they follow the requirements. Our team of specialists will walk you through the
            online registration process from start to finish. It is the quickest and most cost-effective option to
            register your LLP; all you need to do is contact us. <span id="what-is-an-llp"></span> With LLP
            registration, you may get started right away and prepare for a prosperous company future.</p>
    </div>
</div>
<div class="service-details mt-10 lg-mt-80 mb-20 lg-mb-40">
    <div class="container">
        <div class="row">
            <div class="col-xxl-9 col-lg-8 order-lg-last">
                <div class="details-meta ps-xxl-5 ps-xl-3">
                    <h2 class="fs-3 mb-0 mt-10">What is an LLP?</h2>
                    <p class="text-justify fw-normal text-dark mb-5 pb-5 fs-5">A Limited Liability Partnership (LLP) is
                        a unique type of business structure that combines the characteristics of a partnership and a
                        company. In an LLP, partners have limited liability, similar to shareholders in a corporation,
                        while simultaneously benefiting from the flexibility and simplicity of partnership. This
                        structure establishes the LLP's legal character, allowing it to take and be subject to legal
                        actions independently of its partners.</p>
                    <p class="text-justify fw-normal text-dark mb-5 pb-5 fs-5">LLPs have gained popularity among
                        entrepreneurs in a variety of industries because they protect partners' assets and have less
                        legal requirements than ordinary corporations. The concept of LLP was introduced in India in
                        2008, and it is overseen by <span id="llp-registration-requirements"></span> the Limited
                        Liability Partnership Act, making it a dependable and adaptable alternative for enterprises of
                        any size.</p>
                    <h2 class="fs-3 mb-0">LLP Registration Requirements and Eligibility Conditions </h2>
                    <p class="fw-bold fs-5 text-dark mb-5 text-justify">To qualify for the registration of an LLP firm
                        in India, you must meet the following criteria:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Minimum of Two Partners:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Establishing a Limited
                                        Liability Partnership in India requires at least two partners, with no upper
                                        limit on the number of partners. </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Designated Partners:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">At least two designated
                                        partners are required under the partnership system, and they must be natural
                                        humans. At least one of these designated partners must also reside in India.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Nomination for Body Corporate Partner:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">If a corporation assumes the
                                        function of a partner, a natural person must be designated as its
                                        representative.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Agreed Contribution:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Each partner is required to
                                        contribute the LLP's shared capital, as specified and agreed upon.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Minimum Authorized Capital:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">The LLP must have an
                                        authorized capital of at least Rs. 1 lakh.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Indian Resident Designated Partner:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">The LLP's designated partner
                                        must be a resident of India.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <p class="text-justify fw-normal text-dark mb-5 pb-5 fs-5" id="characteristics-of-llp">By meeting
                        these requirements, you can proceed with the registration of an LLP in India and take advantage
                        of the benefits provided by this company structure.</p>
                    <h2 class="fs-3 mb-0 mt-10">Characteristics of LLP</h2>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Legal Identity:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Like large corporations, an
                                        LLP has its own legal identity. This means it is viewed as its own "person" with
                                        rights and obligations distinct from those who possess it.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">At least two partners:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">An LLP requires at least two
                                        people to form it. This collaboration is beneficial in establishing the business
                                        and operating together.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">No Partner Limit:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Unlike other firms, an LLP has
                                        no maximum number of partners. This makes it simple to expand and bring in new
                                        partners.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Two Designated Partners:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">An LLP must have at least two
                                        "main" partners. These folks must be genuine people, with at least one living in
                                        India.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Limited Responsibility:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">One big plus of an LLP is that
                                        if something goes wrong, each partner is only responsible for what they put in.
                                        So, personal things are safe from business problems.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Cost-Effective Start:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Starting an LLP costs less
                                        than setting up a big company. This makes it a great option for smaller
                                        businesses.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Less Rules to Follow:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">LLPs don't have to follow as
                                        many rules and regulations as big companies. This means less paperwork and less
                                        to worry about.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">No Minimum Money Needed:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1" id="advantages-of-llp">Unlike
                                        big companies, you don't need a certain amount to start an LLP. Partners can
                                        invest what they can afford.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0 mt-10">Advantages of LLP</h2>
                    <p class="fw-bold fs-5 text-dark mb-5 text-justify">The benefits of a Limited Liability Partnership
                        (LLP) are discussed in depth below:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Own Legal Identity:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Like large corporations, an
                                        LLP functions independently. This increases people's trust and willingness to
                                        engage with it because it can perform legal tasks autonomously.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Less Risk for Partners:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Partners have less risk
                                        because LLP partners are only responsible for what they invest. They are not
                                        obligated to pay for all debts or losses, which benefits their reputation.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Saves Money and Time:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Starting an LLP is less
                                        expensive and has fewer regulations than larger corporations. Every year, the
                                        amount of documentation required decreases.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">No Fixed Money Needed:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1" id="llp-name-structure">There
                                        is no fixed amount of money required to create an LLP. Partners can contribute
                                        whatever amount they choose.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0 mt-10">LLP Name Structure</h2>
                    <p class="text-justify fw-normal text-dark mb-5 pb-5 fs-5">Choose a unique brand that is not already
                        in use by other businesses. This simplifies the approval process and proves your identity.
                        Include words that clearly explain what your company performs. This allows individuals to better
                        comprehend your services or products.</p>
                    <p class="text-justify fw-normal text-dark mb-5 pb-5 fs-5" id="procedure-for-llp-registration">End
                        your LLP's name with "LLP" or "Limited Liability Partnership." This is required to demonstrate
                        your business structure.</p>
                    <h2 class="fs-3 mb-0 mt-20 text-justify">Procedure for LLP Registration</h2>
                    <ol class="list-group-numbered">
                        <li class="list-group-item text-dark text-justify fs-5">Obtain a digital signature certificate
                            (DSC).</li>
                        <li class="list-group-item text-dark text-justify fs-5">Obtain the Director Identification
                            Number (DIN).</li>
                        <li class="list-group-item text-dark text-justify fs-5">Select a Name for the LLP.</li>
                        <li class="list-group-item text-dark text-justify fs-5">Form for Incorporating an LLP</li>
                        <li class="list-group-item text-dark text-justify fs-5">Draft an LLP Agreement </li>
                        <li class="list-group-item text-dark text-justify fs-5"
                            id="documents-required-for-llp-registration">Obtain the Certificate of Incorporation.</li>
                        <li class="list-group-item text-dark text-justify fs-5">Apply for PAN and TAN</li>
                    </ol>
                    <h2 class="fs-3 mb-0 mt-10">Documents Required For LLP Registration</h2>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mt-2 mb-2">PAN Card</li>
                                <li class="fs-5 text-dark mb-2">Passport (Foreign Nationals Only)</li>
                                <li class="fs-5 text-dark mb-2">Voters Identity Card</li>
                                <li class="fs-5 text-dark mb-2"> Ration Card</li>
                                <li class="fs-5 text-dark mb-2"> Driving License</li>
                                <li class="fs-5 text-dark mb-2"> Aadhaar Card</li>
                                <li class="fs-5 text-dark mb-2"> Passport Size Photo</li>
                                <li class="fs-5 text-dark mb-2"> Recent Utility Bill</li>
                                <li class="fs-5 text-dark mb-2" id="llp-registration-faq"> Business Place</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-3 col-lg-4 order-lg-first">
                <aside class="md-mt-40">
                    <div class="service-nav-item">
                        <ul class="style-none">
                            <li><a href="#what-is-an-llp" class="d-flex align-items-center w-100 active"
                                    title="What is an LLP?">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_72.svg"
                                        alt="What is an LLP?" title="What is an LLP?" class="lazy-img">
                                    <span class="text-justify">What is an LLP?</span>
                                </a></li>
                            <li><a href="#llp-registration-requirements" class="d-flex align-items-center w-100 active"
                                    title="LLP Registration Requirements and Eligibility Conditions">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_73.svg"
                                        alt="LLP Registration Requirements and Eligibility Conditions"
                                        title="LLP Registration Requirements and Eligibility Conditions"
                                        class="lazy-img">
                                    <span class="text-justify">LLP Registration Requirements and Eligibility
                                        Conditions</span>
                                </a></li>
                            <li><a href="#characteristics-of-llp" class="d-flex align-items-center w-100 active"
                                    title="Characteristics of LLP">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_74.svg"
                                        alt="Characteristics of LLP" title="Characteristics of LLP" class="lazy-img">
                                    <span class="text-justify">Characteristics of LLP</span>
                                </a></li>
                            <li><a href="#advantages-of-llp" class="d-flex align-items-center w-100 active"
                                    title="Advantages of LLP">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_75.svg"
                                        alt="Advantages of LLP" title="Advantages of LLP" class="lazy-img">
                                    <span class="text-justify">Advantages of LLP</span>
                                </a></li>
                            <li><a href="#llp-name-structure" class="d-flex align-items-center w-100 active"
                                    title="LLP Name Structure">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_77.svg"
                                        alt="LLP Name Structure" title="LLP Name Structure" class="lazy-img">
                                    <span class="text-justify">LLP Name Structure</span>
                                </a></li>
                            <li><a href="#procedure-for-llp-registration" class="d-flex align-items-center w-100 active"
                                    title="Procedure for LLP Registration">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Procedure for LLP Registration" title="Procedure for LLP Registration"
                                        class="lazy-img">
                                    <span class="text-justify">Procedure for LLP Registration</span>
                                </a></li>
                            <li><a href="#documents-required-for-llp-registration"
                                    class="d-flex align-items-center w-100 active"
                                    title="Documents Required for LLP Registration">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Documents Required for LLP Registration"
                                        title="Documents Required for LLP Registration" class="lazy-img">
                                    <span class="text-justify">Documents Required for LLP Registration</span>
                                </a></li>
                            <li><a href="#llp-registration-faq" class="d-flex align-items-center w-100 active"
                                    title="LLP Registration FAQ's">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="LLP Registration FAQ's" title="LLP Registration FAQ's" class="lazy-img">
                                    <span class="text-justify">LLP Registration FAQ's</span>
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
                                    <div class="title"> <b>Apply for LLP Registration</b></div>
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
                                <input type="hidden" name="service[]" value="3">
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
        <div class="tab-content mt-20 lg-mt-40 mb-20">
            <div class="tab-pane fade show active" role="tabpanel" tabindex="0">
                <div class="title-two">
                    <h2 class="text-center pt-20 fs-3">LLP Registration FAQ's</h2>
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
                                Who is eligible for LLP?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">To form an LLP, at least two individuals (known as
                                    Designated Partners) must be appointed. Individuals must be 18 or older and have a
                                    valid Indian address. Individuals or organizations (such as businesses) can be
                                    designated partners. Foreign nationals, foreign corporations, and limited liability
                                    partnerships can all be designated as Designated Partners.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false"
                                aria-controls="collapseThree">
                                How much does an LLP cost?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The cost of creating an LLP in India is determined by
                                    the number of partners, their respective contributions, and any additional
                                    registration expenses. Setting up an LLP in India incurs additional expenditures,
                                    such as professional fees, stamp duty, and other registration requirements.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                aria-controls="collapseFour">
                                Is GST required for LLPs?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Yes, all Limited Liability Partnerships (LLPs) must
                                    pay items and Services Tax (GST) depending on the services or items they provide.
                                    LLPs must obtain a GST registration and submit GST returns on a regular basis.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                                aria-controls="collapseFive">
                                What is a digital signature certificate (DSC)?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">A digital signature certificate (DSC) is a mechanism
                                    for electronically identifying the sender or signee in digital transactions. The
                                    Ministry of Corporate Affairs (MCA) requires it for certain partners in specified
                                    processes.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false"
                                aria-controls="collapseSix">
                                What is the DPIN (Designated Partner Identification Number)?
                            </button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">A DPIN is a unique identifying number provided to both
                                    present and future designated partners in a Limited Liability Partnership (LLP). All
                                    current and future directors must receive a DPIN.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false"
                                aria-controls="collapseSeven">
                                How long does it take to form an LLP?
                            </button>
                        </h2>
                        <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The timeframe for LLP incorporation is determined by
                                    document submission and government approvals. BizRegistro can help you form an LLP
                                    within 14-20 days.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false"
                                aria-controls="collapseEight">
                                Do LLPs allow foreign direct investment (FDI)?
                            </button>
                        </h2>
                        <div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The Foreign Investments Promotion Board (FIPB) allows
                                    FDI through the automated procedure in an LLP. Foreign Institutional Investors and
                                    Foreign Capital Investors cannot invest in LLPs.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false"
                                aria-controls="collapseNine">
                                Can we convert a Partnership Firm into an LLP?
                            </button>
                        </h2>
                        <div id="collapseNine" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">An existing partnership firm or a Company that is
                                    unlisted can be converted into an LLP. This conversion into an LLP brings in many
                                    benefits.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                aria-controls="collapseTwo">
                                What documents are required for incorporating an LLP?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">For the Partners:</p>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="service-details">
                                            <div class="details-meta">
                                                <ul class="style-none list-item">
                                                    <li class="fs-5 text-dark mb-0">
                                                        PAN or Passport
                                                    </li>
                                                    <li class="fs-5 text-dark mb-0">
                                                        Any Identity proof
                                                    </li>
                                                    <li class="fs-5 text-dark mb-0">
                                                        Bank statements
                                                    </li>
                                                    <li class="fs-5 text-dark mb-0">
                                                        Registered office proof
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="service-details">
                                            <div class="details-meta">
                                                <ul class="style-none list-item">
                                                    <li class="fs-5 text-dark mb-2 pl-2">
                                                        NOC from the landlord to use the premises of the registered
                                                        office
                                                    </li>
                                                    <li class="fs-5  text-dark mb-2 pl-2">
                                                        Any utility bills of the premises which are not less than two
                                                        months.
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false"
                                aria-controls="collapseEleven">
                                Is LLP a good idea?
                            </button>
                        </h2>
                        <div id="collapseEleven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">A Limited Liability Partnership (LLP) is a hybrid of a
                                    partnership and a limited company that combines the benefits of both.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwell" aria-expanded="false"
                                aria-controls="collapseTwell">
                                What are the LLP compliance requirements?
                            </button>
                        </h2>
                        <div id="collapseTwell" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">An LLP is expected to file. 1. Fill out Form 11 to
                                    file your LLP annual return. 2. Final Statement of Account and Solvency 3. Income
                                    Tax Returns.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThirty" aria-expanded="false"
                                aria-controls="collapseThirty">
                                Is it possible for an LLP to raise money?
                            </button>
                        </h2>
                        <div id="collapseThirty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">An LLP cannot collect contributions from the public in
                                    any way. In an LLP, only partners may contribute capital, and their liability is
                                    restricted to the amount of their contribution.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFourty" aria-expanded="false"
                                aria-controls="collapseFourty">
                                What is an LLP registration?
                            </button>
                        </h2>
                        <div id="collapseFourty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">LLP Registration is the registration of an entity that
                                    provides the advantages of a Company and the flexibility of a Partnership firm in a
                                    Single organization.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFifty" aria-expanded="false"
                                aria-controls="collapseFifty">
                                Which is better: LLP or Private Limited Company?
                            </button>
                        </h2>
                        <div id="collapseFifty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">It is usually preferable to create an LLP over a
                                    Private Limited Company, even though both have the same features. Incorporating an
                                    LLP is less expensive than forming a Private Limited Company. Similarly, the LLP
                                    owner owns and controls the company. LLPs have fewer compliances than Private
                                    Limited Companies.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSixty" aria-expanded="false"
                                aria-controls="collapseSixty">
                                How can I form an LLP?
                            </button>
                        </h2>
                        <div id="collapseSixty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The process of forming an LLP is entirely online. All
                                    you have to do is submit the documents online. Our consultants will provide regular
                                    follow-ups.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSiventy" aria-expanded="false"
                                aria-controls="collapseSiventy">
                                How many people are needed to form an LLP?
                            </button>
                        </h2>
                        <div id="collapseSiventy" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">A minimum of two partners are necessary to form an
                                    LLP.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEighty" aria-expanded="false"
                                aria-controls="collapseEighty">
                                What are the advantages of an LLP?
                            </button>
                        </h2>
                        <div id="collapseEighty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">There are numerous reasons why someone should form an
                                    LLP. The registration fee is cheap. There is no requirement for a minimum
                                    contribution. There are no restrictions on the proprietors of the firm. It is not
                                    essential to conduct an audit. There is less tax compliance.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseNinty" aria-expanded="false"
                                aria-controls="collapseNinty">
                                How many people are needed to form an LLP?
                            </button>
                        </h2>
                        <div id="collapseNinty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">A Limited Liability Partnership must have at least two
                                    partners, but an LLP can have any number of partners.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwenty" aria-expanded="false"
                                aria-controls="collapseTwenty">
                                How to Become a Partner in an LLP?
                            </button>
                        </h2>
                        <div id="collapseTwenty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The selected Partner must be a natural person who is
                                    over the age of 18. The LLP Act of 2008 permits international nationals, including
                                    foreign companies, to form an LLP in India as long as at least one designated
                                    partner is Indian.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwentyone" aria-expanded="false"
                                aria-controls="collapseTwentyone">
                                How much capital is necessary to form a Limited Liability Partnership?
                            </button>
                        </h2>
                        <div id="collapseTwentyone" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">An LLP can be created with any amount of money; there
                                    is no minimum requirement. A partner may contribute both actual and intangible
                                    assets.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwentytwo" aria-expanded="false"
                                aria-controls="collapseTwentytwo">
                                What is the primary objective of a limited partnership?
                            </button>
                        </h2>
                        <div id="collapseTwentytwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The basic goal of a limited liability partnership
                                    (LLP) is to offer partners with limited liability protection while simultaneously
                                    allowing them to partake in the business's earnings and losses.</p>
                                <p class="fs-5 mb-5 text-justify">For additional information on the purpose of a limited
                                    liability partnership, please see our article.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwentythree" aria-expanded="false"
                                aria-controls="collapseTwentythree">
                                Who pays an LLP's debts?
                            </button>
                        </h2>
                        <div id="collapseTwentythree" class="accordion-collapse collapse"
                            data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">An LLP is responsible for its obligations, which means
                                    that the partners are not personally liable for any debts incurred by the LLP. But
                                    if an LLP can't pay its debts, the partners only have to pay out any money they've
                                    invested into the firm and nothing more.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwentyfour" aria-expanded="false"
                                aria-controls="collapseTwentyfour">
                                What are the restrictions of LLPs?
                            </button>
                        </h2>
                        <div id="collapseTwentyfour" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <div class="service-details">
                                    <div class="details-meta">
                                        <ul class="style-none list-item">
                                            <li class="fs-5 text-dark mb-1">A single person cannot form an LLP; at least
                                                two members are required.</li>
                                            <li class="fs-5 text-dark mb-1">Two foreigners cannot form an LLP without at
                                                least one Indian partner.</li>
                                            <li class="fs-5 text-dark mb-1">The LLP structure takes additional days to
                                                form.</li>
                                            <li class="fs-5 text-dark mb-1">Partners agree to donate some sum to the LLP
                                                firm.</li>
                                            <li class="fs-5 text-dark mb-1">Difficulty transferring ownership</li>
                                            <li class="fs-5 text-dark mb-1">FDI in LLP is permitted only through the
                                                government method. FDI in LLP through automatic means is not permitted.
                                            </li>
                                            <li class="fs-5 text-dark mb-1">LLPs cannot raise External Commercial
                                                Borrowing ("ECB").</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>