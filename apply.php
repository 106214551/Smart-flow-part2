<?php
session_start();
$errors = isset($_SESSION["eoi_errors"]) ? $_SESSION["eoi_errors"] : [];
$old = isset($_SESSION["eoi_old"]) ? $_SESSION["eoi_old"] : [];
unset($_SESSION["eoi_errors"], $_SESSION["eoi_old"]);

$old_skills = (isset($old["skills"]) && is_array($old["skills"])) ? $old["skills"] : [];

function old($key) {
    global $old;
    return (isset($old[$key]) && is_string($old[$key])) ? htmlspecialchars($old[$key], ENT_QUOTES, "UTF-8") : "";
}
function err($key) {
    global $errors;
    return isset ($errors[$key]) ? '<span class="field-error">' . htmlspecialchars($errors[$key], ENT_QUOTES, "UTF-8") . '</span>' : "";
}

$page_title = "Apply";
$page_desc  = "Apply for a role at Smart-flow using our accessible online application form.";
$current    = "apply";
$page_css   = "apply";
$extra_head = <<<HTML
    <style>
        .application-form .eyebrow { color: #087f88; }
        .application-form .form-help { line-height: 1.5; }
        .form-note { font-style: italic; text-align: left; margin-bottom: 16px; }
        .field-error { color: #b3261e; font-size: 0.9rem; display: block }
        .error-summary { border: 2px solid #b3261e; padding: 12px; margin-bottom: 16px; }
    </style>
HTML;
include "header.inc";
?>

    <main class="container page-main" id="main-content">

        <!-- Page hero / introduction -->
        <section class="page-hero" aria-labelledby="apply-title">
            <p class="eyebrow">TAKE THE NEXT STEP</p>
            <h1 id="apply-title">Your future starts <span>here.</span></h1>
            <p>Tell us a little about yourself and the role you’re interested in. Fields marked with an asterisk are
                required.</p>
        </section>

        <section class="content-section" aria-labelledby="form-title">
            <p class="eyebrow">APPLICATION FORM</p>
            <h2 id="form-title">Let’s get to know you</h2>
            <p class="form-help" style="margin-bottom: 1rem;">Please use accurate contact details. Your information will
                be used for recruitment purposes.</p>
            <p class="form-note">Fields marked with an <span style="color: #b3261e; font-weight: bold;">asterisk
                    (*)</span> are required.</p>
            <?php if (!empty($errors)) { ?>
                <div class="error-summary" role="alert">
                    <p><strong>Please fix the following:</strong></p>
                    <ul>
                        <?php foreach ($errors as $error) { ?>
                            <li><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>
            <!-- Job application form -->
            <form class="application-form" action="process_eoi.php" method="post" novalidate>
                <!-- Job reference and applicant name -->
                <div class="form-field">
                    <label for="jobref">Job Reference Number <span class="required-star">*</span></label>
                    <input type="text" id="jobref" name="jobref" placeholder="e.g. AB123" value="<?php echo old('jobref'); ?>">
                    <?php echo err('jobref'); ?>
                </div>

                <div class="form-field">
                    <label for="firstname">First Name <span class="required-star">*</span></label>
                    <input type="text" id="firstname" name="firstname" placeholder="e.g. John" value="<?php echo old('firstname'); ?>">
                    <?php echo err('firstname'); ?>
                </div>

                <div class="form-field">
                    <label for="lastname">Last Name <span class="required-star">*</span></label>
                    <input type="text" id="lastname" name="lastname" placeholder="e.g. Smith" value="<?php echo old('lastname'); ?>">
                    <?php echo err('lastname'); ?>
                </div>

                <!-- Date of birth and gender -->
                <div class="form-field">
                    <label for="DOB">Date of Birth (dd/mm/yyyy) <span class="required-star">*</span></label>
                    <input type="text" id="DOB" name="DOB" placeholder="dd/mm/yyyy" inputmode="numeric" value="<?php echo old('DOB'); ?>">
                    <?php echo err('DOB'); ?>
                </div>

                <fieldset class="form-field full-width">
                    <legend>Gender <span class="required-star">*</span></legend>
                    <div class="radio-group">
                        <div class="checkbox-item">
                            <input type="radio" id="male" name="gender" <?php echo old('gender') === 'male' ? 'checked' : ''; ?> value="male">
                            <label for="male">Male</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="radio" id="female" name="gender" <?php echo old('gender') === 'female' ? 'checked' : ''; ?> value="female">
                            <label for="female">Female</label>
                        </div>
                    </div>
                    <?php echo err('gender'); ?>
                </fieldset>

                <!-- Address details -->
                <div class="form-field">
                    <label for="street">Street Address <span class="required-star">*</span></label>
                    <input type="text" id="street" name="street" placeholder="e.g. 123 Main Street" value="<?php echo old('street'); ?>">
                    <?php echo err('street'); ?>
                </div>

                <div class="form-field">
                    <label for="suburb">Suburb/Town <span class="required-star">*</span></label>
                    <input type="text" id="suburb" name="suburb" placeholder="e.g. Melbourne" value="<?php echo old('suburb'); ?>">
                    <?php echo err('suburb'); ?>
                </div>

                <div class="form-field">
                    <label for="state">State <span class="required-star">*</span></label>
                    <select id="state" name="state">
                        <option value="" disabled <?php echo old('state') === '' ? 'selected' : ''; ?>>Select a state</option>
                        <option value="VIC" <?php echo old('state') === 'VIC' ? 'selected' : ''; ?>>VIC</option>
                        <option value="NSW" <?php echo old('state') === 'NSW' ? 'selected' : ''; ?>>NSW</option>
                        <option value="QLD" <?php echo old('state') === 'QLD' ? 'selected' : ''; ?>>QLD</option>
                        <option value="NT" <?php echo old('state') === 'NT' ? 'selected' : ''; ?>>NT</option>
                        <option value="WA" <?php echo old('state') === 'WA' ? 'selected' : ''; ?>>WA</option>
                        <option value="SA" <?php echo old('state') === 'SA' ? 'selected' : ''; ?>>SA</option>
                        <option value="TAS" <?php echo old('state') === 'TAS' ? 'selected' : ''; ?>>TAS</option>
                        <option value="ACT" <?php echo old('state') === 'ACT' ? 'selected' : ''; ?>>ACT</option>
                    </select>
                    <?php echo err('state'); ?>
                </div>

                <div class="form-field">
                    <label for="postcode">Postcode <span class="required-star">*</span></label>
                    <input type="text" id="postcode" name="postcode" placeholder="e.g. 3000" value="<?php echo old('postcode'); ?>">
                    <?php echo err('postcode'); ?>
                </div>

                <!-- Contact details -->
                <div class="form-field">
                    <label for="email">Email <span class="required-star">*</span></label>
                    <input type="email" id="email" name="email" placeholder="e.g. name@example.com" value="<?php echo old('email'); ?>">
                    <?php echo err('email'); ?>
                </div>

                <div class="form-field">
                    <label for="phone">Phone Number <span class="required-star">*</span></label>
                    <input type="tel" id="phone" name="phone" placeholder="e.g. 0412345678" value="<?php echo old('phone'); ?>">
                    <?php echo err('phone'); ?>
                </div>

                <!-- Skills -->
                <fieldset class="form-field full-width">
                    <legend>Skills</legend>
                    <div class="checkbox-group">
                        <div class="checkbox-item">
                            <input type="checkbox" id="skill-gitv" name="skills[]" value="Git & Version Control" <?php echo in_array('Git & Version Control', $old_skills, true) ? 'checked' : ''; ?>>
                            <label for="skill-gitv">Git & Version Control</label>
                        </div>

                        <div class="checkbox-item">
                            <input type="checkbox" id="skill-F/D" name="skills[]" value="Figma/Design Tools" <?php echo in_array('Figma/Design Tools', $old_skills, true) ? 'checked' : ''; ?>>
                            <label for="skill-F/D">Figma/Design Tools</label>
                        </div>

                        <div class="checkbox-item">
                            <input type="checkbox" id="skill-dataviz" name="skills[]" value="Data Visualisation" <?php echo in_array('Data Visualisation', $old_skills, true) ? 'checked' : ''; ?>>
                            <label for="skill-dataviz">Data Visualisation & Dashboards</label>
                        </div>

                        <div class="checkbox-item">
                            <input type="checkbox" id="skill-webdev" name="skills[]" value="Web Development" <?php echo in_array('Web Development', $old_skills, true) ? 'checked' : ''; ?>>
                            <label for="skill-webdev">Web Development (HTML/CSS/JS)</label>
                        </div>

                        <div class="checkbox-item">
                            <input type="checkbox" id="skill-transport" name="skills[]" value="Transport Planning" <?php echo in_array('Transport Planning', $old_skills, true) ? 'checked' : ''; ?>>
                            <label for="skill-transport">Transport & Mobility Planning</label>
                        </div>

                        <div class="checkbox-item">
                            <input type="checkbox" id="skill-energy" name="skills[]" value="Energy Systems" <?php echo in_array('Energy Systems', $old_skills, true) ? 'checked' : ''; ?>>
                            <label for="skill-energy">Energy Monitoring Systems</label>
                        </div>

                        <div class="checkbox-item">
                            <input type="checkbox" id="skill-stakeholder" name="skills[]" value="Stakeholder Engagement" <?php echo in_array('Stakeholder Engagement', $old_skills, true) ? 'checked' : ''; ?>>
                            <label for="skill-stakeholder">Council/Stakeholder Engagement</label>
                        </div>

                        <div class="checkbox-item">
                            <input type="checkbox" id="skill-Acc" name="skills[]" value="Web Accessibility (WCAG)" <?php echo in_array('Web Accessibility (WCAG)', $old_skills, true) ? 'checked' : ''; ?>>
                            <label for="skill-Acc">Web Accessibility (WCAG)</label>
                        </div>
                    </div>
                    <?php echo err('skills'); ?>
                </fieldset>

                <!-- Other skills text area -->
                <div class="form-field full-width">
                    <label for="otherskills">Other Skills</label>
                    <textarea id="otherskills" name="otherskills" rows="4" cols="50"
                    placeholder="e.g. Project coordination, public speaking, data analysis software (SPSS, Tableau)"><?php echo old('otherskills'); ?></textarea>
                    <?php echo err('otherskills'); ?>
                </div>
                <!-- Submit button -->
                <div class="form-field full-width">
                    <button class="button button-primary full-width" type="submit">Submit application →</button>
                </div>
            </form>
        </section>
    </main>
<?php include "footer.inc"; ?>