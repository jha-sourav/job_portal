<?php
require_once('include/header.php');
?>

<div class="page-heading">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="header-text">
          <h2>Login / Register</h2>
          <div class="div-dec"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ***** Main Banner Area End ***** -->

<section class="contact-us-form">
  <div class="container">
    <div class="row login-form-container">
      <div class="col-lg-6 offset-lg-3">
        <div class="section-heading">
          <h6>Login</h6>
          <h4>Welcome back!</h4>
        </div>
      </div>
      <div class="col-lg-10 offset-lg-1">
        <form id="login_form" action="" method="post" class="contact">
          <div class="row">
            <div class="col-lg-6">
              <fieldset>
                <input type="text" name="email" id="user_email" pattern="[^ @]*@[^ @]*" placeholder="Your E-mail..." required="">
              </fieldset>
            </div>
            <div class="col-lg-6">
              <fieldset>
                <input type="password" name="password" id="pass" placeholder="Password..." autocomplete="on">
              </fieldset>
            </div>
            <div class="col-lg-12 d-flex justify-content-center mt-3">
              <fieldset>
                <button type="submit" id="login-submit" class="orange-button">Submit</button>
              </fieldset>
            </div>
          </div>
        </form>
      </div>
    </div>

  </div>
</section>


<?php
require_once('include/footer.php');
?>