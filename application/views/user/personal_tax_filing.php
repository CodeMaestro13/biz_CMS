<div class="hero-banner-six pt-100 md-pt-50 position-relative mt-25">
    <div class="container position-relative">
        <div class="row justify-content-between">
            <div class="col-md-6 wow fadeInLeft">
                <div class="pt-20 pb-20">
                    <p style="margin-bottom: 0;"> <span style="color:#1360ac"> Maharashtra's No. 1 </span> Trusted Business License Provider</p>
                    <h1 class="hero-heading text-justify fw-bold fs-1">
                        Individual ITR Return Online
                    </h1>
                    <p class="text-lg lg-pt-30 pb-5 lg-pb-5 fs-5 text-dark text-justify">An Income Tax Return (ITR) is a
                        form that enables a taxpayer to declare his income, expenses, tax deductions, investments,
                        taxes, etc.</p>
                    <!--
                    <div class="row pt-0 mt-0">
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-5 text-dark mb-1">Easy Loan Approval</li>
                                        <li class="fs-5 text-dark mb-1">Claim Tax Refund</li>
                                        <li class="fs-5 text-dark mb-1">Quick Visa Processing</li>
                                        <li class="fs-5 text-dark mb-1">Avoid Penalty</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-5 text-dark mb-1">Carry Forward Your Losses</li>
                                        <li class="fs-5 text-dark mb-1">For Buying Term Insurance</li>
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
                                                    <div class="title"> <b>Apply for Individual ITR Return</b></div>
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
                                                                    class="servicess1" <?=$opt['servicesTblId']==11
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
                                <div class="title"> <b>Apply for Individual ITR Return</b></div>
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
                                                <?=$opt['servicesTblId']==11 ? 'checked' : '' ?> value="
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
        } if (!c) {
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
                    <h2 class="hero-heading fw-bold pb-0 mb-0 fs-1 text-dark text-center">Individual ITR Return</h2>
                </div>
                <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">In India, submitting a Personal Tax Return is
                    required for individuals to report their income and taxes to the Government. The Income Tax Act of 1961 has
                    several forms, including ITR-1 (Sahaj) and ITR-2. ITR-1 is straightforward and designed for salaried
                    individuals earning up to Rs. 50 lakhs per year. ITR-2, on the other hand, is for persons who have income
                    from sources other than wages, such as property or foreign earnings, but do not earn from business or
                    professional activities.</p>
            </div>
        </div>
        <p class="fs-5 m-0 mb-1 fst-normal text-justify text-dark">BizRegistro offers a streamlined and efficient way to
            manage Personal Income Tax filings in India. With a specialized team of professionals, they provide
            personalized help throughout the tax filing process, <span id="filing-income-tax-returns-individual"></span>
            making it simple and stress-free to meet your tax requirements. </p>
    </div>
</div>
<div class="service-details mt-10 lg-mt-80 mb-20 lg-mb-40">
    <div class="container">
        <div class="row">
            <div class="col-xxl-9 col-lg-8 order-lg-last">
                <div class="details-meta ps-xxl-5 ps-xl-3">
                    <h2 class="fs-3 mb-0" id="renewal-of-udyam-registration">Filing Income Tax Returns Individual - ITR
                        Filing in India</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">Individuals and enterprises in India are
                        required to file income tax returns when their Gross Total Income (GTI) exceeds Rs. 3 lakhs,
                        while revenues below this threshold are exempt. These returns must be submitted once a year and
                        by a specific deadline. Various types of income tax return forms are created to meet the
                        specific needs of different sorts of taxpayers, including individuals and corporations.</p>
                    <table class="table border table-hover table-sm table-responsive">
                        <thead>
                            <tr>
                                <th scope="col">Return Type</th>
                                <th scope="col">Applicability</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>ITR-1</td>
                                <td>ITR-1 form can be used by Individuals who have less than Rs.50 Lakhs of annual
                                    income earned by salary or pension and have only one house property.</td>
                            </tr>
                            <tr>
                                <td>ITR-2</td>
                                <td>ITR-2 forms must be filed by NRIs, directors of companies, shareholders of private
                                    companies or those having capital gains income, income from foreign sources, two or
                                    more house properties, and income of more than Rs.50 lakhs.</td>
                            </tr>
                            <tr>
                                <td>ITR-3</td>
                                <td>The ITR-3 form must be filed by professionals or proprietorship business owners in
                                    India.</td>
                            </tr>
                            <tr>
                                <td>ITR-4</td>
                                <td>ITR-4 form can be filed by taxpayers enrolled under the presumptive taxation scheme.
                                    To be enrolled for the scheme, the taxpayer must have less than Rs.2 crores of
                                    business income or less than Rs.50 lakhs of professional income.</td>
                            </tr>
                            <tr>
                                <td>ITR-5</td>
                                <td>ITR-5 form must be filed by partnership firms, LLPs, associations and bodies of
                                    individuals to report their income and computation of tax.</td>
                            </tr>
                            <tr>
                                <td>ITR-6</td>
                                <td>ITR-6 form must be filed by companies registered in India.</td>
                            </tr>
                            <tr>
                                <td>ITR-7</td>
                                <td>ITR-7 form must be filed by entities claiming exemption as charitable/religious
                                    trust, political parties, scientific research institutions and colleges or
                                    universities.</td>
                            </tr>
                        </tbody>
                    </table>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">Individuals, NRIs, partnerships, LLPs,
                        corporations, and trusts are required to file income tax returns on an annual basis. Individuals
                        and NRIs must file income tax returns if their annual income exceeds Rs.2.5 lakhs.
                        Proprietorship and partnership firms must file income tax returns, regardless of the amount of
                        income or loss. Regardless of revenue or profit, all corporations and limited liability
                        partnerships are required to file income tax filings.</p>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">BizRegistro offers Income Tax Filing Services
                        with Dedicated Tax Expert Support. Upload your Form-16, then sit back and relax. Our
                        professionals will file your income tax return and <span
                            id="what-is-personal-tax-return-filing-in-india"></span> send you an acknowledgement within
                        1 - 2 business days.</p>
                    <h2 class="fs-3 mb-0">What is Personal Tax Return Filing in India?</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">In India, submitting a personal tax return
                        entails providing the Income Tax Department with information about one's annual income,
                        deductions, and taxes. This is accomplished using specialized forms known as Income Tax Returns
                        (ITRs), which differ depending on the individual's income sources, such as salary, business
                        income, capital gains, and others. Filing a tax return means reporting your income and paying
                        the required taxes to the government. It is required for those whose income exceeds the basic
                        exemption limit established for the financial year. <span
                            id="who-should-file-a-personal-tax-return"></span> The income tax filing process can be done
                        online using the e-filing portal.</p>
                    <h2 class="fs-3 mb-0">Who Should File a Personal Tax Return?</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">Personal income tax returns must be filed by
                        the following persons:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Salaried Individuals:</span> Those who earn
                                        a salary and have income that exceeds the tax-exempt limit. The following
                                        individuals must file their personal income tax returns.</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Individuals and Hindu Undivided Families
                                            (HUFs):</span> Those who do not engage in business or professional
                                        activities <span id="itr-forms-for-personal-tax-filing"></span> but have other
                                        sources of income, such as investments, property, or capital gains, that exceed
                                        the tax-free threshold.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0">ITR Forms For Personal Tax Filing</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">As mentioned above, the Income Tax Department
                        of India provides a range of ITR forms, from ITR-1 to ITR-7, designed to cater to different
                        taxpayers based on their income sources, amount, and complexity. The following two forms need to
                        be submitted <span id="itr-1-sahaj-form"></span> for Personal Income Tax Filing:</p>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-6 mb-0">
                                            <p class="fs-5 text-dark fw-normal text-justify mb-1">ITR-1 (SAHAJ)</p>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="service-details">
                                <div class="details-meta">
                                    <ul class="style-none list-item">
                                        <li class="fs-6 mb-0">
                                            <p class="fs-5 text-dark fw-normal text-justify mb-1">ITR-2</p>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0">ITR-1 Sahaj Form</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">The ITR-1 Sahaj Form is intended to simplify
                        the tax filing procedure for individual taxpayers in India, particularly those with a total
                        income of less than Rs. 50 lakhs. This form accepts revenue from certain sources, such as:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Salary or Pension</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">A single-house property</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Other diverse sources</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h3 class="fs-3 mb-0">Eligibility for Filing ITR-1</h3>
                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span class="fw-bolder fs-5 text-dark">Income
                            Limit:</span> The individual's total income for the fiscal year should be Rs. 50 lakhs.</p>
                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span class="fw-bolder fs-5 text-dark">Income
                            types that are applicable include:</span> Individuals earning money from these sources are
                        eligible for ITR-1.</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Salary</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">One house property</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Family pension (up to Rs.
                                        5,000)</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Other sources, such as:
                                    <ul class="style-none" style="margin-bottom:-20px">
                                        <li class="fs-6 text-dark fw-normal text-justify mb-1">Interest from Savings
                                            Accounts</li>
                                        <li class="fs-6 text-dark fw-normal text-justify mb-1">Interest from Deposits
                                            (Bank/Post Office/Cooperative Society)</li>
                                        <li class="fs-6 text-dark fw-normal text-justify mb-1">Income Tax Refund
                                            Interest</li>
                                        <li class="fs-6 text-dark fw-normal text-justify mb-1">Interest on Enhanced
                                            Compensation</li>
                                    </ul>
                                    </p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Other Interest Income</p>
                                </li>
                                <li class="fs-6 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1">Family Pension</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span class="fw-bolder fs-5 text-dark"
                            id="itr-2">Income Aggregation:</span> Income can be combined with that of a spouse or minor
                        only if it aligns with the specified categories above.</p>
                    <h2 class="fs-3 mb-0">ITR-2</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">Individuals and Hindu Undivided Families
                        (HUFs) in India utilize ITR-2 to report income that excludes earnings and gains from business or
                        professional activities. It is specifically created for people with a variety of income sources,
                        excluding commercial and professional revenues.</p>
                    <h3 class="fs-3 mb-0">Who Should File ITR-2?</h3>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">You can file ITR-2 income tax if you have
                        income from the following sources:</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Salary or Pension:</span> This refers to
                                        all earnings from employment or post-retirement benefits.</p>
                                </li>
                                <li class="fs-5 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Multiple House Properties:</span> Income
                                        generated by renting out or owning multiple properties.</p>
                                </li>
                                <li class="fs-5 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Capital gains:</span> are profits or losses
                                        from the sale of assets such as stocks, bonds, or property, and they apply to
                                        both long-term and short-term transactions.</p>
                                </li>
                                <li class="fs-5 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Other Sources:</span> This category
                                        contains a variety of sources, including lottery prizes, horse racing bets, and
                                        other legal gambling earnings.</p>
                                </li>
                                <li class="fs-5 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Agricultural Income:</span> If you make
                                        more than Rs 5,000 from farming or other agricultural activities.</p>
                                </li>
                                <li class="fs-5 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Foreign Income or Assets:</span> This
                                        applies if you earn money abroad or hold assets outside of India.</p>
                                </li>
                                <li class="fs-5 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                            class="fw-bolder fs-5 text-dark">Residential Status:</span> It is
                                        appropriate for either Resident Not Ordinarily Resident (RNOR) or or
                                        Non-Residents.</p>
                                </li>
                                <li class="fs-5 mb-0">
                                    <p class="fs-5 text-dark fw-normal text-justify mb-1"
                                        id="documents-required-for-itr-filing"><span
                                            class="fw-bolder fs-5 text-dark">Directorship:</span> If you hold a
                                        directorial position in any company, whether listed or unlisted.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0">Documents Required for ITR Filing</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">When income tax filing in India, ITR-1 and
                        ITR-2 forms are designed to be annexure-less, meaning you're not required to attach any
                        supporting documents during submission. However, having the right documents is crucial for a
                        smooth and accurate filing experience.</p>
                    <div class="service-details">
                        <div class="details-meta">
                            <ul class="style-none list-item">
                                <li class="fs-5 text-dark mb-1">Aadhaar Card</li>
                                <li class="fs-5 text-dark mb-1">PAN Card</li>
                                <li class="fs-5 text-dark mb-1">Bank account details</li>
                                <li class="fs-5 text-dark mb-1">Form 16 (salary and TDS information)</li>
                                <li class="fs-5 text-dark mb-1">Form 26AS (tax credit statement)</li>
                                <li class="fs-5 text-dark mb-1">Receipts for tax exemptions or deductions (if
                                    applicable)</li>
                                <li class="fs-5 text-dark mb-1">Bank interest statements</li>
                                <li class="fs-5 text-dark mb-1" id="due-date-for-itr-filing-in-india">Capital gains
                                    statements (for asset sales)</li>
                                <li class="fs-5 text-dark mb-1">Documents related to foreign assets and income (if
                                    applicable)</li>
                            </ul>
                        </div>
                    </div>
                    <h2 class="fs-3 mb-0">Due Date for ITR Filing in India</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">For personal tax return filing in India, the
                        general deadline for individuals filing ITR-1 and ITR-2, <span
                            id="penalty-for-late-itr-filing"></span> without needing a tax audit, is 31st July of the
                        assessment year that follows the financial year in question.</p>
                    <h2 class="fs-3 mb-0">Penalty for late ITR filing</h2>
                    <p class="fw-normal fs-5 text-dark mb-5 text-justify">A late filing fee of Rs 5,000 will be charged
                        for income tax filing between 31 July 2023 and 31 December 2023. Small taxpayers whose total
                        income is below Rs 5 lakh will benefit from a reduced penalty of Rs 1,000 for late filing within
                        this period. <span id="personal-tax-return-filing-faq"></span></p>
                </div>
            </div>
            <div class="col-xxl-3 col-lg-4 order-lg-first">
                <aside class="md-mt-40">
                    <div class="service-nav-item">
                        <ul class="style-none">
                            <li><a href="#filing-income-tax-returns-individual"
                                    class="d-flex align-items-center w-100 active"
                                    title="Filing Income Tax Returns Individual - ITR Filing in India">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_72.svg"
                                        alt="Filing Income Tax Returns Individual - ITR Filing in India"
                                        title="Filing Income Tax Returns Individual - ITR Filing in India"
                                        class="lazy-img">
                                    <span class="text-justify">Filing Income Tax Returns Individual - ITR Filing in
                                        India</span>
                                </a>
                            </li>
                            <li><a href="#what-is-personal-tax-return-filing-in-india"
                                    class="d-flex align-items-center w-100 active"
                                    title="What is Personal Tax Return Filing in India?">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_73.svg"
                                        alt="What is Personal Tax Return Filing in India?"
                                        title="What is Personal Tax Return Filing in India?" class="lazy-img">
                                    <span class="text-justify">What is Personal Tax Return Filing in India?</span>
                                </a>
                            </li>
                            <li><a href="#who-should-file-a-personal-tax-return"
                                    class="d-flex align-items-center w-100 active"
                                    title="Who Should File a Personal Tax Return?">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_74.svg"
                                        alt="Who Should File a Personal Tax Return?"
                                        title="Who Should File a Personal Tax Return?" class="lazy-img">
                                    <span class="text-justify">Who Should File a Personal Tax Return?</span>
                                </a>
                            </li>
                            <li><a href="#itr-forms-for-personal-tax-filing"
                                    class="d-flex align-items-center w-100 active"
                                    title="ITR Forms For Personal Tax Filing">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_75.svg"
                                        alt="ITR Forms For Personal Tax Filing"
                                        title="ITR Forms For Personal Tax Filing" class="lazy-img">
                                    <span class="text-justify">ITR Forms For Personal Tax Filing</span>
                                </a>
                            </li>
                            <li><a href="#itr-1-sahaj-form" class="d-flex align-items-center w-100 active"
                                    title="ITR-1 Sahaj Form">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_77.svg"
                                        alt="ITR-1 Sahaj Form" title="ITR-1 Sahaj Form" class="lazy-img">
                                    <span class="text-justify">ITR-1 Sahaj Form</span>
                                </a>
                            </li>
                            <li><a href="#itr-2" class="d-flex align-items-center w-100 active" title="ITR-2">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg" alt="ITR-2"
                                        title="ITR-2" class="lazy-img">
                                    <span class="text-justify">ITR-2</span>
                                </a>
                            </li>
                            <li><a href="#documents-required-for-itr-filing"
                                    class="d-flex align-items-center w-100 active"
                                    title="Documents Required for ITR Filing">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Documents Required for ITR Filing"
                                        title="Documents Required for ITR Filing" class="lazy-img">
                                    <span class="text-justify">Documents Required for ITR Filing</span>
                                </a>
                            </li>
                            <li><a href="#due-date-for-itr-filing-in-india"
                                    class="d-flex align-items-center w-100 active"
                                    title="Due Date for ITR Filing in India">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Due Date for ITR Filing in India" title="Due Date for ITR Filing in India"
                                        class="lazy-img">
                                    <span class="text-justify">Due Date for ITR Filing in India</span>
                                </a>
                            </li>
                            <li><a href="#penalty-for-late-itr-filing" class="d-flex align-items-center w-100 active"
                                    title="Penalty for late ITR filing">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Penalty for late ITR filing" title="Penalty for late ITR filing"
                                        class="lazy-img">
                                    <span class="text-justify">Penalty for late ITR filing</span>
                                </a>
                            </li>
                            <li><a href="#personal-tax-return-filing-faq" class="d-flex align-items-center w-100 active"
                                    title="Personal Tax Return Filing FAQ's">
                                    <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                                        data-src="<?=base_url()?>uploads/babun/images/icon/icon_78.svg"
                                        alt="Personal Tax Return Filing FAQ's" title="Personal Tax Return Filing FAQ's"
                                        class="lazy-img">
                                    <span class="text-justify">Personal Tax Return Filing FAQ's</span>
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
                                    <div class="title"> <b>Apply for Individual ITR Return</b></div>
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
                                <input type="hidden" name="service[]" value="11">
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
                    <h2 class="text-center pt-20 fs-3">Personal Tax Return Filing FAQ's</h2>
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
                                What does it mean to file a personal tax return in India?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Personal tax return filing in India occurs when
                                    individuals submit their annual income and taxes to the Income Tax Department on
                                    specific forms known as Income Tax Returns (ITRs). This method is required for those
                                    whose income exceeds the basic exemption limit established for the fiscal year.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                aria-controls="collapseTwo">
                                Who Should Fill Out a Personal Tax Return?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Individuals whose income surpasses the tax-exempt
                                    level, which includes:</p>
                                <div class="service-details">
                                    <div class="details-meta">
                                        <ul class="style-none list-item">
                                            <li class="fs-5 mb-2">Salaried individuals</li>
                                            <li class="fs-5 mb-2">Individuals and Hindu Undivided Families (HUFs) may
                                                have additional sources of income, such as investments, property, or
                                                capital gains that exceed the tax-free threshold.</li>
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
                                Which ITR Forms are Used for Personal Tax Filing?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Individuals file their personal taxes using numerous
                                    ITR forms, including ITR-1 (SAHAJ) and ITR-2, designed for different income sources
                                    and complexities.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                aria-controls="collapseFour">
                                What is the ITR filing charges?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The ITR filing charges typically vary based on various
                                    factors such as income, filing status, and complexity of the return. At BizRegistro,
                                    ITR filing charges are very affordable.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                                aria-controls="collapseFive">
                                What is the ITR-1 Sahaj Form?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The ITR-1 Sahaj Form is specifically designed for
                                    resident individuals with a total income of less than Rs. 50 lakhs, accommodating
                                    income from specific sources such as salary, pension, and a single-house property.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false"
                                aria-controls="collapseSix">
                                Who Should File ITR-1?
                            </button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">ITR-1 is suitable for resident individuals with income
                                    from sources such as salary, one house property, and specified other sources,
                                    provided their total income during the financial year does not exceed Rs. 50 lakh.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false"
                                aria-controls="collapseSeven">
                                What exactly is ITR-2 used for?
                            </button>
                        </h2>
                        <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Individuals and Hindu Undivided Families (HUFs) who
                                    earn income from diverse sources, excluding earnings and gains from business or
                                    professional activities, use ITR-2.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false"
                                aria-controls="collapseEight">
                                Who Should File the ITR-2?
                            </button>
                        </h2>
                        <div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">ITR-2 is applicable if your income comes from a
                                    variety of sources, including salary, numerous housing properties, capital gains,
                                    foreign assets, and directorship positions.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false"
                                aria-controls="collapseNine">
                                What Documents Are Required to File ITR?
                            </button>
                        </h2>
                        <div id="collapseNine" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Aadhaar Card, PAN Card, bank account data, Form 16,
                                    Form 26AS, receipts for tax exemptions or deductions, bank interest statements,
                                    capital gains statements, and papers pertaining to foreign assets and income are all
                                    required for ITR filing.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false"
                                aria-controls="collapseTen">
                                What is the deadline for filing ITR in India?
                            </button>
                        </h2>
                        <div id="collapseTen" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">The typical deadline for people filing ITR-1 and ITR-2
                                    without a tax audit is July 31st of the assessment year following the fiscal year in
                                    question.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false"
                                aria-controls="collapseEleven">
                                What is the penalty for late ITR filing?
                            </button>
                        </h2>
                        <div id="collapseEleven" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">Late filing may result in a cost, with a penalty of Rs
                                    5,000 for submissions received between July 31 and December 31, 2023. Smaller
                                    taxpayers with total income less than Rs 5 lakh may face a reduced penalty of Rs
                                    1,000 for filing late during this time period.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwell" aria-expanded="false"
                                aria-controls="collapseTwell">
                                Why Use BizRegistro for ITR Filing?
                            </button>
                        </h2>
                        <div id="collapseTwell" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">BizRegistro provides quick, reliable support for
                                    filing personal tax returns, assuring a seamless and accurate experience tailored to
                                    each individual's financial circumstances.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 text-dark collapsed faqsize" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThirty" aria-expanded="false"
                                aria-controls="collapseThirty">
                                How can BizRegistro help with ITR filing?
                            </button>
                        </h2>
                        <div id="collapseThirty" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                            <div class="accordion-body">
                                <p class="fs-5 mb-5 text-justify">BizRegistro offers professional Tax Expert support for
                                    income tax filing, providing an easy process for individuals.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>