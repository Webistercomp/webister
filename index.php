<?php

declare(strict_types=1);

require __DIR__ . '/includes/helpers.php';
require __DIR__ . '/includes/data.php';

$pageTitle = $company['name'] . ' — Profil Perusahaan';
$pageDescription = $company['name'] . ' membantu perusahaan membangun website company profile yang rapi, terpercaya, dan siap berkembang.';
$whatsappLink = whatsapp_link($company['phone']);
?>
<?php require __DIR__ . '/includes/header.php'; ?>

<section class="site-shell">
    <header class="site-header">
        <a href="index.php" class="brand">
            <img src="assets/img/webister-logo.png" alt="<?= h($company['name']) ?> logo" class="brand-logo">
            <span class="brand-copy">
                <strong><?= h($company['name']) ?></strong>
                <small><?= h($company['tag']) ?></small>
            </span>
        </a>

        <nav class="site-nav" aria-label="Navigasi profil perusahaan">
            <a href="#expertise">Layanan</a>
            <a href="#projects">Portfolio</a>
            <a href="#contact">Kontak</a>
        </nav>

        <a class="header-cta" href="<?= h($company['primary_cta']['href']) ?>">
            <?= h($company['primary_cta']['label']) ?>
        </a>
    </header>

    <section class="hero-section hero-section-legacy">
        <div class="hero-mesh hero-mesh-lg" aria-hidden="true"></div>
        <div class="hero-mesh hero-mesh-sm" aria-hidden="true"></div>

        <div class="legacy-hero-layout">
            <div class="legacy-hero-main">
                <div class="legacy-hero-copy">
                    <span class="legacy-kicker">
                        <span class="legacy-kicker-line" aria-hidden="true"></span>
                        <span>Hi, We are Webister</span>
                    </span>

                    <h1>Professional Web Developer</h1>
                </div>

                <div class="legacy-hero-side">
                    <span class="legacy-side-line" aria-hidden="true"></span>
                    <h2>
                        Webister is a creative agency <br>
                        creating experiences, bringing <br>
                        together design, motion, imagery and everything
                    </h2>
                </div>
            </div>

            <div class="legacy-hero-foot">
                <div class="legacy-follow">
                    <p>Follow</p>
                    <p>Be</p>
                    <p>In</p>
                </div>

                <a class="legacy-circle-cta" href="<?= h($company['primary_cta']['href']) ?>" aria-label="<?= h($company['primary_cta']['label']) ?>">
                    <svg viewBox="-15 -15 130 130" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path id="top-circle" d="M 0 50 A 1 1 90 0 1 100 50"></path>
                        <path id="btm-circle" d="M 0 50 A 1 1 0 0 0 100 50"></path>
                        <text fill="currentColor">
                            <textPath startOffset="50%" text-anchor="middle" dominant-baseline="middle" href="#top-circle">
                                GOD IS ALSO A
                            </textPath>
                        </text>
                        <text fill="currentColor">
                            <textPath startOffset="50%" text-anchor="middle" dominant-baseline="middle" href="#btm-circle">
                                DESGINER
                            </textPath>
                        </text>
                    </svg>
                    <span><?= h($company['primary_cta']['label']) ?></span>
                </a>
            </div>
        </div>
    </section>
</section>

<section class="brand-ribbon" aria-label="Fokus industri dan kapabilitas">
    <div class="ribbon-track">
        <?php foreach ($company['sectors'] as $sector): ?>
            <span><?= h($sector) ?></span>
        <?php endforeach; ?>
        <?php foreach ($company['capabilities'] as $capability): ?>
            <span><?= h($capability) ?></span>
        <?php endforeach; ?>
    </div>
</section>

