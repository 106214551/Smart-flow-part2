<?php

// Page settings used by header.inc
$page_title = "Careers";
$page_desc  = "Explore current Smart-flow careers in smart transport platforms and energy monitoring, including role details, salary, responsibilities and requirements.";
$current    = "jobs";
$page_css   = "jobs";
$extra_head = '<style>
    /* Page-specific CSS for jobs.php */
    .job-reference-code { color: #087f88; font-weight: 800; letter-spacing: .08em; }
    .job-search { display: flex; flex-wrap: wrap; gap: .6rem; align-items: center; margin: 1rem 0 1.5rem; }
    .job-search label { font-weight: 700; }
    .job-search input { flex: 1 1 14rem; padding: .6rem .9rem; border: 2px solid #087f88; border-radius: 999px; font: inherit; }
</style>';


// jobs.php — Smart-flow job listings, rendered dynamically from the jobs table
require_once("settings.php");

// Make text safe to print inside HTML (stops injected markup breaking the page)
function h($text) {
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

// Turn a one-item-per-line text field into <li> elements
function list_items($text) {
    foreach (preg_split('/\R/', trim($text)) as $item) {
        echo "<li>" . h($item) . "</li>\n";
    }
}

// Connect to the database
$conn = @mysqli_connect($host, $user, $pwd, $sql_db);
if (!$conn) {
    die("<p>Unable to connect to the database. Please try again later.</p>");
}


// Total number of jobs (for the intro sentence)
$totalRow  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM jobs"));
$totalJobs = $totalRow[0];

// Search term from the search box, if any (GET so the results can be bookmarked)
$search = isset($_GET["q"]) ? trim($_GET["q"]) : "";

if ($search !== "") {
    // Prepared statement: the user's text is bound as data, never pasted into the SQL
    $query = "SELECT * FROM jobs
              WHERE CONCAT_WS(' ', job_ref, title, category, subtitle, location, summary) LIKE ?
              ORDER BY job_ref";
    $stmt = mysqli_prepare($conn, $query);
    $like = "%" . $search . "%";
    mysqli_stmt_bind_param($stmt, "s", $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    // No search: show every job
    $result = mysqli_query($conn, "SELECT * FROM jobs ORDER BY job_ref");
}
if (!$result) {
    die("<p>Could not load the job listings.</p>");
}
$jobCount = mysqli_num_rows($result);
?>


<?php include "header.inc"; ?>
<!--
    Page author: Malik (jobs.php)
    Acknowledgements: salary ranges informed by the Hays Salary Guide and Seek job-ad data for
    Melbourne web and design roles; validated with the W3C Nu HTML Checker; accessibility guidance
    from the unit's Accessibility Guideline (Zarnegar, Swinburne University). Part 2: job listings
    and search rendered from the MySQL jobs table with PHP (mysqli, prepared statements).
-->

    <!-- Main content -->
    <main id="main-content" class="container page-main jobs-page">
        <!-- Hero banner -->
        <section class="page-hero jobs-hero" aria-labelledby="jobs-title">
            <div class="hero-copy">
                <p class="eyebrow">CAREERS AT SMART-FLOW</p>
                <h1 id="jobs-title">Build the future of <span>smarter cities.</span></h1>
                <p class="hero-lead" style="max-width: 62ch;">Help councils build the digital backbone of smarter
                    cities. Explore roles where accessible technology, useful data and better urban services meet.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="#open-positions">Explore open positions <span
                            aria-hidden="true">→</span></a>
                    <a class="button button-quiet" href="apply.php">Application form</a>
                </div>
                <div class="hero-proof" role="group" aria-label="Career areas">
                    <span>Digital platforms</span>
                    <span>Data and insights</span>
                    <span>Community impact</span>
                </div>
            </div>

        </section>

        <!-- Introduction to current vacancies -->
        <section class="jobs-intro content-section" aria-labelledby="open-positions">
            <p class="eyebrow">MAKE AN IMPACT</p>
            <h2 id="open-positions">Current vacancies</h2>

                        <!-- Search box: filters the listings below from the database -->
            <form class="job-search" method="get" action="jobs.php" role="search">
                <label for="q">Search vacancies</label>
                <input type="search" id="q" name="q" value="<?= h($search) ?>" placeholder="e.g. developer, data, SF101">
                <button type="submit" class="button button-primary">Search</button>
            </form>
            <?php if ($search !== ""): ?>
            <p aria-live="polite">Showing <?= $jobCount ?> result<?= $jobCount == 1 ? "" : "s" ?> for &ldquo;<?= h($search) ?>&rdquo;. <a href="jobs.php">Show all positions</a></p>
            <?php endif; ?>

        
            
            <p>Smart-flow works with local councils and industry partners to design and build the digital platforms
                behind smart transport, energy monitoring and urban services. We are growing our Digital Platforms and
                Data &amp; Insights teams and are looking for people who want to see their work used by real
                communities.</p>
            <p>There <?= $totalJobs == 1 ? "is currently 1 open position" : "are currently $totalJobs open positions" ?>. Review the responsibilities and requirements, note the five-character reference
                number, and <a href="apply.php">apply online</a>.</p>
        </section>

        <!-- Layout wrapper: aside is floated right (25%) in jobs.css, job listings sit on the left -->
        <div class="jobs-layout">
            <!-- Aside: why work with us, contact details and application checklist (contains the ordered list) -->
            <aside class="jobs-aside" aria-labelledby="why-work-heading">
                <section>

                    <h2 id="why-work-heading">Why work <span>with us?</span></h2>
                    <p class="sidebar-intro">Bring your skills to projects that make everyday city life work better.</p>
                    <h3>What we offer</h3>
                    <ul class="benefit-list">
                        <li>Hybrid working and flexible hours</li>
                        <li>$2,000 annual professional development budget</li>
                        <li>Two paid volunteering days each year with community partners</li>
                        <li>Modern office near Southern Cross Station</li>
                    </ul>
                    <h3>Our workplace</h3>
                    <p>Smart-flow is presented as a Melbourne-based team of engineers, designers and urban planners
                        working with Victorian councils on real-world city services.</p>
                </section>
                <section>
                    <h2>Questions?</h2>
                    <p>Contact our recruitment team and include the role reference if your question is about a
                        particular vacancy.</p>
                    <p><a href="mailto:careers@smart-flow.com.au">careers@smart-flow.com.au</a></p>
                    <p class="form-help">We aim to respond within two business days.</p>
                </section>
                <section aria-labelledby="apply-checklist-heading">
                    <h2 id="apply-checklist-heading">Before you apply</h2>
                    <ol>
                        <li>Choose the role that matches your experience.</li>
                        <li>Copy its five-character reference number.</li>
                        <li>Prepare your details and relevant skills.</li>
                        <li>Complete the <a href="apply.php">application form</a>.</li>
                    </ol>
                </section>
            </aside>

            
            <!-- Job position descriptions: one card per row in the jobs table -->

            <div class="jobs-listings">
                        <?php if ($jobCount === 0 && $search !== ""): ?>
                <p>No positions match &ldquo;<?= h($search) ?>&rdquo;. <a href="jobs.php">View all positions</a>.</p>
            <?php elseif ($jobCount === 0): ?>
                <p>There are no open positions right now. Please check back soon.</p>
            <?php endif; ?>

            <?php while ($job = mysqli_fetch_assoc($result)):
                $ref     = $job["job_ref"];          // e.g. SF101
                $slug    = strtolower($ref);         // e.g. sf101, used for ids
                $typeCss = (stripos($job["job_type"], "contract") !== false) ? " contract" : "";
            ?>
                <!-- Job: <?= h($ref) ?> -->
                <article class="job-card glass-panel" id="<?= $slug ?>" aria-labelledby="<?= $slug ?>-title">
                    <div class="job-card-top">
                        <div class="job-title-group">
                            <p class="job-category"><?= h($job["category"]) ?></p>
                            <h3 id="<?= $slug ?>-title"><?= h($job["title"]) ?></h3>
                            <p class="job-subtitle"><?= h($job["subtitle"]) ?></p>
                        </div>
                        <span class="job-type<?= $typeCss ?>"><?= h($job["job_type"]) ?></span>
                    </div>
                    <div class="job-meta" role="group" aria-label="Role overview">
                        <span><b>Salary</b> $<?= number_format($job["salary_min"]) ?>&ndash;$<?= number_format($job["salary_max"]) ?> + super</span>
                        <span><b>Location</b> <?= h($job["location"]) ?></span>
                        <span><b>Type</b> <?= h($job["employment_type"]) ?></span>
                    </div>
                    <p class="job-summary"><?= h($job["summary"]) ?></p>
                    <dl class="job-reference">
                        <div>
                            <dt>Reference number</dt>
                            <dd class="job-reference-code"><?= h($ref) ?></dd>
                        </div>
                        <div>
                            <dt>Reports to</dt>
                            <dd><?= h($job["reports_to"]) ?></dd>
                        </div>
                        <div>
                            <dt>Work arrangement</dt>
                            <dd><?= h($job["work_arrangement"]) ?></dd>
                        </div>
                    </dl>
                    <div class="job-detail-grid">
                        <section aria-labelledby="<?= $slug ?>-responsibilities">
                            <h4 id="<?= $slug ?>-responsibilities">Key responsibilities</h4>
                            <ul><?php list_items($job["responsibilities"]); ?></ul>
                        </section>
                        <section aria-labelledby="<?= $slug ?>-essential">
                            <h4 id="<?= $slug ?>-essential">Essential requirements</h4>
                            <ol><?php list_items($job["essential"]); ?></ol>
                        </section>
                        <section aria-labelledby="<?= $slug ?>-preferable">
                            <h4 id="<?= $slug ?>-preferable">Preferable requirements</h4>
                            <ul><?php list_items($job["preferable"]); ?></ul>
                        </section>
                    </div>
                    <div class="job-card-footer">
                        <p>Interested in this role? Include reference <strong class="job-reference-code"><?= h($ref) ?></strong> in your application.</p>
                        <a class="button button-primary" href="apply.php?jobref=<?= urlencode($ref) ?>">Apply for this role <span aria-hidden="true">→</span></a>
                    </div>
                </article>
            <?php endwhile; ?>
            <?php mysqli_free_result($result); mysqli_close($conn); ?>
            </div>
            </div>


                
        <!-- Call to action -->
        <section class="closing-cta glass-panel" aria-labelledby="next-step-heading">
            <div>
                <p class="eyebrow">YOUR NEXT STEP</p>
                <h2 id="next-step-heading">Ready to build something meaningful?</h2>
                <p>Choose a role above and submit your application to Smart-flow.</p>
            </div>
            <a class="button button-primary" href="apply.php">Go to application form <span
                    aria-hidden="true">→</span></a>
        </section>
    </main>

    <?php include "footer.inc"; ?>