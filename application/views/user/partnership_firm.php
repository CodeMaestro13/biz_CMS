<div class="hero-banner-six pt-130 md-pt-110 position-relative">
    <div class="container position-relative">
        <div class="row justify-content-between">
            <div class="col-md-6 wow fadeInLeft">
                <div class="pt-20 pb-20">
                    <p style="margin-bottom: 0;"> <span style="color:#1360ac"> Maharashtra's No. 1 </span> Trusted Business License Provider</p>
                    <h1 class="hero-heading fw-bold fs-1">
                        Partnership Firm Registration Online
                    </h1>
                    <p class="text-lg lg-pt-30 pb-10 lg-pb-5 fs-5 text-dark ">For partnership registration, two or more
                        people must come together as partners, agree on a firm name and enter into a partnership deed.
                        Apply with BizRegistro.</p>
                    <!--<div class="row pt-0 mt-0">
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-5 text-dark">Simple to begin</li>
                                        <li class="fs-5 text-dark">Legal agreement</li>
                                        <li class="fs-5 text-dark">Improve credibility</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-5 text-dark">Tax Benefits</li>
                                        <li class="fs-5 text-dark">Ease of Formation</li>
                                        <li class="fs-5 text-dark">Flexible Decision-Making</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>-->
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
                                                    <div class="title"> <b>Partnership Firm Registration</b></div>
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
                                                                    class="servicess1" <?=$opt['servicesTblId']==2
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
                                <div class="title"> <b>Partnership Firm Registration</b></div>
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
                                                <?=$opt['servicesTblId']==2 ? 'checked' : '' ?> value="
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
                    <h2 class="hero-heading fw-bold pb-0 mb-0 fs-1 text-dark text-center">Partnership Firm Registration</h2>
                </div>
                <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">A partnership firm's simplicity and flexibility
                    make it a popular option for entrepreneurs. This makes possible for several people to band together and pool
                    their resources, know-how, and abilities to manage a company. The first step in formalizing your partnership
                    and guaranteeing its legal status is to register your partnership business.</p>
            </div>
        </div>
            <p class="fs-5 m-0 mb-1 fst-normal text-justify text-dark">We at BizRegistro are aware of how difficult it may
                be to navigate the complexities of partnership firm registration. For this reason, we provide a thorough and
                hassle-free partnership firm registration solution that is tailored to your requirements. Our knowledgeable
                team of professionals helps you through every stage of the registration procedure, whether you are a
                brand-new startup or an established unregistered partnership wishing to formalize your firm.</p>
            <p class="fs-5 m-0 mb-1 fst-normal text-justify text-dark" id="partnership-firms">Get in touch with us right now
                to find out more and begin building your partnership business</p>
    </div>