<section id="expertise" class="section-block">
    <div class="section-heading">
        <div>
            <p class="eyebrow">What We Do</p>
            <h2>Struktur layanan Webister kini ditampilkan dengan komposisi yang lebih editorial, lebih rapi, dan lebih dekat dengan rasa desain TujuhSembilan.</h2>
        </div>
        <p class="section-copy">
            Tetap memakai konten Webister yang sekarang, namun dibingkai ulang menjadi landing
            company profile yang lebih meyakinkan untuk calon klien, partner, atau pemangku
            kepentingan internal.
        </p>
    </div>

    <div class="expertise-grid">
        <article class="content-panel services-panel">
            <div class="panel-head">
                <span class="mini-label">Core Services</span>
                <h3>Layanan utama kami untuk company profile, sistem operasional, dan pengembangan produk digital.</h3>
            </div>

            <div class="service-list">
                <?php foreach ($company['services'] as $service): ?>
                    <article class="service-card">
                        <h4><?= h($service['title']) ?></h4>
                        <p><?= h($service['blurb']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </article>

        <article class="content-panel process-panel">
            <div class="panel-head">
                <span class="mini-label">Delivery Process</span>
                <h3>Alur kerja yang ringkas, jelas, dan tetap fleksibel untuk iterasi.</h3>
            </div>

            <div class="process-list">
                <?php foreach ($company['process'] as $step): ?>
                    <article class="process-item">
                        <span class="process-step"><?= h($step['step']) ?></span>
                        <div>
                            <h4><?= h($step['title']) ?></h4>
                            <p><?= h($step['desc']) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </article>

        <article class="content-panel fit-panel">
            <div class="panel-head">
                <span class="mini-label">Best Fit</span>
                <h3>Webister paling relevan untuk tim yang butuh website kredibel sekaligus fondasi digital yang lebih tertata.</h3>
            </div>

            <p class="panel-copy">
                Cocok untuk bisnis dan institusi yang ingin menjelaskan value lebih cepat,
                mengurangi friksi komunikasi, dan menyajikan brand secara lebih profesional.
            </p>

            <div class="chip-group">
                <?php foreach ($company['sectors'] as $sector): ?>
                    <span><?= h($sector) ?></span>
                <?php endforeach; ?>
            </div>

            <div class="chip-group chip-group-muted">
                <?php foreach ($company['capabilities'] as $capability): ?>
                    <span><?= h($capability) ?></span>
                <?php endforeach; ?>
            </div>
        </article>
    </div>
</section>

<section id="projects" class="section-block projects-block">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Selected Work</p>
            <h2>Portfolio Webister tetap penuh, tetapi sekarang dibingkai dengan ritme visual yang lebih dekat ke referensi TujuhSembilan.</h2>
        </div>
        <p class="section-copy">
            Setiap kartu proyek membawa metadata, stack utama, dan akses cepat ke link yang sudah
            tersedia dari data internal halaman ini.
        </p>
    </div>

    <div class="overview-grid">
        <article class="overview-card">
            <span class="mini-label">Project Count</span>
            <strong><?= h((string) $totalProjects) ?> Proyek</strong>
            <p>Semua portfolio aktif ditarik langsung dari dataset Webister saat ini.</p>
        </article>

        <article class="overview-card">
            <span class="mini-label">Time Range</span>
            <strong><?= h($yearRange) ?></strong>
            <p>Mencakup landing page, company profile, hingga platform dan dashboard internal.</p>
        </article>

        <article class="overview-card">
            <span class="mini-label">Coverage</span>
            <strong><?= h((string) count($projectCategories)) ?> kategori</strong>
            <p><?= h(implode(' • ', $projectCategories)) ?></p>
        </article>
    </div>

    <div class="project-grid">
        <?php foreach ($projects as $project): ?>
            <article class="project-card">
                <div class="project-head">
                    <div class="project-icon">
                        <span><?= h($project['icon']) ?></span>
                    </div>

                    <div>
                        <div class="project-meta">
                            <span>Project <?= h($project['num']) ?></span>
                            <span><?= h($project['year']) ?></span>
                        </div>
                        <h3><?= h($project['title']) ?></h3>
                    </div>
                </div>

                <div class="project-pill-row">
                    <span class="pill pill-primary"><?= h($project['category']) ?></span>
                    <span class="pill"><?= h($project['difficulty']) ?></span>
                </div>

                <p class="project-desc"><?= h($project['desc']) ?></p>

                <div class="tag-row">
                    <?php foreach ($project['primary_tags'] as $tag): ?>
                        <span class="tag tag-primary"><?= h($tag) ?></span>
                    <?php endforeach; ?>
                    <?php foreach ($project['tags'] as $tag): ?>
                        <span class="tag"><?= h($tag) ?></span>
                    <?php endforeach; ?>
                </div>

                <?php if (!empty($project['links'])): ?>
                    <div class="project-link-row">
                        <?php foreach ($project['links'] as $link): ?>
                            <a href="<?= h($link['url']) ?>" class="project-link">
                                <?= h(project_link_label($link['label'])) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section-block faq-block">
    <div class="section-heading section-heading-narrow">
        <div>
            <p class="eyebrow">Common Questions</p>
            <h2>Pertanyaan yang sering muncul tetap tersedia, sekarang dengan presentasi yang lebih bersih dan mudah dipindai.</h2>
        </div>
    </div>

    <div class="faq-grid">
        <?php foreach ($company['faq'] as $item): ?>
            <article class="faq-card">
                <h3><?= h($item['q']) ?></h3>
                <p><?= h($item['a']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section id="contact" class="contact-block">
    <div class="contact-copy">
        <p class="eyebrow">Let&apos;s Build</p>
        <h2>Butuh website perusahaan yang tampil lebih kredibel, lebih terstruktur, dan lebih mudah dipercaya?</h2>
        <p class="section-copy">
            Webister dapat membantu dari perumusan struktur, arah visual, pengembangan teknis,
            hingga iterasi setelah rilis. Tampilan baru ini menempatkan CTA dan informasi kontak
            dengan prioritas yang jauh lebih jelas.
        </p>

        <div class="contact-detail-grid">
            <article class="contact-detail-card">
                <span class="mini-label">Location</span>
                <p><?= h($company['location']) ?></p>
            </article>
            <article class="contact-detail-card">
                <span class="mini-label">Email</span>
                <p><?= h($company['email']) ?></p>
            </article>
            <article class="contact-detail-card">
                <span class="mini-label">Phone</span>
                <p><?= h($company['phone']) ?></p>
            </article>
        </div>
    </div>

    <aside class="contact-panel">
        <span class="mini-label">Quick Connect</span>
        <h3>Hubungi Webister untuk company profile, landing page, dan sistem web yang siap dipakai bertumbuh.</h3>
        <p>
            Anda bisa mulai dari diskusi email, panggilan cepat, atau langsung melalui WhatsApp.
            Semua entry point tetap diarahkan ke jalur kontak yang sudah ada.
        </p>

        <div class="hero-actions">
            <a class="btn btn-primary" href="mailto:<?= h($company['email']) ?>">
                <?= h($company['email']) ?>
            </a>
            <a class="btn btn-secondary" href="tel:<?= h(str_replace(' ', '', $company['phone'])) ?>">
                <?= h($company['phone']) ?>
            </a>
        </div>

        <div class="chip-group chip-group-muted">
            <?php foreach ($company['capabilities'] as $capability): ?>
                <span><?= h($capability) ?></span>
            <?php endforeach; ?>
        </div>
    </aside>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
