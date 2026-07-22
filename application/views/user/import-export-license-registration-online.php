<div class="hero-banner-six pt-100 md-pt-50 position-relative mt-25">
    <div class="container position-relative">
        <div class="row justify-content-between">
            <div class="col-md-6 wow fadeInLeft">
                <div class="pt-20 pb-20">
                    <p style="margin-bottom: 0;"> <span style="color:#1360ac"> Maharashtra's No. 1 </span> Trusted Business License Provider</p>
                    <h1 class="hero-heading text-justify fw-bold fs-1">
                        Import or Export Code registration Online Service
                    </h1>
                    <p class="text-lg lg-pt-30 pb-5 lg-pb-5 fs-5 text-dark text-justify">
                        Get your Import or Export Code quickly and hassle-free with BizRegistro.
                        Mandatory for import & export in India, with simple documentation, fast processing, and expert support.
                    </p>
                    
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
                                                    <div class="title"> <b>Apply for Import or Export Code</b></div>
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
                                                                    class="servicess1" <?=$opt['servicesTblId']==18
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
                                <div class="title"> <b>Apply for Import or Export Code</b></div>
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
                                                <?=$opt['servicesTblId']==18 ? 'checked' : '' ?> value="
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
                    <!--
                    <iframe 
                        width="100%" 
                        height="315" 
                        src="https://www.youtube.com/embed/GXIIduz_D1w?si=xLS_vmDo_SDnTRtG" 
                        title="YouTube video player" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                        referrerpolicy="strict-origin-when-cross-origin" 
                        allowfullscreen 
                        onload="this.style.height = (window.innerWidth <= 768) ? '208px' : '315px';">
                    </iframe>
                    -->
                    <img src="https://bizregistro.com/uploads/og_image/import-export-license-registration-online.webp" style="width:100%;height:315;" onload="this.style.height = (window.innerWidth <= 768) ? '208px' : '315px';" class="img-fluid mb-5" alt="import-export-license-registration-online" title="import-export-license-registration-online">
                </div>
            </div>
            <div class="col-md-6 mt-3">
                <div>
                    <h2 class="hero-heading fw-bold pb-0 mb-0 fs-1 text-dark text-center">Import Export Code (IEC) License</h2>
                </div>
                <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">International trade is a gateway to a world of opportunities for businesses in India. Whether you're looking to import goods, export products, or expand your business globally, having an Importer Exporter Code (IEC) is your key to entering the international market. This import and export code is issued by the Directorate General of Foreign Trade (DGFT), under the Ministry of Commerce. All the importers and exporters in India must know what is IEC Code.</p>
            </div>
        </div>
    </div>
</div>
<div class="service-details mt-10 lg-mt-80 mb-20 lg-mb-40">
    <div class="container">
        <div class="row">
            <div class="col-xxl-12 col-lg-12 order-lg-last">
                <div class="details-meta ps-xxl-5 ps-xl-3">

                    <p class="fw-normal fs-5 text-dark mb-5 text-justify"> For importers, the DGFT IEC and import and export license are indispensable for the clearance of customs and facilitating payments to foreign banks, ensuring smooth international trade transactions. Similarly, exporters rely on the IEC to streamline the process of sending shipments and receiving payments from overseas clients.</p>
                    
                    
                    <h2 class="fs-3 mb-0">What is IEC Code (Import Export Code) ?</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">IEC Code Full Form is "Importer Exporter Code". Import and Export Code is to be obtained by the business entity for import into or export from India. Import & Export Code is popularly known as the IEC number. Import & Export Code is a ten-digit unique number issued by the Directorate General of Foreign Trade (DGFT).</p>
                    <p class="fw-normal fs-5 mb-3 text-dark mb-5 text-justify">DGFT IEC registration certificate is mandatory for a business involved in import and export. Hence, before initiating an import of goods into India, an importer must ensure that the importing entity has GST registration and IE code, both of which are required to clear customs.</p>

                    

                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">Importance of Import Export Code</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">Businesses have a great option to enter the international market with the export and import of the products and the services they are involved in. The IE code is an essential requirement while entering the global market as it supports the growth and development of the business to a certain extent. There are various advantages of getting an import and export code.</p>

                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">Here we have listed a few of them: </h2>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        International market unlocks  
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        Online DGFT IEC registration
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        Less document requirement
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        Lifetime Validity
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        Reduces illegal goods transportation
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        Availing Several Benefits
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        Compliances
                                    </p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">Nature of the Firm obtaining an IEC </h2>
                    <p class="text-dark mb-0">The nature of the Firm obtaining an import and export license/registration may be any of the follows:</p>
                    <?php
                        $arrays = [
                            'Proprietorship Firm',
                            'Partnership Firm',
                            'Limited Liability Partnership',
                            'Limited Company',
                            'Trust',
                            'Hindu Undivided Family (HUF)',
                            'Society',
                        ];
                    ?>
                    
                    <div class="service-details mt-0 mb-3">
                        <div class="details-meta">
                            <ol class="style-none list-item">
                                <?php foreach($arrays as $as){ ?>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        <?=$as?>
                                    </p>
                                </li>
                                <?php } ?>
                            </ol>
                        </div>
                    </div>

                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">Pre-Requisites for Applying for Import Export License/ Registration</h2>
                    <p class="text-dark mb-0">Here are the pre-requisites for an IEC registration, such as DGFT IEC Login, PAN, etc: </p>
                    <?php
                        $arrs = [
                            "Valid DGFT IEC Login Credentials to DGFT Portal (After Registering on DGFT Portal)",
                            "IEC may be applied on behalf of a firm which may be a Proprietorship, Partnership, LLP, Limited Company, Trust, HUF, and Society.",
                            "The Firm must have an active Firm's Permanent Account Number (PAN) and details like Name as per Pan, Date of Birth, or Incorporation.",
                            "The Firm must also have a bank account in the Name of the Firm and a valid address before the procedure of IEC Code apply.",
                        ];
                    ?>
                    
                    <div class="service-details mt-0 mb-3">
                        <div class="details-meta">
                            <ol class="style-none list-item">
                                <?php foreach($arrs as $ar){ ?>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        <?=$ar?>
                                    </p>
                                </li>
                                <?php } ?>
                                
                            </ol>
                        </div>
                    </div>



                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">Documents required for IEC Code registration</h2>

                    <?php
                        $arrsas = [
                            "Proof of Establishment/incorporation/registration",
                            "Proof of Address",
                            "Electricity bill / Rent agreement",
                            "Partnership deed",
                            "Aadhar card",
                            "Proof of Firm's Bank Account",
                            "PAN Card",
                        ];
                    ?>
                    
                    <div class="service-details mt-0 mb-3">
                        <div class="details-meta">
                            <ol class="style-none list-item">
                                <?php foreach($arrsas as $asr){ ?>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        <?=$asr?>
                                    </p>
                                </li>
                                <?php } ?>
                                
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!--
            <div class="col-xxl-3 col-lg-4 order-lg-first d-none">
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

            -->
        </div>
    </div>
