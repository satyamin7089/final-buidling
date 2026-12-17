<?php
/**
 * Homepage partner, certification and team placeholders.
 * Replace the names, logo files and LinkedIn URLs below with approved details.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

$build4u_partners = array( 'Technology', 'Cloud', 'CRM', 'Digital', 'Growth', 'Solutions' );
$build4u_certifications = array( 'Quality', 'Security', 'Web', 'CRM', 'Marketing', 'Innovation' );
$build4u_team = array(
	array( 'name' => 'Aarav Sharma', 'role' => 'Founder & Strategy', 'image' => 'member-01.webp', 'linkedin' => 'https://www.linkedin.com/' ),
	array( 'name' => 'Priya Verma', 'role' => 'CRM & Integrations Lead', 'image' => 'member-02.webp', 'linkedin' => 'https://www.linkedin.com/' ),
	array( 'name' => 'Rohan Mehta', 'role' => 'Web Development Lead', 'image' => 'member-03.webp', 'linkedin' => 'https://www.linkedin.com/' ),
	array( 'name' => 'Ananya Singh', 'role' => 'SEO & Growth Lead', 'image' => 'member-04.webp', 'linkedin' => 'https://www.linkedin.com/' ),
	array( 'name' => 'Kabir Patel', 'role' => 'Design & Experience Lead', 'image' => 'member-05.webp', 'linkedin' => 'https://www.linkedin.com/' ),
	array( 'name' => 'Ishita Rao', 'role' => 'Client Success Lead', 'image' => 'member-06.webp', 'linkedin' => 'https://www.linkedin.com/' ),
);
$build4u_logo = build4u_theme_asset_url( 'assets/brand/logo.png' );
?>
<section id="partners" class="section b4u-trust-section b4u-partners" aria-labelledby="partners-title" data-home-section="partners">
  <div class="container">
    <div class="b4u-trust-heading">
      <div><span class="b4u-trust-kicker"><i aria-hidden="true"></i> Better, together</span><h2 class="h2" id="partners-title">Trusted Partners</h2><p>Good work grows through the right connections.</p></div>
     
    </div>
    <ul class="b4u-logo-grid" aria-label="Partner logo placeholders">
      <?php foreach ( $build4u_partners as $build4u_index => $build4u_label ) : ?>
        <li class="b4u-logo-card" data-placeholder="partner"><span class="b4u-logo-frame"><img src="<?php echo esc_url( $build4u_logo ); ?>" width="253" height="60" alt="Build4U logo placeholder" loading="lazy" decoding="async"></span><h3><?php echo esc_html( $build4u_label ); ?></h3><span class="b4u-logo-index" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $build4u_index + 1 ) ); ?></span></li>
      <?php endforeach; ?>
    </ul>
    
  </div>
</section>

<section id="certifications" class="section b4u-trust-section b4u-certifications" aria-labelledby="certifications-title" data-home-section="certifications">
  <div class="container">
    <div class="b4u-trust-heading">
      <div><span class="b4u-trust-kicker"><i aria-hidden="true"></i> Standards that matter</span><h2 class="h2" id="certifications-title">Certified</h2><p>A place for verified credentials and recognized standards.</p></div>
     
    </div>
    <ul class="b4u-logo-grid" aria-label="Certification logo placeholders">
      <?php foreach ( $build4u_certifications as $build4u_index => $build4u_label ) : ?>
        <li class="b4u-logo-card" data-placeholder="certification"><span class="b4u-logo-frame"><img src="<?php echo esc_url( $build4u_logo ); ?>" width="253" height="60" alt="Build4U logo placeholder" loading="lazy" decoding="async"></span><h3><?php echo esc_html( $build4u_label ); ?></h3><span class="b4u-logo-index" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $build4u_index + 1 ) ); ?></span></li>
      <?php endforeach; ?>
    </ul>
   
  </div>
</section>


