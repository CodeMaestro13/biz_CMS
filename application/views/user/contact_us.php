<div class="contact-us-section pt-50 lg-pt-80">
    <div class="container-fluid">
        <div class="position-relative">
            <div class="bg-wrapper light-bg mt-80 lg-mt-40">
                <div class="row">
                    <div class="col-md-6">
                        <div class="d-flex flex-column flex-lg-column-reverse">
                            <div class="title-one text-center text-lg-start md-mt-20 mb-70 md-mb-30">
                                <h2 class="text-justify">Have Enquiries? Reach out via message</h2>
                            </div>
                        </div>
                    </div>
                    <style>
                        .width100 {
                            width: 75%;
                        }

                        .marginLeft {
                            margin-left: 50px
                        }

                        @media only screen and (max-width: 768px) {
                            .width100 {
                                width: 100%;
                            }

                            .marginLeft {
                                margin-left: 1px
                            }
                        }
                    </style>
                    <div class="col-md-6 mt-40 pl-20 justify-content-center wow fadeInRight">
                        <div
                            class="position-relative row width100 border shadow-lg p-3 mb-5 bg-body rounded marginLeft">
                            <form action="<?=base_url()?>Datasave" method="post" enctype="multipart/form-data"
                                onsubmit="return validateForm()">
                                <div clsas="row">
                                    <div class="col-md-12 d-flex justify-content-center mb-3">
                                        <div class="title"> <b>Register Your Company Today</b></div>
                                    </div>
                                    <div class="form-floating col-md-12 mt-2">
                                        <input class="form-control" id="name" name="name"
                                            placeholder="name goes here"></input>
                                        <label for="name">Name</label>
                                        <span class="text-danger fs-5" id="ername"></span>
                                    </div>
                                    <div class="form-floating col-md-12 mt-2">
                                        <input class="form-control" id="number" onkeyup="mobileval()" name="number"
                                            placeholder="Number goes here"></input>
                                        <label for="Number fs-6">Number</label>
                                        <span class="text-danger fs-5" id="ernumber"></span>
                                    </div>
                                    <div class="form-floating col-md-12 mt-2">
                                        <input class="form-control" id="Email" name="email"
                                            placeholder="E-mail goes here"></input>
                                        <label for="E-mail">E-mail</label>
                                        <span class="text-danger fs-5" id="eremail"></span>
                                    </div>
                                    <div class="dropdown mt-2">
                                        <button class="btn btn-secondary dropdown-toggle w-100" type="button"
                                            onclick="showMultipleCheckbox()" aria-expanded="false">
                                            Select Services
                                        </button>
                                        <span class="text-danger fs-5" id="erservice"></span>
                                        <?php
                                            $optio = $this->db->select('*')->from('services_tbl')->get()->result_array();
                                        ?>
                                        <ul class="dropdown-menu w-100" id="serviceList">
                                            <?php foreach($optio as $opt){?>
                                            <li>
                                                <label class="dropdown-item">
                                                    <input type="checkbox" name="service[]" class="servicess"
                                                        value="<?=$opt['servicesTblId']?>">
                                                    <?=$opt['servicesName']?>
                                                </label>
                                            </li>
                                            <? } ?>
                                        </ul>
                                    </div>
                                    <div class="d-grid gap-2 col-12 mx-auto mt-2">
                                        <button class="btn btn-warning" onclick="submitform()"> <b> Get-Started
                                            </b></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="map-banner mt-50 lg-mt-50">
        <div class="gmap_canvas h-100 w-100">
            <iframe class="gmap_iframe h-100 w-100"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3783.4468217377157!2d73.83555919999999!3d18.508699799999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2bf8407349469%3A0xf0a5ac98b5fd8307!2sBizRegistro%20-%20Shop%20Act%2C%20(MSME)Udyam%20Adhar%2C%20Food%20License%2C%20GST%20Registration%20in%20Pune!5e0!3m2!1sen!2sin!4v1744799283807!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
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
        let z = document.getElementById('Email').value;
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
        let z = document.getElementById('Email1').value;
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
        let z = document.getElementById('Email').value;
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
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
    }
	function submitform1() {
        let x = document.getElementById('name1').value;
        let y = document.getElementById('number1').value;
        let z = document.getElementById('Email1').value;
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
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
<div class="contact-us-section pt-30 lg-pt-30">
    <div class="container">
        <div class="position-relative">
            <div class="row">
                <div class="col-12 m-auto">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="address-block-one text-center mb-40 wow fadeInUp">
                                <h5 class="title">Our Address</h5>
                                <p>Office No. 301, 3th Floor, The Business Center, Opposite to Sinhgad Institute, Erandwane, Pune 411004</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="address-block-one text-center mb-40 wow fadeInUp">
                                <h5 class="title">Contact Info</h5>
                                <p>Open a chat or give us call at <br><a href="tel:9766090316"
                                        class="call text-lg fw-500" title="Phone">9766090316</a><br><a
                                        href="tel:9766090315" class="call text-lg fw-500"
                                        title="Phone">9766090315</a><br><a href="mailto:bizregistro@gmail.com"
                                        class="call text-lg fw-500" title="Email">bizregistro@gmail.com</a></p>
							</div>
                        </div>
                        <div class="col-md-4">
                            <div class="address-block-one text-center mb-40 wow fadeInUp">
                                <h5 class="title">Live Support</h5>
                                <p>live chat service <br><a href="#" class="webaddress" title="Website">
                                        <?=base_url()?>
                                    </a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br>
            <br>
        </div>
    </div>
</div>