</div>
<div class="service-details mt-10 lg-mt-80 mb-20 lg-mb-40">
    <div class="container">
        <div class="row">
            <div class="col-xxl-9 col-lg-8 order-lg-last">
                <div class="details-meta ps-xxl-5 ps-xl-3">
                    <h2 class="fs-3 mb-0">Partnership Firms</h2>
                    <p class="fs-5 text-dark mb-5 text-justify">One of the essential frameworks for conducting business
                        is a partnership. It comes to pass when two or more people band together to launch a commercial
                        endeavor and divide profits in line with a predetermined ratio. This type of company includes a
                        wide range of crafts, <span id="regulation-of-partnership-firm-registration-law"></span> jobs,
                        and careers. One significant benefit is that, compared to businesses, partnership firms have
                        comparatively less regulatory requirements.</p>
                    <h2 class="fs-3 mb-0">Regulation of Partnership Firm Registration Law</h2>
                    <p class="fs-5 text-dark mb-5 text-justify">The Indian Partnership Act of 1932 governs partnership
                        firms' operations in India. The people who come together to form a partnership firm are called
                        partners, and the establishment of the partnership firm is predicated on a written contract
                        between <span id="partnership-deed"></span> these people. Usually, the arrangement between
                        partners is called a "partnership deed."</p>
                    <h2 class="fs-3 mb-0">Partnership Deed</h2>
                    <p class="fs-5 text-dark mb-5 text-justify">A legal document that describes the terms and conditions
                        of a partnership is called a partnership deed. It contains information on things like the
                        partners' responsibilities and rights, how earnings are split, how much each partner contributed
                        initially, and how long the partnership will last.</p>
                    <p class="fs-5 text-dark mb-5 text-justify">This document is important because it defines duties and
                        responsibilities explicitly, preventing misunderstandings and conflicts between partners. <span
                            id="who-can-be-a-partner"></spam> It also acts as evidence of the partnership's existence
                            and can be utilized to settle legal issues.</p>
                    <h2 class="fs-3 mb-0 mt-10">Who Can Be a Partner in India's Partnership Firms?</h2>
                    <p class=" fs-5 text-dark mb-5 text-justify">In order to join an Indian partnership firm as a
                        partner, you must fulfill the following requirements:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Legal and Mental Fitness:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-0">In order to enter into a
                                        contract, you must be of legal age, not underage, not bankrupt, and not legally
                                        barred from doing so.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Registered Partnership Companies:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-0">A registered partnership
                                        company is able to collaborate with other companies.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Head of a Hindu Family:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-0"> If a Hindu Undivided Family
                                        (HUF) leader provides their own expertise and labor to the partnership, they are
                                        eligible to be a partner.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Companies as Partners:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-0">If their goals allow it,
                                        companies, which are regarded as legal entities, can also be partners.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Trustees of Particular Trusts:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-0"
                                        id="advantages-of-a-partnership-firm">Unless specifically stated otherwise,
                                        trustees of private, family, or Hindu trusts may enter into partnerships.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h3 class="fs-3 mb-0 mt-0">Advantages of a Partnership Firm</h3>
                    <p class=" fs-5 text-dark mb-5 text-justify">The following is a list of benefits of a partnership
                        firm:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Forming a Partnership:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-0">Compared to other business
                                        structures, partnership firms are more simple and inexpensive to form, requiring
                                        few documentation.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Diverse Skill Sets:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-0">Partners can improve the
                                        business's overall capabilities by bringing a variety of skills, information,
                                        and resources to the table.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Shared Financial Burden:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-0"> By splitting up the costs and
                                        duties, partners can better manage their finances on an individual basis.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Benefits related to taxes:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-0">Partnership firms are exempt
                                        from paying income taxes. Rather, profits are subject to taxation at the
                                        individual tax rates of each partner, potentially resulting in tax savings.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Flexible Decision-Making:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-0">Because partners have a voice
                                        in the operations and direction of the company, partnerships promote flexible
                                        decision-making.</p>
                                </li>
                                <li class="fs-6 mb-2">
                                    <span class="fw-bolder fs-5 text-dark">Greater Access to Capital:</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-0"
                                        id="importance-of-registering-a-partnership-firm">Partners can contribute
                                        capital, and more partners can be joined to raise extra funds for the company.
                                    </p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h3 class="fs-3 mb-0 mt-10">Importance of Registering a Partnership Firm</h3>
                    <p class="text-justify fw-normal text-dark mb-5 pb-5 fs-5">While registering a partnership firm is
                        not legally needed under the Indian Partnership Act, it provides numerous important benefits and
                        is regarded advisable:</p>
                    <ol class="list-group-numbered">
                        <li class="list-group-item text-dark text-justify fs-5">
                            <span class="fw-bolder fs-5 text-dark">Legal Standing:</span>
                            <p class="fs-5 text-dark fw-normal text-justify mb-0">A registered partnership firm receives
                                legal status. This enables partners to assert their contractual rights against another
                                partner or the firm. Unregistered partnership firms, on the other hand, have fewer
                                options for legal action.</p>
                        </li>
                        <li class="list-group-item text-dark text-justify fs-5">
                            <span class="fw-bolder fs-5 text-dark">Suing Third Parties</span>
                            <p class="fs-5 text-dark fw-normal text-justify mb-0">Registered firms may pursue third
                                parties to assert their contractual rights, whereas unregistered firms do not have this
                                legal protection. Unregistered businesses cannot bring legal action against third
                                parties.</p>
                        </li>
                        <li class="list-group-item text-dark text-justify fs-5">
                            <span class="fw-bolder fs-5 text-dark">Claiming Set-Off</span>
                            <p class="fs-5 text-dark fw-normal text-justify mb-0">Registered businesses can use set-off
                                or other legal remedies to enforce agreements. Unregistered businesses do not have this
                                legal advantage in proceedings taken against them.</p>
                        </li>
                    </ol>
                    <h3 class="fs-3 mb-0 mt-20 text-justify">Obtaining UDYAM Registration for Proprietorship</h3>
                    <p class="text-justify fw-normal mb-5 pb-5 fs-5 text-dark">Udyam Registration can be obtained online
                        to avail various benefits available for small and medium sized businesses. Once the GST
                        registration is obtained, the BizRegistro team would help obtain UDYAM registration by
                        submitting Aadhaar card, PAN card and GST certificate to Government.</p>

                    <h3 class="fs-3 mb-0 mt-20 text-justify">Bank Account for Proprietorship</h3>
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
                            may also accept the Importer Exporter <span id="application-for-registration"></span> Code
                            (IEC) that the DGFT office issues to the private firm as identification.</li>
                    </ol>
                    <h2 class="fs-3 mb-0 mt-20 text-justify">Application for Registration</h2>
                    <p class="text-justify fw-normal text-dark mb-5 pb-5 fs-5">Partners must apply to the Registrar of
                        Firms, providing firm details, partners' names and addresses, and the firm's term.</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-2">The Name of the Partnership Firm</li>
                                <li class="fs-6 mb-2">The main place of business</li>
                                <li class="fs-6 mb-2">The location of any other sites where the corporation conducts
                                    business.</li>
                                <li class="fs-6 mb-2">The date on which partners joined</li>
                                <li class="fs-6 mb-2">Names and addresses of partners</li>
                                <li class="fs-6 mb-2">Duration of the firm</li>
                            </ul>
                        </div>
                    </div>
                    <h3 class="fs-3 mb-0 mt-20 test-justify">Obtain the certificate of registration.</h3>
                    <p class="text-justify fw-normal text-dark mb-5 pb-5 fs-5">Following verification by the Registrar
                        of Firms, if the Registrar approves the application, a Certificate of Registration will be
                        issued to certify the partnership firm's registration. This certificate certifies the firm's
                        registration with the Registrar of Firms.</p>
                    <h3 class="fs-3 mb-0 mt-10 test-justify">Apply for the PAN and TAN.</h3>
                    <p class="text-justify fw-normal text-dark mb-5 pb-5 fs-5">To obtain a Permanent Account Number
                        (PAN) and a Tax Deduction and Collection Account Number (TAN), <span
                            id="documents-required-for-partnership-firm-registration"></span> contact the Income Tax
                        Department. These figures are critical in tax-related matters.</p>
                    <h2 class="fs-3 mb-0 mt-10">Documents Required For Partnership Firm Registration</h2>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mt-2 mb-2">PAN Card</li>
                                <li class="fs-5 text-dark mb-2">PAN of Partners</li>
                                <li class="fs-5 text-dark mb-2">Aadhar Card</li>
                                <li class="fs-5 text-dark mb-2">AADHAR of Partners</li>
                                <li class="fs-5 text-dark mb-2">Rental Agreement</li>
                                <li class="fs-5 text-dark mb-2">Electricity Bill</li>
                                <li class="fs-5 text-dark mb-2" id="partnership-firm-registration-faq">NOC from Landlord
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
                            <li><a href="#partnership-firms" class="d-flex align-items-center w-100 active"
                                    title="Partnership Firms">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_72.svg"
                                        alt="Partnership Firms" title="Partnership Firms" class="lazy-img">
                                    <span class="text-justify">Partnership Firms</span>
                                </a></li>
                            <li><a href="#regulation-of-partnership-firm-registration-law"
                                    class="d-flex align-items-center w-100 active"
                                    title="Regulation of Partnership Firm Registration Law">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_72.svg"
                                        alt="Regulation of Partnership Firm Registration Law"
                                        title="Regulation of Partnership Firm Registration Law" class="lazy-img">
                                    <span class="text-justify">Regulation of Partnership Firm Registration Law</span>
                                </a></li>
                            <li><a href="#partnership-deed" class="d-flex align-items-center w-100 active"
                                    title="Partnership Deed">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_72.svg"
                                        alt="Partnership Deed" title="Partnership Deed" class="lazy-img">
                                    <span class="text-justify">Partnership Deed</span>
                                </a></li>
                            <li><a href="#who-can-be-a-partner" class="d-flex align-items-center w-100 active"
                                    title="Who Can Be a Partner in India's Partnership Firms?">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_72.svg"
                                        alt="Who Can Be a Partner in India's Partnership Firms?"
                                        title="Who Can Be a Partner in India's Partnership Firms?" class="lazy-img">
                                    <span class="text-justify">Who Can Be a Partner in India's Partnership Firms?</span>
                                </a></li>
                            <li><a href="#advantages-of-a-partnership-firm"
                                    class="d-flex align-items-center w-100 active"
                                    title="Advantages of a Partnership Firm">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_72.svg"
                                        alt="Advantages of a Partnership Firm" title="Advantages of a Partnership Firm"
                                        class="lazy-img">
                                    <span class="text-justify">Advantages of a Partnership Firm</span>
                                </a></li>
                            <li><a href="#importance-of-registering-a-partnership-firm"
                                    class="d-flex align-items-center w-100 active"
                                    title="Importance of Registering a Partnership Firm">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_73.svg"
                                        alt="Importance of Registering a Partnership Firm"
                                        title="Importance of Registering a Partnership Firm" class="lazy-img">
                                    <span class="text-justify">Importance of Registering a Partnership Firm</span>
                                </a></li>
                            <li><a href="#application-for-registration" class="d-flex align-items-center w-100 active"
                                    title="Application for Registration">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_74.svg"
                                        alt="Application for Registration" title="Application for Registration"
                                        class="lazy-img">
                                    <span class="text-justify">Application for Registration</span>
                                </a></li>
                            <li><a href="#documents-required-for-partnership-firm-registration"
                                    class="d-flex align-items-center w-100 active"
                                    title="Documents Required For Partnership Firm Registration">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_75.svg"
                                        alt="Documents Required For Partnership Firm Registration"
                                        title="Documents Required For Partnership Firm Registration" class="lazy-img">
                                    <span class="text-justify">Documents Required For Partnership Firm
                                        Registration</span>
                                </a></li>
                            <li><a href="#partnership-firm-registration-faq"
                                    class="d-flex align-items-center w-100 active"
                                    title="Partnership Firm Registration FAQ's">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_77.svg"
                                        alt="Partnership Firm Registration FAQ's"
                                        title="Partnership Firm Registration FAQ's" class="lazy-img">
                                    <span class="text-justify">Partnership Firm Registration FAQ's</span>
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
                                    <div class="title"> <b>Partnership Firm Registration</b></div>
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
                                <input type="hidden" name="service[]" value="2">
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
                    <h2 class="text-center pt-20 fs-3">Partnership Firm Registration FAQ's</h2>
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
                                What is the process of registering a partnership?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">In India, partnership registration is the legal
                                    formalization of a partnership firm through an application filed with the Registrar
                                    of Firms under the Indian Partnership Act, 1932. The registration process entails
                                    giving information about the partnership firm, such as its name, location, partner
                                    details, and the terms and conditions of the partnership agreement.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                aria-controls="collapseTwo">
                                Who is qualified for partnership?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">According to the Indian Partnership Act, the following
                                    individuals or entities are entitled to become partners in a partnership firm:</p>
                                <div class="service-details">
                                    <div class="details-meta">
                                        <ul class="style-none list-item">
                                            <li class="fs-6 mb-2">
                                                <span class="fw-bolder fs-5 text-dark">Individual:</span>
                                                <p class="fs-5 text-dark fw-normal text-justify mb-0">Any person who is
                                                    of sound mind, not a minor, not an undercharged insolvent, and not
                                                    legally prohibited from entering into a contract can become a
                                                    partner in a partnership firm.</p>
                                            </li>
                                            <li class="fs-6 mb-2">
                                                <span class="fw-bolder fs-5 text-dark">Firm:</span>
                                                <p class="fs-5 text-dark fw-normal text-justify mb-0">A registered
                                                    partnership firm may become a partner in another partnership firm.
                                                </p>
                                            </li>
                                            <li class="fs-6 mb-2">
                                                <span class="fw-bolder fs-5 text-dark">Hindu Undivided Family
                                                    (HUF):</span>
                                                <p class="fs-5 text-dark fw-normal text-justify mb-0">A HUF's Karta can
                                                    become a partner in a partnership firm provided he contributes his
                                                    self-acquired or personal talent and labor to the firm.</p>
                                            </li>
                                            <li class="fs-6 mb-2">
                                                <span class="fw-bolder fs-5 text-dark">Company:</span>
                                                <p class="fs-5 text-dark fw-normal text-justify mb-0">Companies are
                                                    juristic persons and can become partners in a partnership firm if
                                                    their objects permit it.</p>
                                            </li>
                                            <li class="fs-6 mb-2">
                                                <span class="fw-bolder fs-5 text-dark">Trustees:</span>
                                                <p class="fs-5 text-dark fw-normal text-justify mb-0">Trustees of
                                                    private religious trusts, family trusts, and Hindu mutts can enter
                                                    into partnerships unless their constitutions or objects forbid it.
                                                </p>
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
                                data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false"
                                aria-controls="collapseThree">
                                Is it required to register a partnership?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Registration as a partner in a partnership firm is not
                                    required in India. However, if a new partner enters the partnership firm, the
                                    partnership deed should be updated and a supplementary agreement signed. While
                                    registration of partners is not necessary, the partnership firm must be registered
                                    with the Registrar of Firms under the Indian Partnership Act of 1932.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                aria-controls="collapseFour">
                                How much capital is necessary to form a partnership?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">A partnership firm can be founded with any amount of
                                    cash. There are no specific minimum requirements.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                                aria-controls="collapseFive">
                                What are the benefits of establishing a Partnership firm?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">It is highly recommended to register a partnership
                                    firm because a registered partnership firm can file an action in any court against
                                    any of the partners or company to enforce any claim deriving from the contract
                                    referred to in the Partnership Act. Furthermore, only a Registered Partnership Firm
                                    can seek set-off or other proceedings in a disagreement with another party.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false"
                                aria-controls="collapseSix">
                                Is a partnership firm considered a separate legal entity?
                            </button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The Partnership firm and the partners are the same in
                                    the eyes of the law. In Partnership firms, the liability of the Partners is also
                                    unlimited and all the Partners are said to be jointly and severally liable for the
                                    liabilities of the firm. Hence, No Partnership firm doesn't have separate legal
                                    existence of its own.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false"
                                aria-controls="collapseSeven">
                                Is it mandatory for partnerships to file income tax returns?
                            </button>
                        </h2>
                        <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">A partnership firm must file income tax returns
                                    regardless of the amount of profits or losses produced by its partners.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false"
                                aria-controls="collapseEight">
                                Can someone transfer to a partnership firm?
                            </button>
                        </h2>
                        <div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">There are constraints on transferring ownership
                                    interests in a partnership firm. A partner cannot transfer his or her interest in
                                    the firm to another person without the approval of the other partners.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false"
                                aria-controls="collapseNine">
                                What is a Partnership Deed?
                            </button>
                        </h2>
                        <div id="collapseNine" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">A partnership deed is an agreement between partners
                                    that specifies the conditions and rules of the partnership.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false"
                                aria-controls="collapseTen">
                                Why is a Partnership Deed necessary?
                            </button>
                        </h2>
                        <div id="collapseTen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The Partnership Deed establishes all of the
                                    Partnership's Terms and Conditions. It regulates each partner's rights and duties. A
                                    Partnership deed is an extremely important document.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false"
                                aria-controls="collapseEleven">
                                How do I transfer to my partnering firm?
                            </button>
                        </h2>
                        <div id="collapseEleven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">There are constraints on transferring the Partnership
                                    Firm. A partner may not transfer his or her interest in the firm to anyone without
                                    the permission of the other partners.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwell" aria-expanded="false"
                                aria-controls="collapseTwell">
                                Is an audit required for a partnership?
                            </button>
                        </h2>
                        <div id="collapseTwell" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Partnerships do not need to prepare audited financial
                                    statements on an annual basis. However, a tax audit may be required based on
                                    turnover and other factors.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThirty" aria-expanded="false"
                                aria-controls="collapseThirty">
                                Can I transform my partnership into a company or LLP?
                            </button>
                        </h2>
                        <div id="collapseThirty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Yes, there is a specific method for transforming a
                                    partnership into a company or LLP. However, the method is complicated and
                                    time-consuming. It would be prudent for an entrepreneur to consider forming an LLP
                                    or a company rather than a partnership.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFourty" aria-expanded="false"
                                aria-controls="collapseFourty">
                                How can I open a bank account for a partnership firm?
                            </button>
                        </h2>
                        <div id="collapseFourty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">To open a bank account for a partnership firm, a
                                    registered partnership deed, as well as the Partner's name and address evidence,
                                    must be submitted.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFifty" aria-expanded="false"
                                aria-controls="collapseFifty">
                                How will BizRegistro assist you with partnership firm registration?
                            </button>
                        </h2>
                        <div id="collapseFifty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">An associate from BizRegistro will understand your
                                    business needs and assist you in establishing a Partnership firm by creating the
                                    Partnership deed. Based on the requirements, we also assist partnership firms in
                                    becoming Registered Partnership Firms.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSixty" aria-expanded="false"
                                aria-controls="collapseSixty">
                                How many persons are needed to create a partnership firm?
                            </button>
                        </h2>
                        <div id="collapseSixty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">A partnership requires at least two members and can
                                    have up to twenty partners.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSiventy" aria-expanded="false"
                                aria-controls="collapseSiventy">
                                Who can become a Partner in a Partnership firm?
                            </button>
                        </h2>
                        <div id="collapseSiventy" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">An individual who is an Indian citizen and a resident
                                    of India can form a partnership firm. Nonresident Indians and individuals of Indian
                                    origin can only invest in a Partnership with the government's approval.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEighty" aria-expanded="false"
                                aria-controls="collapseEighty">
                                What documents are needed to register a partnership firm?
                            </button>
                        </h2>
                        <div id="collapseEighty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Partners must produce a PAN card along with
                                    confirmation of identification and address. It is advised that a partnership deed be
                                    drafted and signed by all partners.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>