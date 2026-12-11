<?php
// jobs.php — Smart-flow job listings, rendered dynamically from the jobs table.
// Beyond the brief: filter by team, sort options, closing dates and search-term
// highlighting. Every piece of user input is bound in a prepared statement.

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
    .job-search input, .job-search select { padding: .6rem .9rem; border: 2px solid #087f88; border-radius: 999px; font: inherit; background: #fff; }
    .job-search input { flex: 1 1 12rem; }
    mark { background: #d7f4ef; color: inherit; padding: 0 .15em; border-radius: .2em; }
    .job-closed { background: #fde2e2; color: #8a1c1c; }
</style>';

require_once("settings.php");

// Make text safe to print inside HTML
function h($text) {
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

// Turn a one-item-per-line text field into <li> elements
function list_items($text) {
    foreach (preg_split('/\R/', trim($text)) as $item) {
        echo "<li>" . h($item) . "</li>\n";
    }
}

// Escape the text first, then wrap any match of the search term in <mark>
function highlight($text, $term) {
    $safe = h($text);
    if ($term === "") {
        return $safe;
    }
    return preg_replace('/' . preg_quote(h($term), '/') . '/i', '<mark>$0</mark>', $safe);
}

// Connect to the database
$conn = @mysqli_connect($host, $user, $pwd, $sql_db);
if (!$conn) {
    die("<p>Unable to connect to the database. Please try again later.</p>");
}

// Total number of jobs (for the intro sentence)
$totalRow  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM jobs"));
$totalJobs = $totalRow[0];

// Teams for the filter dropdown, read from the table so a new team appears automatically
$categories = [];
$catResult  = mysqli_query($conn, "SELECT DISTINCT category FROM jobs ORDER BY category");
while ($row = mysqli_fetch_row($catResult)) {
    $categories[] = $row[0];
}
mysqli_free_result($catResult);

// Sort options. ORDER BY cannot be a bound parameter, so the user's choice is
// looked up in this list and only these fixed strings ever reach the SQL.
$sortOptions = [
    "ref"         => ["label" => "Reference number",    "sql" => "job_ref ASC"],
    "salary_desc" => ["label" => "Salary: high to low", "sql" => "salary_max DESC, job_ref ASC"],
    "salary_asc"  => ["label" => "Salary: low to high", "sql" => "salary_min ASC, job_ref ASC"],
    "closing"     => ["label" => "Closing soonest",     "sql" => "closing_date ASC, job_ref ASC"],
];

// Form values (GET, so a search can be bookmarked or shared)
$search   = isset($_GET["q"])        ? trim($_GET["q"])        : "";
$category = isset($_GET["category"]) ? trim($_GET["category"]) : "";
$sort     = (isset($_GET["sort"]) && isset($sortOptions[$_GET["sort"]])) ? $_GET["sort"] : "ref";
$filtered = ($search !== "" || $category !== "");

// Build the query: each condition adds a ? placeholder and a bound value
$where  = [];
$params = [];
$types  = "";
if ($search !== "") {
    $where[]  = "CONCAT_WS(' ', job_ref, title, category, subtitle, location, summary) LIKE ?";
    $params[] = "%" . $search . "%";
    $types   .= "s";
}
if ($category !== "") {
    $where[]  = "category = ?";
    $params[] = $category;
    $types   .= "s";
}
$query = "SELECT * FROM jobs"
       . (count($where) > 0 ? " WHERE " . implode(" AND ", $where) : "")
       . " ORDER BY " . $sortOptions[$sort]["sql"];

$stmt = mysqli_prepare($conn, $query);
if (count($params) > 0) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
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

                        <!-- Search, team filter and sort: all sent as GET and bound in one prepared statement -->
            <form class="job-search" method="get" action="jobs.php" role="search">
                <label for="q">Search</label>
                <input type="search" id="q" name="q" value="<?= h($search) ?>" placeholder="e.g. developer, data, SF101">
                <label for="category">Team</label>
                <select id="category" name="category">
                    <option value="">All teams</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= h($cat) ?>"<?= $cat === $category ? " selected" : "" ?>><?= h($cat) ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="sort">Sort by</label>
                <select id="sort" name="sort">
                    <?php foreach ($sortOptions as $key => $option): ?>
                    <option value="<?= $key ?>"<?= $key === $sort ? " selected" : "" ?>><?= $option["label"] ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="button button-primary">Search</button>
            </form>
            <?php if ($filtered): ?>
            <p aria-live="polite">Showing <?= $jobCount ?> result<?= $jobCount == 1 ? "" : "s" ?><?= $search !== "" ? " for &ldquo;" . h($search) . "&rdquo;" : "" ?><?= $category !== "" ? " in " . h($category) : "" ?>. <a href="jobs.php">Show all positions</a></p>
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

                <section aria-labelledby="after-apply-heading">
                    <h2 id="after-apply-heading">After you apply</h2>
                    <ol>
                        <li>You receive a confirmation with your EOI number.</li>
                        <li>The hiring manager reviews applications after the closing date.</li>
                        <li>Shortlisted applicants are contacted within two weeks to arrange an interview.</li>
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
                $closes  = date("j M Y", strtotime($job["closing_date"]));
                $isOpen  = (strtotime($job["closing_date"]) >= strtotime("today"));
            ?>
            
                <!-- Job: <?= h($ref) ?> -->
                <article class="job-card glass-panel" id="<?= $slug ?>" aria-labelledby="<?= $slug ?>-title">
                    <div class="job-card-top">
                        <div class="job-title-group">
                            <p class="job-category"><?= h($job["category"]) ?></p>
                            <h3 id="<?= $slug ?>-title"><?= highlight($job["title"], $search) ?></h3>
                            <p class="job-subtitle"><?= h($job["subtitle"]) ?></p>
                        </div>
                        <span class="job-type<?= $typeCss ?>"><?= h($job["job_type"]) ?></span>
                    </div>
                    <div class="job-meta" role="group" aria-label="Role overview">
                        <span><b>Salary</b> $<?= number_format($job["salary_min"]) ?>&ndash;$<?= number_format($job["salary_max"]) ?> + super</span>
                        <span><b>Location</b> <?= h($job["location"]) ?></span>
                        <span><b>Type</b> <?= h($job["employment_type"]) ?></span>
                        <span><b><?= $isOpen ? "Closes" : "Closed" ?></b> <?= $closes ?></span>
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
                        <?php if ($isOpen): ?>
                        <p>Interested in this role? Include reference <strong class="job-reference-code"><?= h($ref) ?></strong> in your application.</p>
                        <a class="button button-primary" href="apply.php?jobref=<?= urlencode($ref) ?>">Apply for this role <span aria-hidden="true">→</span></a>
                        <?php else: ?>
                        <p>Applications for reference <strong class="job-reference-code"><?= h($ref) ?></strong> closed on <?= $closes ?>.</p>
                        <span class="job-type job-closed">Applications closed</span>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endwhile; ?>
            <?php mysqli_free_result($result); mysqli_close($conn); ?>
            <p class="form-help">Salary ranges are based on the Hays Salary Guide 2026 and current Seek listings for Melbourne web and design roles. All figures exclude superannuation.</p>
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