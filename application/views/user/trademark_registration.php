<div class="hero-banner-six pt-130 md-pt-110 position-relative">
    <div class="container position-relative">
        <div class="row justify-content-between">
            <div class="col-md-6 wow fadeInLeft">
                <div class="pt-20 pb-20">
                    <p style="margin-bottom: 0;"> <span style="color:#1360ac"> Maharashtra's No. 1 </span> Trusted Business License Provider</p>
                    <h1 class="hero-heading fw-bold fs-1">
                        Trademark Registration Online
                    </h1>
                    <p class="text-lg lg-pt-30 pb-10 lg-pb-5 fs-5 text-dark ">Apply for trademark registration through
                        BizRegistro & protect your brand for 10 years. We offer expert assistance throughout the
                        process. Get Started!</p>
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
                                        <li class="fs-5 text-dark mb-0">Flexible Business Decisions</li>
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
                                                                    class="servicess1" <?=$opt['servicesTblId']==8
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
                                                <?=$opt['servicesTblId']==8 ? 'checked' : '' ?> value="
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
        // Additional validation for checkboxes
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
                    <h2 class="hero-heading fw-bold pb-0 mb-0 fs-1 text-dark text-center">Trademark Registration</h2>
                </div>
                <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">In the competitive field of business, a product
                    brand name and unique selling points are often what make it stand out. These components—which might include
                    everything from packaging design to ads and logos—combine to form that is known as a trademark. Protecting
                    your brand identification has become much more important in the current digital world.  </p>
            </div>
        </div>
        <p class="fs-5 m-0 mb-1 fst-normal text-justify text-dark"> Trademark
                    registration is still an essential step to ensure the exclusivity and uniqueness of your goods and services,
                    whether you are starting a new company, running an existing one, or going it alone. At BizRegistro, we recognize how critical it is to
            preserve the integrity of your brand and guarantee the uniqueness of your goods and services in the
            competitive marketplace of today. For this reason, we provide professional help with trademark applications.
            Whether you're a dynamic startup, an established business, or an individual entrepreneur, our dedicated team
            is here to guide you through the intricate trademark registration process.</p>
        <p class="fs-5 m-0 mb-1 fst-normal text-justify text-dark" id="what-is-a-trademark">Let BizRegistro be your
            trusted partner in securing your brand's identity and protecting your intellectual property.</p>
    </div>
