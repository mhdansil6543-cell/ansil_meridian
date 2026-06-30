<?php get_header(); ?>
<?php
$sent = false;
$errors = array();
$contact_name = '';
$contact_email = '';
$contact_company = '';
$contact_budget = '';
$contact_message = '';

if ( $_SERVER['REQUEST_METHOD'] === 'POST' && isset( $_POST['meridian_contact_nonce'] ) && wp_verify_nonce( $_POST['meridian_contact_nonce'], 'meridian_contact' ) ) {
    $contact_name = sanitize_text_field( $_POST['contact_name'] ?? '' );
    $contact_email = sanitize_email( $_POST['contact_email'] ?? '' );
    $contact_company = sanitize_text_field( $_POST['contact_company'] ?? '' );
    $contact_budget = sanitize_text_field( $_POST['contact_budget'] ?? '' );
    $contact_message = sanitize_textarea_field( $_POST['contact_message'] ?? '' );

    if ( empty( $contact_name ) ) {
        $errors['contact_name'] = 'Enter your name.';
    }
    if ( empty( $contact_email ) || ! is_email( $contact_email ) ) {
        $errors['contact_email'] = 'Enter a valid email address.';
    }
    if ( empty( $contact_message ) ) {
        $errors['contact_message'] = 'Tell us a little about your project.';
    }

    if ( empty( $errors ) ) {
        $to = get_option( 'admin_email' );
        $subject = 'TFD-02 New enquiry from ' . $contact_name;
        $body  = "Name: {$contact_name}\n";
        $body .= "Email: {$contact_email}\n";
        $body .= "Company: {$contact_company}\n";
        $body .= "Budget: {$contact_budget}\n\n";
        $body .= "Message:\n{$contact_message}\n";
        $headers = array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $contact_email );
        wp_mail( $to, $subject, $body, $headers );
        $sent = true;
    }
}
?>
<main class="container page page-contact">
  <section class="page-hero page-hero--contact animate">
    <div class="contact-hero-copy">
      <span class="eyebrow">GET IN TOUCH</span>
      <h1>Let's build something good.</h1>
      <p>Tell us a little about your project and we'll be back within two working days.</p>
      <div class="contact-summary">
        <div>
          <span class="contact-label">EMAIL</span>
          <p>hello@meridian.studio</p>
        </div>
        <div>
          <span class="contact-label">STUDIO</span>
          <p>14 Calder Lane, Bristol</p>
        </div>
      </div>
    </div>

    <div class="contact-form-card animate">
      <?php if ( $sent ) : ?>
        <div class="contact-success">
          <h2>Thanks for your message.</h2>
          <p>We’ll be back in touch very soon.</p>
        </div>
      <?php else : ?>
        <form class="contact-form" method="post" action="<?php echo esc_url( get_permalink() ); ?>" novalidate>
          <?php wp_nonce_field( 'meridian_contact', 'meridian_contact_nonce' ); ?>
          <div class="contact-grid">
            <div class="contact-row">
              <label for="contact_name">Name *</label>
              <input id="contact_name" name="contact_name" type="text" value="<?php echo esc_attr( $contact_name ); ?>" required>
              <?php if ( ! empty( $errors['contact_name'] ) ) : ?>
                <span class="field-error"><?php echo esc_html( $errors['contact_name'] ); ?></span>
              <?php endif; ?>
            </div>
            <div class="contact-row">
              <label for="contact_email">Email *</label>
              <input id="contact_email" name="contact_email" type="email" value="<?php echo esc_attr( $contact_email ); ?>" required>
              <?php if ( ! empty( $errors['contact_email'] ) ) : ?>
                <span class="field-error"><?php echo esc_html( $errors['contact_email'] ); ?></span>
              <?php endif; ?>
            </div>
          </div>
          <div class="contact-row">
            <label for="contact_company">Company</label>
            <input id="contact_company" name="contact_company" type="text" value="<?php echo esc_attr( $contact_company ); ?>">
          </div>
          <div class="contact-row">
            <label for="contact_budget">Project budget</label>
            <select id="contact_budget" name="contact_budget">
              <option value="">Select a range</option>
              <option value="£10k–£25k" <?php selected( $contact_budget, '£10k–£25k' ); ?>>£10k–£25k</option>
              <option value="£25k–£50k" <?php selected( $contact_budget, '£25k–£50k' ); ?>>£25k–£50k</option>
              <option value="£50k+" <?php selected( $contact_budget, '£50k+' ); ?>>£50k+</option>
            </select>
          </div>
          <div class="contact-row contact-row--full">
            <label for="contact_message">Message *</label>
            <textarea id="contact_message" name="contact_message" rows="5" required><?php echo esc_textarea( $contact_message ); ?></textarea>
            <?php if ( ! empty( $errors['contact_message'] ) ) : ?>
              <span class="field-error"><?php echo esc_html( $errors['contact_message'] ); ?></span>
            <?php endif; ?>
          </div>
          <div class="contact-form-footer">
            <p class="form-note">* required — inline validation on blur & submit</p>
            <button class="btn btn-primary btn-wide" type="submit">Send enquiry →</button>
          </div>
        </form>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php get_footer(); ?>
