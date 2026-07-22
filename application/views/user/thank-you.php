<?php
            $name = '';
            if($_GET['payment'])
            {                
                $data = $this->db->select('*')->from('shopacttbl')->where('txnid',$_GET['payment'])->get()->result()[0];
                $name = $data->name;
                $this->db->set('payment_status', 'completed');
                $this->db->where('txnid', $_GET['payment']);
                $this->db->update('shopacttbl');
                header('location:https://bizregistro.com/thank-you/');
            }
        ?>
<div class="blog-section-two position-relative md-mt-2 lg-mt-50 mb-5 lg-mb-8">
    <div class="container">
        <div class="inner-banner-two text-center md-pt-40 mt-90 pb-5 lg-pb-1 position-relative">
            <div class="container position-relative">
                <div class="row">
                    <div class="col-xl-8 m-auto">
                        <h1 class="hero-heading fs-1"> Thank You
                            <?=$name?> for Choosing BizRegistro for Your Licensing Needs!
                        </h1>
                    </div>
                </div>
            </div>
            <img src="<?=base_url()?>uploads/babun/images/lazy.svg" alt="shapes" title="shapes"
                class="lazy-img shapes shape_01">
            <img src="<?=base_url()?>uploads/babun/images/lazy.svg" alt="shapes" title="shapes"
                class="lazy-img shapes shape_02">
            <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                data-src="<?=base_url()?>uploads/babun/images/shape/shape_05.svg" alt="shapes" title="shapes"
                class="lazy-img shapes shape_03">
            <img src="<?=base_url()?>uploads/babun/images/lazy.svg"
                data-src="<?=base_url()?>uploads/babun/images/shape/shape_05.svg" alt="shapes" title="shapes"
                class="lazy-img shapes shape_04">
        </div>
    </div>
</div>
<div class="project-details-one position-relative pb-20 mt-5 lg-pb-20">
    <div class="container">
        <p class="fs-5 m-0 mb-1 fst-normal mt-5 text-justify text-dark">We're thrilled to have you join the BizRegistro
            family and embark on this journey together. Your decision to trust us with your licensing requirements is
            deeply appreciated. </p>
        <p class="fs-5 m-0 mb-1 fst-normal text-justify text-dark">At BizRegistro, we understand the importance of
            obtaining the necessary licenses and registrations to operate your business smoothly. Whether it's the Shop
            Act license, Udyam registration, FSSAI certification, GST registration, Private Limited Company
            registration, or any other regulatory compliance, we've got you covered. </p>
        <p class="fs-5 m-0 mb-1 fst-normal text-justify text-dark">Our team of experts is already hard at work
            processing your licensing requests. While you wait, feel free to explore more of what BizRegistro has to
            offer: </p>
        <div class="service-details">
            <div class="details-meta">
                <ul class="style-none list-item">
                    <li class="fs-6 mb-0">
                        <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                class="fw-bolder fs-5 text-dark">Registration Service:</span> Discover our comprehensive
                            range of licensing and registration services tailored to meet your business needs. </p>
                    </li>
                    <li class="fs-6 mb-0">
                        <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                class="fw-bolder fs-5 text-dark">FAQ:</span> Have questions about the licensing process?
                            Check out our FAQ section for answers to commonly asked questions. </p>
                    </li>
                    <li class="fs-6 mb-0">
                        <p class="fs-5 text-dark fw-normal text-justify mb-1"><span
                                class="fw-bolder fs-5 text-dark">Contact Us:</span> Need further assistance or have
                            specific inquiries? Our dedicated support team is just a message or call away.</p>
                    </li>
                </ul>
            </div>
        </div>
        <p class="fs-5 m-0 mb-1 fst-normal text-justify text-dark mt-2">For any urgent inquiries or updates on your
            licensing applications, please don't hesitate to reach out to us at: </p>
        <div class="row text-center">
            <div class="col-md-6">
                <h2 class="fs-4 mb-0">E-mail: <a href="mailto:bizregistroofficial@gmail.com"
                        title="Mail">bizregistroofficial@gmail.com</a></h2>
            </div>
            <div class="col-md-6">
                <h2 class="fs-4 mb-0">Contact No.: <a href="tel:9975030715" title="Phone">+919975030715</a></h2>
            </div>
        </div>
        <p class="fs-5 m-0 mb-1 fst-normal text-justify text-dark">Once again, thank you for giving response in
            BizRegistro with your licensing requirements. We're committed to helping your business thrive by ensuring
            compliance and operational efficiency.</p>
    </div>
</div>