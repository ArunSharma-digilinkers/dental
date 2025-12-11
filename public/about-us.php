<?php require('../resources/config.php'); ?>
<?php include_once(TEMPLATE_FRONT . DS . 'header.php'); ?>

<header>
	<?php include_once(TEMPLATE_FRONT . DS . 'navbar.php'); ?>
</header>

<main class="s1">
	<div class="main-wrapper">

		<section class="about-banner">
			<div class="container">
				<h1>About Truecare Dental Center</h1>
				<p>Your smile is our passion. Learn more about our story, mission, and values.</p>
			</div>
		</section>

		<section class="about-story" data-aos="fade-up">
			<div class="container">
				<div class="about-content">
					<div class="about-text">
						<h2>Our Story</h2>
						<p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Iusto, in? Corrupti porro nam quas, esse hic repellat et deserunt repudiandae suscipit odit ab tempore atque nihil, dolore quo officiis illo eaque rem, veritatis voluptatum ut similique optio. Veniam doloremque nihil quasi ea, laborum consectetur quia suscipit magni voluptate distinctio sint!</p>
						<p>Our team of expert dentists and support staff ensures a comfortable, informed, and caring dental experience for every individual who walks through our doors.</p>
					</div>
					<div class="about-img">
						<img src="img/about-imfo-img.jpg" alt="Dental team">
					</div>
				</div>
			</div>
		</section>

		<section class="about-cta">
			<div class="container" data-aos="fade-up">
				<h3>Visit Truecare Dental Center Today</h3>
				<p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Adipisci velit, necessitatibus magnam consequatur iure fugiat quae ad a consequuntur, quaerat beatae eaque sunt laboriosam natus minima blanditiis earum quibusdam saepe!</p>
				<a href="contact.php" class="cta-btn">Contact Us</a>
			</div>
		</section>

		<div class="why-choose-wrapper section-entry">
			<div class="container">
				<div class="row">
					<div class="col-lg-6 col-md-6 col-sm-12" data-aos="fade-right">
						<div class="faq-left">
							<h5 class="highlight">Why Choose Us?</h5>
							<h2>Have Any Questions? <br> Feel Free To Ask.</h2>
							<hr class="divider">
							<p>
								Sed ut pers piciatis unde omnis iste natus error sit volu ptatem accus antium one
								dolor emque laudan tium, totam rem aperiam, eaque ipsa quae ab illo invetore off
								veritatis et quasi <a href="#">and visit our service page</a> architecto beatae vitae dicta suntpli.
								Nemoe ipsam volup and tate quia voluptas sit asper nature.
							</p>
							<div class="hm-btn-2">
								<a href="">Read More</a>
							</div>
						</div>
					</div>
					<div class="col-lg-6 col-md-6 col-sm-12" data-aos="fade-left">
						<!-- Right FAQ Accordion -->
						<div class="faq-right">
							<div class="accordion">

								<div class="accordion-item active">
									<button class="accordion-header">
										01. Signals For Customising Website ?
										<span class="icon">▲</span>
									</button>
									<div class="accordion-body">
										<p>
											We will give you a complete account of the system and expound is theen teachings of the
											great explorer of the truth the master builder of human happiness no because it is pleasure.
										</p>
									</div>
								</div>

								<div class="accordion-item">
									<button class="accordion-header">
										02. Information Architecture Easy ?
										<span class="icon">▼</span>
									</button>
									<div class="accordion-body">
										<p>
											Yes, we structure information in a way that is intuitive and user-friendly,
											ensuring visitors easily navigate through the site.
										</p>
									</div>
								</div>

								<div class="accordion-item">
									<button class="accordion-header">
										03. Guide To Attracting Clients ?
										<span class="icon">▼</span>
									</button>
									<div class="accordion-body">
										<p>
											Our team helps you with client acquisition strategies through well-designed websites,
											engaging content, and SEO-driven marketing.
										</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>


		<section class="why-choose-us" data-aos="fade-up">
			<h2>Why Choose Us</h2>

			<div class="why-grid">
				<div class="why-card">
					<div class="why-icon">💚</div>
					<h3>Compassionate Care</h3>
					<p>We treat every patient with empathy and understanding.</p>
				</div>

				<div class="why-card">
					<div class="why-icon">👩‍⚕️</div>
					<h3>Expert Team</h3>
					<p>Our certified dentists bring years of experience to the chair.</p>
				</div>

				<div class="why-card">
					<div class="why-icon">🦷</div>
					<h3>Modern Technology</h3>
					<p>We invest in the latest dental equipment for precise results.</p>
				</div>

				<div class="why-card">
					<div class="why-icon">⭐</div>
					<h3>Patient Satisfaction</h3>
					<p>Our reputation is built on the smiles of happy patients.</p>
				</div>
			</div>
		</section>



		<?php include_once(TEMPLATE_FRONT . DS . 'footer.php'); ?>
