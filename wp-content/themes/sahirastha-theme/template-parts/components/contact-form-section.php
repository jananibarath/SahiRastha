<section class="section">
  <div class="container">
    <h2>Contact Janani</h2>
    <p>Bangalore-based, supporting clients across India.</p>
    <form class="sr-form" method="post" action="#">
      <input type="text" name="name" placeholder="Name" required>
      <input type="tel" name="phone" placeholder="Phone" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="text" name="city" placeholder="City">
      <select name="help_type">
        <option>New Insurance Guidance</option>
        <option>Existing LIC Support</option>
        <option>Claim Guidance</option>
        <option>Nominee / Address Update</option>
        <option>Lost Document / Duplicate Copy Guidance</option>
        <option>Other</option>
      </select>
      <textarea name="message" rows="5" placeholder="Message"></textarea>
      <button class="btn btn-primary" type="submit">Send</button>
    </form>
    <p><em>Configuration note: connect this form with a WordPress form plugin or SMTP-enabled handler to send submissions to <?php echo esc_html(get_theme_mod('sr_email', 'janani.barath@gmail.com')); ?>.</em></p>
  </div>
</section>
