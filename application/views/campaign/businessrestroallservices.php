<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from www.shopactregistration.org/ by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 25 May 2024 06:13:43 GMT -->
<!-- Added by HTTrack -->
<meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Shop act online registration, Gumasta registration in Maharashtra online portal. Complete online process. Shop Act License is mandatory for doing any kind of New Business. Free expert support. Shop Act In Thane, Shop Act In Kalyan & Shop Act In Pune Maharashtra.">
    <meta name="keywords"
        content="shop act registration, shop act licence, shop and establishment registration, shop act license pune, shop act registration pune, online shop act registration, gumasta license pune, shop act license renew, Shop act application, how to apply for shop act license, shop act online application, shop act licence fees.">
    <meta name="author" content="Shop Act Online, Pune">
    <link rel="icon" type="image/png" sizes="56x56" title="bizregistro" alt="bizregistro"
        href="https://bizregistro.com/uploads/babun/images/logo/252-X100.webp">
    <title>Shop Act / Gumasta / UDYAM Adhar / FSSAI / Food License / GST Registration</title>
    <!-- Bootstrap Core CSS -->
    <link href="<?=base_url()?>uploads/campaign/css/bootstrap.min.css" rel="stylesheet">
    <meta name="robots" content="noindex, nofollow">
    <!-- Custom CSS -->
    <link href="<?=base_url()?>uploads/campaign/css/modern-business.css" rel="stylesheet">
    <link href="<?=base_url()?>uploads/campaign/css/stylesheete4be.css?v=3.9.7" rel="stylesheet">
    <link href="<?=base_url()?>uploads/campaign/css/scrolling-nav.css" rel="stylesheet">
    <!-- Add the OuiBounce CSS & Font -->
    <link rel="stylesheet" href="<?=base_url()?>uploads/campaign/css/ouibounce.min.css">
    <link href="<?=base_url()?>uploads/campaign/css/datepicker.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <style>
        blink {
            color: #1c87c9;
            font-size: 22px;
            font-weight: bold;
            animation: blink 1s steps(2, start) infinite;
        }
    </style>
</head>



