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
          <p>As Internal User</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ***** Main Banner Area End ***** -->

<section class="contact-us-form">
  <div class="container">
    <div class="row">
      <div class="col-lg-6 offset-lg-3">

        <!-- Nav tabs -->
        <ul class="nav nav-tabs" id="authTab" role="tablist">
          <li class="nav-item">
            <a class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" role="tab" aria-controls="login" aria-selected="true">Login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register" role="tab" aria-controls="register" aria-selected="false">Register</a>
          </li>
        </ul>
      </div>

    </div>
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
                <input type="hidden" name="role" id="login_role" value="internal">
                <button type="submit" id="login-submit" class="orange-button">Submit</button>
              </fieldset>
            </div>
          </div>
        </form>
      </div>
    </div>
    <div class="row register-form-container" style="display: none;">
      <div class="col-lg-6 offset-lg-3">
        <div class="section-heading">
          <h6>Register</h6>
          <h4>Create a new account to get started</h4>
        </div>
      </div>
      <div class="col-lg-10 offset-lg-1">
        <form id="register_form" action="" method="post" class="contact">
          <div class="row">
            <div class="col-lg-6">
              <fieldset>
                <input type="text" name="firstname" id="firstname" placeholder="First Name..." autocomplete="on" required>
              </fieldset>
            </div>
            <div class="col-lg-6">
              <fieldset>
                <input type="text" name="lastname" id="lastname" placeholder="Last Name..." autocomplete="on" required>
              </fieldset>
            </div>
            <div class="col-lg-6">
              <fieldset>
                <input type="phone" name="phone" id="phone" placeholder="Your Phone..." autocomplete="on" required>
              </fieldset>
            </div>
            <div class="col-lg-6">
              <fieldset>
                <input type="text" name="email" id="email" pattern="[^ @]*@[^ @]*" placeholder="Your E-mail..." required="">
              </fieldset>
            </div>
            <div class="col-lg-6">
              <fieldset>
                <input type="password" name="password" id="password" placeholder="Password..." autocomplete="on">
              </fieldset>
            </div>
            <div class="col-lg-6">
              <fieldset>
                <input type="password" name="confpassword" id="confpassword" placeholder="Confirm Password..." autocomplete="on">
              </fieldset>
            </div>
            <div class="col-lg-12 d-flex justify-content-center mt-3">
              <fieldset>
                <input type="hidden" name="role" id="role" value="internal">
                <button type="submit" id="register-submit" class="orange-button">Submit</button>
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