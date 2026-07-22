<div class="hero-banner-six pt-100 md-pt-50 position-relative mt-25">
    <div class="container position-relative">
        <div class="row justify-content-between">
            <div class="col-md-6 wow fadeInLeft">
                <div class="pt-20 pb-20">
                    <p style="margin-bottom: 0;"> <span style="color:#1360ac"> Maharashtra's No. 1 </span> Trusted Business License Provider</p>
                    <h1 class="hero-heading text-justify fw-bold fs-1">
                        GST Return Filing Online
                    </h1>
                    <p class="text-lg lg-pt-30 pb-5 lg-pb-5 fs-5 text-dark text-justify">Any individual or organization
                        who applies for GST registration must file GST returns mandatorily as per the governing Act of
                        GST. With the filing of GST return</p>
                    <!--
                    <div class="row pt-0 mt-0">
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-5 text-dark mb-1">Avoid GST Cancellation</li>
                                        <li class="fs-5 text-dark mb-1">Accountability</li>
                                        <li class="fs-5 text-dark mb-1">Claiming input tax credit</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-5 text-dark mb-1">Avoid levy of interest</li>
                                        <li class="fs-5 text-dark mb-1">Higher Threshold</li>
                                        <li class="fs-5 text-dark mb-1">Easier for Startups</li>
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
                                                    <div class="title"> <b>Register Your Business Today</b></div>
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
                                                                    class="servicess1" <?=$opt['servicesTblId']==10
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
                                <div class="title"> <b>Register Your Business Today</b></div>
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
                                                <?=$opt['servicesTblId']==10 ? 'checked' : '' ?> value="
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
                    <h2 class="hero-heading fw-bold pb-0 mb-0 fs-1 text-dark text-center">GST Return Filing</h2>
                </div>
                <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">In India, all GST-registered organizations must
                    file their GST returns on a monthly, quarterly, or annual basis, depending on their company operations. This
                    need may appear difficult, but with the online guidance of GST professionals from BizRegistro, navigating
                    the essential formalities may be simple. Taxpayers must meet the provided deadlines for GST filings, as
                    these returns are critical for the Indian government to determine the country's tax obligations.</p>
            </div>
        </div>
        <p class="fs-5 m-0 mb-1 fst-normal text-justify text-dark">With BizRegistro, you can easily streamline your GST
            Return filing procedure and ensure compliance. <span id="what-is-gst-return"></span> Benefit from the
            convenience of the GST platform, which allows you to access your business's financials in real time from any
            place. </p>
    </div>