</div>
<div class="faq-section-three light-bg border-top pt-5 lg-pt-5 pb-45 lg-pb-8">
    <div class="container">
        <div class="tab-content mt-20 lg-mt-40">
            <div class="tab-pane fade show active" role="tabpanel" tabindex="0">
                <div class="title-two">
                    <h2 class="text-center pt-20 fs-3">FAQ's on Import Export Code</h2>
                </div>
                <style>
                    .faqsize {
                        margin-bottom: -15px;
                        margin-top: -15px;
                    }
                </style>

                <?php
                    $iecFaqs = [
                        [
                            "question" => "What is IEC Code?",
                            "answer" => "IEC Code Full Form is Importer Exporter Code. An Importer-Exporter Code (IEC) is a crucial business identification number mandatory for export from India or import to India. Unless specifically exempted, no person shall make any export or import without obtaining an IEC."
                        ],
                        [
                            "question" => "What is IEC number and its importance?",
                            "answer" => "IEC number is a mandatory requirement to conduct import and export operations in India. Importers must mention their IEC while clearing customs, exporters must mention it while exporting goods, and RBI requires IEC for foreign remittances related to import/export of services."
                        ],
                        [
                            "question" => "What documents are required to obtain IE Code registration?",
                            "answer" => "PAN Card copy, business address proof, constitution of business (Partnership Deed, Incorporation Certificate, etc.), and a letter from the banker."
                        ],
                        [
                            "question" => "How long does it take to obtain IE Code registration?",
                            "answer" => "IE Code Registration is generally obtained within 10–15 working days after submitting all required documents."
                        ],
                        [
                            "question" => "Is there a tax levied based on IE Code?",
                            "answer" => "No, IE Code is not a tax registration. No tax is levied based on IE Code, though customs duty may be applicable."
                        ],
                        [
                            "question" => "Who must obtain IE Code registration?",
                            "answer" => "Any person intending to import or export goods or services to or from India must obtain an IE Code."
                        ],
                        [
                            "question" => "What is the penalty for not having an IE Code?",
                            "answer" => "There is no penalty for not having an IE Code; however, import or export activities cannot be carried out without it."
                        ],
                        [
                            "question" => "How long is the IE Code valid for?",
                            "answer" => "IE Code is valid for the lifetime of the entity and does not require renewal."
                        ],
                        [
                            "question" => "What are the benefits of IEC?",
                            "answer" => "IEC enables businesses to avail various benefits from DGFT, Customs, Export Promotion Councils, and other authorities."
                        ]
                    ];
                ?>

                <div class="accordion accordion-style-one">
                    <?php foreach($iecFaqs as $key => $f): ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapse<?=$key+1?>" aria-expanded="false"
                                aria-controls="collapse<?=$key+1?>">
                                <?=$f['question']?>
                            </button>
                        </h2>
                        <div id="collapse<?=$key+1?>" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify"> <?=$f['answer']?> </p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>