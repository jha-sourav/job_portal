<?php
require_once('include/admin-header.php');
require_once('../constant.php');
if ($_SESSION['user']['role'] != 'hr' && $_SESSION['user']['role'] != 'external') {
  $_SESSION['response'] = ['status' => 'error', 'message' => 'Access denied'];
  header('Location: ' . BASE_URL . 'admin/');
  exit();
}
?>

<div class="page-heading">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="header-text">
          <h2>External Job</h2>
          <div class="div-dec"></div>
          <p>Post Job only for External Users.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="container mt-4 mb-4">
  <div class="row register-form-container">
    <div class="col-lg-6 offset-lg-3">
      <div class="section-heading">
        <h6>External Job Form</h6>
        <h4>Fill form to post job</h4>
      </div>
    </div>
    <div class="col-lg-10 offset-lg-1">
      <form id="add_job" action="" method="post" class="contact">
        <div class="row">
          <div class="col-lg-6">
            <div class="form-floating mb-3">
              <input type="text" class="form-control" name="title" id="title" placeholder="Title..." required>
              <label for="title">Title</label>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="form-floating mb-3">
              <input type="number" class="form-control" name="vacancy" id="vacancy" placeholder="Vacancy..." required>
              <label for="vacancy">Vacancy</label>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="form-floating mb-3">
              <textarea class="form-control" placeholder="Description..." id="description" name="description" required></textarea>
              <label for="description">Description</label>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="input-group mb-3">
              <span class="input-group-text" style="margin-bottom: 30px;">$</span>
              <input type="text" class="form-control" id="salary" name="salary" placeholder="Salary Amount" required>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="form-floating mb-3">
              <input type="text" class="form-control" name="location" id="location" placeholder="Location..." required>
              <label for="location">Location</label>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="form-group">
              <label for="experience">Experience</label>
              <select class="form-control" id="experience" name="experience" required>
                <?php if (defined('EXPERIENCE_LEVELS')):
                  foreach (EXPERIENCE_LEVELS as $key => $value): ?>
                    <option value="<?= $key ?>"><?= $value ?></option>
                <?php endforeach;
                endif;
                ?>
              </select>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="form-group">
              <label for="skills_required">Skills Required</label>
              <select multiple class="form-control" id="skills_required" name="skills_required[]" required>
                <?php if (defined('SKILLS_REQUIRED')):
                  foreach (SKILLS_REQUIRED as $key => $value): ?>
                    <option value="<?= $key ?>"><?= $value ?></option>
                <?php endforeach;
                endif;
                ?>
              </select>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="radio-wrapper d-flex gap-5 align-items-center">
              <label>Shift:</label>
              <div class="form-check form-check-inline d-flex gap-1 align-items-center">
                <input class="form-check-input radio-input" type="radio" name="shift" id="day" value="day" checked required>
                <label class="form-check-label" for="day">Day</label>
              </div>
              <div class="form-check form-check-inline d-flex gap-1 align-items-center">
                <input class="form-check-input radio-input" type="radio" name="shift" id="night" value="night" required>
                <label class="form-check-label" for="night">Night</label>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="radio-wrapper d-flex gap-5 align-items-center">
              <label>Employement Type:</label>
              <?php if (defined('EMPLOYEMENT_TYPE')):
                foreach (EMPLOYEMENT_TYPE as $key => $value): ?>
                  <div class="form-check form-check-inline d-flex gap-1 align-items-center">
                    <input class="form-check-input radio-input" type="radio" name="employement_type" id="<?= $key; ?>" value="<?= $key; ?>" <?php echo ($key == 'full_time') ? 'checked' : ''; ?> required>
                    <label class="form-check-label" for="<?= $key; ?>"><?= $value; ?></label>
                  </div>
              <?php endforeach;
              endif;
              ?>
            </div>
          </div>
          <div class="col-lg-12 d-flex justify-content-center mt-3">
            <fieldset>
              <input type="hidden" name="candidate_type" value="external">
              <button type="submit" id="register-submit" class="orange-button">Submit</button>
            </fieldset>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<?php
require_once('include/admin-footer.php');
?>