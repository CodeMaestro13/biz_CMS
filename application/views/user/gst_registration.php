<div class="hero-banner-six pt-100 md-pt-50 position-relative mt-25">
    <div class="container position-relative">
        <div class="row justify-content-between">
            <div class="col-md-6 wow fadeInLeft">
                <div class="pt-20 pb-20">
                    <p style="margin-bottom: 0;"> <span style="color:#1360ac"> Maharashtra's No. 1 </span> Trusted Business License Provider</p>
                    <h1 class="hero-heading text-justify fw-bold fs-1">
                        GST Registration Online
                    </h1>
                    <p class="text-lg lg-pt-30 pb-5 lg-pb-5 fs-5 text-dark text-justify">Apply for GST Registration
                        Online, and get your GSTIN number with the help of GST experts</p>
                    <!--
                    <div class="row pt-0 mt-0">
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-5 text-dark mb-1">Simplified process</li>
                                        <li class="fs-5 text-dark mb-1">Increased efficiency in logistics</li>
                                        <li class="fs-5 text-dark mb-1">Composition scheme</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-5 text-dark mb-1">Higher threshold for GST registration</li>
                                        <li class="fs-5 text-dark mb-1">Fewer Taxes</li>
                                        <li class="fs-5 text-dark mb-1">Eliminates the cascading effect of taxes</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    --->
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
                                                    <div class="title"> <b>Apply for GST Registration</b></div>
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
                                                                    class="servicess1" <?=$opt['servicesTblId']==9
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
                                <div class="title"> <b>Apply for GST Registration</b></div>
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
                                                <?=$opt['servicesTblId']==9 ? 'checked' : '' ?> value="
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
                    <h2 class="hero-heading fw-bold pb-0 mb-0 fs-1 text-dark text-center">GST Registration</h2>
                </div>
                <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">GST registration is mandatory for enterprises in
                    India. If your company's revenue exceeds specified thresholds or falls into one of the groups that requires
                    GST registration, you must register in accordance with the GST requirements. <span
                        id="overview-of-online-gst-registration"></span> BizRegistro can help you obtain your GST registration
                    easily.</p>
            </div>
        </div>
    </div>
