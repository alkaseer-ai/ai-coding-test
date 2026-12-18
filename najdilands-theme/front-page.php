<?php
/**
 * Front page – corporate landing.
 *
 * @package najdilands
 */

get_header();

$img = array(
	'hero'    => 'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=1920&q=70',
	'about'   => 'https://images.unsplash.com/photo-1521017432531-fbd92d768814?auto=format&fit=crop&w=900&q=70',
	'events'  => 'https://images.unsplash.com/photo-1519671482749-fd09be7ccebf?auto=format&fit=crop&w=800&q=70',
	'coffee'  => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=800&q=70',
	'cafe'    => 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=800&q=70',
	'clean'   => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=800&q=70',
	'maint'   => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=800&q=70',
	'team'    => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=800&q=70',
);

$services = array(
	array( 'events', 'ضيافة الشركات والفعاليات والمؤتمرات', 'Corporate, Events & Conference Hospitality', 'خدمة ضيافة راقية تليق بضيوفكم في الاجتماعات والمؤتمرات والفعاليات الكبرى.', 'Refined hospitality for your guests at meetings, conferences and major events.', 'hosp' ),
	array( 'coffee', 'القهوة المختصة والضيافة العربية', 'Specialty Coffee & Arabic Hospitality', 'قهوة عربية أصيلة ومحامص مختصة مع تقديم تراثي يعكس كرم الضيافة النجدية.', 'Authentic Arabic coffee and specialty brews served in the spirit of Najdi generosity.', 'hosp' ),
	array( 'cafe', 'تشغيل وإدارة المقاهي والأكشاك داخل المنشآت', 'Café & Kiosk Operation Inside Facilities', 'إدارة وتشغيل متكاملة للمقاهي والأكشاك داخل المكاتب والمستشفيات والمرافق.', 'Full operation and management of cafés and kiosks within offices, hospitals and facilities.', 'hosp' ),
	array( 'clean', 'عقود النظافة الشاملة', 'Comprehensive Cleaning Contracts', 'نظافة احترافية للمكاتب والمباني التجارية والمنشآت الطبية وفق أعلى المعايير.', 'Professional cleaning for offices, commercial and medical buildings to the highest standards.', 'fm' ),
	array( 'maint', 'الصيانة الدورية والتشغيلية للمنشآت', 'Periodic & Operational Facility Maintenance', 'برامج صيانة وقائية وتشغيلية تضمن استمرارية العمل وكفاءة المرافق.', 'Preventive and operational maintenance programs ensuring continuity and facility efficiency.', 'fm' ),
	array( 'team', 'فرق عمل مدربة وإشراف مستمر', 'Trained Teams & Continuous Supervision', 'كوادر مؤهلة يشرف عليها مشرفون ميدانيون لضمان الجودة والالتزام.', 'Qualified crews with on-site supervisors ensuring quality and compliance.', 'fm' ),
);

$clients = array(
	array( '🏛️', 'الجهات الحكومية', 'Government Entities', 'شراكات موثوقة تلتزم بالأنظمة والمعايير الرسمية.', 'Trusted partnerships aligned with official regulations and standards.' ),
	array( '🏥', 'المستشفيات والمراكز الطبية', 'Hospitals & Medical Centers', 'نظافة وتشغيل بمعايير صحية صارمة.', 'Cleaning and operations meeting strict healthcare standards.' ),
	array( '🏢', 'الشركات الكبرى', 'Large Corporations', 'حلول تشغيل متكاملة تدعم بيئة العمل.', 'Integrated operational solutions supporting your workplace.' ),
	array( '🎪', 'الفعاليات والمؤتمرات', 'Events & Conferences', 'ضيافة منظمة تعكس هوية فعاليتكم.', 'Well-organized hospitality that reflects your event identity.' ),
);
?>

<!-- Hero -->
<section class="hero" id="home" style="--hero-img:url('<?php echo esc_url( $img['hero'] ); ?>')">
	<div class="container hero-content reveal">
		<span class="eyebrow"><?php najdi_e( 'ديار الكرم النجدية', 'Najdi Lands' ); ?></span>
		<h1><?php najdi_e( 'ضيافة نجدية فاخرة وخدمات متكاملة للشركات والمنشآت', 'Luxury Najdi Hospitality & Integrated Services for Companies and Facilities' ); ?></h1>
		<p class="lead"><?php najdi_e( 'نرحب بكم في نجدي لاندز، شريككم الموثوق في الرياض للضيافة والنظافة وصيانة المنشآت بأعلى معايير الجودة.', 'Welcome to Najdi Lands, your trusted Riyadh partner for hospitality, cleaning and facility maintenance at the highest standards.' ); ?></p>
		<div class="hero-cta">
			<a class="btn btn-copper" href="#contact"><?php najdi_e( 'اطلب عرض سعر', 'Request a Quote' ); ?></a>
			<a class="btn btn-outline-light" href="#services"><?php najdi_e( 'استكشف خدماتنا', 'Explore Services' ); ?></a>
		</div>
	</div>
</section>