<body id="page-top" data-spy="scroll" data-target=".navbar-fixed-top">
    <nav class="navbar navbar-default navbar-fixed-top" role="navigation">
        <div class="container-fluid">
            <div class="col-md-8"></div>
            <div class="clb"></div>
            <div class="col-md-4 col-sm-4">
                <div class="navbar-header page-scroll top-10">
                    <a class="navbar-brand page-scroll">
                        <img src="https://bizregistro.com/uploads/babun/images/logo/252-X100.webp"
                            class="img-responsive" style="height: 70px !important;">
                    </a>
                </div>
            </div>
            <!-- ==============Edited code02-03-2017Designer===== -->
            <div class="col-md-4 col-sm-4 padd-0 text-right top-15 dis-mov">
                <img src="<?=base_url()?>uploads/campaign/images/5.webp" title=""
                    class="navbarhide img-responsive">
            </div>

            <div class="col-md-4 col-sm-4 padd-0 dis-mov">
                <img src="<?=base_url()?>uploads/campaign/images/4.webp"
                    class="navbarhide img-responsive center-block" style="margin-top: 13px;">
            </div>
        </div>
        <!-- /.container -->
    </nav>
    <style>
        .padding {
            margin-top: 50px
        }

        @media (max-width:768px) {
            .padding {
                margin-top: 40px
            }

            .navbarhide {
                display: none;
            }
        }
    </style>

    <div class="container padding">
        <div class="row" id="self-application">
            <div class="col-md-12">
                <div class="col-md-12" style="color:#06011a; text-align:center">
                    <h3 class="fw-bolder">
                        Shop Act / Gumasta / UDYAM Adhar / FSSAI / Food License / GST Registration
                    </h3>

                </div>
            </div>
            <div class="clb"></div>
        </div>
        <!-- 1st row end -->
        <style>
            .frmMain {
                background: #fff;
                width: 100%;
                border: 2px solid #fff;
                margin: 0px !important;
            }

            .red_border {
                border: 1px solid red;
            }
        </style>



        <script type="text/javascript">
            function validation_form1() {
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                const mobilePattern = /^\d{10,}$/; // Pattern for 10 or more digits

                let name = document.getElementById('name').value;
                let email = document.getElementById('email1').value;
                let mobile = document.getElementById('mobile').value;
                let businessName = document.getElementById('businessName').value;
                let address = document.getElementById('address').value;
                let city = document.getElementById('city1').value;
                let taluka = document.getElementById('taluka1').value;
                let district = document.getElementById('districtSelect').value;
                let pincode = document.getElementById('Pincode1').value;
                let businessDescription = document.getElementById('business_disciption').value;

                if (!name) {
                    console.log('false name')
                    return false;
                }

                if (!mobile || mobile.length < 10) {
                    console.log('false mobile')
                    console.log(mobile.length)
                    return false;
                }
                if (!email) {
                    console.log('false email')
                    return false;
                }
                if (!/^\S+@\S+\.\S+$/.test(email)) {
                    // emailError.textContent = 'Please enter a valid email address';
                    // isValid = false;
                    console.log('error email ptn')
                    return false;
                }
                if (!businessName) {
                    console.log('false businessName')
                    return false;
                }
                if (!address) {
                    console.log('false address')
                    return false;
                }

                if (!city) {
                    console.log('false city')
                    return false
                }

                if (!taluka) {
                    console.log('false taluka')
                    return false
                }

                if (!district) {
                    console.log('false district')
                    return false
                }

                if (!pincode) {
                    console.log('false pincode')
                    return false
                }

                if (!businessDescription) {
                    console.log('false businessDescription')
                    return false;
                }
                let totalAmount = parseInt(document.getElementById('finalamout').value);
                if(totalAmount < 400 )
                {
                    return false;
                }
                console.log('true')
                return true;
            } 
        </script>





        <div class="frmMain col-md-12 d-shadow bottom-30" style="padding-bottom: 10px !important;margin-bottom: 24px !important;">
            <form action="<?=base_url()?>Payumoney/getbusinessregistro" onsubmit="return validation_form1()"
                method="post">
                <input type="hidden" name="cancerlUrl" value="<?=base_url()?>online-registration-consultancy/">
                <div class="row">
                    <div class="clb"></div>
                    <div class="col-md-12">
                        <div class="row tag-title">
                            <b>General Information</b>
                        </div>
                        <div class="col-md-6 top-10">
                            <div class="label-input">Applicant Name <font color="red">*</font>
                            </div>
                            <div class="padd-0">
                                <input type="text" class="form-control" placeholder="Enter Name" value="" id="name"
                                    name="name" maxlength="25">
                            </div>
                        </div>
                        <div class="col-md-6 top-10">
                            <div class="label-input">Mobile No. <font color="red">*</font> <span style="display:none"
                                    id="errormobile" class="text-danger">Enter Valid Number</span>
                            </div>
                            <div class="padd-0">
                                <input type="text" class="form-control" placeholder="Mobile No." value="" id="mobile"
                                    name="mobile" maxlength="10">
                            </div>
                        </div>
                    </div>
                    <div class="clb"></div>
                    <div class="col-md-12">

                        <div class="col-md-6 top-10">
                            <div class="label-input">Email Id <font color="red">*</font> <span id="emailError"
                                    style="display: none" class="text-danger">Enter Valid Email</span>
                            </div>
                            <div class="padd-0">
                                <input type="text" class="form-control" name="email" id="email1" value="" maxlength="50"
                                    placeholder="Email">
                            </div>
                        </div>

                    </div>
                    <div class="clb"></div>
                </div>
                <br>
                <div class="clb"></div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="row tag-title">
                            <b>Details of Business</b>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="col-md-4 top-10">
                            <div class="label-input">Business Name <font color="red">*</font>
                            </div>
                            <div class="padd-0">
                                <input type="text" class="form-control" name="businessName" id="businessName" value=""
                                    maxlength="100" placeholder="Name of Business">
                            </div>
                        </div>
                        <div class="col-md-4 top-10">
                            <div class="label-input">Address <font color="red">*</font>
                            </div>
                            <div class=" padd-0">
                                <input type="text" class="form-control" placeholder="Address" value="" id="address"
                                    name="address" maxlength="250">
                            </div>
                        </div>
                        <div class="col-md-4 top-10">
                            <div class="label-input">City/ Village </div>
                            <div class="padd-0">
                                <input type="text" class="form-control" placeholder="Village" value="" id="city1"
                                    name="city" maxlength="50">
                            </div>
                        </div>
                    </div>
                    <div class="clb"></div>
                    <div class="col-md-12">

                        <div class="col-md-4 top-10">
                            <div class="label-input">Taluka <font color="red">*</font>
                            </div>
                            <div class="padd-0">
                                <input type="text" class="form-control" placeholder="Taluka" value="" id="taluka1"
                                    name="taluka" maxlength="50">
                            </div>
                        </div>
                        <div class="col-md-4 top-10">
                            <div class=" label-input">State <font color="red">*</font>
                            </div>
                            <div class="padd-0">
                                <select class="form-control" name="state" id="state" data-fv-notempty
                                    data-fv-notempty-message="The state is required">
                                    <option value="maharashtra">MAHARASHTRA</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 top-10">
                            <div class=" label-input">District <font color="red">*</font>
                            </div>
                            <div class=" padd-0">
                                <select name="district" class="form-control" id="districtSelect">
                                    <option value="">Select District</option>
                                    <script>
                                        // District data
                                        var districts = [
                                            'Ahmednagar', 'Akola', 'Amravati', 'Aurangabad', 'Beed', 'Bhandara', 'Buldhana', 'Chandrapur', 'Dhule', 'Gadchiroli', 'Gondia', 'Hingoli', 'Jalgaon', 'Jalna', 'Kolhapur', 'Latur', 'Mumbai City', 'Mumbai Suburban', 'Nagpur', 'Nanded', 'Nandurbar', 'Nashik', 'Osmanabad', 'Palghar', 'Parbhani', 'Pune', 'Raigad', 'Ratnagiri', 'Sangli', 'Satara', 'Sindhudurg', 'Solapur', 'Thane', 'Wardha', 'Washim', 'Yavatmal'];

                                        // Function to populate the dropdown
                                        function populateDistricts() {
                                            var selectElement = document.getElementById('districtSelect');
                                            // Clear existing options
                                            selectElement.innerHTML = '';
                                            // Add default option
                                            var defaultOption = document.createElement('option');
                                            defaultOption.value = '';
                                            defaultOption.text = 'Select a district';
                                            selectElement.appendChild(defaultOption);
                                            // Add options for each district
                                            districts.forEach(function (district) {
                                                var option = document.createElement('option');
                                                option.value = district;
                                                option.text = district;
                                                selectElement.appendChild(option);
                                            });
                                        }
                                        populateDistricts();
                                    </script>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="clb"></div>
                    <div class="col-md-12">

                        <div class="col-md-4 top-10">
                            <div class="label-input">Pin Code <font color="red">*</font> <span id="errorpincode"
                                    class="text-danger" style="display: none">Enter 6 digit Pincode</span>
                            </div>
                            <div class="padd-0">
                                <input type="text" class="form-control" name="Pincode" id="Pincode1" value=""
                                    maxlength="6" placeholder="PIN">
                            </div>
                        </div>
                        <div class="col-md-8 top-10">
                            <div class="label-input">Nature of Business (Short Description Of Business Activity) <font
                                    color="red">*</font>
                            </div>
                            <div class="col-md-12 padd-0">
                                <textarea class="form-control" placeholder="Description about Business Activity"
                                    name="business_disciption" id="business_disciption" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 top-10">
                        <div class="row tag-title">
                            <b>Select Services
                            <span style="display:none" class="text-danger" id="selectErr">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Please Select Any One Service</span>
                            </b>
                            
                        </div>
                        <div class="row">
                            
                            <div class="col-md-12 top-10">
                                <div class="col-md-12 top-10">
                                    <div class="custom-control custom-radio">
                                        <input type="checkbox" class="custom-control-input" id="price_five" value="7"
                                            onclick="updateAmt(499, this)" name="services[]">
                                        <label class="label-input" for="price_five">Shop Act / Gumasta Registration<del
                                                class="text-danger">₹999.00/-</del> = ₹499/- </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 top-10">
                                <div class="col-md-12 top-10">
                                    <div class="custom-control custom-radio">
                                        <input type="checkbox" class="custom-control-input"
                                            onclick="updateAmt(499, this)" id="price_two" value="5" name="services[]">
                                        <label class="label-input" for="price_two">UDYAM Registration <del
                                                class="text-danger">₹899.00/-</del> = ₹499/- </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 top-10">
                                <div class="col-md-12 top-10">
                                    <div class="custom-control custom-radio">
                                        <input type="checkbox" class="custom-control-input" id="price_four" value="6"
                                            onclick="updateAmt(699, this)" name="services[]">
                                        <label class="label-input" for="price_four">FSSAI Registration<del
                                                class="text-danger">₹999.00/-</del> = ₹699/- </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 top-10">
                                <div class="col-md-12 top-10">
                                    <div class="custom-control custom-radio">
                                        <input type="checkbox" class="custom-control-input" id="price_six" value="9"
                                            onclick="updateAmt(999, this)" name="services[]">
                                        <label class="label-input" for="price_six">GST Registration<del
                                                class="text-danger">₹1999.00/-</del> = ₹999/- </label>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <input type="hidden" name="amount" value="0" id="finalamout">
                        <script type="text/javascript">
                            function updateAmt(amount, checkbox) {
                                let totalAmount = parseInt(document.getElementById('finalamout').value);
                                console.log(totalAmount);
                                if (checkbox.checked) {
                                    totalAmount += amount;
                                } else {
                                    totalAmount -= amount;
                                }
                                // alert(totalAmount); 
                                console.log(totalAmount);
                                document.getElementById('finalamout').value = totalAmount;
                            }  
                        </script>
                        <!-- --->
                        <div class="clb"></div>
                    </div>
                    <br>
                    <div class="col-md-12 top-15 padd-27">
                        <button type="submit" onclick="showerror()" class="btn btn-next-reset">Submit & Pay</button>

                    </div>
                    <div class="clb"></div>

                </div>
            </form>
        </div>
    </div>
    </div> <!-- /.row -->
    <script type="text/javascript">
        function showerror() {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const mobilePattern = /^\d{10,}$/; // Pattern for 10 or more digits

            let name = document.getElementById('name');
            let email = document.getElementById('email1');
            let mobile = document.getElementById('mobile');
            let businessName = document.getElementById('businessName');
            let address = document.getElementById('address');
            let city = document.getElementById('city1');
            let taluka = document.getElementById('taluka1');
            let district = document.getElementById('districtSelect');
            let pincode = document.getElementById('Pincode1');
            let businessDescription = document.getElementById('business_disciption');
            let totalAmount = parseInt(document.getElementById('finalamout').value);

            if (!name.value) {
                console.log('false name')
                // return false;
                name.classList.add('red_border')
            } else {
                name.classList.remove('red_border')
            }

            if (!mobile.value) {
                console.log('false mobile')
                console.log(mobile.value.length)
                mobile.classList.add('red_border')
            } else {
                mobile.classList.remove('red_border')
            }
            if (mobile.value.length < 10) {
                document.getElementById('errormobile').style.display = 'block';
                mobile.classList.add('red_border')
            }
            else {
                mobile.classList.remove('red_border')
                document.getElementById('errormobile').style.display = 'none';
            }
            if (!email.value) {
                console.log('false email')
                email.classList.add('red_border');
                // return false;
            } else {
                email.classList.remove('red_border');
            }
            if (!/^\S+@\S+\.\S+$/.test(email.value)) {
                document.getElementById('emailError').style.display = 'block';
                email.classList.add('red_border');
                console.log('error email ptn')
            } else {
                document.getElementById('emailError').style.display = 'none';
                email.classList.remove('red_border');
            }
            if (!businessName.value) {
                console.log('false businessName')
                businessName.classList.add('red_border');
                // return false;
            } else {
                businessName.classList.remove('red_border');
            }
            if (!address.value) {
                console.log('false address')
                address.classList.add('red_border');
                // return false;
            } else {
                address.classList.remove('red_border');
            }

            if (!city.value) {
                console.log('false city')
                // return false
                city.classList.add('red_border');
            } else {
                city.classList.remove('red_border');
            }

            if (!taluka.value) {
                console.log('false taluka')
                taluka.classList.add('red_border');
            } else {
                taluka.classList.remove('red_border');
            }

            if (!district.value) {
                console.log('false district')
                district.classList.add('red_border');
            } else {
                district.classList.remove('red_border');
            }

            if (!pincode.value) {
                console.log('false pincode')
                pincode.classList.add('red_border');
            } else {
                pincode.classList.remove('red_border');
            }

            if (pincode.value.length == 6) {
                document.getElementById('errorpincode').style.display = 'none';
            } else {
                document.getElementById('errorpincode').style.display = 'block';
            }

            if (!businessDescription.value) {
                console.log('false businessDescription')
                businessDescription.classList.add('red_border');
            } else {
                businessDescription.classList.remove('red_border');
            }
            let selectErr = document.getElementById('selectErr');
            if (totalAmount < 400 ) {
                console.log('false Select Servicess')
                
                selectErr.style.display = 'block';
            } else {
                selectErr.style.display = 'none';
            }
            console.log(totalAmount)
        }
    </script>



    <section id="rewards" class="footer-bg">
        <div class="container">
            <div class="row">
                <div class="col-md-3 d-flex align-items-center justify-content-center text-center">
                    <img src="<?=base_url()?>uploads/campaign/images/instant-certificate.png" class="w-100">
                </div>
                <div class="col-md-3 d-flex align-items-center justify-content-center text-center">
                    <img src="<?=base_url()?>uploads/campaign/images/money-back.png" class="w-100">
                </div>
                <div class="col-md-3 d-flex align-items-center justify-content-center text-center">
                    <img src="<?=base_url()?>uploads/campaign/images/happy-customer.png" class="w-100">
                </div>
                <div class="col-md-3 d-flex align-items-center justify-content-center text-center">
                    <img src="<?=base_url()?>uploads/campaign/images/review.png" class="w-100">
                </div>
            </div>
        </div>
        <hr style="width: 80%">
        <div style="color:#FFF; text-align-last: center;">
            <b>
                ©
                2024,
                All Right Reserved. &nbsp;
            </b>
        </div>
        <div style="color:#FFF; text-align-last: center;margin-bottom:20px">
            <b>
                "This website Owned by Bizregistro organization and fees charges by our consultancy fees"
            </b>
        </div>
    </section>

    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.8.2/css/all.css" rel="stylesheet">

    <div class="sbuttons-phone">
        <a href="tel:+919975030715"  class="sbutton phone" target="_blank" title="call">
            <i class="fas fa-phone"></i>
        </a>
    </div>
    <div class="sbuttons-whatapp">
        <a href="https://api.whatsapp.com/send?phone=919975030715&text=I%20want%20to%20apply%20for%20Shop%20act%20%2F%20Gumasta%20or%20Udyam%20Adhar%20or%20FSSAI%20Food%20License%0A"
            target="_blank" class="sbutton whatsapp" title="whatsapp"><i class=" sbuttoni fab fa-whatsapp"></i></a>
    </div>

    <style>
        .sbuttons-whatapp {
            float: left;
            display: block;
            position: fixed;
            z-index: 99999;
            font-size: 35px;
            background: #00e676;
            top: 90%;
            right: 5px !important;
        /*    background: skyblue;*/
            color: white;
            width: 50px;
            height: 50px;
            text-align: center;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0px 5px 11px -2px rgba(0, 0, 0, 0.18), 0px 4px 12px -7px rgba(0, 0, 0, 0.15);
        }

        .sbuttons-phone{
            float: left;
            display: block;
            position: fixed;
            z-index: 99999;
            font-size: 35px;
            top: 90%;
            left: 5px !important;
            background: #0A66C2;
            color: white;
            width: 50px;
            height: 50px;
            text-align: center;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0px 5px 11px -2px rgba(0, 0, 0, 0.18), 0px 4px 12px -7px rgba(0, 0, 0, 0.15);
        }
    </style>


    <!-- jQuery -->
    <script src="<?=base_url()?>uploads/campaign/js/jquery.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="<?=base_url()?>uploads/campaign/js/bootstrap.min.js"></script>
    <script src="<?=base_url()?>uploads/campaign/js/Validation.js"></script>
    <script src="<?=base_url()?>uploads/campaign/js/scrolling-nav.js"></script>
    <script src="<?=base_url()?>uploads/campaign/js/home.js"></script>

    <script src="<?=base_url()?>uploads/campaign/js/bootstrap-datepicker.js"></script>
    <!-- enquiry thank u msg--->
    <!-- <script src='js/shop_act_validationffaf.js?v=1.4'></script> -->
</body>

<!-- Mirrored from www.shopactregistration.org/ by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 25 May 2024 06:14:01 GMT -->

</html>