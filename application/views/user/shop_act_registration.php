<div class="hero-banner-six pt-130 md-pt-110 position-relative">
    <div class="container position-relative">
        <div class="row justify-content-between">
            <div class="col-md-6 wow fadeInLeft">
                <div class="pt-20 pb-20">
                    <p style="margin-bottom: 0;"> <span style="color:#1360ac"> Maharashtra's No. 1 </span> Trusted Business License Provider</p>
                    <h1 class="hero-heading fw-bold fs-1">
                        Shop & Establishment Act Registration Online
                    </h1>
                    <p class="text-lg lg-pt-30 pb-10 lg-pb-5 fs-5 text-dark ">Apply for Shop and Establishment
                        Registration in Maharashtra provided by the Labour Department</p>
                    <!--
                    <div class="row pt-0 mt-0">
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-5 text-dark">Legal Recognition</li>
                                        <li class="fs-5 text-dark">Hassle-free Inspections</li>
                                        <li class="fs-5 text-dark">Credibility</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-5 text-dark">Availing Shop Act License</li>
                                        <li class="fs-5 text-dark">Ease of Opening Business Bank Account</li>
                                        <li class="fs-5 text-dark">Funding and Bank Loans</li>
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
                                                    <div class="title"> <b>Apply for Shop Act License Today</b></div>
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
                                                                    class="servicess1" <?=$opt['servicesTblId']==7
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
                                <div class="title"> <b>Apply for Shop Act License Today</b></div>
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
                                                <?=$opt['servicesTblId']==7 ? 'checked' :'' ?> value="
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
                    <h2 class="hero-heading fw-bold pb-0 mb-0 fs-1 text-dark text-center">Shop Act/Gumasta Licence</h2>
                </div>
                <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">All states have their own Shop and Establishment
                    Acts that follow the same broad provisions. State labor departments enforce the Shop Act. The separate
                    states grant licenses in accordance with this shop act registration. Therefore, they differ slightly from
                    state to state. The Shop and Establishment Registration Act governs all stores and commercial establishments
                    in the state.</p>
            </div>
        </div>
        <p class="fs-5 m-0 mb-1 fst-normal text-justify text-dark">The Shop and Establishment Act defines a shop as a
            place where items are sold or provided, whether retail or wholesale, or where services are rendered.
            Commercial organizations, such as commercial, financial, trading, or insurance companies, typically hire
            employees for office labor. Commercial establishments include offices, warehouses, godowns, and storerooms.
            Hotels, boarding houses, restaurants, cafes, theaters, and other public entertainment facilities are all
            included under the phrase. However, factories and industries are not covered by this shop act registration.
            They are governed by the Factories Act 1948 and the Industries <span
                id="why-was-the-shop-act-licence-introduced"></span> (Development and Regulation) Act 1951.</p>
    </div>