</div>
<div class="service-details mt-10 lg-mt-80 mb-20 lg-mb-40">
    <div class="container">
        <div class="row">
            <div class="col-xxl-9 col-lg-8 order-lg-last">
                <div class="details-meta ps-xxl-5 ps-xl-3">
                    <h2 class="fs-3 mb-0">What is a Trademark?</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">According to Section 2(zb) of the Indian
                        Trademarks Act of 1999, a trademark is a distinguishing mark that sets goods or services apart
                        from those of rival companies in the market. It includes a wide range of components, including
                        designs, emotions, symbols, and any distinguishable characteristic associated with a particular
                        brand. It is remarkable that trademarks are obtainable by a wide range of organizations and
                        individuals due <span id="what-justifies-registering-a-trademark"></span> to their openness for
                        ownership by individuals, corporations, or legal entities.</p>
                    <h2 class="fs-3 mb-0">What Justifies Registering a Trademark? </h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">Your rights to use the mark in connection with
                        your products or services are safeguarded by trademark registration. It provides a strong
                        defense against infringement and gives you the ability to take on anyone using your trademark
                        without authorization. <span id="who-can-apply-for-trademark-registration"></span> After a
                        trademark is successfully registered, it can be renewed indefinitely and is valid for ten years
                        from the date of filing.</p>
                    <h2 class="fs-3 mb-0">Who can Apply for Trademark Registration?</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">A broad range of organizations and people are
                        eligible to register a trademark, including:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 fw-normal text-dark mb-2">People</li>
                                <li class="fs-5 fw-normal text-dark mb-2">co-owners of a business</li>
                                <li class="fs-5 fw-normal text-dark mb-2">proprietorship businesses</li>
                                <li class="fs-5 fw-normal text-dark mb-2">Partnership companies (up to ten partners)
                                </li>
                                <li class="fs-5 fw-normal text-dark mb-2">Partnerships with Limited Liability (LLPs)
                                </li>
                                <li class="fs-5 fw-normal text-dark mb-2">Indian businesses</li>
                                <li class="fs-5 fw-normal text-dark mb-2">International businesses</li>
                                <li class="fs-5 fw-normal text-dark mb-2">Assurances</li>
                                <li class="fs-5 fw-normal text-dark mb-2">Communities</li>
                            </ul>
                        </div>
                    </div>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify" id="why-is-trademark-registration-important">
                        This openness guarantees that different companies and organizations can protect their brand
                        identities by registering trademarks.</p>
                    <h2 class="fs-3 mb-0">Why Is Trademark Registration Important? </h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">Trademark registration in India is critical
                        for protecting your brand and preventing others from using similar signs. It grants you legal
                        rights to your brand, increases its worth, <span
                            id="types-of-trademark-registrations-in-india"></span> and reassures buyers about the
                        quality of your products or services. It also helps to increase brand recognition and customer
                        trust.</p>
                    <h2 class="fs-3 mb-0">Types of Trademark Registrations in India </h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">Different trademark registrations are made in
                        India for a variety of reasons, all with the goal of giving customers the ability to identify
                        goods and services linked to certain producers or suppliers. Here, we examine the many types of
                        trademark registrations that are accessible:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mb-2">
                                    <h3 class="fw-bolder fs-5 mb-0">Product Mark</h3>
                                    <p class="text-justify fw-normal mb-1">This kind of trademark is applied to
                                        commodities or products to help identify where they came from and protect a
                                        business's reputation. Since they relate to tangible goods, trademark
                                        applications under classes 1-34 are usually categorized as product marks.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <h3 class="fw-bolder fs-5 mb-0">Service Mark</h3>
                                    <p class="text-justify fw-normal mb-1">A service mark, like a product mark,
                                        identifies services rather than tangible objects. Service marks are largely used
                                        to distinguish specific service providers from one another. Trademark
                                        applications in classes 35-45 are frequently viewed as service marks relating to
                                        service offers.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <h3 class="fw-bolder fs-5 mb-0">Collective Mark</h3>
                                    <p class="text-justify fw-normal mb-1">A collective brand communicates distinctive
                                        features of products or services associated with a particular group. It enables
                                        individuals or organizations to protect and represent goods and services
                                        collectively. The trademark holder could be an association, a public
                                        institution, or a Section 8 corporation.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <h3 class="fw-bolder fs-5 mb-1">Certification Mark</h3>
                                    <p class="text-justify fw-normal mb-1">These marks are issued by the owner to
                                        signify a product's origin, composition, quality, or other relevant information.
                                        Certification marks create product standards and ensure that the product
                                        satisfies specified quality norms. They are widely used in packaged goods, toys,
                                        and electronics.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <h3 class="fw-bolder fs-5 mb-1">Shape Mark</h3>
                                    <p class="text-justify fw-normal mb-1">Shape marks are used to secure a product's
                                        characteristic shape, allowing buyers to easily identify it as coming from a
                                        single manufacturer. Registration is based on the shape being considered
                                        distinctive.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <h3 class="fw-bolder fs-5 mb-1">Pattern Mark</h3>
                                    <p class="text-justify fw-normal mb-1">Pattern markings are used to identify objects
                                        with distinctive, custom-designed patterns. To be eligible for registration,
                                        these patterns must be distinct and recognized.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <h3 class="fw-bolder fs-5 mb-1">Sound Mark</h3>
                                    <p class="text-justify fw-normal mb-1">Sound marks are distinctive noises related
                                        with a supplier's products or services. Sound logos, sometimes known as audio
                                        mnemonics, are frequently heard at the beginning and finish of ads. In India, an
                                        example is the IPL theme song.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">These many types of trademark registrations
                        give businesses and entities the freedom to protect their brand identification based on their
                        distinctive services and market position.</p>
                    <h2 class="fs-3 mb-0">Choosing the appropriate trademark class</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">Trademark classes are an important component
                        of the registration procedure since they divide goods and services into 45 unique categories.
                        The precise selection of the appropriate class is critical since it impacts the validity of your
                        trademark registration for your company's goods or services. If your organization operates
                        across numerous sectors falling under distinct classes, it's vital.</p>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">In India, some commonly chosen trademark
                        classes include:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder">Class 9:</span>
                                    <p class="text-justify fw-normal mb-1">Encompassing computer software and
                                        electronics</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder">Class 25:</span>
                                    <p class="text-justify fw-normal mb-1">Covering clothing</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder">Class 35:</span>
                                    <p class="text-justify fw-normal mb-1">About business management and advertising</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder" id="trademark-search">Class 41:</span>
                                    <p class="text-justify fw-normal mb-1">Related to education and entertainment</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0">Trademark search </h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">Before filing a trademark, a thorough
                        trademark search is essential. This stage is essential for ensuring your brand's integrity and
                        exclusivity. An online trademark search comprises providing the brand name and relevant class
                        for review. This careful search helps to uncover pre-existing trademarks in the market, allowing
                        for the assessment of potential conflicts and, finally, assuring the protection of your brand.
                        <span id="required-documents-and-details"></span> BizRegistro offers online trademark search
                        tools and support to help you navigate this important procedure and make informed decisions
                        about your trademark registration.</p>
                    <h2 class="fs-3 mb-0">Required Documents and Details for Online Trademark Registration </h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">To begin the online trademark registration
                        procedure in India, you will need to provide the following preliminary information: </p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mb-2">
                                    <p class="text-justify fw-normal mb-1"><span class="fw-bolder">Applicant's
                                            Name:</span> The name of the person, company, or entity filing for trademark
                                        registration. </p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <p class="text-justify fw-normal mb-1"><span class="fw-bolder">Business Type:</span>
                                        Indicate the type of business entity, such as sole proprietorship, partnership,
                                        or private limited company.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <p class="text-justify fw-normal mb-1"><span class="fw-bolder">Business
                                            Objectives:</span> Please provide a brief description of your company's
                                        objectives or operations. </p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <p class="text-justify fw-normal mb-1"><span class="fw-bolder">Brand/Logo/Slogan
                                            Name:</span> Clearly state the name, logo, or slogan you seek to trademark.
                                    </p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <p class="text-justify fw-normal mb-1" id="trademark-symbols-and-their-uses"><span
                                            class="fw-bolder">Registration Address:</span> Please include the official
                                        address of the entity asking for the trademark.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0">Trademark Symbols and Their Uses </h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">In general there are three types of symbols
                        and are used in different cases as explained below:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mb-2">
                                    <h3 class="fw-bolder fs-5 mb-0">R SYMBOL</h3>
                                    <p class="text-justify fw-normal mb-1">The R sign denotes that the trademark is
                                        registered and cannot be copied. This provides the highest level of protection
                                        for a registered brand. Simply said, once the R symbol is awarded to a
                                        trademark, it cannot be reused anywhere.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <h3 class="fw-bolder fs-5 mb-0">™ SYMBOL</h3>
                                    <p class="text-justify fw-normal mb-1">This symbol is used while waiting for the
                                        Registrar to review your application. This symbol prevents others from using the
                                        mark by saying that you are claiming ownership to it. The user may also gain
                                        common law trademark rights by employing the TM symbol.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <h3 class="fw-bolder fs-5 mb-0">SM SYMBOL</h3>
                                    <p class="text-justify fw-normal mb-1">The SM symbol indicates a service mark. Its
                                        objective is to communicate the validation of rights in the mark, particularly
                                        in relation to services such as banking or legal services, rather than physical
                                        items. Similar to the TM symbol, having an SM symbol does not guarantee legal
                                        protection for the owner's mark under trademark rules. <span
                                            id="trademark-vs-copyright-vs-patent"></span> Furthermore, a service mark's
                                        registration status has no bearing on the right to use the SM symbol.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0">Trademark vs Copyright vs Patent</h2>
                    <table class="table table-hover table-striped table-sm table-responsive table-bordered">
                        <thead>
                            <tr>
                                <th scope="col">SN.</th>
                                <th scope="col">Trademark</th>
                                <th scope="col">Patent</th>
                                <th scope="col">Copyright</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">1</th>
                                <td class="text-justify">What’s protected</td>
                                <td class="text-justify">Any word, phrase, symbol or design that recognizes and
                                    differentiates the source of one party's goods from those of another.</td>
                                <td class="text-justify">Inventions, such as procedure, manufacturer, composition,
                                    machines of matter as well as improvements to these.</td>
                            </tr>
                            <tr id="when-to-consider-udyam-registration">
                                <th scope="row">2</th>
                                <td class="text-justify">Requirements for protection</td>
                                <td class="text-justify">A mark must be distinguishable, in the sense that it must be
                                    able to identify the source of a certain good.</td>
                                <td class="text-justify">A fresh, valuable, and unusual invention is required.</td>
                            </tr>
                            <tr>
                                <th scope="row">3</th>
                                <td class="text-justify">Term of protection</td>
                                <td class="text-justify">As long as the mark is used in commerce.</td>
                                <td class="text-justify">20 years</td>
                            </tr>
                            <tr>
                                <th scope="row">4</th>
                                <td class="text-justify">Rights Granted</td>
                                <td class="text-justify">Right to use the mark and to prohibit others from using
                                    identical marks in a way that could create confusion about the goods or services'
                                    origin.</td>
                                <td class="text-justify">Right to restrict others from manufacturing, selling, or
                                    importing the patented invention. <span
                                        id="documents-required-for-trademark-registration"></span></td>
                            </tr>
                        </tbody>
                    </table>
                    <h2 class="fs-3 mb-0">Documents Required for Trademark Registration</h2>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mb-2">
                                    <h3 class="fw-bolder fs-5 mb-0">Incorporation Certificate</h3>
                                    <p class="text-justify fw-normal mb-1">If the trademark is registered under a
                                        company or LLP.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <h3 class="fw-bolder fs-5 mb-0">Partnership Deed</h3>
                                    <p class="text-justify fw-normal mb-1">If the trademark is registered under a
                                        partnership firm.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <h3 class="fw-bolder fs-5 mb-0">PAN Card</h3>
                                    <p class="text-justify fw-normal mb-1">Of the authorised signatory.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <h3 class="fw-bolder fs-5 mb-0">Aadhar Card</h3>
                                    <p class="text-justify fw-normal mb-1">Of the authorised signatory.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <h3 class="fw-bolder fs-5 mb-0">Form-48 Signed</h3>
                                    <p class="text-justify fw-normal mb-1">E-sign by using Aadhar authentication from
                                        E-sign Desk.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <h3 class="fw-bolder fs-5 mb-0">Logo</h3>
                                    <p class="text-justify fw-normal mb-1">Please upload the logo in black and white to
                                        ensure all colors of the trademark are covered under the registration.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2" id="trademark-registration-faq">
                                    <h3 class="fw-bolder fs-5 mb-0">MSME Certificate</h3>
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
                            <li><a href="#what-is-a-trademark" class="d-flex align-items-center w-100 active"
                                    title="What is a Trademark?">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_72.svg"
                                        alt="What is a Trademark?" title="What is a Trademark?" class="lazy-img">
                                    <span class="text-justify">What is a Trademark?</span>
                                </a></li>
                            <li><a href="#what-justifies-registering-a-trademark"
                                    class="d-flex align-items-center w-100 active"
                                    title="What Justifies Registering a Trademark?">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_73.svg"
                                        alt="What Justifies Registering a Trademark?"
                                        title="What Justifies Registering a Trademark?" class="lazy-img">
                                    <span class="text-justify">What Justifies Registering a Trademark?</span>
                                </a></li>
                            <li><a href="#who-can-apply-for-trademark-registration"
                                    class="d-flex align-items-center w-100 active"
                                    title="Who can Apply for Trademark Registration?">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_74.svg"
                                        alt="Who can Apply for Trademark Registration?"
                                        title="Who can Apply for Trademark Registration?" class="lazy-img">
                                    <span class="text-justify">Who can Apply for Trademark Registration?</span>
                                </a></li>
                            <li><a href="#why-is-trademark-registration-important"
                                    class="d-flex align-items-center w-100 active"
                                    title="Why Is Trademark Registration Important?">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_75.svg"
                                        alt="Why Is Trademark Registration Important?"
                                        title="Why Is Trademark Registration Important?" class="lazy-img">
                                    <span class="text-justify">Why Is Trademark Registration Important?</span>
                                </a></li>
                            <li><a href="#types-of-trademark-registrations-in-india"
                                    class="d-flex align-items-center w-100 active"
                                    title="Types of Trademark Registrations in India">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_77.svg"
                                        alt="Types of Trademark Registrations in India"
                                        title="Types of Trademark Registrations in India" class="lazy-img">
                                    <span class="text-justify">Types of Trademark Registrations in India</span>
                                </a></li>
                            <li><a href="#trademark-search" class="d-flex align-items-center w-100 active"
                                    title="Trademark search">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Trademark search" title="Trademark search" class="lazy-img">
                                    <span class="text-justify">Trademark search</span>
                                </a></li>
                            <li><a href="#required-documents-and-details" class="d-flex align-items-center w-100 active"
                                    title="Required Documents and Details for Online Trademark Registration">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Required Documents and Details for Online Trademark Registration"
                                        title="Required Documents and Details for Online Trademark Registration"
                                        class="lazy-img">
                                    <span class="text-justify">Required Documents and Details for Online Trademark
                                        Registration</span>
                                </a></li>
                            <li><a href="#trademark-symbols-and-their-uses"
                                    class="d-flex align-items-center w-100 active"
                                    title="Trademark Symbols and Their Uses">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Trademark Symbols and Their Uses" title="Trademark Symbols and Their Uses"
                                        class="lazy-img">
                                    <span class="text-justify">Trademark Symbols and Their Uses</span>
                                </a></li>
                            <li><a href="#trademark-vs-copyright-vs-patent"
                                    class="d-flex align-items-center w-100 active"
                                    title="Trademark vs Copyright vs Patent">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Trademark vs Copyright vs Patent" title="Trademark vs Copyright vs Patent"
                                        class="lazy-img">
                                    <span class="text-justify">Trademark vs Copyright vs Patent</span>
                                </a></li>
                            <li><a href="#documents-required-for-trademark-registration"
                                    class="d-flex align-items-center w-100 active"
                                    title="Documents Required for Trademark Registration">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Documents Required for Trademark Registration"
                                        title="Documents Required for Trademark Registration" class="lazy-img">
                                    <span class="text-justify">Documents Required for Trademark Registration</span>
                                </a></li>
                            <li><a href="#trademark-registration-faq" class="d-flex align-items-center w-100 active"
                                    title="Trademark Registration FAQ's">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Trademark Registration FAQ's" title="Trademark Registration FAQ's"
                                        class="lazy-img">
                                    <span class="text-justify">Trademark Registration FAQ's</span>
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
                                    <div class="title"> <b>Register Trademark Today</b></div>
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
                                <input type="hidden" name="service[]" value="8">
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
                    <h2 class="text-center pt-20 fs-3">Trademark Registration FAQ's</h2>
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
                                What defines a trademark?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">A trademark is a distinguishing symbol that
                                    differentiates a product or service from competitors. It may comprise symbols,
                                    designs, expressions, or distinguishing characteristics linked with a certain brand.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                aria-controls="collapseTwo">
                                Why should I register a trademark?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Trademark registration preserves your right to use the
                                    mark and enables legal action in the event of an infringement. It is valid for ten
                                    years, with the option of renewing forever.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false"
                                aria-controls="collapseThree">
                                Who may file for trademark registration in India?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Individuals, corporations, proprietorship firms,
                                    partnerships, LLPs, Indian and foreign companies, trusts, and societies are all
                                    eligible to register a trademark.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                aria-controls="collapseFour">
                                What are the different types of trademark registrations in India?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">India provides a variety of trademark registration
                                    options, including product marks, service marks, collective markings, certification
                                    marks, form marks, pattern marks, and sound marks.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                                aria-controls="collapseFive">
                                How do I select the appropriate trademark class?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Choose the proper class to categorize your goods or
                                    services. Common classes include Class 9 (software and technology), Class 25
                                    (clothing), Class 35 (business management), and Class 41 (education). Our experts
                                    can assist you in selecting the appropriate trademark class.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false"
                                aria-controls="collapseSix">
                                Why is conducting a trademark search necessary?
                            </button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">A trademark search ensures your brand's uniqueness and
                                    exclusivity by discovering existing trademarks in the market. BizRegistro gives
                                    tools and assistance with this search.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false"
                                aria-controls="collapseSeven">
                                What initial information is necessary for trademark registration?
                            </button>
                        </h2>
                        <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Initial information includes the applicant's name,
                                    business kind, business objectives, brand/logo/slogan name, and registration
                                    address.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false"
                                aria-controls="collapseEight">
                                What documents are required for trademark registration?
                            </button>
                        </h2>
                        <div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Documentation requirements differ depending on the
                                    applicant category. Common documents include the PAN card, Aadhar card, GST
                                    certificate, incorporation certificate, and partnership deed.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false"
                                aria-controls="collapseNine">
                                What is the process for filing a trademark in India?
                            </button>
                        </h2>
                        <div id="collapseNine" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <div class="service-details">
                                    <div class="details-meta">
                                        <ul class="style-none list-item">
                                            <li class="fs-5 mb-2">Trademark Search</li>
                                            <li class="fs-5 mb-2">Class Selection, and Document Preparation</li>
                                            <li class="fs-5 mb-2">Trademark Application Filing</li>
                                            <li class="fs-5 mb-2">Vienna Codification Process</li>
                                            <li class="fs-5 mb-5">Trademark Examination</li>
                                            <li class="fs-5 mb-5">Trademark Journal Publication</li>
                                            <li class="fs-5 mb-5">Trademark Objection or Opposition (if appropriate)
                                            </li>
                                            <li class="fs-5 mb-5">Trademark Hearing</li>
                                            <li class="fs-5 mb-2">Trademark Registration</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false"
                                aria-controls="collapseTen">
                                What constitutes a trademark journal publication?
                            </button>
                        </h2>
                        <div id="collapseTen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Accepted trademarks are published in the Trademark
                                    Journal, where the public can file objections. If no objections are raised within 90
                                    days, the trademark is registered in 12 weeks.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false"
                                aria-controls="collapseEleven">
                                What is a trademark opposition?
                            </button>
                        </h2>
                        <div id="collapseEleven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">A third party may file an objection to trademark
                                    registration if it harms their interests. Both parties can present arguments, and a
                                    Trademark Hearing Officer decides.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwell" aria-expanded="false"
                                aria-controls="collapseTwell">
                                What happens if there are no objections or oppositions?
                            </button>
                        </h2>
                        <div id="collapseTwell" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">If no objections are raised, the trademark document
                                    and registration certificate are prepared and issued, granting exclusive rights to
                                    the owner.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThirty" aria-expanded="false"
                                aria-controls="collapseThirty">
                                How often should I renew my trademark?
                            </button>
                        </h2>
                        <div id="collapseThirty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Trademarks must be renewed every ten years to maintain
                                    their protection.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFourty" aria-expanded="false"
                                aria-controls="collapseFourty">
                                Can I use the TM symbol after applying for trademark registration?
                            </button>
                        </h2>
                        <div id="collapseFourty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Yes, once the trademark application is submitted, you
                                    can use the TM symbol to indicate that you have applied for trademark registration.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsethirty" aria-expanded="false"
                                aria-controls="collapsethirty">
                                What are the post-registration services offered by BizRegistro?
                            </button>
                        </h2>
                        <div id="collapsethirty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">BizRegistro provides post-registration services such
                                    as trademark renewal, assignment, licensing, and other related services.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsefourty" aria-expanded="false"
                                aria-controls="collapsefourty">
                                When can I use the ™ symbol?
                            </button>
                        </h2>
                        <div id="collapsefourty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">As soon as you file the application and receive an
                                    acknowledgement, you can use the ™ symbol. Once the registration process is
                                    complete, you can use the ® symbol.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>