<?php require('../resources/config.php'); ?>
<?php include_once(TEMPLATE_FRONT . DS . 'header.php'); ?>

<header>
	<?php include_once(TEMPLATE_FRONT . DS . 'navbar2.php'); ?>
</header>

<main class="s1">
	<div class="main-wrapper">
		<div class="main-cover">
			<div class="home-banner-2 section-entry">
				<div class="container">
					<div class="row">
						<div class="col-lg-7 col-md-7 col-sm-12">
							<div class="banner-heading">
								<h1>15+ Years of Care, Comfort & Confidence.</h1>
								<p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Deserunt ipsam quas error sequi doloremque in, molestiae aut maxime veniam! Minima.</p>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="inquiry-wrapper section-entry" data-aos="fade-up">
				<div class="wrapper">
					<div class="container">
						<div class="row">
							<section class="inquiry-wrap">
								<form class="inquiry-bar" action="#" method="post" novalidate>
									<!-- Destination -->
									<div class="field">
										<label class="label" for="destination">Search Destination *</label>
										<input
											id="destination"
											name="destination"
											type="text"
											placeholder="Enter Destination"
											required
											aria-required="true"
											autocomplete="off" />
									</div>

									<!-- Pax Number -->
									<div class="field">
										<label class="label" for="pax">Pax Number *</label>
										<input
											id="pax"
											name="pax"
											type="number"
											min="1"
											step="1"
											placeholder="No. of People"
											required
											aria-required="true"
											inputmode="numeric" />
									</div>

									<!-- Check-in -->
									<div class="field">
										<label class="label" for="checkin">Checkin Date *</label>
										<input
											id="checkin"
											name="checkin"
											type="date"
											placeholder="MM / DD / YY"
											required
											aria-required="true" />
									</div>

									<!-- Checkout -->
									<div class="field">
										<label class="label" for="checkout">Checkout Date *</label>
										<input
											id="checkout"
											name="checkout"
											type="date"
											placeholder="MM / DD / YY"
											required
											aria-required="true" />
									</div>

									<!-- CTA -->
									<div class="actions">
										<button class="btn-primary" type="submit">INQUIRE NOW</button>
									</div>
								</form>
							</section>
						</div>
					</div>
				</div>
			</div>


			<div class="home2-info-wrapper section-entry">
				<div class="container">
					<div class="row">
						<div class="col-lg-7 col-md-7 col-sm-12" data-aos="fade-right">
							<img src="img/home-info-2.jpg" class="img-fluid">
						</div>
						<div class="col-lg-5 col-md-5 col-sm-12" data-aos="fade-left">
							<div class="home2-info-txt">
								<h3>Truecare Dental Center</h3>
								<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium magnam consequatur necessitatibus mollitia impedit tempore facere esse dolorum, ullam ab ipsum maxime pariatur? Aliquam nam eveniet voluptates labore tempore id modi sapiente deserunt illum sint! Incidunt quaerat rerum reprehenderit totam? Lorem ipsum dolor sit amet, consectetur adipisicing elit. Facilis dolore quo repudiandae nemo delectus dolor perferendis architecto ipsa veniam! Saepe.</p>
								<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Magni quod delectus placeat possimus dolorem impedit beatae aperiam quos repellat provident accusamus rem, veniam sequi voluptas culpa quam! Reiciendis, nihil laborum.</p>
							</div>
							<div class="button-box">
								<div class="hm-btn-2">
									<a href="">Read More</a>
								</div>
								<div class="exp-box">
									<button>25+ Years Experience</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="step-guide-wrapper section-entry" data-aos="fade-up">
				<div class="container">
					<div class="row">
						<div class="col-lg-12 col-md-12 col-sm-12">
							<div class="home2-header-box">
								<h2>A Step by Step Guide to Our <br> Dental Care Process</h2>
								<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptas tempora eum laborum nobis non quam placeat repellat harum aliquam impedit vero aperiam sit est, necessitatibus minima? Laudantium minima temporibus eaque culpa vitae quia</p>
							</div>
						</div>

						<div class="col-lg-4 col-md-4 col-sm-12 flex-center">
							<div class="step-box">
								<div class="step-icon-box">
									<img src="img/step-icon-1.png" class="img-fluid">
								</div>
								<div class="step-txt-box">
									<h5>Initial consultation</h5>
									<p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Labore aliquam qui eaque molestias rerum!</p>
								</div>
							</div>
						</div>
						<div class="col-lg-4 col-md-4 col-sm-12 flex-center">
							<div class="step-box">
								<div class="step-icon-box">
									<img src="img/step-icon-2.png" class="img-fluid">
								</div>
								<div class="step-txt-box">
									<h5>Treatment by experts</h5>
									<p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Labore aliquam qui eaque molestias rerum!</p>
								</div>
							</div>
						</div>
						<div class="col-lg-4 col-md-4 col-sm-12 flex-center">
							<div class="step-box">
								<div class="step-icon-box">
									<img src="img/step-icon-3.png" class="img-fluid">
								</div>
								<div class="step-txt-box">
									<h5>Follow-up care</h5>
									<p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Labore aliquam qui eaque molestias rerum!</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="hm-2-form-wrapper section-entry">
				<div class="container">
					<div class="row">
						<div class="col-lg-6 col-md-6 col-sm-12" data-aos="fade-right">
							<div class="appointment-container">
								<h2>Book an Appointment</h2>
								<p class="subtitle">Walking is man's best medicine</p>

								<form action="#" method="post" class="appointment-form">
									<div class="form-row">
										<select name="doctor" required>
											<option value="">Doctors One</option>
											<option value="doctor1">Dr. Smith</option>
											<option value="doctor2">Dr. John</option>
										</select>

										<select name="department" required>
											<option value="">Departments One</option>
											<option value="dental">Dental</option>
											<option value="ortho">Orthopedics</option>
										</select>
									</div>

									<div class="form-row">
										<input type="text" name="name" placeholder="Your Name" required>
										<input type="tel" name="phone" placeholder="Your Phone" required>
									</div>

									<div class="form-row">
										<input type="email" name="email" placeholder="Your Email" required>
										<input type="date" name="date" required>
									</div>

									<button type="submit" class="btn-submit">
										Book Now <i class="fa fa-paper-plane"></i>
									</button>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>


			<div class="hm2-services-wrapper section-entry" data-aos="fade-up">
				<div class="container">
					<div class="row">
						<div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="home2-header-box">
								<h2>Our Services</h2>
								<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptas tempora eum laborum nobis non quam placeat repellat harum aliquam impedit vero aperiam sit est, necessitatibus minima? Laudantium minima temporibus eaque culpa vitae quia</p>
							</div>
						</div>
						<div class="col-lg-4 col-md-4 col-sm-12 mb-4">
							<div class="hm2-service-box">
								<div class="img-box">
									<img src="img/dental-implants.jpg" class="img-fluid">
								</div>
								<div class="txt-box">
									<h5>Dental Implants</h5>
									<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Beatae architecto cum aspernatur? Numquam, nisi deleniti!</p>
								</div>
								<div class="hm-btn">
									<a href="services">Read More</a>
								</div>
							</div>
						</div>
						<div class="col-lg-4 col-md-4 col-sm-12 mb-4">
							<div class="hm2-service-box">
								<div class="img-box">
									<img src="img/service-2.jpg" class="img-fluid">
								</div>
								<div class="txt-box">
									<h5>Orthodontics / Braces</h5>
									<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Beatae architecto cum aspernatur? Numquam, nisi deleniti!</p>
								</div>
								<div class="hm-btn">
									<a href="services">Read More</a>
								</div>
							</div>
						</div>
						<div class="col-lg-4 col-md-4 col-sm-12 mb-4">
							<div class="hm2-service-box">
								<div class="img-box">
									<img src="img/service-3.jpg" class="img-fluid">
								</div>
								<div class="txt-box">
									<h5>Pediatric/Kids Dentistry</h5>
									<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Beatae architecto cum aspernatur? Numquam, nisi deleniti!</p>
								</div>
								<div class="hm-btn">
									<a href="services">Read More</a>
								</div>
							</div>
						</div>
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="hm2-service-box">
								<div class="img-box">
									<img src="img/service-4.jpg" class="img-fluid">
								</div>
								<div class="txt-box">
									<h5>Pain Free Root Canel</h5>
									<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Beatae architecto cum aspernatur? Numquam, nisi deleniti!</p>
								</div>
								<div class="hm-btn">
									<a href="services">Read More</a>
								</div>
							</div>
						</div>
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="hm2-service-box">
								<div class="img-box">
									<img src="img/service-5.jpg" class="img-fluid">
								</div>
								<div class="txt-box">
									<h5>Full Mouth Implants</h5>
									<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Beatae architecto cum aspernatur? Numquam, nisi deleniti!</p>
								</div>
								<div class="hm-btn">
									<a href="services">Read More</a>
								</div>
							</div>
						</div>
						<div class="col-lg-4 col-md-4 col-sm-12">
							<div class="hm2-service-box">
								<div class="img-box">
									<img src="img/service-6.jpg" class="img-fluid">
								</div>
								<div class="txt-box">
									<h5>Teeth Whitening</h5>
									<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Beatae architecto cum aspernatur? Numquam, nisi deleniti!</p>
								</div>
								<div class="hm-btn">
									<a href="services">Read More</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>


            <div class="team-wrapper section-entry" data-aos="fade-up">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-md-12 col-sm-12 mb-4 text-center">
						<h2>Our Team</h2>
						<p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Itaque odit blanditiis quam earum animi dignissimos sunt eum ea ullam ipsum nulla aliquam eaque unde at totam maxime amet, fugit illum veritatis? Molestias vel consequatur earum, eligendi voluptatem eos facilis sequi.</p>
					</div>
					<div class="col-lg-3 col-md-3 col-sm-12">
						<div class="team-card"> 
							<div class="team-image">
								<img src="img/doctor-1.jpg" alt="Carls Jhons" class="img-fluid">
								<ul class="social-icons">
									<li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
									<li><a href="#"><i class="fab fa-twitter"></i></a></li>
									<li><a href="#"><i class="fab fa-instagram"></i></a></li>
									<li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
								</ul>
							</div>
							<div class="team-info">
								<h3>Roma</h3>
								<p>Tour and Travel Agent</p>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-md-3 col-sm-12">
						<div class="team-card">
							<div class="team-image">
								<img src="img/doctor-2.jpg" alt="Arling Tracy" class="img-fluid">
								<ul class="social-icons">
									<li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
									<li><a href="#"><i class="fab fa-twitter"></i></a></li>
									<li><a href="#"><i class="fab fa-instagram"></i></a></li>
									<li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
								</ul>
							</div>
							<div class="team-info">
								<h3>Arling Tracy</h3>
								<p>Real Estate Agent</p>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-md-3 col-sm-12">
						<div class="team-card">
							<div class="team-image">
								<img src="img/doctor-3.jpg" alt="Mark Web" class="img-fluid">
								<ul class="social-icons">
									<li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
									<li><a href="#"><i class="fab fa-twitter"></i></a></li>
									<li><a href="#"><i class="fab fa-instagram"></i></a></li>
									<li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
								</ul>
							</div>
							<div class="team-info">
								<h3>Arling Tracy</h3>
								<p>Tour and Travel Agent</p>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-md-3 col-sm-12">
						<div class="team-card">
							<div class="team-image">
								<img src="img/doctor-4.jpg" alt="Katy Grace" class="img-fluid">
								<ul class="social-icons">
									<li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
									<li><a href="#"><i class="fab fa-twitter"></i></a></li>
									<li><a href="#"><i class="fab fa-instagram"></i></a></li>
									<li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
								</ul>
							</div>
							<div class="team-info">
								<h3>Katy Grace</h3>
								<p>Real Estate Agent</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div> 




		</div>

	</div>
</main>

<?php include_once(TEMPLATE_FRONT . DS . 'footer.php'); ?>