</div>
<div class="service-details mt-10 lg-mt-80 mb-20 lg-mb-40">
    <div class="container">
        <div class="row">
            <div class="col-xxl-9 col-lg-8 order-lg-last">
                <div class="details-meta ps-xxl-5 ps-xl-3">
                    <h2 class="fs-3 mb-0">What is GST Return?</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">A GST Return is a complete statement that
                        records all of a person financial transactions under GST, including revenues and expenditures.
                        Every GSTIN holder is required to submit this information to the tax authorities in order for
                        them to accurately calculate their net tax liability.</p>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">The GST return filing includes numerous key
                        elements:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Purchases:</span> It keeps detailed records
                                        of the taxpayer's purchases.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Sales:</span> It gives a detailed record of
                                        the taxpayer's sales operations.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Output GST (On Sales):</span> It records
                                        the GST levied on the taxpayer's sales.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"
                                        id="who-should-file-gst-returns"><span class="fw-bolder fs-5 text-dark">Input
                                            Tax Credit (GST Paid on Purchases):</span> It shows the GST paid on
                                        purchases, which can be subtracted from the GST owed on sales.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0">Who Should File GST Returns?</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">GST returns must be filed by any firm or
                        individual who has registered for the GST. This requirement applies to organizations whose
                        yearly aggregate turnover exceeds the set threshold, which is determined by the tax authorities
                        and may change for different types of taxpayers, <span
                            id="how-many-returns-are-there-under-gst"></span> such as normal taxpayers and those that
                        choose the composition scheme.</p>
                    <h2 class="fs-3 mb-0">How Many Returns are there under GST?</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">Within the Goods and Services Tax (GST)
                        system, 13 returns address various aspects of a taxpayer's financial transactions. It's
                        important to note that not all taxpayers must file every form of return; the specific returns
                        required depend on the taxpayer's category and the specifics of their GST registration.</p>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">Here's a snapshot of the 13 GST returns:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">GSTR-1:</span> Filed to disclose details of
                                        outward supply, primarily sales.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">GSTR-3B:</span> A summary return outlining
                                        both sales and purchases, including tax payments.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">GSTR-4:</span> For those in the Composition
                                        Scheme, it summarizes turnover and accompanying tax.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">GSTR-5:</span> For nonresident taxpayers
                                        who make taxable transactions in India.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">GSTR-5A:</span> is for providers of online
                                        information and database access or retrieval services.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">GSTR-6:</span> Used by Input Service
                                        Distributors for detailing input tax credit distribution.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">GSTR-7:</span> is for entities that are
                                        required to deduct TDS under GST.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">GSTR-8:</span> To be submitted by
                                        e-commerce operators who report transactions on their platform.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">GSTR-9:</span> An annual comprehensive
                                        return that summarizes all periodic filings for the fiscal year.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">GSTR-10:</span> The final return filed upon
                                        cancellation or surrender of GST registration.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">GSTR-11:</span> For people having a Unique
                                        Identity Number seeking refunds on their purchases.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">CMP-08:</span> A quarterly document
                                        outlining Composition Scheme taxpayers' tax liabilities.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">ITC-04:</span> Allows manufacturers to
                                        declare information about goods sent to and received by a job worker.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">There are return-related statements for input
                        tax credits.</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">GSTR-2A (dynamic):</span> Provides
                                        real-time visibility into inward supply as providers report.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">GSTR-2B (static):</span> Generates a fixed
                                        snapshot of inward supply based on supplier filings.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">For small taxpayers participating in the
                        Quarterly Return Monthly Payment (QRMP) scheme, the Invoice Furnishing Facility (IFF) allows
                        them to declare B2B sales during the first two months of each quarter. Nonetheless, these
                        taxpayers must remit taxes monthly using Form PMT-06.</p>
                    <h3 class="fs-3 mb-0">GSTR-1 (Return of Outward Supplies)</h3>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">GSTR-1 is a statutory return that details
                        firms' outward supplies of goods and services. This includes all sales-related invoices and
                        adjustment notes for the specified tax period. Every regular taxpayer under GST, including
                        casual taxable persons, is required to file GSTR-1.</p>
                    <h4 class="fs-3 mb-0">Submission deadlines</h4>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Monthly:</span> Due on the 11th of the
                                        succeeding month for enterprises with a yearly turnover of more than Rs. 5 crore
                                        or those not participating in the QRMP scheme.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Quarterly:</span> Businesses participating
                                        in the QRMP system must submit their reports by the 13th of the month after the
                                        end of the quarter.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h3 class="fs-3 mb-0">GSTR-2A: Dynamic Read-Only Return</h3>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">GSTR-2A is a dynamic, read-only return for
                        recipients or purchasers of goods and services that captures information about all incoming
                        supply from registered GST suppliers throughout a tax period. The information in GSTR-2A is
                        automatically filled in from suppliers GSTR-1 reports and Invoice Furnishing Facility (IFF) data
                        for those participating in the QRMP system.</p>
                    <h3 class="fs-3 mb-0">GSTR-2B (Static Read Only Return)</h3>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">GSTR-2B, which was introduced in August 2020,
                        is a static read-only return that contains consistent ITC information based on the preceding
                        month's GSTR-1 filings. It assists consumers in matching their ITC claims for each tax period by
                        advising on the necessary measures for each listed invoice, such as reversals, ineligibility, or
                        the application of the reverse charge.</p>
                    <h3 class="fs-3 mb-0">GSTR-2 (Deferred Returns)</h3>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">GSTR-2, an editable return, is now deferred
                        and was designed for registered purchasers to disclose their inward supply of goods and services
                        over a tax year. Originally intended to be auto-filled from GSTR-2A, its submission has been on
                        hold since September 2017.</p>
                    <h3 class="fs-3 mb-0">GSTR-3B (consolidated return)</h3>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">GSTR-3B, a monthly summary disclosure for
                        regular taxpayers, lists outward supplies, input tax credits, and tax liabilities. Before
                        reporting GSTR-3B, ensure that sales and ITC details are reconciled with GSTR-1 and GSTR-2B
                        records.</p>
                    <h3 class="fs-3 mb-0">Submission deadlines</h3>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Monthly:</span> For taxpayers having an
                                        annual turnover of more than Rs. 5 crore, the due date is the 20th of the month
                                        after the reporting month.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Quarterly:</span> Due on the 22nd of the
                                        month after the quarter for 'X' category states and on the 24th for 'Y' category
                                        states for taxpayers with a turnover of up to Rs. 5 crore under the QRMP scheme.
                                    </p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h3 class="fs-3 mb-0">GSTR-4: Return for Composition Scheme Taxpayers</h3>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">GSTR-4 is the annual return for Composition
                        Scheme participants, due on April 30th of the following fiscal year. GSTR-4 has replaced the
                        previous quarterly filings, and taxpayers now submit a simplified challan via Form CMP-08 by the
                        18th after each quarter's end.</p>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">Businesses with a goods turnover of up to Rs.
                        1.5 crores can use the Composition Scheme to pay tax at a predetermined rate. Service providers
                        having a turnover of up to Rs. 50 lakh are eligible for a similar incentive.</p>
                    <h3 class="fs-3 mb-0">GSTR-5 (Return of Non-Resident Foreign Taxpayers)</h3>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">GSTR-5, required by non-resident foreign
                        taxpayers operating in business in India, contains their export and inbound transactions,
                        adjustments, tax liabilities, and payments. Submissions are due by the 20th of each month.</p>
                    <h3 class="fs-3 mb-0">GSTR-5A: Return for OIDAR Service Providers</h3>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">GSTR-5A is the monthly summary for suppliers
                        of online information and database access or retrieval services, which is due on the 20th of
                        each month.</p>
                    <h3 class="fs-3 mb-0">GSTR 6 (Return for Input Service Distributors)</h3>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">On or before the 13th of each month, Input
                        Service Distributors must file GSTR-6, stating the ITC received and allocated, as well as
                        thorough documentation relating to credit distribution.</p>
                    <h3 class="fs-3 mb-0">GSTR-7 (TDS Returns)</h3>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">Entities that deduct TDS under GST are
                        required to file GSTR-7 regularly, documenting TDS deducted, due and paid amounts, and any TDS
                        refunds, with filings due by the 10th of the following month.</p>
                    <h3 class="fs-3 mb-0">GSTR 8 (Return for E-commerce Operators)</h3>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">E-commerce firms subject to GST must report
                        GSTR-8 monthly, recording the supplies made and the tax collected at source, by the 10th of the
                        following month.</p>
                    <h3 class="fs-3 mb-0">GSTR 9 (Annual Return)</h3>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">All GST-registered taxpayers must file GSTR-9
                        on an annual basis, which summarizes their external and inward supply details, <span
                            id="due-dates-for-various-types-of-gst"></span> as well as taxes due and paid. The due date
                        is December 31st, the year following </p>
                    <h2 class="fs-3 mb-0">Due dates for various types of GST returns</h2>
                    <table class="table table-striped table-hover table-sm table-responsive table-bordered">
                        <thead>
                            <tr>
                                <th scope="col">GST Return</th>
                                <th scope="col">Type of Taxpayer</th>
                                <th scope="col">Due Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>GSTR-1</td>
                                <td>Regular Taxpayer</td>
                                <td>Monthly: 11th of the following month Quarterly: 13th of the month following the
                                    quarter</td>
                            </tr>
                            <tr>
                                <td>GSTR-2A (Auto-generated)</td>
                                <td>All Taxpayers</td>
                                <td>Auto-generated, utilized for reconciliation purposes</td>
                            </tr>
                            <tr>
                                <td>GSTR-3B</td>
                                <td>Regular Taxpayer</td>
                                <td>Monthly: 20th of the following month</td>
                            </tr>
                            <tr>
                                <td>GSTR-4</td>
                                <td>Composition Scheme Dealer</td>
                                <td>Annually: 30th of April following the end of the financial year</td>
                            </tr>
                            <tr>
                                <td>GSTR-5</td>
                                <td>Non-Resident Foreign Taxpayer</td>
                                <td>20th of the following month</td>
                            </tr>
                            <tr>
                                <td>GSTR-6</td>
                                <td>Input Service Distributor</td>
                                <td>13th of the following month</td>
                            </tr>
                            <tr>
                                <td>GSTR-7</td>
                                <td>Tax Deducted at Source (TDS)</td>
                                <td>10th of the following month</td>
                            </tr>
                            <tr>
                                <td>GSTR-8</td>
                                <td>E-commerce Operator</td>
                                <td>10th of the following month</td>
                            </tr>
                            <tr>
                                <td>GSTR-9</td>
                                <td>Regular Taxpayer (Annual)</td>
                                <td>31st December of the following financial year</td>
                            </tr>
                            <tr>
                                <td id="penalty-for-late-filing-gst-returns">GSTR-9C</td>
                                <td>Regular Taxpayer (Annual)</td>
                                <td>Filed along with GSTR-9, by 31st December of the following financial year</td>
                            </tr>
                        </tbody>
                    </table>
                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">Penalty for Late Filing GST Returns</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">If you submit GST returns late, you could face
                        penalties and interest charges. Businesses should submit on time to avoid these costs. Here's
                        what you need to know about late GST returns:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Filing Returns is required:</span> Every
                                        registered taxpayer, regardless of economic activity, is required to file GST
                                        returns on a regular basis.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Delays cause more delays:</span> If you
                                        miss a filing deadline, you cannot file for the subsequent period until you have
                                        submitted for the prior one. This can lead to a backlog of late returns.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Penalties for late filing:</span> If you
                                        file GSTR-1 late, you will face a penalty when you file GSTR-3B.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Interest for Late Tax Payments:</span> If
                                        you pay your taxes late, you will be charged 18% interest each year from the day
                                        after the due date until you pay.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Late Filing Fees:</span> The law
                                        establishes the late filing cost of Rs. 100 per day.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Annual Return Late Fees:</span> For yearly
                                        returns like GSTR-9 and GSTR-9C, the late fee is capped at 0.25% of <span
                                            id="documents-required-for-gst-return-filing"></span> your turnover in your
                                        state or UT unless the government provides relief or changes the fees.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">Documents Required For GST Return Filing
                    </h2>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mb-1">Invoice</li>
                                <li class="fs-5 text-dark mb-1">Purchase Invoices</li>
                                <li class="fs-5 text-dark mb-1">Bank Statement</li>
                                <li class="fs-5 text-dark mb-1">Sales Invoices</li>
                                <li class="fs-5 text-dark mb-1">Amended Invoices</li>
                                <li class="fs-5 text-dark mb-1">Credit Notes</li>
                                <li class="fs-5 text-dark mb-1">Debit Notes</li>
                                <li class="fs-5 text-dark mb-1" id="gst-return-filing-faq">Accounting Data</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-3 col-lg-4 order-lg-first">
                <aside class="md-mt-40">
                    <div class="service-nav-item">
                        <ul class="style-none">
                            <li><a href="#what-is-gst-return" class="d-flex align-items-center w-100 active"
                                    title="What is GST Return?">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_72.svg"
                                        alt="What is GST Return?" title="What is GST Return?" class="lazy-img">
                                    <span class="text-justify">What is GST Return?</span>
                                </a>
                            </li>
                            <li><a href="#who-should-file-gst-returns" class="d-flex align-items-center w-100 active"
                                    title="Who Should File GST Returns?">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_73.svg"
                                        alt="Who Should File GST Returns?" title="Who Should File GST Returns?"
                                        class="lazy-img">
                                    <span class="text-justify">Who Should File GST Returns?</span>
                                </a>
                            </li>
                            <li><a href="#how-many-returns-are-there-under-gst"
                                    class="d-flex align-items-center w-100 active"
                                    title="How Many Returns are there under GST?">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_74.svg"
                                        alt="How Many Returns are there under GST?"
                                        title="How Many Returns are there under GST?" class="lazy-img">
                                    <span class="text-justify">How Many Returns are there under GST?</span>
                                </a>
                            </li>
                            <li><a href="#due-dates-for-various-types-of-gst"
                                    class="d-flex align-items-center w-100 active"
                                    title="Due dates for various types of GST returns">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_75.svg"
                                        alt="Due dates for various types of GST returns"
                                        title="Due dates for various types of GST returns" class="lazy-img">
                                    <span class="text-justify">Due dates for various types of GST returns</span>
                                </a>
                            </li>
                            <li><a href="#penalty-for-late-filing-gst-returns"
                                    class="d-flex align-items-center w-100 active"
                                    title="Penalty for Late Filing GST Returns">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_77.svg"
                                        alt="Penalty for Late Filing GST Returns"
                                        title="Penalty for Late Filing GST Returns" class="lazy-img">
                                    <span class="text-justify">Penalty for Late Filing GST Returns</span>
                                </a>
                            </li>
                            <li><a href="#documents-required-for-gst-return-filing"
                                    class="d-flex align-items-center w-100 active"
                                    title="Documents Required For GST Return Filing">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Documents Required For GST Return Filing"
                                        title="Documents Required For GST Return Filing" class="lazy-img">
                                    <span class="text-justify">Documents Required For GST Return Filing</span>
                                </a>
                            </li>
                            <li><a href="#gst-return-filing-faq" class="d-flex align-items-center w-100 active"
                                    title="GST Return Filing FAQ's">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="GST Return Filing FAQ's" title="GST Return Filing FAQ's" class="lazy-img">
                                    <span class="text-justify">GST Return Filing FAQ's</span>
                                </a>
                            </li>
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
                                    <div class="title"> <b>Apply for GST Return Filing</b></div>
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
                                <input type="hidden" name="service[]" value="10">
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
                    <h2 class="text-center pt-20 fs-3">GST Return Filing FAQ's</h2>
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
                                What is the GST Return?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">A GST Return is a legally required document that all
                                    GST-registered businesses must file. It includes extensive information about a
                                    company's revenue and expenses. This document is required for tax authorities to
                                    determine the taxpayer's net tax burden.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                aria-controls="collapseTwo">
                                Who Should File GST Returns?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">GST returns must be filed by any firm or individual
                                    registered for GST in India. This obligation is especially relevant for individuals
                                    whose annual turnover surpasses a certain threshold specified by the tax
                                    authorities.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false"
                                aria-controls="collapseThree">
                                How many returns are there under GST?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The GST system includes 13 types of returns that
                                    address various areas of a taxpayer's financial transactions. However, not every
                                    taxpayer is obliged to file all of these filings; it varies on their business type
                                    and GST registration details.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                aria-controls="collapseFour">
                                What is the GSTR-1?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">GSTR-1 is a monthly or quarterly return that reports
                                    details about a company's outward supply, or sales. For enterprises with an annual
                                    turnover of more than Rs. 5 crore, it is filed monthly by the 11th of the following
                                    month. Others file quarterly, on the 13th of the month after the quarter.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                                aria-controls="collapseFive">
                                What is the GSTR-3B?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">GSTR-3B is a monthly summary return that collects data
                                    on outward supplies, input tax credit claims, and tax payments. It is due on the
                                    20th of the next month for enterprises with an annual turnover of more than Rs. 5
                                    crore.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false"
                                aria-controls="collapseSix">
                                What is the GSTR-4?
                            </button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Taxpayers enrolled in the Composition Scheme must file
                                    GSTR-4 on a yearly basis. This return summarizes the turnover and corresponding tax
                                    for the year. It is due by April 30th of the subsequent financial year.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false"
                                aria-controls="collapseSeven">
                                What is the GSTR-5?
                            </button>
                        </h2>
                        <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The GSTR-5 is a monthly return filed by non-resident
                                    foreign taxpayers who perform taxable transactions in India. It includes information
                                    on both external and inward supply and is due by the 20th of each month.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false"
                                aria-controls="collapseEight">
                                What is the penalty for late filing of GST returns?
                            </button>
                        </h2>
                        <div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Late filing of GST returns pays penalties and
                                    interest. The late filing cost is Rs. 100 per day per act (CGST and SGST), which is
                                    capped at Rs. 5,000. In addition, late tax payments attract an 18% annual interest
                                    rate.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false"
                                aria-controls="collapseNine">
                                What is the Composition Scheme under GST?
                            </button>
                        </h2>
                        <div id="collapseNine" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The Composition Scheme is for small taxpayers and
                                    allows them to pay GST at a predetermined rate based on their turnover rather than
                                    the regular rate.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false"
                                aria-controls="collapseTen">
                                What are the GSTR-2A and GSTR-2B?
                            </button>
                        </h2>
                        <div id="collapseTen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">GSTR-2A and GSTR-2B are read-only returns that give
                                    information on inward supply. GSTR-2A is dynamic, updating in real time, whereas
                                    GSTR-2B provides a fixed monthly snapshot.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false"
                                aria-controls="collapseEleven">
                                What Happens If I Don't File a GST Return?
                            </button>
                        </h2>
                        <div id="collapseEleven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Missing a GST return filing deadline results in
                                    penalties and may prevent you from completing future returns until the missed ones
                                    are submitted. Use BizRegistro to simply file your GST returns.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwell" aria-expanded="false"
                                aria-controls="collapseTwell">
                                Can I file GST returns myself?
                            </button>
                        </h2>
                        <div id="collapseTwell" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Yes, people can file GST returns through internet
                                    platforms. However, for compliance and accuracy, expert assistance or specialist
                                    software is advised. File easily with BizRegistro.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThirty" aria-expanded="false"
                                aria-controls="collapseThirty">
                                What is the GSTR-9?
                            </button>
                        </h2>
                        <div id="collapseThirty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">GSTR-9 is an annual return that summarises all
                                    periodic GST filings for the year. It must be submitted by December 31 of the next
                                    fiscal year.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFourty" aria-expanded="false"
                                aria-controls="collapseFourty">
                                What is GSTR 6?
                            </button>
                        </h2>
                        <div id="collapseFourty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">GSTR-6 is a monthly return filed by Input Service
                                    Distributors that shows the input tax credits received and dispersed.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsethirty" aria-expanded="false"
                                aria-controls="collapsethirty">
                                Who Can Enroll in the Quarterly Return Monthly Payment (QRMP) Scheme?
                            </button>
                        </h2>
                        <div id="collapsethirty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Small taxpayers can use the QRMP plan, which allows
                                    them to file quarterly returns while paying monthly taxes.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsefourty" aria-expanded="false"
                                aria-controls="collapsefourty">
                                What is the GSTR-7 Due Date?
                            </button>
                        </h2>
                        <div id="collapsefourty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">GSTR-7, the return for firms required to deduct TDS
                                    under GST, is due by the 10th of the month following the tax period.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsefifteen" aria-expanded="false"
                                aria-controls="collapsefifteen">
                                How will the service be delivered?
                            </button>
                        </h2>
                        <div id="collapsefifteen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">A specialized GST Accountant will be assigned to your
                                    firm. Every month, the Accountant will collect and file your GST returns.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapsesixteen" aria-expanded="false"
                                aria-controls="collapsesixteen">
                                How will information and documents be gathered?
                            </button>
                        </h2>
                        <div id="collapsesixteen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">You can send us the information via email on any
                                    platform or upload it. We also welcome floppy copies of invoices and purchase
                                    information.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseseventeen" aria-expanded="false"
                                aria-controls="collapseseventeen">
                                Which returns will be filed?
                            </button>
                        </h2>
                        <div id="collapseseventeen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">We will file GSTR-3B and GSTR-1 returns for normal
                                    GST-registered taxpayers. We will assist composition dealers in filing their GSTR-4
                                    returns.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>