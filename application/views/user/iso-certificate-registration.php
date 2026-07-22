<div class="hero-banner-six pt-100 md-pt-50 position-relative mt-25">
    <div class="container position-relative">
        <div class="row justify-content-between">
            <div class="col-md-6 wow fadeInLeft">
                <div class="pt-20 pb-20">
                    <p style="margin-bottom: 0;"> <span style="color:#1360ac"> Maharashtra's No. 1 </span> Trusted Business License Provider</p>
                    <h1 class="hero-heading text-justify fw-bold fs-1">
                        ISO Certification Online Service
                    </h1>
                    <p class="text-lg lg-pt-30 pb-5 lg-pb-5 fs-5 text-dark text-justify">
                        Get your ISO registration from anywhere in Maharastra. 
                        Submit the required documents and Bizregistro will assist you with the whole registration process.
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
                                                    <div class="title"> <b>Apply for ISO Certification</b></div>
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
                                                                    class="servicess1" <?=$opt['servicesTblId']==12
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
                                <div class="title"> <b>Apply for ISO Certification</b></div>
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
                                                <?=$opt['servicesTblId']==12 ? 'checked' : '' ?> value="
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
                        src="https://www.youtube.com/embed/GXIIduz_D1w?si=xLS_vmDo_SDnTRtG" 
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
                    <h2 class="hero-heading fw-bold pb-0 mb-0 fs-1 text-dark text-center">ISO Certification</h2>
                </div>
                <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">ISO certification is an internationally recognized standard that demonstrates a company's commitment to quality, efficiency, and customer satisfaction. Achieving this ISO certification in India can significantly enhance your business's credibility and competitive edge, opening doors to global markets and improving overall operational effectiveness.</p>
            </div>
        </div>
    </div>
</div>
<div class="service-details mt-10 lg-mt-80 mb-20 lg-mb-40">
    <div class="container">
        <div class="row">
            <div class="col-xxl-12 col-lg-12 order-lg-last">
                <div class="details-meta ps-xxl-5 ps-xl-3">

                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">we understand the critical importance of ISO certification online for businesses looking to establish their mark in the industry. Our expert team is equipped to guide you through every step of the ISO certificate registration process, ensuring that your business meets all necessary standards with minimal hassle.</p>
                    
                    
                    <h2 class="fs-3 mb-0">ISO Registration</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">ISO registration refers to registering an organization with an external certification body to obtain certification for compliance with one or more standards established and published by the International Organization for Standardization (ISO). ISO is a non-governmental, independent international organization that brings together experts worldwide to develop global standards that address various issues and promote technological advancement. Applying for an ISO certificate online is a simple process where you submit your business details and required documents to a certification body. Once verified, you receive your ISO certification digitally.</p>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify"> ISO certificate registration involves an extensive audit and assessment process by an external certification body to determine whether the organization meets the applicable ISO standard requirements. The certification body will review the organization's operations, procedures, and systems to ensure they comply with the relevant ISO standard. </p>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">Once the certification body confirms that the organization complies with the applicable ISO standard, it will issue an ISO certification in India. As mentioned, you can easily engage in the process of ISO certificate apply online through accredited certification bodies to ensure your business meets international standards.</p>


                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">The objective of ISO Certification </h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">ISO certification aims to provide a framework for businesses to establish, implement, and maintain a management system that meets international standards. The ISO certification process helps companies identify and manage risks, improve operations, and demonstrate a commitment to quality and continuous improvement. ISO certificate apply online process involves document submission, audit assessment, and certification from an authorized body.</p>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">ISO certification provides a set of globally recognized standards for various aspects of business operations, including quality management, environmental management, information security management, occupational health, and safety management, food safety management, and energy management. The certification process involves an independent assessment of the business's management system to ensure that it meets the requirements of the relevant ISO standard. </p>

                    
                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">Benefits of ISO Certified </h2>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        The production, development and supply of products and services become more safe and efficient.  
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                    ISO certification sets new goals to be achieved and continuous improvement becomes possible to be achieved.
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                    It is also possible for the management of the organization certified to monitor the progress step by step to achieve the goals of standard products. Furthermore, productivity is increased as a result of improved process due to improved qualification of employees.
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                    International trade becomes fairer.
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                    Provision of safe products and services to consumers becomes possible.
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                    The ISO certified company can compete at international level.
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                    The new technologies which achieve the ISO certificate have the possibility to be implemented in the production process.
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                    The developing countries gain advanced technical knowledge when they have to implement the standers for production with their scares resources.
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                    Quality of life in general improves as everyone is ensured of the provision of safe products and services.
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                    Global environment is assured to be safe with International standers for goods and services to be produced which are environment-friendly.
                                    </p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">Types of ISO Certification </h2>
                    
                    <div class="service-details">
                        <div class="details-meta">
                            <ol class="">
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        ISO 9001 – Quality Management System (QMS)
                                    </p>
                                </li>
                                
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                    	ISO 14001 – Environmental Management System (EMS)
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        ISO 45001 – Occupational Health & Safety (OHSMS)
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        ISO 22000 – Food Safety Management System (FSMS)
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        ISO 27001 – Information Security Management System (ISMS)
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        ISO 50001 – Energy Management System (EnMS)
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        ISO 21001 – Educational Organizations Management System
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        ISO 13485 – Medical Devices Quality Management
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        ISO 29990 / ISO 29993 – Learning Services Management
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        ISO 37001 – Anti-Bribery Management System
                                    </p>
                                </li>
                            </ol>
                        </div>
                    </div>

                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">DOCUMENTS REQUIRED FOR ISO CERTIFICATION</h2>
                    
                    <div class="service-details">
                        <div class="details-meta">
                            <ol class="">
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        Name, Address & Scope of Business
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        Registration proof of company (Like, PAN, Certificate of Incorporation, Registration -VAT / Service Tax /IEC /Trademark/Shop establishment/ MSMEs registration)
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        Two copies of sales bill/purchase bill
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">
                                        Letterhead or Visiting card of company
                                    </p>
                                </li>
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
                    <h2 class="text-center pt-20 fs-3">FAQ's</h2>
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
                                1.	What is ISO?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">It is a seal of approval from a 3rd party body that a company runs to one of the internationally recognised ISO management systems. The certification can be used to tender for business as a proof of a company’s credibility but also to install confidence in the potential client that you will keep your promises.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                aria-controls="collapseTwo">
                                2.	What are the benefits of ISO certification?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Certification can be a useful tool to add credibility, by demonstrating that your product or service meets the expectations of your customers. For some industries, certification is a legal or contractual requirement.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false"
                                aria-controls="collapseThree">
                                3.	How much time it will take in getting final certificate?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">On providing the correct documents and information of business you can obtain the final certificate within 4-5 working Days.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                aria-controls="collapseFour">
                                4.	What is the validity of ISO certification?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Generally, ISO certificate will be valid for 3 years subject to surveillance.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                                aria-controls="collapseFive">
                                5.	What are the different types of ISO?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">
                                    ISO 9001- Quality 
                                    ISO 27001- Information Technology 
                                    ISO 14001-Environmental 
                                    ISO 18001- Health and Safety
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>