<!-- About -->
<section class="section" id="about">
	<div class="container about-grid">
		<div class="about-media reveal">
			<img src="<?php echo esc_url( $img['about'] ); ?>" alt="" loading="lazy" width="900" height="600">
			<div class="badge-box"><strong>+</strong><span><?php najdi_e( 'التميز التشغيلي', 'Operational Excellence' ); ?></span></div>
		</div>
		<div class="reveal">
			<span class="eyebrow dark"><?php najdi_e( 'من نحن', 'About Us' ); ?></span>
			<h2><?php najdi_e( 'شركة سعودية في قلب الرياض، تجسّد أصالة الضيافة', 'A Saudi company in the heart of Riyadh, embodying authentic hospitality' ); ?></h2>
			<p><?php najdi_e( 'ديار الكرم النجدية شركة رائدة مقرها الرياض، تجمع بين قيم الضيافة السعودية الأصيلة والإدارة التشغيلية الحديثة لتقدم خدمات ضيافة ونظافة وصيانة تلبي تطلعات كبرى المنشآت.', 'Najdi Lands is a leading Riyadh-based company combining authentic Saudi hospitality values with modern operational management, delivering hospitality, cleaning and maintenance services that meet the expectations of leading organizations.' ); ?></p>
			<ul class="check-list">
				<li><?php najdi_e( 'قيم الضيافة السعودية والكرم النجدي', 'Saudi hospitality values and Najdi generosity' ); ?></li>
				<li><?php najdi_e( 'تميز تشغيلي والتزام بالمواعيد', 'Operational excellence and punctuality' ); ?></li>
				<li><?php najdi_e( 'موثوقية عالية وفرق مدربة', 'High reliability with trained teams' ); ?></li>
				<li><?php najdi_e( 'معايير مؤسسية عالية في كل عقد', 'High corporate standards in every contract' ); ?></li>
			</ul>
		</div>
	</div>
</section>

<!-- Services -->
<section class="section section-alt" id="services">
	<div class="container">
		<div class="section-head reveal">
			<span class="eyebrow dark"><?php najdi_e( 'خدماتنا', 'Our Services' ); ?></span>
			<h2><?php najdi_e( 'ركيزتان لخدمة منشآتكم', 'Two pillars serving your organization' ); ?></h2>
		</div>

		<?php
		$pillars = array(
			'hosp' => array( 'خدمات الضيافة', 'Hospitality Services' ),
			'fm'   => array( 'النظافة والصيانة', 'Cleaning & Facility Maintenance' ),
		);
		foreach ( $pillars as $key => $title ) :
			?>
			<h3 class="pillar reveal"><?php najdi_e( $title[0], $title[1] ); ?></h3>
			<div class="grid grid-3">
				<?php foreach ( $services as $s ) : if ( $s[5] !== $key ) { continue; } ?>
					<article class="card service-card reveal">
						<div class="card-media"><img src="<?php echo esc_url( $img[ $s[0] ] ); ?>" alt="" loading="lazy" width="800" height="520"></div>
						<div class="card-body">
							<h4 class="card-title"><?php najdi_e( $s[1], $s[2] ); ?></h4>
							<p><?php najdi_e( $s[3], $s[4] ); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<!-- Clients -->
<section class="section" id="clients">
	<div class="container">
		<div class="section-head reveal">
			<span class="eyebrow dark"><?php najdi_e( 'عملاؤنا المستهدفون', 'Target Clients' ); ?></span>
			<h2><?php najdi_e( 'لماذا تختار نجدي لاندز؟', 'Why choose Najdi Lands?' ); ?></h2>
			<p><?php najdi_e( 'نخدم قطاعات متنوعة بحلول مرنة وجودة ثابتة.', 'We serve diverse sectors with flexible solutions and consistent quality.' ); ?></p>
		</div>
		<div class="grid grid-4">
			<?php foreach ( $clients as $c ) : ?>
				<div class="card client-card reveal">
					<div class="icon" aria-hidden="true"><?php echo esc_html( $c[0] ); ?></div>
					<h3><?php najdi_e( $c[1], $c[2] ); ?></h3>
					<p><?php najdi_e( $c[3], $c[4] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- CTA banner -->
<section class="cta-banner" id="contact">
	<div class="container cta-inner reveal">
		<div>
			<h2><?php najdi_e( 'لنبنِ شراكة ناجحة معاً', 'Let’s build a successful partnership' ); ?></h2>
			<p><?php najdi_e( 'تواصلوا معنا اليوم للحصول على عرض مخصص يناسب احتياجات منشأتكم.', 'Contact us today for a tailored proposal that fits your organization’s needs.' ); ?></p>
		</div>
		<a class="btn btn-dark" href="mailto:info@najdilands.sa"><?php najdi_e( 'اطلب عرض سعر', 'Request a Quote' ); ?></a>
	</div>
</section>

<section class="section">
	<div class="container grid grid-3 contact-cards">
		<div class="card contact-card reveal">
			<h3><?php najdi_e( 'العنوان', 'Address' ); ?></h3>
			<p><?php najdi_e( 'الرياض، المملكة العربية السعودية', 'Riyadh, Saudi Arabia' ); ?></p>
		</div>
		<div class="card contact-card reveal">
			<h3><?php najdi_e( 'الهاتف', 'Phone' ); ?></h3>
			<p><a href="tel:+966000000000" dir="ltr">+966 00 000 0000</a></p>
		</div>
		<div class="card contact-card reveal">
			<h3><?php najdi_e( 'البريد الإلكتروني', 'Email' ); ?></h3>
			<p><a href="mailto:info@najdilands.sa">info@najdilands.sa</a></p>
		</div>
	</div>
</section>

<?php
get_footer();