</div>
<div class="service-details mt-10 lg-mt-80 mb-20 lg-mb-40">
    <div class="container">
        <div class="row">
            <div class="col-xxl-9 col-lg-8 order-lg-last">
                <div class="details-meta ps-xxl-5 ps-xl-3">

                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">Overview of Online GST Registration </h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">Since its implementation on July 1, 2017, the
                        Goods and Services Tax (GST) has been necessary for all service providers, traders,
                        manufacturers, and even freelancers in India. The GST system was established to replace central
                        and state-level taxes such as service tax, excise duty, CST, entertainment tax, luxury tax, and
                        VAT, thereby streamlining the tax process. The GST registration fee varies according to the type
                        of business and turnover.</p>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">For taxpayers with an annual turnover of less
                        than 1.5 crore, the GST framework offers a composition scheme. This arrangement enables them to
                        follow simplified GST processes and pay taxes at a predetermined rate based on their turnover.
                    </p>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">The GST system acts at numerous points of the
                        supply chain. This includes acquiring raw materials, production, wholesale, retail, and the
                        eventual sale to the end consumer. Notably, GST is imposed at every one of these steps. For
                        example, when a product is produced in West Bengal and then used in Uttar Pradesh, the GST
                        revenue generated is allocated entirely to Uttar Pradesh, <span
                            id="key-components-of-gst"></span> emphasizing the consumption-based nature of GST.</p>

                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">Key Components of GST</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">The GST (Goods and Services Tax) in India is
                        organized on three basic components:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Central Goods and Services Tax (CGST):</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"> The Central Government
                                        collects this tax on the supply of goods and services within a state. CGST
                                        applies to transactions that take place wholly within the boundaries of one
                                        state.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark"> State Goods and Services Tax (SGST):</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">is levied by the state
                                        government on the supply of goods and services within the limits of its
                                        authority. SGST, like CGST, is confined to transactions inside a given state.
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <span class="fw-bolder fs-5 text-dark">Integrated Goods and Services Tax
                                        (IGST):</span>
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">The Central Government imposes
                                        this tax on the supply of goods and services between states or between a state
                                        and a union territory. <span id="who-is-required-to-register-for-gst"></span>
                                        IGST is relevant for transactions where goods or services cross state or Union
                                        Territory boundaries.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">Who is Required to Register for GST?</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">GST registration is necessary for the
                        following individuals:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Business Entities:</span> Any firm with a
                                        total yearly revenue of more than Rs. 40 lakh. The threshold for special
                                        category states under GST is Rs. 20 lakh.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Service Providers:</span> Those having an
                                        aggregate annual turnover of more than Rs. 20 lakh. For special category states,
                                        the maximum is Rs. 10 lakh.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Exemptions:</span> It's worth noting that
                                        these thresholds do not apply to organizations who only sell GST-exempt goods or
                                        services.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Previously Registered Entities:</span>
                                        Entities that were registered under previous tax systems (such as Excise, VAT,
                                        and Service Tax) must migrate and register under the GST regime.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Inter-State Suppliers:</span> Any company
                                        or individual involved in the supply of commodities across state lines.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Casual Taxable Entities:</span> Those who
                                        make taxable supplies on occasion. Entities subject to the Reverse Charge
                                        Mechanism: Businesses compelled to pay tax via the reverse charge.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Input Service Distributors & Agents:</span>
                                        Distributors of input services and their representatives.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">E-commerce Platform:</span> Operators or
                                        Aggregators</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Non-Resident Taxable Entities:</span>
                                        Nonresident individuals or entities that make taxable supplies in India.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Supplier's Agents:</span> Individuals who
                                        supply on behalf of a primary supplier.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">E-Commerce Suppliers:</span> People or
                                        businesses who sell goods or services through an e-commerce aggregator.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Online Service Providers:</span> Entities
                                        that provide online information, database access, or retrieval services from
                                        outside India to individuals in India, <span
                                            id="gst-registration-turnover-limit"></span> excluding those already
                                        registered for GST.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">GST Registration Turnover Limit </h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">GST registration can be obtained freely by any
                        individual or entity, regardless of turnover. If a person or company sells more than a
                        particular amount of goods or services, they must register for GST. GST application online makes
                        it easy and quick for businesses to register.</p>
                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span class="fw-bolder fs-5 text-dark">Service
                            Providers:</span> Any person or company that performs services with an aggregate revenue of
                        more than Rs.20 lakhs per year is needed to seek GST registration. In special category states,
                        the GST turnover limit for service providers is set at Rs.10 lakhs.</p>
                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span class="fw-bolder fs-5 text-dark">Goods
                            Suppliers:</span> Under notice No.10/2019, every person engaged in the exclusive supply of
                        goods with an aggregate turnover of more than Rs.40 lakhs per year is required to seek GST
                        registration. To qualify for the Rs.40 lakhs turnover cap, the supplier must meet the following
                        requirements:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mb-1">Should not provide any services.</li>
                                <li class="fs-5 text-dark mb-1">The provider shall not be involved in intra-state
                                    (supplying commodities within the same state) supplies in the following states:
                                    Arunachal Pradesh, Manipur, Meghalaya, Mizoram, Nagaland, Puducherry, Sikkim,
                                    Telangana, Tripura, and Uttarakhand.</li>
                                <li class="fs-5 text-dark mb-1">Should not supply ice cream, pan masala, or tobacco.
                                </li>
                            </ul>
                        </div>
                    </div>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">If the above standards are not met, the
                        provider of products will be compelled to seek GST registration when the turnover exceeds Rs.20
                        lakhs.</p>
                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span class="fw-bolder fs-5 text-dark">Special
                            Category States:</span> Arunachal Pradesh, Assam, Jammu and Kashmir, Manipur, Meghalaya,
                        Mizoram, Nagaland, Sikkim, Tripura, Himachal Pradesh, and Uttarakhand are classified as special
                        category states under the GST law.</p>
                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                            class="fw-bolder fs-5 text-dark">Aggregate Turnover:</span> Is calculated as (taxable
                        supplies + exempt supplies + exports + inter-state supplies) minus (taxes + value of inward
                        supplies + value of goods taxable under reverse charge + value of non-taxable supplies).</p>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify"
                        id="advantages-of-gst-registration-for-businesses">Aggregate turnover is calculated using the
                        PAN. As a result, even if a single person owns many businesses, the total revenue must be
                        calculated.</p>

                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">Advantages of GST Registration for
                        Businesses</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">Businesses can profit from registering for GST
                        in the following ways:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Legal Compliance:</span> Ensures that firms
                                        comply with tax requirements, so avoiding potential penalties.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Input Tax Credit:</span> Businesses can
                                        claim credits for GST paid on purchases, which can subsequently be offset
                                        against the GST imposed on sales, resulting in a reduction in tax payment.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Inter-State Trade Ease:</span> Encourages
                                        enterprises to transact across state lines without encountering tax problems.
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Elimination of the Cascading Effect:</span>
                                        By reducing the effect of taxation on a previously taxed sum, the entire cost of
                                        goods or services is decreased.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Competitive Advantage:</span> Being GST
                                        compliant can build trust with potential clients, leading to greater business
                                        chances.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Access to Larger Markets:</span> Major
                                        organizations frequently prefer to work with GST-registered vendors.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Optimized Cash Flow:</span> Efficient
                                        management and lower tax liabilities can improve a company's cash flow.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Enhanced Credit Rating:</span> Maintaining
                                        a consistent and positive GST compliance record might help a company's credit
                                        score.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Legal Safeguard:</span> A GST registration
                                        serves as a legal safeguard, ensuring that businesses rights are protected.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Simplified Compliance:</span> The GST
                                        procedure has been streamlined, allowing businesses to simply file returns and
                                        make payments online.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1" id="gst-certificate"><span
                                            class="fw-bolder fs-5 text-dark">Transparent Operations:</span> Ensures that
                                        businesses keep correct records, fostering a sense of trust and professionalism.
                                    </p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">GST Certificate</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">The GST Certificate is an authorized document
                        issued by the Indian government to firms that are registered under the Goods and Services Tax
                        (GST) system. This certificate certifies a business's GST registration and clearly shows crucial
                        information such as the GST identification number, business name, and official address.</p>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">Having a valid GST Certificate is important
                        for businesses because:</p>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">The Tax Collection Authority authorizes
                        businesses to charge and collect GST from their customers.</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Tax Credit Claims:</span> With this
                                        certificate, businesses are able to claim credits for GST paid on procurement
                                        and operational costs. Furthermore, aside from its tax-related tasks, the GST
                                        Certificate is significant in several other domains</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Loan Applications:</span> When applying for
                                        financial help or loans, firms may be asked to submit their GST certificates to
                                        verify their authenticity.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Government Tenders:</span> To be qualified
                                        for and participate in formal government tenders, the GST Certificate must
                                        frequently be presented as proof of tax compliance.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1" id="gstin"><span
                                            class="fw-bolder fs-5 text-dark">Market Reputation:</span> The certificate
                                        raises a company's profile in the market by demonstrating its adherence to
                                        national taxes.</p>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">GSTIN</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">GSTIN (Goods and Services Tax Identification
                        Number) is a unique 15-digit alphanumeric identifier assigned to each taxpayer registered under
                        the GST framework in India. This number serves as the key identifier for both organizations and
                        people in the context of GST transactions and compliance. <span
                            id="voluntary-gst-registration-for-business"></span> You will obtain your GSTIN after
                        successfully completing your application through the GST apply online portal.</p>

                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">Voluntary GST Registration for Business
                    </h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">Businesses with a turnover of less than Rs.20
                        lakh can actively apply for GST online. By doing so, they can take advantage of benefits such as
                        input tax rebates, unrestricted interstate sales, eligibility to list on e-commerce platforms,
                        and building a competitive edge over enterprises that are not GST-registered. Although this
                        registration is not a requirement, <span id="gst-return-filing"></span> it paves the way for
                        enhanced growth prospects and the potential for increased profitability.</p>

                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">GST Return Filing</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">GST return filing is a formal process in which
                        a taxpayer informs the government about their sales, purchases, and taxes collected and
                        disbursed. In India, every GST-registered taxpayer is required to submit these returns on a
                        continuous basis, even if no sales or transactions occurred during a certain time. While there
                        are no GST registration fees, <span id="consequences-of-not-securing-gst-registration"></span>
                        establishing a compliant and accurate registration is critical to avoiding fines.</p>

                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">Consequences of Not Securing GST
                        Registration</h2>
                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span class="fw-bolder fs-5 text-dark">For
                            Non-Payment or Underpayment:</span> If a taxpayer fails to pay the required tax or
                        incorrectly underpays, an acceptable equivalent of 10% of the outstanding tax amount is
                        assessed. It is crucial to understand that, while there are no GST registration fees, the
                        penalty for noncompliance can be severe.</p>
                    <p class="fs-5 text-dark fw-normal text-justify mb-1" id="documents-required-for-gst-registration">
                        <span class="fw-bolder fs-5 text-dark">Intentional Tax Evasion:</span> If an individual or
                        business knowingly fails to pay the required taxes, the penalty is 100% of the evaded tax
                        amount.
                    </p>

                    <h2 class="fs-3 mb-0">Documents Required For GST Registration</h2>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mb-1" id="udyam-registration-faq">Electricity Bill</li>
                                <li class="fs-5 text-dark mb-1">Telephone Bill</li>
                                <li class="fs-5 text-dark mb-1">Property Tax Receipt</li>
                                <li class="fs-5 text-dark mb-1">Lease / Rent Agreement</li>
                                <li class="fs-5 text-dark mb-1">Passport Size Photo</li>
                                <li class="fs-5 text-dark mb-1">Partnership Deed</li>
                                <li class="fs-5 text-dark mb-1">Incorporation Certificate</li>
                                <li class="fs-5 text-dark mb-1">PAN Card</li>
                                <li class="fs-5 text-dark mb-1">Aadhaar Card</li>
                                <li class="fs-5 text-dark mb-1" id="gst-registration-faq">Consent Letter</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-3 col-lg-4 order-lg-first">
                <aside class="md-mt-40">
                    <div class="service-nav-item">
                        <ul class="style-none">
                            <li><a href="#overview-of-online-gst-registration"
                                    class="d-flex align-items-center w-100 active"
                                    title="Overview of Online GST Registration">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_72.svg"
                                        alt="Overview of Online GST Registration"
                                        title="Overview of Online GST Registration" class="lazy-img">
                                    <span class="text-justify">Overview of Online GST Registration</span>
                                </a></li>
                            <li><a href="#key-components-of-gst" class="d-flex align-items-center w-100 active"
                                    title="Key Components of GST">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_73.svg"
                                        alt="Key Components of GST" title="Key Components of GST" class="lazy-img">
                                    <span class="text-justify">Key Components of GST</span>
                                </a></li>
                            <li><a href="#who-is-required-to-register-for-gst"
                                    class="d-flex align-items-center w-100 active"
                                    title="Who is Required to Register for GST?">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_74.svg"
                                        alt="Who is Required to Register for GST?"
                                        title="Who is Required to Register for GST?" class="lazy-img">
                                    <span class="text-justify">Who is Required to Register for GST?</span>
                                </a></li>
                            <li><a href="#gst-registration-turnover-limit"
                                    class="d-flex align-items-center w-100 active"
                                    title="GST Registration Turnover Limit">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_75.svg"
                                        alt="GST Registration Turnover Limit" title="GST Registration Turnover Limit"
                                        class="lazy-img">
                                    <span class="text-justify">GST Registration Turnover Limit</span>
                                </a></li>
                            <li><a href="#advantages-of-gst-registration-for-businesses"
                                    class="d-flex align-items-center w-100 active"
                                    title="Advantages of GST Registration for Businesses">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_77.svg"
                                        alt="Advantages of GST Registration for Businesses"
                                        title="Advantages of GST Registration for Businesses" class="lazy-img">
                                    <span class="text-justify">Advantages of GST Registration for Businesses</span>
                                </a></li>
                            <li><a href="#gst-certificate" class="d-flex align-items-center w-100 active"
                                    title="GST Certificate">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="GST Certificate" title="GST Certificate" class="lazy-img">
                                    <span class="text-justify">GST Certificate</span>
                                </a></li>
                            <li><a href="#gstin" class="d-flex align-items-center w-100 active" title="GSTIN">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg" alt="GSTIN"
                                        title="GSTIN" class="lazy-img">
                                    <span class="text-justify">GSTIN</span>
                                </a></li>
                            <li><a href="#voluntary-gst-registration-for-business"
                                    class="d-flex align-items-center w-100 active"
                                    title="Voluntary GST Registration for Business">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Voluntary GST Registration for Business"
                                        title="Voluntary GST Registration for Business" class="lazy-img">
                                    <span class="text-justify">Voluntary GST Registration for Business</span>
                                </a></li>
                            <li><a href="#gst-return-filing" class="d-flex align-items-center w-100 active"
                                    title="GST Return Filing">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="GST Return Filing" title="GST Return Filing" class="lazy-img">
                                    <span class="text-justify">GST Return Filing</span>
                                </a></li>
                            <li><a href="#consequences-of-not-securing-gst-registration"
                                    class="d-flex align-items-center w-100 active"
                                    title="Consequences of Not Securing GST Registration">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Consequences of Not Securing GST Registration"
                                        title="Consequences of Not Securing GST Registration" class="lazy-img">
                                    <span class="text-justify">Consequences of Not Securing GST Registration</span>
                                </a></li>
                            <li><a href="#documents-required-for-gst-registration"
                                    class="d-flex align-items-center w-100 active"
                                    title="Documents Required For GST Registration">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Documents Required For GST Registration"
                                        title="Documents Required For GST Registration" class="lazy-img">
                                    <span class="text-justify">Documents Required For GST Registration</span>
                                </a></li>
                            <li><a href="#gst-registration-faq" class="d-flex align-items-center w-100 active"
                                    title="GST Registration FAQ's">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="GST Registration FAQ's" title="GST Registration FAQ's" class="lazy-img">
                                    <span class="text-justify">GST Registration FAQ's</span>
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
                                    <div class="title"> <b>Apply for GST Registration</b></div>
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
                                <input type="hidden" name="service[]" value="9">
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
                    <h2 class="text-center pt-20 fs-3">GST Registration FAQ's</h2>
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
                                What is a GST certificate in India?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">A Goods and Services Tax (GST) certificate is a
                                    document provided by the Indian government verifying that a business has registered
                                    with the GST system. It is a unique identifying number assigned to a firm in India
                                    for tax purposes.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                aria-controls="collapseTwo">
                                Who needs a GST certificate?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Any business that has registered for GST with the
                                    Indian government is required to have a GST certificate. This is applicable to both
                                    online and offline businesses.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false"
                                aria-controls="collapseThree">
                                Is a GST certificate mandatory?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Yes, in India, businesses must obtain a GST
                                    certificate before they can register for GST. Without a GST certificate, businesses
                                    cannot charge GST on the goods and services they sell.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                aria-controls="collapseFour">
                                What is the minimum limit for GST registration?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Businesses with an annual turnover of more than Rs 40
                                    lakhs must register for GST. However, this restriction is lower for enterprises in
                                    special category states like Arunachal Pradesh, Manipur, and Nagaland. In addition,
                                    various restrictions apply to e-commerce enterprises, which may be required to
                                    register for GST regardless of their turnover.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                                aria-controls="collapseFive">
                                Can a person without a GST registration collect GST?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">No, only persons registered for GST are permitted to
                                    collect GST from clients. A person who has not registered for GST cannot even
                                    receive the input tax credit for the GST paid.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false"
                                aria-controls="collapseSix">
                                What is an e-way bill?
                            </button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">An E-way bill is an electronic document that acts as
                                    evidence of the movement of items worth more than Rs. 50,000. It is provided to
                                    suppliers and individuals transporting products. It is divided into two parts: Part
                                    A, which contains information such as the supplier and recipient's GSTINs, the
                                    location of delivery, the value of the items, the HSN code, and the purpose for
                                    transportation, and Part B, which contains information on the vehicle and transport
                                    documents.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false"
                                aria-controls="collapseSeven">
                                What are the advantages of an Eway bill?
                            </button>
                        </h2>
                        <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">It is a completely digital interface that eliminates
                                    the requirement for state-level inspections. It will promote faster transportation
                                    of goods and improve truck turnaround time, lowering expenses for the provider.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false"
                                aria-controls="collapseEight">
                                When should an e-way bill be generated?
                            </button>
                        </h2>
                        <div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">As per rule 138 of the CGST Rules, 2017, an e-way bill
                                    has to be generated prior to the commencement of the transport of goods.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false"
                                aria-controls="collapseNine">
                                Is it essential to generate an e-way bill?
                            </button>
                        </h2>
                        <div id="collapseNine" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">It is required to generate an E Waybill in all
                                    circumstances where the value of the cargo exceeds Rs. 50,000. It is not necessary
                                    to generate one if the products are being carried by non-motorized means or if they
                                    are being transferred from a port, airport, air cargo complex, or land customs
                                    station for clearance by customs.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false"
                                aria-controls="collapseTen">
                                What is the penalty for not generating an E-way bill?
                            </button>
                        </h2>
                        <div id="collapseTen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Any taxable person who transports any products without
                                    the cover of specified documents (one of which is an e-way bill) is subject to pay a
                                    penalty of Rs. 10,000 or the amount of tax sought to be evaded (whichever is
                                    greater). Though there are no GST registration charges, compliance measures must be
                                    followed to avoid penalties.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false"
                                aria-controls="collapseEleven">
                                What is a Composition Scheme?
                            </button>
                        </h2>
                        <div id="collapseEleven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Small firms registered under the GST composition
                                    system can pay GST at a predetermined rate of turnover and file quarterly GST
                                    reports. Composition levy would often apply to small taxpayers who provide goods and
                                    services or both to end consumers with a smaller turnover.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwell" aria-expanded="false"
                                aria-controls="collapseTwell">
                                What are the eligibility criteria?
                            </button>
                        </h2>
                        <div id="collapseTwell" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Any existing taxpayer whose annual turnover did not
                                    exceed Rs.1.5 crore in the previous financial year. Service providers, with the
                                    exception of restaurants and caterers, are not eligible, nor are casual taxpayers or
                                    non-resident Indians.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThirty" aria-expanded="false"
                                aria-controls="collapseThirty">
                                Can Input tax credit be claimed under the composition scheme?
                            </button>
                        </h2>
                        <div id="collapseThirty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">No input tax credit cannot be claimed by a dealer
                                    opting for a composition scheme as he is out of the credit chain. He cannot take
                                    credit for his input supplies.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFourty" aria-expanded="false"
                                aria-controls="collapseFourty">
                                How long will the scheme be valid?
                            </button>
                        </h2>
                        <div id="collapseFourty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The validity of the composition scheme is determined
                                    by the option chosen by a taxable person, provided that all of the conditions
                                    established in the law are fulfilled. Individuals who are eligible for the plan can
                                    choose to opt out of it by simply filing an application.</p>

                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsethirty" aria-expanded="false"
                                aria-controls="collapsethirty">
                                How will the aggregate turnover be calculated?
                            </button>
                        </h2>
                        <div id="collapsethirty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">It will be calculated on an all-India basis, including
                                    the value of all taxable supplies. It would exclude inward supplies subject to
                                    reverse charge, as well as central, state/union territory, and integrated taxes and
                                    cesses.</p>
                            </div>
                        </div>
                    </div>


                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsefourty" aria-expanded="false"
                                aria-controls="collapsefourty">
                                What is interstate supply?
                            </button>
                        </h2>
                        <div id="collapsefourty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Inter-state provision of products or services occurs
                                    when the supply location is in a different state than the delivery location. In
                                    addition to the inter-state supply applies to the supply of goods or services by an
                                    SEZ unit or the export of goods or services</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsefifteen" aria-expanded="false"
                                aria-controls="collapsefifteen">
                                What is intrastate supply?
                            </button>
                        </h2>
                        <div id="collapsefifteen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">An intra-state supply of products or services occurs
                                    when the point of supply is in the same state as the supplier. Intra-state supply
                                    excludes imports and exports, as well as the supply of products and services to SEZ
                                    units or developers.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsesixteen" aria-expanded="false"
                                aria-controls="collapsesixteen">
                                What is the SGST?
                            </button>
                        </h2>
                        <div id="collapsesixteen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">According to the SGST Act, the State GST (SGST)
                                    applies to intra-state supplies of goods and services. It is managed by the
                                    appropriate state government. SGST liability can only be offset against SGST or IGST
                                    input tax credits.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseseventeen" aria-expanded="false"
                                aria-controls="collapseseventeen">
                                What is the CGST?
                            </button>
                        </h2>
                        <div id="collapseseventeen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Under the CGST Act, intra-state supplies of goods and
                                    services would be subject to central GST, or CGST. Thus, when it comes to
                                    intra-state deliveries of commodities and services, both the central and state
                                    government would combine their levies with an appropriate revenue sharing agreement
                                    between them.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseseighteen" aria-expanded="false"
                                aria-controls="collapseseighteen">
                                What is the IGST?
                            </button>
                        </h2>
                        <div id="collapseseighteen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Integrated GST, or IGST, is a tax imposed under the
                                    IGST Act on the supply of goods and services in the course of inter-state trade in
                                    India. Furthermore, IGST would apply to any supply of goods and services made during
                                    import into India or export from India.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseseNinteen" aria-expanded="false"
                                aria-controls="collapseseNinteen">
                                What is the deadline for registering under GST?
                            </button>
                        </h2>
                        <div id="collapseseNinteen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">An entity that is required to register under GST must
                                    apply for registration within 30 days of meeting the criteria. Casual taxable
                                    persons and non-resident taxable persons must register for GST before starting a
                                    business.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsesTwentyyy" aria-expanded="false"
                                aria-controls="collapsesTwentyyy">
                                Who is the primary authorized signatory?
                            </button>
                        </h2>
                        <div id="collapsesTwentyyy" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The principal authorized signatory is the individual
                                    who is primarily responsible for completing activities on GST portal on behalf of
                                    the taxpayer. It could be the promotion of the business or any other trustworthy
                                    person nominated by the promoters of the business.</p>
                            </div>
                        </div>
                    </div>


                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsesTwentyyyone" aria-expanded="false"
                                aria-controls="collapsesTwentyyyone">
                                Is PAN required to obtain GST registration?
                            </button>
                        </h2>
                        <div id="collapsesTwentyyyone" class="accordion-collapse collapse"
                            data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Yes. PAN is required for GST registration. In the case
                                    of proprietorship, the proprietor's PAN can be utilized. PAN must be obtained first
                                    for LLPs, companies, trusts, and other types of legal entities. Foreigners and
                                    foreign companies do not, however, need to have a PAN to register for GST. For
                                    non-resident taxable persons, a GSTIN with a defined expiry date will be issued
                                    based on the other documentation given to confirm existence.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsesTwentyytwo" aria-expanded="false"
                                aria-controls="collapsesTwentyytwo">
                                How to apply for a GST number?
                            </button>
                        </h2>
                        <div id="collapsesTwentyytwo" class="accordion-collapse collapse"
                            data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">On the official GST website, select the "Register Now"
                                    option. Select the proper registration form from the list, fill in the required
                                    information, and submit. Once the form is completed, the GST number will be issued.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsesTwentyythreee" aria-expanded="false"
                                aria-controls="collapsesTwentyythreee">
                                Who is eligible for GST registration?
                            </button>
                        </h2>
                        <div id="collapsesTwentyythreee" class="accordion-collapse collapse"
                            data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Any business that provides taxable products and
                                    services and has a revenue greater than the GST registration threshold, which is
                                    currently fixed at Rs. 40 lakhs, must register for GST. Other firms that are
                                    eligible for GST registration include those who engage in e-commerce, interstate
                                    supply of goods, and the provision of services to someone in another state.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsesTwentyyFour" aria-expanded="false"
                                aria-controls="collapsesTwentyyFour">
                                What are the GST registration fees?
                            </button>
                        </h2>
                        <div id="collapsesTwentyyFour" class="accordion-collapse collapse"
                            data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Using the GST Registration Portal to register a
                                    business is free. The entire procedure is free and done online.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsesTwentyyFive" aria-expanded="false"
                                aria-controls="collapsesTwentyyFive">
                                What is compulsory registration under GST?
                            </button>
                        </h2>
                        <div id="collapsesTwentyyFive" class="accordion-collapse collapse"
                            data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Compulsory GST registration means that every business
                                    entity that supplies taxable goods or services and has a turnover that above the
                                    government's threshold limit must register.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsesTwentyySix" aria-expanded="false"
                                aria-controls="collapsesTwentyySix">
                                What is the GST registration limit?
                            </button>
                        </h2>
                        <div id="collapsesTwentyySix" class="accordion-collapse collapse"
                            data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Most Indian states have a GST registration barrier of
                                    Rs. 40 lakhs. However, certain special category states have a lower requirement of
                                    Rs. 10 lakh.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsesTwentyySevan" aria-expanded="false"
                                aria-controls="collapsesTwentyySevan">
                                What are the fees for GST registration?
                            </button>
                        </h2>
                        <div id="collapsesTwentyySevan" class="accordion-collapse collapse"
                            data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">GST registration is free on the official GST Portal.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>