</div>
<div class="service-details mt-10 lg-mt-80 mb-20 lg-mb-40">
    <div class="container">
        <div class="row">
            <div class="col-xxl-9 col-lg-8 order-lg-last">
                <div class="details-meta ps-xxl-5 ps-xl-3">
                    <h2 class="fs-3 mb-0">Why Was the Shop Act Licence Introduced?</h2>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder"> To Implement Rules Based on Local Culture and Empower
                                        States:</span>
                                    <p class="text-justify fw-normal mb-1">It specifically empowers states to define
                                        their norms and rules pertaining to the labor workforce participating in such
                                        commercial businesses and make any necessary exclusions.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder">To Transform the Unorganised Sector Into Organized:</span>
                                    <p class="text-justify fw-normal mb-1">The government intends to convert the
                                        unorganized sector into an organized industry by implementing rules and
                                        regulations.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder">Mandates registration:</span>
                                    <p class="text-justify fw-normal mb-1">The Shop and Establishment Act, which is the
                                        most major push toward organizing and supervising this sector, requires
                                        entrepreneurs to register their businesses. As more small shops and commercial
                                        establishments register, the government would be able to give better assistance
                                        and resources.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder">To Regulate Employee Wages:</span>
                                    <p class="text-justify fw-normal mb-1">Previously, every store or commercial
                                        establishment could set any salary or wage for its employees, with no method to
                                        regulate it. Daily wagers and Laborers made far less money, and business owners
                                        were not held accountable. Shop and Establishment Certificate holders must now
                                        comply with government standards regarding pay and offer the attention that each
                                        employee deserves.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder">Stop Child Labour:</span>
                                    <p class="text-justify fw-normal mb-1">One of the most essential aspects of the Shop
                                        and Establishment Act is that it makes child work unlawful and penalized. Child
                                        Labor was frequent before to the establishment of the Shop Act licensing, which
                                        wrecked many lives. This is forbidden due to government regulations and
                                        guidelines governing shop and establishment licenses.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder">Healthy Working Conditions:</span>
                                    <p class="text-justify fw-normal mb-1">Regardless of the state of the firm, the shop
                                        act registration requires business owners to maintain a healthy working
                                        environment and provide washrooms, <span
                                            id="benefits-of-shop-and-establishment-license"></span> baby care rooms,
                                        etc.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0">Benefits of Shop and Establishment License</h2>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder">Legal right to conduct business.</span>
                                    <p class="text-justify fw-normal mb-1">Obtaining a shop and establishment license
                                        and producing proof of business, such as a partnership or single proprietorship,
                                        grants the business owner the legal authority to operate under the Act's
                                        authority. Law enforcement officers cannot harass or bother them.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder">Ease of Opening Business Bank Accounts</span>
                                    <p class="text-justify fw-normal mb-1">According to RBI requirements, each firm must
                                        have its own business account to manage its finances. Under the Shops and
                                        Establishments Act, only a certificate can be used to open this business
                                        account.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder">Hassle-free Inspections</span>
                                    <p class="text-justify fw-normal mb-1">Shop and Establishment Licenses grant access
                                        to government programs aimed to support small enterprises. Businesses registered
                                        under the Shop Act can also obtain low-interest bank loans, financial plans, and
                                        programs.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder">Accessing Government Benefits</span>
                                    <p class="text-justify fw-normal mb-1">The Shop Act License grants access to
                                        government policies meant to support small enterprises. Businesses registered
                                        under the shop and establishment Act can also obtain low-interest bank loans,
                                        financial plans, and programs.</p>
                                </li>
                                <li class="fs-5 text-dark mb-2">
                                    <span class="fw-bolder">Encourage expansion.</span>
                                    <p class="text-justify fw-normal mb-1">By granting legal entity status, a business
                                        owner who is completely devoted to adhering to the shop act registration <span
                                            id="documents-required-for-shop-and-establishment-registration"></span>
                                        compliances can increase the entity's market position, allowing the owner to
                                        reach out to newer customers.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0">Documents Required for Shop and Establishment Registration</h2>
                    <p class=" fs-5 text-dark mb-5 text-justify">We provide end-to-end online shop act registration
                        fulfilment services that are hassle-free and 100% digital. Please prepare your documents as soon
                        as possible</p>
                    <ol class="list-group-numbered">
                        <li class="list-group-item text-dark text-justify fs-5">Shop or business address proof</li>
                        <li class="list-group-item text-dark text-justify fs-5">ID proof</li>
                        <li class="list-group-item text-dark text-justify fs-5">PAN card</li>
                        <li class="list-group-item text-dark text-justify fs-5"
                            id="penalties-for-not-acquiring-shop-act-license">Payment challan</li>
                        <li class="list-group-item text-dark text-justify fs-5">Additional business licenses necessary
                            to start a business</li>
                    </ol>
                    <h2 class="fs-3 mb-0">Penalties For Not Acquiring Shop Act License</h2>
                    <p class="fs-5 text-dark mb-5 text-justify">The Shop and Establishment Act imposes penalties that
                        differ by state and are often monetary, operational, or imprisonment-based. <span
                            id="closure-of-shops-or-establishments"></span> Although the monetary worth is significant,
                        the threat of a closure notice hangs over numerous non compliances.</p>
                    <h2 class="fs-3 mb-0">Closure of Shops or Establishments</h2>
                    <p class="fs-5 text-dark mb-5 text-justify" id="steps-involved-in-shop-act-registration">If a store
                        or establishment closes for any reason, the owner must notify the Chief Inspector in writing
                        within 15 days of closing. The Chief Inspector will then terminate the store and establishment
                        registration and take the company off the register.</p>
                    <h2 class="fs-3 mb-0">Steps Involved In Shop Act Registration</h2>
                    <ol class="list-group-numbered">
                        <li class="list-group-item text-dark text-justify fs-5">
                            <span class="fw-bolder">Contact our experts.</span>
                            <p class="text-justify fw-normal mb-1">Book an appointment with one of our BizRegistro
                                experts. They will answer all of your questions concerning the shop and establishment
                                registration and begin the process.</p>
                        </li>
                        <li class="list-group-item text-dark text-justify fs-5">
                            <span class="fw-bolder">Submit your documents.</span>
                            <p class="text-justify fw-normal mb-1">Provide all of the documentation required for shop
                                and establishment registration to our partners at BizRegistro. You must submit the same.
                            </p>
                        </li>
                        <li class="list-group-item text-dark text-justify fs-5">
                            <span class="fw-bolder">Inspection and Approval</span>
                            <p class="text-justify fw-normal mb-1">During an inspection, the labor department will
                                confirm the information you supplied and the documentation connected to your
                                application. Usually, an inspection is unnecessary. The authorities typically approve
                                your application after studying it and visiting your business location. <span
                                    id="eligibility-criteria-to-register-act-1947"></span> We will deliver your shop act
                                license at your doorstep.</p>
                        </li>
                    </ol>
                    <h2 class="fs-3 mb-0 mt-10">Eligibility Criteria to Register Under Shop and Establishment Act 1947
                    </h2>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-2">The shop or establishment must be located within the territorial
                                    limits of Tamil Nadu.</li>
                                <li class="fs-6 mb-2">The business or establishment should not fall under the scope of
                                    any other laws, such as the Factories Act of 1948.</li>
                                <li class="fs-6 mb-2">The shop or establishment must engage in commercial operations,
                                    such as trading, banking, insurance, or entertainment. <span
                                        id="the-following-papers-must-be-submitted"></span></li>
                                <li class="fs-6 mb-2">The shop or establishment should have at least one employee,
                                    including the owner, on the payroll.</li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0 mt-10">The Following Papers Must Be Submitted in Order to Register Under the
                        Act</h2>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-2">Identification documents for the organization, associate, or
                                    owner, such as a voter ID card, PAN card, or Aadhaar card.</li>
                                <li class="fs-6 mb-2">Address documents for the store or business, such as a contract or
                                    property tax return. <span id="why-BizRegistro"></span></li>
                                <li class="fs-6 mb-2">Proof of formation can take the form of a partnership deed or a
                                    filing document from the Registrar of Companies.</li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0 mt-10">Why BizRegistro?</h2>
                    <p class="fs-5 text-dark mb-5 text-justify">No matter where you are, BizRegistro can help you
                        register your business online. Obtaining a store and establishment license undoubtedly
                        necessitates the involvement of numerous professionals. BizRegistro can make the entire shop act
                        registration process easy and fast. Our professionals can assist you with the entire shop Act
                        registration process, and they have over a decade of experience in procuring shops and
                        establishment certificates. <span id="faq-on-shop-and-establishment-act-registration"></span>
                        The shop details and establishment certificate are shown below.</p>
                </div>
            </div>
            <div class="col-xxl-3 col-lg-4 order-lg-first">
                <aside class="md-mt-40">
                    <div class="service-nav-item">
                        <ul class="style-none">
                            <li><a href="#why-was-the-shop-act-licence-introduced"
                                    class="d-flex align-items-center w-100 active"
                                    title="Why Was the Shop Act Licence Introduced?">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_72.svg"
                                        alt="Why Was the Shop Act Licence Introduced?"
                                        title="Why Was the Shop Act Licence Introduced?" class="lazy-img">
                                    <span class="text-justify">Why Was the Shop Act Licence Introduced?</span>
                                </a></li>
                            <li><a href="#benefits-of-shop-and-establishment-license"
                                    class="d-flex align-items-center w-100 active"
                                    title="Benefits of Shop and Establishment License">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_73.svg"
                                        alt="Benefits of Shop and Establishment License"
                                        title="Benefits of Shop and Establishment License" class="lazy-img">
                                    <span class="text-justify">Benefits of Shop and Establishment License</span>
                                </a></li>
                            <li><a href="#documents-required-for-shop-and-establishment-registration"
                                    class="d-flex align-items-center w-100 active"
                                    title="Documents Required for Shop and Establishment Registration">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_74.svg"
                                        alt="Documents Required for Shop and Establishment Registration"
                                        title="Documents Required for Shop and Establishment Registration"
                                        class="lazy-img">
                                    <span class="text-justify">Documents Required for Shop and Establishment
                                        Registration</span>
                                </a></li>
                            <li><a href="#penalties-for-not-acquiring-shop-act-license"
                                    class="d-flex align-items-center w-100 active"
                                    title="Penalties For Not Acquiring Shop Act License">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_75.svg"
                                        alt="Penalties For Not Acquiring Shop Act License"
                                        title="Penalties For Not Acquiring Shop Act License" class="lazy-img">
                                    <span class="text-justify">Penalties For Not Acquiring Shop Act License</span>
                                </a></li>
                            <li><a href="#closure-of-shops-or-establishments"
                                    class="d-flex align-items-center w-100 active"
                                    title="Closure of Shops or Establishments">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_77.svg"
                                        alt="Closure of Shops or Establishments"
                                        title="Closure of Shops or Establishments" class="lazy-img">
                                    <span class="text-justify">Closure of Shops or Establishments</span>
                                </a></li>
                            <li><a href="#steps-involved-in-shop-act-registration"
                                    class="d-flex align-items-center w-100 active"
                                    title="Steps Involved In Shop Act Registration">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Steps Involved In Shop Act Registration"
                                        title="Steps Involved In Shop Act Registration" class="lazy-img">
                                    <span class="text-justify">Steps Involved In Shop Act Registration</span>
                                </a></li>
                            <li><a href="#eligibility-criteria-to-register-act-1947"
                                    class="d-flex align-items-center w-100 active"
                                    title="Eligibility Criteria to Register Under Shop and Establishment Act 1947">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Eligibility Criteria to Register Under Shop and Establishment Act 1947"
                                        title="Eligibility Criteria to Register Under Shop and Establishment Act 1947"
                                        class="lazy-img">
                                    <span class="text-justify">Eligibility Criteria to Register Under Shop and
                                        Establishment Act 1947</span>
                                </a></li>
                            <li><a href="#the-following-papers-must-be-submitted"
                                    class="d-flex align-items-center w-100 active"
                                    title="The Following Papers Must Be Submitted in Order to Register Under the Act">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="The Following Papers Must Be Submitted in Order to Register Under the Act"
                                        title="The Following Papers Must Be Submitted in Order to Register Under the Act"
                                        class="lazy-img">
                                    <span class="text-justify">The Following Papers Must Be Submitted in Order to
                                        Register Under the Act</span>
                                </a></li>
                            <li><a href="#why-BizRegistro" class="d-flex align-items-center w-100 active"
                                    title="Why BizRegistro?">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Why BizRegistro?" title="Why BizRegistro?" class="lazy-img">
                                    <span class="text-justify">Why BizRegistro?</span>
                                </a></li>
                            <li><a href="#faq-on-shop-and-establishment-act-registration"
                                    class="d-flex align-items-center w-100 active"
                                    title="FAQ's on Shop and Establishment Act Registration">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="FAQ's on Shop and Establishment Act Registration"
                                        title="FAQ's on Shop and Establishment Act Registration" class="lazy-img">
                                    <span class="text-justify">FAQ's on Shop and Establishment Act Registration</span>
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
                                    <div class="title"> <b>Apply for Shop Act License Today</b></div>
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
                                <input type="hidden" name="service[]" value="7">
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
        <div class="tab-content mt-20 lg-mt-40 mb-40">
            <div class="tab-pane fade show active" role="tabpanel" tabindex="0">
                <div class="title-two">
                    <h2 class="text-center pt-20 fs-3">FAQ's on Shop and Establishment Act Registration</h2>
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
                                What is the validity of shop act license?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The validity is upto 5 years from the date of
                                    establishment.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                aria-controls="collapseTwo">
                                Which entities are required to obtain the shop act license?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <div class="service-details">
                                    <div class="details-meta">
                                        <ul class="style-none list-item">
                                            <li class="fs-5 text-dark mb-2">Retail and wholesale shops</li>
                                            <li class="fs-5 text-dark mb-2">Premises where services are rendered to
                                                customers including office</li>
                                            <li class="fs-5 text-dark mb-2">Workhouse or workplace used for trade or
                                                business</li>
                                            <li class="fs-5 text-dark mb-2">Theatre or place of public entertainment or
                                                amusement</li>
                                            <li class="fs-5 text-dark mb-2">Commercial establishment</li>
                                            <li class="fs-5 text-dark mb-2">Storeroom, warehouse or godown</li>
                                            <li class="fs-5 text-dark mb-2">Restaurant or eating house</li>
                                            <li class="fs-5 text-dark mb-2">Residential hotel</li>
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
                                Is the shop act registration applicable for the establishments of the central and state
                                government?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">No! The establishments of central and state government
                                    are exempted from the Shop Act License</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                aria-controls="collapseFour">
                                Is the Shop Act registration valid in all of India's states and union territories?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The store establishment license is valid across the
                                    country. Each state and territory has its own set of laws to govern entities within
                                    its region or borders. However, the general provisions of each state's statute are
                                    similar.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                                aria-controls="collapseFive">
                                Does a factory owner need to register under the Shops and Establishments Registration
                                Act?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The Factories Act of 1948 governs factories, hence
                                    factory owners are not required to register under the Shop Act Registration.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false"
                                aria-controls="collapseSix">
                                What information should be filled out on the Shop Act Registration form?
                            </button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The registration form for stores and establishment
                                    certificates includes the following information:</p>
                                <div class="service-details">
                                    <div class="details-meta">
                                        <ul class="style-none list-item">
                                            <li class="fs-5 text-dark mb-2">Nature of the business</li>
                                            <li class="fs-5 text-dark mb-2">Category of the establishment</li>
                                            <li class="fs-5 text-dark mb-2">Name of the manager</li>
                                            <li class="fs-5 text-dark mb-2">Employer's full name and establishment date.
                                            </li>
                                            <li class="fs-5 text-dark mb-2">Name and address of the establishment.</li>
                                            <li class="fs-5 text-dark mb-2">Employee data</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false"
                                aria-controls="collapseSeven">
                                Is it required for the establishment to register itself under the Shop and Establishment
                                Registration Act?
                            </button>
                        </h2>
                        <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">All shops and businesses, whether employing one or
                                    more people, must apply for registration under the Act within 30 days of opening.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false"
                                aria-controls="collapseEight">
                                What is the main purpose of the Shop and Establishment Act?
                            </button>
                        </h2>
                        <div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The Shops and Establishment Act's primary purpose is
                                    to ensure that all employees in the establishment have similar rights and benefits
                                    across all foundations.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false"
                                aria-controls="collapseNine">
                                Is it required to get approval from the Labor Department?
                            </button>
                        </h2>
                        <div id="collapseNine" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Yes, all businesses have to get Department of Labor
                                    approval before beginning operations under the Shop and Establishment Act.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false"
                                aria-controls="collapseTen">
                                What's the distinction between a shop and a business establishment?
                            </button>
                        </h2>
                        <div id="collapseTen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">A shop and a business institution are distinguished
                                    primarily by the nature of their operations. A store is any location that sells
                                    things, whether retail or wholesale. A business establishment, on the other hand,
                                    refers to any site that hosts commercial operations such as banking, insurance, or
                                    entertainment.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>