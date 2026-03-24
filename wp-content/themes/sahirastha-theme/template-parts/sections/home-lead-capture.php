<section class="section">
  <div class="container grid cards-2">
    <div class="card">
      <h2>Speak with Janani</h2>
      <p>Get practical guidance for new insurance decisions and existing LIC support needs.</p>
      <a class="btn btn-primary" href="<?php echo esc_url(sr_whatsapp_link()); ?>">WhatsApp Me</a>
    </div>
    <div class="card">
      <h2>Premium & Service Reminder Signup</h2>
      <form class="sr-form" method="post" action="#">
        <input type="text" name="name" placeholder="Name" required>
        <input type="tel" name="phone" placeholder="Phone" required>
        <input type="email" name="email" placeholder="Email">
        <select name="type"><option>New Insurance Guidance</option><option>Existing LIC Support</option><option>Claim Guidance</option></select>
        <button class="btn btn-secondary" type="submit">Sign Up</button>
      </form>
      <p><em>Placeholder note: connect this signup form to CRM/email automation later.</em></p>
    </div>
  </div>
</section>
