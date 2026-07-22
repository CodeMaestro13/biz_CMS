		<!-- 
		=============================================
			Hero Banner
		============================================== 
		-->
		<div class="hero-banner-six pt-130 md-pt-110 position-relative">
			<div class="container position-relative">
				<div class="row justify-content-between">
					<div class="col-md-6 wow fadeInLeft">
						<div class="pt-20 pb-20">
							<h1 class="hero-heading fw-bold fs-1">Your Startup Business Registration
								Quick, Easy & Worry Free</h1>
							<p class="text-lg lg-pt-30 pb-10 lg-pb-5 fs-5 text-dark">Businessregistro solves all your startup launching documentation at one place. Register quickly, complete legal documentation, and start operating within 7 days.</p>
                            <div class="row pt-0 mt-0">
                                <div class="col-md-6">
                                    <div class="service-details">
                                        <div class="details-meta">
                                            <ul class="style-none list-item">
                                                <li class="fs-6">Affordable Price</li>
                                                <li class="fs-6">Hassle-Free</li>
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
								<a href="<?=base_url('contact-us/')?>" class="btn-eighteen tran3s me-4 mt-10">Contact Us</a>
								<button type="button" data-bs-toggle="modal" data-bs-target="#exampleModal" class="btn-nineteen tran3s mt-10">Let’s Get Started</button>
								<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
									<div class="modal-dialog">
										<div class="modal-content">
											<div class="modal-header">
												<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
											</div>
											<div class="modal-body">
												<form action="https://businessregistro.com/Datasave/new" method="post" enctype="multipart/form-data" onsubmit="return validateForm1()">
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
															<input class="form-control" id="number1" onkeyup="mobileval1()" name="number"
																placeholder="Number goes here"></input>
															<label for="Number fs-6">Phone Number</label>
															<span class="text-danger fs-5" id="ernumber1"></span>
														</div>

														<div class="form-floating col-md-12 mt-2">
															<input class="form-control" id="aaplaVyavsay1" name="aaplavyavsay"
																placeholder="Business Details goes here"></input>
															<label for="AaplaVyavsay1" class="fs-6">आपला व्यवसाय काय आहे?</label>
															<span class="text-danger fs-5" id="erraaplavyavsay1"></span>
														</div>

														<div class="form-floating col-md-12 mt-2">
															<input type="text" class="form-control" id="licenceDate1" name="licenceDate"
																placeholder="Business Details goes here"></input>
															<label for="licenceDate1" class="fs-6"> आपणास लायसन्स कधी काढायचे आहे? </label>
															<span class="text-danger fs-5" id="errlicenceDate1"></span>
														</div>

														<div class="form-floating col-md-12 mt-2">
															<input type="text" class="form-control" id="city2" name="city"
																placeholder="Enter Your City"></input>
															<label for="city1" class="fs-6"> Enter Your City </label>
															<span class="text-danger fs-5" id="errcity2"></span>
														</div>



														
														<div class="dropdown mt-2">
															<button class="btn btn-secondary dropdown-toggle w-100" type="button" onclick="showMultipleCheckbox1()" aria-expanded="false">
																Select Services
															</button>
															<span class="text-danger fs-5" id="erservice1"></span>
															<?php
																$optio = $this->db->select('*')->from('services_tbl')->order_by('serial','ASC')->get()->result_array();
															?>
															<ul class="dropdown-menu w-100" id="serviceList1">
															<?php foreach($optio as $opt){?>
																<li>
																	<label class="dropdown-item">
																	<input type="checkbox" name="service[]" class="servicess1" value="<?=$opt['servicesTblId']?>"> <?=$opt['servicesName']?>
																	</label>
																</li>
															<?php } ?>
															</ul>
														</div>
														<div class="d-grid gap-2 col-12 mx-auto mt-2">
															<button class="btn btn-warning" onclick="submitform1()"> <b> Submit </b></button>
														</div>
													</div>
												</form>
											</div>
											<div class="modal-footer">
												<button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<style>
						.width100 {width: 75%;}.marginLeft{margin-left:100px}
						@media only screen and (max-width: 768px) {.width100 {width: 100%;} .marginLeft{margin-left:5px;}  }
					</style>
					<div class="col-md-6 mt-40 justify-content-center wow fadeInRight">
						<div class="position-relative row width100 border shadow-lg p-3 mb-5 bg-body rounded marginLeft">
							<form action="https://businessregistro.com/Datasave/new" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
								<div clsas="row">
									<div class="col-md-12 d-flex justify-content-center mb-3">
										<div class="title"> <b>Register Your Business Today</b></div>
									</div>
									<div class="form-floating col-md-12 mt-2">
										<input class="form-control" id="name" name="name"
											placeholder="name goes here"></input>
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
										<input class="form-control" id="AaplaVyavsay" name="aaplavyavsay"
											placeholder="Business Details goes here"></input>
										<label for="AaplaVyavsay" class="fs-6">आपला व्यवसाय काय आहे?</label>
										<span class="text-danger fs-5" id="erraaplavyavsay"></span>
									</div>


                                    <div class="form-floating col-md-12 mt-2">
										<input type="text" class="form-control" id="licenceDate" name="licenceDate"
											placeholder="Business Details goes here"></input>
										<label for="licenceDate" class="fs-6"> आपणास लायसन्स कधी काढायचे आहे? </label>
										<span class="text-danger fs-5" id="errlicenceDate"></span>
									</div>

                                     <div class="form-floating col-md-12 mt-2">
										<input type="text" class="form-control" id="city" name="city"
											placeholder="Enter Your City"></input>
										<label for="city" class="fs-6"> Enter Your City </label>
										<span class="text-danger fs-5" id="errcity"></span>
									</div>



									
									<div class="dropdown mt-2">
										<button class="btn btn-secondary dropdown-toggle w-100" type="button" onclick="showMultipleCheckbox()" aria-expanded="false">
											Select Services
										</button>
										<span class="text-danger fs-5" id="erservice"></span>
										<?php
											$optio = $this->db->select('*')->from('services_tbl')->order_by('serial','ASC')->get()->result_array();
										?>
										<ul class="dropdown-menu w-100" id="serviceList">
										<?php foreach($optio as $opt){?>
											<li>
												<label class="dropdown-item">
												<input type="checkbox" name="service[]" class="servicess" value="<?=$opt['servicesTblId']?>"> <?=$opt['servicesName']?>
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
						<!-- /.media-wrapper -->
					</div>
				</div>
			</div>
		</div>
		<!-- /.hero-banner-six -->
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
				// let z = document.getElementById('Email').value;
				let a = document.getElementById('AaplaVyavsay').value;
				let b = document.getElementById('licenceDate').value;
				let c = document.getElementById('city').value;

				// Regular expression for email validation
				// let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
				if (!x) {
					console.log('Error: Name is required');
					return false;
				}
				if (!y || y.length < 10) {
					console.log('Error: Number must be at least 10 digits');
					return false;
				}
				if(!a)
				{
					console.log('Error: AaplaVyavsay')
					return false;
				}

				if(!b)
				{
					console.log('Error: licenceDate');
					return false;
				}
				if(!c)
				{
					console.log('Error: city')
					return false;
				}
				// if (!z) {
				// 	console.log('Error: Email is required');
				// 	return false;
				// }
				// if (!emailPattern.test(z)) {
				// 	console.log('Error: Invalid email format');
				// 	return false;
				// }
				// Additional validation for checkboxes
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
				// let z = document.getElementById('Email1').value;
				// Regular expression for email validation
				// let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
				let ab = document.getElementById('aaplaVyavsay1').value;
				let ac = document.getElementById('licenceDate1').value;

				let ad = document.getElementById('city2').value;

				if (!x) {
					console.log('Error: Name is required');
					return false;
				}
				if (!y || y.length < 10) {
					console.log('Error: Number must be at least 10 digits');
					return false;
				}
				if(!ab)
				{
					console.log('Error: Submit aaplaVyavsay1');
					return false;
				}

				if(!ac)
				{
					console.log('Error: Submit licenceDate1');
					return false;
				}

				if(!ad)
				{
					console.log('Error: Submit city2');
					return false;
				}

				// if (!z) {
				// 	console.log('Error: Email is required');
				// 	return false;
				// }
				// if (!emailPattern.test(z)) {
				// 	console.log('Error: Invalid email format');
				// 	return false;
				// }
				// Additional validation for checkboxes
				let checkboxes = document.querySelectorAll('.servicess1:checked');
				if (checkboxes.length === 0) {
					console.log('Error: Please select at least one service');
					return false;
				}
				return true;
			}

			function submitform()
			{
				let x = document.getElementById('name').value;
				let y = document.getElementById('number').value;
				// let z = document.getElementById('Email').value;
				// let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
				let aaplaVyavsay = document.getElementById('AaplaVyavsay').value; 
				let city = document.getElementById('city').value;
				let licenceDate = document.getElementById('licenceDate').value;
				if (!x) {
					console.log('Error: Name is required');
					document.getElementById('ername').style.display = 'block';
					document.getElementById('ername').innerHTML = 'Name is required';
				
				}else{
					document.getElementById('ername').style.display = 'none';
				}
				if (!y || y.length < 10) {
					console.log('Error: Number must be at least 10 digits');
					document.getElementById('ernumber').style.display = 'block'
					document.getElementById('ernumber').innerHTML = 'Enter Valid Mobile Number';
				
				}else{
					document.getElementById('ernumber').style.display = 'none'
				}
				// if (!z) {
				// 	console.log('Error: Email is required');
				// 	document.getElementById('eremail').style.display = "block";
				// 	document.getElementById('eremail').innerHTML = 'Email is required';
				// }else{
				// 	document.getElementById('eremail').style.display = "none";
				// }
				// if (!emailPattern.test(z)) {
				// 	console.log('Error: Invalid email format');
				// 	document.getElementById('eremail').style.display = "block";
				// 	document.getElementById('eremail').innerHTML = 'Invalid email format';
				// }else{
				// 	document.getElementById('eremail').style.display = "none";
				// }
				// Additional validation for checkboxes
				let checkboxes = document.querySelectorAll('.servicess:checked');
				if (checkboxes.length === 0) {
					console.log('Error: Please select at least one service');
					document.getElementById('erservice').style.display = 'block';
					document.getElementById('erservice').innerHTML = 'select at least one service';
				}else{
					document.getElementById('erservice').style.display = 'none';
				}

				if(!aaplaVyavsay)
				{
					console.log('erraaplavyavsay');
					let errApp = document.getElementById('erraaplavyavsay');
					errApp.style.display = 'block';
					errApp.innerHTML = 'Enter Your Business Type.'
				}else{
					document.getElementById('erraaplavyavsay').style.display = 'none'; 
				}

				if(!city)
				{
					console.log('errcity');
					let errApp = document.getElementById('errcity');
					errApp.style.display = 'block';
					errApp.innerHTML = 'Enter Your City.'
				}else{
					document.getElementById('errcity').style.display = 'none'; 
				}

				if(!licenceDate)
				{
					console.log('errlicenceDate');
					let errApp = document.getElementById('errlicenceDate');
					errApp.style.display = 'block';
					errApp.innerHTML = 'Enter Date & Time For Your Document.'
				}else{
					document.getElementById('errlicenceDate').style.display = 'none'; 
				}

				
			}


			function submitform1()
			{
				let x = document.getElementById('name1').value;
				let y = document.getElementById('number1').value;
				// let z = document.getElementById('Email1').value;
				// let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

				let aaplaVyavsay1 = document.getElementById('aaplaVyavsay1').value;
				let licenceDate1 = document.getElementById('licenceDate1').value;
				let city2 = document.getElementById('city2').value;
				if (!x) {
					console.log('Error: Name is required');
					document.getElementById('ername1').style.display = 'block';
					document.getElementById('ername1').innerHTML = 'Name is required';
				
				}else{
					document.getElementById('ername1').style.display = 'none';
				}
				if (!y || y.length < 10) {
					console.log('Error: Number must be at least 10 digits');
					document.getElementById('ernumber1').style.display = 'block'
					document.getElementById('ernumber1').innerHTML = 'Enter Valid Mobile Number';
				
				}else{
					document.getElementById('ernumber1').style.display = 'none'
				}

				if(!aaplaVyavsay1)
				{
					console.log('Error: erraaplavyavsay1 is required');
					document.getElementById('erraaplavyavsay1').style.display = 'block';
					document.getElementById('erraaplavyavsay1').innerHTML = 'Enter Your Business Type.';
				}else{
					document.getElementById('erraaplavyavsay1').style.display = 'none';
				}

				if(!licenceDate1)
				{
					console.log('Error: errlicenceDate1 is required');
					document.getElementById('errlicenceDate1').style.display = 'block';
					document.getElementById('errlicenceDate1').innerHTML = 'Enter Date & Time For Your Document.';
				}else{
					document.getElementById('errlicenceDate1').style.display = 'none';
				}

				if(!city2)
				{
					console.log('Error: city2')
					document.getElementById('errcity2').style.display = 'block';
					document.getElementById('errcity2').innerHTML = 'Enter Your City.';
				}else{
					console.log('Solve: city2');
					document.getElementById('errcity2').style.display = 'none';
				}

				

				// if (!z) {
				// 	console.log('Error: Email is required');
				// 	document.getElementById('eremail1').style.display = "block";
				// 	document.getElementById('eremail1').innerHTML = 'Email is required';
				// }else{
				// 	document.getElementById('eremail1').style.display = "none";
				// }
				// if (!emailPattern.test(z)) {
				// 	console.log('Error: Invalid email format');
				// 	document.getElementById('eremail1').style.display = "block";
				// 	document.getElementById('eremail1').innerHTML = 'Invalid email format';
				// }else{
				// 	document.getElementById('eremail1').style.display = "none";
				// }
				// Additional validation for checkboxes
				let checkboxes = document.querySelectorAll('.servicess1:checked');
				if (checkboxes.length === 0) {
					console.log('Error: Please select at least one service');
					document.getElementById('erservice1').style.display = 'block';
					document.getElementById('erservice1').innerHTML = 'select at least one service';
				}else{
					document.getElementById('erservice1').style.display = 'none';
				}
			}


			function mobileval() {
                var mobile = document.getElementById('number').value;
                if (/^[0]?[789]\d{9}$/.test(mobile)==true) {
                    document.getElementById('ernumber').style.display = 'none';
                } else {
					document.getElementById('ernumber').style.display = 'block';
					document.getElementById('ernumber').innerHTML = "Enter Valid Mobile Number";

                }
            }

			function mobileval1() {
                var mobile = document.getElementById('number1').value;
                if (/^[0]?[789]\d{9}$/.test(mobile)==true) {
                    document.getElementById('ernumber1').style.display = 'none';
                } else {
					document.getElementById('ernumber1').style.display = 'block';
					document.getElementById('ernumber1').innerHTML = "Enter Valid Mobile Number";

                }
            }


		</script>




		<!-- 
		=============================================
			BLock Feature Eleven
		============================================== 
		-->
		<div class="block-feature-eleven overflow-hidden position-relative mt-50 lg-mt-100 pb-15 lg-pb-100 md-pb-80">
			<div class="container">
				<div class="row gx-lg-5 align-items-center">
					<div class="col-lg-6 wow fadeInLeft">
						<div class="title-one">
                            <span class="pre-title">ABOUT US</span>
							<h2 class="color-deep title  text-justify">Supporting entrepreneurs in building and growing their businesses</h2>
						</div>
						<!-- /.title-one -->
						
						
					</div>
					<div class="col-md-6">
                        <div class="service-details">
                            <div class="details-meta">
                                <ul class="style-none list-item">
                                    <p class="text-lg fs-5 text-dark mt-30 md-mt-20 mb-5 md-mb-10">Supporting entrepreneurs in building and growing their businesses</p>
                                    <li class="fs-5 text-dark mb-2 mt-2">Dedicated Account Manager</li>
                                    <li class="fs-5 text-dark mb-2">All Types of Services</li>
                                    <li class="fs-5 text-dark mb-2">No More time taking Paperwork</li>
                                </ul>
                            </div>
                        </div>
                    </div>
				</div>

			</div>
			<img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/shape/shape_44.svg" alt="shape_44" title="shape_44" class="lazy-img shapes shape_01">
		</div>
		<!-- /.block-feature-eleven -->


        <!-- 
		=============================================
			BLock Feature One
		============================================== 
		-->
		<div class="block-feature-one position-relative light-bg-deep mt-100 lg-mt-10 pt-10 lg-pt-10 pb-20 lg-pb-60">
			<div class="container">
				<div class="position-relative">
					<div class="title-one text-center mb-40 lg-mb-10">
                        <span class="pre-title">POPULAR SERVICES</span>
                        <h2>Pick A Service To Get Started</h2>
                    </div>
                    <!-- /.title-one -->
					<div class="row">
						<div class="col-lg-4 col-md-6 d-flex wow fadeInUp">
							<div class="card-style-two vstack tran3s w-100 mt-1">
								<h4 class="fw-bold mt-11 mb-20">MSME / UDYAM Registration Online</h4>
								<p class="mb-20" style="text-align:justify;">Apply for a Udyam registration certificate online, MSME registration, or udyog aadhar with expert team and get your certificate in an easy manner.</p>
                                <div class="course-rating mb-10">
									<div class="d-flex align-items-center justify-content-between">
										<ul class="style-none d-flex rating">
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<span class="rating-count fs-6 mt-auto"> &nbsp; (4.9 /48 Rating)</span>
										</ul>
									</div>
									
                                </div>
								<a href="<?=base_url('udyam-registration/')?>" class="btn-eighteen tran3s">Get Started</a>
								<!-- <a href="service-details.html" class="arrow-btn tran3s mt-10 stretched-link"><img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/icon/icon_09.svg" alt="" class="lazy-img"></a> -->
							</div>
							<!-- /.card-style-two -->
						</div>

						<div class="col-lg-4 col-md-6 d-flex wow fadeInUp">
							<div class="card-style-two vstack tran3s w-100 mt-1">
								<h4 class="fw-bold mt-11 mb-20">FSSAI Registration Online</h4>
								<p class="mb-15" style="text-align:justify;">Apply now for a food licence with professional help. Registration for Fssai Online. Get it quickly with us</p>
                                <div class="course-rating mb-10">
									<div class="d-flex align-items-center justify-content-between">
										<ul class="style-none d-flex rating">
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<span class="rating-count fs-6 mt-auto"> &nbsp; (4.9 /128 Rating)</span>
										</ul>
									</div>        
									
                                </div>
								<!-- <a href="service-details.html" class="arrow-btn tran3s mt-10 stretched-link"><img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/icon/icon_09.svg" alt="" class="lazy-img"></a> -->
								<a href="<?=base_url('fssai-registration/')?>" class="btn-eighteen tran3s">Get Started</a>

							</div>
							<!-- /.card-style-two -->
						</div>

						<div class="col-lg-4 col-md-6 d-flex wow fadeInUp">
							<div class="card-style-two vstack tran3s w-100 mt-1">
								<h4 class="fw-bold mt-11 mb-20">TradeMark Registration Online</h4>
								<p class="mb-15" style="text-align:justify;">Apply for trademark registration through BusinessRegistro & protect your brand for 10 years. We offer expert assistance throughout the process. Get Started!</p>
                                <div class="course-rating mb-10">
									<div class="d-flex align-items-center justify-content-between">
										<ul class="style-none d-flex rating">
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<span class="rating-count fs-6 mt-auto"> &nbsp; (4.9 /328 Rating)</span>
										</ul>
									</div>        
								
                                </div>
								<!-- <a href="service-details.html" class="arrow-btn tran3s mt-10 stretched-link"><img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/icon/icon_09.svg" alt="" class="lazy-img"></a> -->
								<a href="<?=base_url('trademark-registration/')?>" class="btn-eighteen tran3s">Get Started</a>

							</div>
							<!-- /.card-style-two -->
						</div>


						<div class="col-lg-4 col-md-6 d-flex wow fadeInUp">
							<div class="card-style-two vstack tran3s w-100 mt-30">
								<h4 class="fw-bold mt-1 mb-20">Shop Act Registration Online</h4>
								<p class="mb-15" style="text-align:justify;">Apply for Shop and Establishment Registration in Maharashtra provided by the Labour Department</p>
                                <div class="course-rating mb-10">
									<div class="d-flex align-items-center justify-content-between">
										<ul class="style-none d-flex rating">
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<span class="rating-count fs-6 mt-auto"> &nbsp; (4.9 /425 Rating)</span>
										</ul>
									</div>        
									
                                </div>
								<!-- <a href="service-details.html" class="arrow-btn tran3s mt-10 stretched-link"><img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/icon/icon_09.svg" alt="" class="lazy-img"></a> -->
								<a href="<?=base_url('shop-act-registration/')?>" class="btn-eighteen tran3s">Get Started</a>

							</div>
							<!-- /.card-style-two -->
						</div>

						<div class="col-lg-4 col-md-6 d-flex wow fadeInUp">
							<div class="card-style-two vstack tran3s w-100 mt-30">
								<h4 class="fw-bold mt-1 mb-20">Proprietorship Registration</h4>
								<p class="mb-15" style="text-align:justify;">Apply for sole proprietorship firm registration in India online with businessregistro.</p>
                                <div class="course-rating mb-10">
									<div class="d-flex align-items-center justify-content-between">
										<ul class="style-none d-flex rating">
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<span class="rating-count fs-6 mt-auto"> &nbsp; (4.9 /245 Rating)</span>
										</ul>
									</div>        
								
                                </div>
								<!-- <a href="service-details.html" class="arrow-btn tran3s mt-10 stretched-link"><img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/icon/icon_09.svg" alt="" class="lazy-img"></a> -->
								<a href="<?=base_url('proprietorship-registration-online/')?>" class="btn-eighteen tran3s">Get Started</a>

							</div>
							<!-- /.card-style-two -->
						</div>

						<div class="col-lg-4 col-md-6 d-flex wow fadeInUp">
							<div class="card-style-two vstack tran3s w-100 mt-30">
								<h4 class="fw-bold mt-1 mb-20">Partnership Firm Registration</h4>
								<p class="mb-15" style="text-align:justify;">For partnership registration, two or more people must come together as partners, agree on a firm name and enter into a partnership deed. Apply with BusinessRegistro.</p>
                                <div class="course-rating mb-10">
									<div class="d-flex align-items-center justify-content-between">
										<ul class="style-none d-flex rating">
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<span class="rating-count fs-6 mt-auto"> &nbsp; (4.9 /158 Rating)</span>
										</ul>
									</div>        
									
                                </div>
								<!-- <a href="service-details.html" class="arrow-btn tran3s mt-10 stretched-link"><img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/icon/icon_09.svg" alt="" class="lazy-img"></a> -->
								<a href="<?=base_url('partnership-firm-registration/')?>" class="btn-eighteen tran3s">Get Started</a>

							</div>
							<!-- /.card-style-two -->
						</div>

						<div class="col-lg-4 col-md-6 d-flex wow fadeInUp">
							<div class="card-style-two vstack tran3s w-100 mt-30">
								<h4 class="fw-bold mt-1 mb-20">Limited Liability Partnership Registration</h4>
								<p class="mb-15" style="text-align:justify;">Incorporate your Limited Liability Partnership seamlessly. Understand eligibility, view required documents</p>
                                <div class="course-rating mb-10">
									<div class="d-flex align-items-center justify-content-between">
										<ul class="style-none d-flex rating">
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<span class="rating-count fs-6 mt-auto"> &nbsp; (4.9 /650 Rating)</span>
										</ul>
									</div>        
									
                                </div>
								<!-- <a href="service-details.html" class="arrow-btn tran3s mt-10 stretched-link"><img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/icon/icon_09.svg" alt="" class="lazy-img"></a> -->
								<a href="<?=base_url('limited-liability-partnership/')?>" class="btn-eighteen tran3s">Get Started</a>

							</div>
							<!-- /.card-style-two -->
						</div>

						<div class="col-lg-4 col-md-6 d-flex wow fadeInUp">
							<div class="card-style-two vstack tran3s w-100 mt-30">
								<h4 class="fw-bold mt-1 mb-20">Private Limited Company Registration</h4>
								<p class="mb-15" style="text-align:justify;">Company registration can be easily done through Businessgistro. A minimum of two people are required to incorporate a private limited company</p>
                                <div class="course-rating mb-10">
									<div class="d-flex align-items-center justify-content-between">
										<ul class="style-none d-flex rating">
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<span class="rating-count fs-6 mt-auto"> &nbsp; (4.9 /458 Rating)</span>
										</ul>
									</div>        
									
                                </div>
								<!-- <a href="service-details.html" class="arrow-btn tran3s mt-10 stretched-link"><img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/icon/icon_09.svg" alt="" class="lazy-img"></a> -->
								<a href="<?=base_url('private-limited-company/')?>" class="btn-eighteen tran3s">Get Started</a>

							</div>
							<!-- /.card-style-two -->
						</div>

						<div class="col-lg-4 col-md-6 d-flex wow fadeInUp">
							<div class="card-style-two vstack tran3s w-100 mt-30">
								<h4 class="fw-bold mt-1 mb-20">GST Registration</h4>
								<p class="mb-15" style="text-align:justify;">Apply for GST Registration Online, and get your GSTIN number with the help of GST experts</p>
                                <div class="course-rating mb-10">
									<div class="d-flex align-items-center justify-content-between">
										<ul class="style-none d-flex rating">
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<span class="rating-count fs-6 mt-auto"> &nbsp; (4.9 /168 Rating)</span>
										</ul>
									</div>        
									
                                </div>
								<!-- <a href="service-details.html" class="arrow-btn tran3s mt-10 stretched-link"><img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/icon/icon_09.svg" alt="" class="lazy-img"></a> -->
								<a href="<?=base_url('gst-registration/')?>" class="btn-eighteen tran3s">Get Started</a>

							</div>
							<!-- /.card-style-two -->
						</div>

						<div class="col-lg-4 col-md-6 d-flex wow fadeInUp">
							<div class="card-style-two vstack tran3s w-100 mt-30">
								<h4 class="fw-bold mt-1 mb-20">GST Return</h4>
								<p class="mb-15" style="text-align:justify;">Any individual or organization who applies for GST registration must file GST returns mandatorily as per the governing Act of GST. With the filing of GST return</p>
                                <div class="course-rating mb-10">
									<div class="d-flex align-items-center justify-content-between">
										<ul class="style-none d-flex rating">
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<span class="rating-count fs-6 mt-auto"> &nbsp; (4.9 /528 Rating)</span>
										</ul>
									</div>        
									
                                </div>
								<!-- <a href="service-details.html" class="arrow-btn tran3s mt-10 stretched-link"><img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/icon/icon_09.svg" alt="" class="lazy-img"></a> -->
								<a href="<?=base_url('gst-filing/')?>" class="btn-eighteen tran3s">Get Started</a>

							</div>
							<!-- /.card-style-two -->
						</div>

						<div class="col-lg-4 col-md-6 d-flex wow fadeInUp">
							<div class="card-style-two vstack tran3s w-100 mt-30">
								<h4 class="fw-bold mt-1 mb-20">Individual ITR Return</h4>
								<p class="mb-15" style="text-align:justify;">An Income Tax Return (ITR) is a form that enables a taxpayer to declare his income, expenses, tax deductions, investments, taxes, etc.</p>
                                <div class="course-rating mb-10">
									<div class="d-flex align-items-center justify-content-between">
										<ul class="style-none d-flex rating">
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<li><i class="text-warning bi bi-star-fill"></i></li>
											<span class="rating-count fs-6 mt-auto"> &nbsp; (4.9 /88 Rating)</span>
										</ul>
									</div>        
								
                                </div>
								<!-- <a href="service-details.html" class="arrow-btn tran3s mt-10 stretched-link"><img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/icon/icon_09.svg" alt="" class="lazy-img"></a> -->
								<a href="<?=base_url('personal-tax-filing/')?>" class="btn-eighteen tran3s">Get Started</a>

							</div>
							<!-- /.card-style-two -->
						</div>
					</div>
				</div>
			</div>
            <img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/shape/shape_05.svg" alt="lazy" title="lazy" class="lazy-img shapes shape_01">
            <img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/shape/shape_05.svg" alt="lazy" title="lazy" class="lazy-img shapes shape_02">
		</div>
		<!-- /.block-feature-one -->




		<!-- 
		=============================================
			Feedback Section One
		============================================== 
		-->
		<div class="feedback-section-one border-0 pt-80 pb-80">
			<div class="container">
				<div class="position-relative">
					<div class="title-one sm-mb-40">
						<span class="pre-title">TESTIMONIALS</span>
						<h2 class="fs-auto m0">What Our Clients <br> Have To Say</h2>
					</div>
					<!-- /.title-one -->
					<div class="feedback-slider-one">
						<div class="item">
							<div class="feedback-block-one">
								<div class="row align-items-end">
									<div class="col-md-7 ms-auto order-md-last">
										<blockquote class="fs-5 text-dark text-justify">With BusinessRegistro, completing my Udyam Aadhar registration was effortless. In addition to helping me all along the way, their team gave me insightful advice on how to get the most out of my registration. Their commitment to ensuring client pleasure is genuinely admirable. I appreciate their timely and dependable service.</blockquote>
										<div class="d-flex align-items-center">
											<img src="<?=base_url()?>uploads/babun/images/media/anjali-desai.webp" alt="anjali-desai" title="anjali-desai" class="avatar rounded-circle">
											<div class="ps-4">
												<div class="name fw-bold text-dark">Anjali Desai</div>
												<!-- <p class="fs-6 m0">CEO & Head of Sky Tech Inc.</p> -->      
											</div>
										</div>
									</div>
									<div class="col-md-4 order-md-first">
										<div class="d-flex align-items-center justify-content-between sm-mt-40">
											<div class="line"></div>
											<div class="count fw-500"><span class="text-dark">01</span>  /  03</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="item">
							<div class="feedback-block-one">
								<div class="row align-items-end">
									<div class="col-md-7 ms-auto order-md-last">
										<blockquote class="fs-5 text-dark text-justify">I have to mention that my experience using BusinessRegistro's services for LLP registration was outstanding. Their staff handled the procedure for me from beginning to end with the highest level of professionalism and knowledge. They made what could have been a difficult assignment easier and made sure that all deadlines were completed on time. I'm impressed by BusinessRegistro's faultless service.</blockquote>
										<div class="d-flex align-items-center">
											<img src="<?=base_url()?>uploads/babun/images/media/sarita-patel.webp" alt="Sarita Patel" title="Sarita Patel" class="avatar rounded-circle">
											<div class="ps-4">
												<div class="name fw-bold text-dark">Sarita Patel</div>
												<!-- <p class="fs-6 m0">CEO & Head of Sky Tech Inc.</p> -->
											</div>
										</div>
									</div>
									<div class="col-md-4 order-md-first">
										<div class="d-flex align-items-center justify-content-between sm-mt-40">
											<div class="line"></div>
											<div class="count fw-500"><span class="text-dark">02</span>  /  03</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="item">
							<div class="feedback-block-one">
								<div class="row align-items-end">
									<div class="col-md-7 ms-auto order-md-last">
										<blockquote class="fs-5 text-dark text-justify">I registered a Pvt Ltd with BusinessRegistro, and I'm really happy with the way things worked out. Their team answered all of my questions and concerns with promptness, showcasing their extensive knowledge and meticulous attention to detail. The entire process was smooth and efficient, thanks to their guidance and support. Highly recommend their services for anyone seeking hassle-free company registration.</blockquote>
										<div class="d-flex align-items-center">
											<img src="<?=base_url()?>uploads/babun/images/media/rajesh-sharma.webp" alt="Rajesh Sharma" title="Rajesh Sharma" class="avatar rounded-circle">
											<div class="ps-4">
												<div class="name fw-bold text-dark">Rajesh Sharma</div>
												<!-- <p class="fs-6 m0">CEO & Head of Sky Tech Inc.</p> -->
											</div>
										</div>
									</div>
									<div class="col-md-4 order-md-first">
										<div class="d-flex align-items-center justify-content-between sm-mt-40">
											<div class="line"></div>
											<div class="count fw-500"><span class="text-dark">03</span>  /  03</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="icon d-flex align-items-center justify-content-center rounded-circle"><img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/icon/icon_12.svg" alt="icon_12" title="icon_12" class="lazy-img"></div>
				</div>
			</div>
		</div>
		<!-- /.feedback-section-one -->

		
		<!--
		=====================================================
			Fancy Banner Two
		=====================================================
		-->
		<div class="fancy-banner-two mt-10 lg-mt-10 mb-50 lg-mb-60">
			<div class="container">
				<div class="text-center wow fadeInUp">
					<div class="row justify-content-center">
						<div class="col-lg-6 text-center">
							<!-- /.title-one -->
							<p class="text-lg mt-20 lg-mt-10 mb-30">Contact our friendly team for quick & helpful answers.</p>
							<div class="d-inline-flex flex-wrap justify-content-center">
								<a href="tel:+919975030715" class="btn-six mt-10 ms-2">+919975030715</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- /.fancy-banner-two -->






		<!-- 
		=============================================
			BLock Feature Twelve
		============================================== 
		-->
		<div class="block-feature-twelve position-relative pt-1 lg-pt-80 pb-20 lg-pb-80">
			<div class="container">
				<div class="row gx-xl-5">
					<div class="col-lg-4 d-flex mt-40 md-mt-20">
						<div class="card-style-two bg-white vstack tran3s w-100">
							<!-- <img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/icon/icon_11.svg" alt=""
								class="lazy-img icon2 me-auto"> -->
							<h4 class="fw-bold mt-50 mb-10">Meet Our Trusted Partners!</h4>
							<p class="mb-10 fs-5">We are delighted to present you our desirable partner companies.</p>
							<!-- <a href="service-details.html" class="arrow-btn tran3s mt-auto stretched-link"><img
									src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/icon/icon_09.svg" alt=""
									class="lazy-img"></a> -->
							<button type="button" data-bs-toggle="modal" data-bs-target="#exampleModal" class="btn-nineteen tran3s mt-10">Let’s Get Started</button>

						</div>
						<!-- /.card-style-two -->
					</div>
					<div class="col-lg-8 d-flex mt-40 md-mt-20">
						<div class="card-style-nineteen">
							<div class="row">
								<div class="col-md-3 border shadow-lg p-3 mb-5 bg-white rounded">
									<img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/gallery/1.png" alt="Lazy Image" title="Lazy Image" class="lazy-img icon2 me-auto">
								</div>
								<div class="col-md-3 border shadow-lg p-3 mb-5 bg-white rounded">
									<img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/gallery/2.png" alt="Lazy Image" title="Lazy Image" class="lazy-img icon2 me-auto">
								</div>
								<div class="col-md-3 border shadow-lg p-3 mb-5 bg-white rounded">
									<img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/gallery/3.png" alt="Lazy Image" title="Lazy Image" class="lazy-img icon2 me-auto">
								</div>
								<div class="col-md-3 border shadow-lg p-3 mb-5 bg-white rounded">
									<img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/gallery/4.png" alt="Lazy Image" title="Lazy Image" class="lazy-img icon2 me-auto">
								</div>
								<div class="col-md-3 border shadow-lg p-3 mb-5 bg-white rounded">
									<img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/gallery/5.png" alt="Lazy Image" title="Lazy Image" class="lazy-img icon2 me-auto">
								</div>
								<div class="col-md-3 border shadow-lg p-3 mb-5 bg-white rounded">
									<img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/gallery/6.png" alt="Lazy Image" title="Lazy Image" class="lazy-img icon2 me-auto">
								</div>
								<div class="col-md-3 border shadow-lg p-3 mb-5 bg-white rounded">
									<img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/gallery/7.png" alt="Lazy Image" title="Lazy Image" class="lazy-img icon2 me-auto">
								</div>
								<div class="col-md-3 border shadow-lg p-3 mb-5 bg-white rounded">
									<img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/gallery/8.png" alt="Lazy Image" title="Lazy Image" class="lazy-img icon2 me-auto">
								</div>
							</div>
						</div>
						<!-- /.card-style-nineteen -->
					</div>
				</div>

			</div>
			<img src="<?=base_url()?>uploads/babun/images/lazy.svg" data-src="<?=base_url()?>uploads/babun/images/shape/shape_45.svg" alt="Lazy Image" title="Lazy Image" class="lazy-img shapes shape_01">
		</div>
		<!-- /.block-feature-twelve -->