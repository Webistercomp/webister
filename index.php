<?php

declare(strict_types=1);

require __DIR__ . '/includes/helpers.php';
require __DIR__ . '/includes/data.php';

$locale = current_locale();
$pageTitle = $company['name'] . ' — ' . $copy['page_title'];
$pageDescription = $company['name'] . ' ' . $copy['page_description'];
$whatsappLink = whatsapp_link($company['phone']);
$clientCount = count($company['clients']);
$marqueeClients = array_merge($company['clients'], $company['clients']);
$languageOptions = ['id', 'en'];
$visibleProjectLimit = 4;
?>
<?php require __DIR__ . '/includes/header.php'; ?>

<div aria-hidden="true" class="pointer-events-none fixed inset-0 z-0 overflow-hidden">
    <span class="absolute left-[38vw] top-[6vh] block h-[72vw] w-[72vw] rounded-full bg-[radial-gradient(circle_at_35%_35%,rgba(255,255,255,0.68),transparent_24%),radial-gradient(circle_at_50%_50%,rgba(95,76,255,0.28),rgba(95,76,255,0.03)_72%)] opacity-70 blur-[68px] animate-ambient-one sm:left-[48vw] sm:top-[5vh] sm:h-[56vw] sm:w-[56vw] md:left-[54vw] md:top-[4vh] md:h-[34vw] md:min-h-[320px] md:w-[34vw] md:min-w-[320px] md:opacity-95 md:blur-[88px]"></span>
    <span class="absolute left-[-16vw] top-[42vh] block h-[62vw] w-[62vw] rounded-full bg-[radial-gradient(circle_at_48%_42%,rgba(255,255,255,0.48),transparent_20%),radial-gradient(circle_at_50%_50%,rgba(146,110,255,0.22),rgba(146,110,255,0.03)_74%)] opacity-70 blur-[68px] animate-ambient-two sm:left-[-12vw] sm:h-[48vw] sm:w-[48vw] md:left-[-8vw] md:top-[38vh] md:h-[28vw] md:min-h-[280px] md:w-[28vw] md:min-w-[280px] md:opacity-95 md:blur-[88px]"></span>
    <span class="absolute left-[52vw] top-[74vh] block h-[52vw] w-[52vw] rounded-full bg-[radial-gradient(circle_at_40%_38%,rgba(255,255,255,0.38),transparent_18%),radial-gradient(circle_at_50%_50%,rgba(193,119,255,0.18),rgba(193,119,255,0.02)_76%)] opacity-70 blur-[68px] animate-ambient-three sm:left-[58vw] sm:h-[40vw] sm:w-[40vw] md:left-[62vw] md:top-[68vh] md:h-[24vw] md:min-h-[220px] md:w-[24vw] md:min-w-[220px] md:opacity-95 md:blur-[88px]"></span>
</div>

<section id="top" class="relative z-10 w-full">
    <header class="border-b border-slate-200/80 pb-4">
        <div class="flex items-center justify-between gap-4">
            <a href="<?= h(localized_href('#top', $locale)) ?>" class="inline-flex items-center gap-3 no-underline sm:gap-4">
                <img src="/assets/img/webister-logo.png" alt="<?= h($company['name']) ?> logo" class="block h-auto w-16 rounded-[22px] sm:w-[82px] sm:rounded-[26px]">
                <span>
                    <strong class="block text-base font-bold text-heading"><?= h($company['name']) ?></strong>
                    <?php if ($company['tag'] !== ''): ?>
                        <small class="mt-1 block text-[0.78rem] uppercase tracking-[0.08em] text-muted"><?= h($company['tag']) ?></small>
                    <?php endif; ?>
                </span>
            </a>

            <button
                type="button"
                class="inline-flex h-12 w-12 items-center justify-center rounded-2xl border border-line bg-white/90 text-heading shadow-soft transition hover:-translate-y-0.5 focus:outline-none nav:hidden"
                aria-expanded="false"
                aria-controls="mobile-site-menu"
                aria-label="<?= h($copy['menu_open']) ?>"
                data-mobile-menu-toggle>
                <span class="sr-only"><?= h($copy['menu_open']) ?></span>
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.8" aria-hidden="true">
                    <path d="M4 7h16"></path>
                    <path d="M4 12h16"></path>
                    <path d="M4 17h16"></path>
                </svg>
            </button>

            <div class="hidden items-center gap-4 nav:flex">
                <nav class="flex items-center gap-5 text-[0.78rem] font-bold uppercase tracking-[0.1em] text-muted" aria-label="Company profile navigation">
                    <a href="<?= h(localized_href('#expertise', $locale)) ?>" class="transition hover:text-primary-deep focus:outline-none"><?= h($copy['nav']['services']) ?></a>
                    <a href="<?= h(localized_href('#projects', $locale)) ?>" class="transition hover:text-primary-deep focus:outline-none"><?= h($copy['nav']['portfolio']) ?></a>
                    <a href="<?= h(localized_href('#faq', $locale)) ?>" class="transition hover:text-primary-deep focus:outline-none"><?= h($copy['nav']['faq']) ?></a>
                    <a href="<?= h(localized_href('#contact', $locale)) ?>" class="transition hover:text-primary-deep focus:outline-none"><?= h($copy['nav']['contact']) ?></a>
                </nav>

                <div class="inline-flex items-center rounded-full border border-line bg-white/90 p-1 shadow-soft">
                    <?php foreach ($languageOptions as $languageOption): ?>
                        <a
                            href="<?= h(localized_href('', $languageOption)) ?>"
                            class="<?= $locale === $languageOption ? 'bg-primary text-white' : 'text-muted hover:text-primary-deep' ?> rounded-full px-3 py-2 text-[0.72rem] font-bold uppercase tracking-[0.1em] transition focus:outline-none">
                            <?= h($copy['lang_switch'][$languageOption]) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div id="mobile-site-menu" class="mt-4 hidden rounded-[26px] border border-line bg-white/92 p-3 shadow-soft backdrop-blur-sm nav:hidden" data-mobile-menu-panel>
            <div class="mb-3 inline-flex items-center rounded-full border border-line bg-white/90 p-1 shadow-soft">
                <?php foreach ($languageOptions as $languageOption): ?>
                    <a
                        href="<?= h(localized_href('', $languageOption)) ?>"
                        class="<?= $locale === $languageOption ? 'bg-primary text-white' : 'text-muted hover:text-primary-deep' ?> rounded-full px-3 py-2 text-[0.72rem] font-bold uppercase tracking-[0.1em] transition focus:outline-none">
                        <?= h($copy['lang_switch'][$languageOption]) ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <nav class="grid gap-1.5" aria-label="Company profile mobile navigation">
                <a href="<?= h(localized_href('#expertise', $locale)) ?>" class="rounded-2xl px-4 py-3 text-[0.8rem] font-bold uppercase tracking-[0.1em] text-muted transition hover:bg-surface-strong hover:text-primary-deep focus:outline-none" data-mobile-menu-link><?= h($copy['nav']['services']) ?></a>
                <a href="<?= h(localized_href('#projects', $locale)) ?>" class="rounded-2xl px-4 py-3 text-[0.8rem] font-bold uppercase tracking-[0.1em] text-muted transition hover:bg-surface-strong hover:text-primary-deep focus:outline-none" data-mobile-menu-link><?= h($copy['nav']['portfolio']) ?></a>
                <a href="<?= h(localized_href('#faq', $locale)) ?>" class="rounded-2xl px-4 py-3 text-[0.8rem] font-bold uppercase tracking-[0.1em] text-muted transition hover:bg-surface-strong hover:text-primary-deep focus:outline-none" data-mobile-menu-link><?= h($copy['nav']['faq']) ?></a>
                <a href="<?= h(localized_href('#contact', $locale)) ?>" class="rounded-2xl px-4 py-3 text-[0.8rem] font-bold uppercase tracking-[0.1em] text-muted transition hover:bg-surface-strong hover:text-primary-deep focus:outline-none" data-mobile-menu-link><?= h($copy['nav']['contact']) ?></a>
            </nav>
        </div>
    </header>

    <div class="grid gap-8 pt-8 md:gap-9 md:pt-10 lg:grid-cols-[minmax(0,1.25fr)_minmax(320px,0.75fr)] lg:items-start">
        <div class="grid gap-6">
            <h1 class="max-w-[15ch] font-serif text-[2rem] font-bold leading-[1.03] text-heading sm:text-[2.3rem] md:max-w-none md:text-[3rem] xl:text-[4rem]"><?= h($company['tagline']) ?></h1>
            <p class="max-w-[64ch] text-[0.98rem] leading-7 text-muted sm:text-[1.02rem] sm:leading-8"><?= h($company['description']) ?></p>

            <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                <a class="inline-flex min-h-[52px] w-full items-center justify-center rounded-full border border-green-700/30 bg-green-600/15 px-5 text-[0.76rem] font-bold uppercase tracking-[0.08em] text-green-700 transition hover:-translate-y-0.5 focus:outline-none sm:w-auto sm:px-6 sm:text-[0.82rem] sm:tracking-[0.1em]" href="<?= h($company['secondary_cta']['href']) ?>" target="_blank" rel="noopener">
                    <span class="mr-2.5 inline-flex h-[18px] w-[18px] flex-none items-center justify-center" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="currentColor" role="presentation" class="block h-full w-full">
                            <path d="M19.05 4.91A9.82 9.82 0 0 0 12.03 2C6.6 2 2.17 6.41 2.17 11.84c0 1.74.45 3.45 1.31 4.96L2 22l5.36-1.41a9.9 9.9 0 0 0 4.67 1.19h.01c5.43 0 9.86-4.42 9.86-9.85a9.8 9.8 0 0 0-2.85-7.02Zm-7.01 15.2h-.01a8.2 8.2 0 0 1-4.17-1.14l-.3-.18-3.18.84.85-3.1-.2-.32a8.16 8.16 0 0 1-1.27-4.37c0-4.53 3.69-8.22 8.24-8.22 2.2 0 4.26.85 5.82 2.4a8.14 8.14 0 0 1 2.41 5.82c0 4.54-3.7 8.23-8.19 8.23Zm4.51-6.16c-.25-.12-1.47-.73-1.7-.81-.23-.08-.39-.12-.56.12-.17.24-.64.81-.79.97-.15.16-.29.18-.54.06-.25-.12-1.05-.39-2-1.25-.74-.66-1.25-1.48-1.4-1.72-.15-.24-.02-.37.1-.49.11-.11.25-.29.37-.43.12-.14.17-.24.25-.41.08-.16.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.47-.41-.41-.56-.42h-.48c-.16 0-.43.06-.66.31-.23.24-.87.85-.87 2.08 0 1.22.89 2.41 1.01 2.57.12.16 1.75 2.67 4.23 3.74.59.25 1.05.4 1.41.51.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.15-1.18-.06-.1-.23-.16-.48-.28Z"/>
                        </svg>
                    </span>
                    <?= h($company['secondary_cta']['label']) ?>
                </a>
            </div>

            <div class="hidden gap-3 nav:grid nav:grid-cols-2 xl:grid-cols-3">
                <?php foreach ($company['stats'] as $stat): ?>
                    <article class="rounded-3xl border border-line bg-white/85 p-4 shadow-soft backdrop-blur-sm sm:p-5">
                        <strong class="mb-2 block text-[1.45rem] leading-none text-heading sm:text-[1.7rem] md:text-[2rem]"><?= h($stat['value'] === null ? (string) $totalProjects : $stat['value']) ?></strong>
                        <span class="block text-sm text-muted"><?= h($stat['label']) ?></span>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <aside class="grid self-stretch">
            <figure class="relative m-0 overflow-hidden rounded-[28px] border border-indigo-300/20 bg-[linear-gradient(145deg,rgba(255,255,255,0.92),rgba(240,245,255,0.86))] p-3 shadow-hero sm:rounded-[32px] sm:p-4 md:rounded-[36px] md:p-[18px]">
                <div aria-hidden="true" class="pointer-events-none absolute bottom-[-18%] left-[-12%] h-[56%] w-[72%] rounded-full bg-[radial-gradient(circle,rgba(95,76,255,0.32),rgba(95,76,255,0.02)_72%)] blur-[28px]"></div>
                <img
                    src="/assets/img/hero-company-profile.webp"
                    alt="<?= h($locale === 'en' ? 'Illustration of a professional company profile website' : 'Ilustrasi tampilan website company profile profesional') ?>"
                    class="relative z-[1] block h-full min-h-full w-full rounded-[22px] object-cover shadow-[0_22px_56px_rgba(17,24,39,0.14)] sm:rounded-[24px] md:rounded-[26px]"
                    loading="eager"
                    decoding="async"
                >
            </figure>
        </aside>
    </div>
</section>

<section aria-labelledby="trusted-title" class="relative z-10 mt-8 overflow-hidden rounded-[24px] border border-line bg-white/70 px-4 py-5 shadow-soft backdrop-blur-sm sm:px-5 sm:py-6 md:rounded-[30px] md:px-7 md:py-7">
    <div class="mb-4 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div class="grid gap-2">
            <p class="text-[0.74rem] font-bold uppercase tracking-[0.1em] text-primary"><?= h($copy['client_network']['eyebrow']) ?></p>
            <h2 id="trusted-title" class="font-serif text-[1.2rem] font-bold leading-tight text-heading sm:text-[1.35rem] md:text-[1.7rem]"><?= h(sprintf($copy['client_network']['title'], $clientCount)) ?></h2>
        </div>
        <p class="max-w-[38rem] text-sm leading-7 text-muted"><?= h($copy['client_network']['desc']) ?></p>
    </div>

    <div class="overflow-hidden">
        <div class="flex w-max gap-2.5 py-1 animate-strip-scroll sm:gap-3">
            <?php foreach ($marqueeClients as $client): ?>
                <span class="inline-flex items-center justify-center rounded-[24px] border border-line-strong bg-white/90 p-3 shadow-sm sm:p-3.5" aria-label="<?= h($client['name']) ?>" title="<?= h($client['name']) ?>">
                    <span class="inline-flex h-24 w-24 items-center justify-center rounded-[28px] text-xl font-black uppercase tracking-[0.08em] shadow-sm sm:h-28 sm:w-28 sm:text-2xl <?= h($client['tone']) ?>">
                        <?= h($client['mark']) ?>
                    </span>
                    <span class="sr-only"><?= h($client['name']) ?></span>
                </span>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section aria-label="Sektor dan kemampuan" class="relative z-10 mt-7 overflow-hidden">
    <div class="flex w-max gap-2.5 py-1 animate-strip-scroll sm:gap-3">
        <?php foreach ($company['sectors'] as $sector): ?>
            <span class="inline-flex min-h-[40px] items-center rounded-full border border-line bg-white/70 px-3.5 text-[0.82rem] text-muted sm:min-h-[42px] sm:px-4 sm:text-sm"><?= h($sector) ?></span>
        <?php endforeach; ?>
        <?php foreach ($company['capabilities'] as $capability): ?>
            <span class="inline-flex min-h-[40px] items-center rounded-full border border-line bg-white/70 px-3.5 text-[0.82rem] text-muted sm:min-h-[42px] sm:px-4 sm:text-sm"><?= h($capability) ?></span>
        <?php endforeach; ?>
        <?php foreach ($company['sectors'] as $sector): ?>
            <span class="inline-flex min-h-[40px] items-center rounded-full border border-line bg-white/70 px-3.5 text-[0.82rem] text-muted sm:min-h-[42px] sm:px-4 sm:text-sm"><?= h($sector) ?></span>
        <?php endforeach; ?>
        <?php foreach ($company['capabilities'] as $capability): ?>
            <span class="inline-flex min-h-[40px] items-center rounded-full border border-line bg-white/70 px-3.5 text-[0.82rem] text-muted sm:min-h-[42px] sm:px-4 sm:text-sm"><?= h($capability) ?></span>
        <?php endforeach; ?>
    </div>
</section>

<section id="expertise" class="relative z-10 mt-12 w-full md:mt-[72px] xl:mt-[88px]">
    <div class="mb-8 grid gap-3">
        <p class="text-[0.74rem] font-bold uppercase tracking-[0.1em] text-primary"><?= h($copy['what_we_build']['eyebrow']) ?></p>
        <h2 class="font-serif text-[1.45rem] font-bold leading-[1.04] text-heading sm:text-[1.7rem] md:text-[2.1rem] xl:text-[2.5rem]"><?= h($copy['what_we_build']['title']) ?></h2>
    </div>

    <div class="mb-5">
        <article class="rounded-3xl border border-line bg-white/85 p-5 shadow-soft backdrop-blur-sm sm:p-6 md:p-7">
            <div class="grid gap-2.5">
                <span class="text-[0.74rem] font-bold uppercase tracking-[0.1em] text-primary"><?= h($copy['what_we_build']['card_eyebrow']) ?></span>
                <h3 class="font-serif text-[1.18rem] font-bold leading-tight text-heading md:text-[1.35rem] xl:text-[1.55rem]"><?= h($copy['what_we_build']['card_title']) ?></h3>
                <p class="text-[1.02rem] leading-8 text-muted"><?= h($copy['what_we_build']['card_desc']) ?></p>
            </div>

            <div class="mt-5 grid gap-4">
                <?php foreach ($company['services'] as $service): ?>
                    <article class="grid gap-2 rounded-2xl border border-line bg-surface-muted p-[18px]">
                        <h4 class="text-[0.94rem] font-bold text-heading"><?= h($service['title']) ?></h4>
                        <p class="text-[1.02rem] leading-8 text-muted"><?= h($service['blurb']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </article>
    </div>
</section>

<section id="projects" class="relative z-10 mt-12 w-full md:mt-[72px] xl:mt-[88px]">
    <div class="mb-8 grid gap-3">
        <p class="text-[0.74rem] font-bold uppercase tracking-[0.1em] text-primary"><?= h($copy['selected_work']['eyebrow']) ?></p>
        <h2 class="font-serif text-[1.45rem] font-bold leading-[1.04] text-heading sm:text-[1.7rem] md:text-[2.1rem] xl:text-[2.5rem]"><?= h($copy['selected_work']['title']) ?></h2>
    </div>

    <div class="mb-[18px] grid gap-[18px] md:grid-cols-2 xl:grid-cols-3">
        <article class="rounded-3xl border border-line bg-white/85 p-5 shadow-soft backdrop-blur-sm sm:p-6">
            <span class="text-[0.74rem] font-bold uppercase tracking-[0.1em] text-primary"><?= h($copy['selected_work']['project_count']) ?></span>
            <strong class="my-3 block font-serif text-[1.35rem] font-bold leading-tight text-heading md:text-[1.6rem] xl:text-[1.9rem]"><?= h((string) $totalProjects) ?> <?= h($copy['selected_work']['project_count_suffix']) ?></strong>
            <p class="text-[1.02rem] leading-8 text-muted"><?= h($copy['selected_work']['project_count_desc']) ?></p>
        </article>

        <article class="rounded-3xl border border-line bg-white/85 p-5 shadow-soft backdrop-blur-sm sm:p-6">
            <span class="text-[0.74rem] font-bold uppercase tracking-[0.1em] text-primary"><?= h($copy['selected_work']['time_range']) ?></span>
            <strong class="my-3 block font-serif text-[1.35rem] font-bold leading-tight text-heading md:text-[1.6rem] xl:text-[1.9rem]"><?= h($yearRange) ?></strong>
            <p class="text-[1.02rem] leading-8 text-muted"><?= h($copy['selected_work']['time_range_desc']) ?></p>
        </article>

        <article class="rounded-3xl border border-line bg-white/85 p-5 shadow-soft backdrop-blur-sm sm:p-6 md:col-span-2 xl:col-span-1">
            <span class="text-[0.74rem] font-bold uppercase tracking-[0.1em] text-primary"><?= h($copy['selected_work']['coverage']) ?></span>
            <strong class="my-3 block font-serif text-[1.35rem] font-bold leading-tight text-heading md:text-[1.6rem] xl:text-[1.9rem]"><?= h((string) count($projectCategories)) ?> <?= h($copy['selected_work']['coverage_suffix']) ?></strong>
            <p class="text-[1.02rem] leading-8 text-muted"><?= h(implode(' • ', $projectCategories)) ?></p>
        </article>
    </div>

    <div class="grid gap-[18px] md:grid-cols-2" data-project-list>
        <?php foreach ($projects as $projectIndex => $project): ?>
            <?php
            $projectTitle = localized_field($project, 'title', $locale);
            $projectDescription = localized_field($project, 'desc', $locale);
            ?>
            <article class="grid gap-4 rounded-3xl border border-line bg-white/85 p-5 shadow-soft backdrop-blur-sm sm:p-6<?= $projectIndex >= $visibleProjectLimit ? ' hidden' : '' ?>"<?= $projectIndex >= $visibleProjectLimit ? ' data-project-hidden="true"' : '' ?>>
                <div class="relative aspect-video overflow-hidden rounded-[26px] border border-line bg-[linear-gradient(145deg,rgba(31,111,235,0.12),rgba(234,242,251,0.7))]">
                    <?php if (!empty($project['image'])): ?>
                        <img
                            src="<?= h($project['image']) ?>"
                            alt="<?= h($projectTitle) ?>"
                            class="relative block h-full w-full rounded-[20px] object-cover object-top shadow-[0_18px_40px_rgba(17,24,39,0.12)]">
                        <span class="absolute right-4 top-4 rounded-full border border-white/80 bg-white/90 px-3 py-1 text-[0.72rem] font-bold uppercase tracking-[0.1em] text-muted"><?= h($copy['selected_work']['project_badge']) ?> <?= h($project['num']) ?></span>
                    <?php else: ?>
                        <div aria-hidden="true" class="absolute inset-x-6 top-5 h-3 rounded-full bg-white/70"></div>
                        <div aria-hidden="true" class="absolute inset-x-10 top-11 h-2 rounded-full bg-white/50"></div>
                        <div aria-hidden="true" class="absolute -right-6 bottom-[-14px] h-24 w-24 rounded-full bg-blue-500/10 blur-2xl"></div>
                        <div class="relative flex h-full items-end justify-between p-5 sm:p-6">
                            <span class="inline-flex h-16 w-16 items-center justify-center rounded-[20px] bg-white/80 text-[1.9rem] shadow-sm sm:h-[74px] sm:w-[74px] sm:text-[2.15rem]"><?= h($project['icon']) ?></span>
                            <span class="rounded-full border border-white/70 bg-white/80 px-3 py-1 text-[0.72rem] font-bold uppercase tracking-[0.1em] text-muted"><?= h($copy['selected_work']['project_badge']) ?> <?= h($project['num']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="grid gap-3">
                    <h3 class="font-serif text-[1.12rem] font-bold leading-tight text-heading"><?= h($projectTitle) ?></h3>

                    <div class="flex flex-wrap gap-3">
                        <span class="inline-flex min-h-[38px] items-center rounded-full border border-blue-500/20 bg-blue-500/12 px-3.5 text-[0.74rem] font-bold uppercase tracking-[0.1em] text-primary-deep"><?= h(project_category_label($project['category'], $locale)) ?></span>
                        <?php if (!empty($project['primary_tags'])): ?>
                            <span class="inline-flex min-h-[38px] items-center rounded-full border border-line bg-surface-strong px-3.5 text-[0.74rem] font-bold uppercase tracking-[0.1em] text-heading"><?= h($project['primary_tags'][0]) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mt-auto flex flex-wrap gap-3">
                    <button
                        type="button"
                        class="inline-flex min-h-[46px] w-full items-center justify-center gap-2.5 rounded-full border border-green-700/25 bg-green-600/15 px-[18px] text-[0.74rem] font-bold uppercase tracking-[0.1em] text-green-800 shadow-[0_10px_24px_rgba(22,163,74,0.16)] transition hover:-translate-y-0.5 focus:outline-none sm:w-auto"
                        data-project-modal-open="project-modal-<?= h($project['num']) ?>">
                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-green-700/20" aria-hidden="true">
                            <svg viewBox="0 0 24 24" focusable="false" class="h-3.5 w-3.5">
                                <path d="M14 5h5v5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"></path>
                                <path d="M10 14 19 5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"></path>
                                <path d="M19 13v4a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h4" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"></path>
                            </svg>
                        </span>
                        <span><?= h($copy['selected_work']['view_detail']) ?></span>
                    </button>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if (count($projects) > $visibleProjectLimit): ?>
        <div class="mt-6 flex justify-center">
            <button
                type="button"
                class="inline-flex min-h-[52px] items-center justify-center rounded-full border border-line bg-white/90 px-6 text-[0.76rem] font-bold uppercase tracking-[0.08em] text-heading shadow-soft transition hover:-translate-y-0.5 hover:text-primary-deep focus:outline-none sm:text-[0.82rem] sm:tracking-[0.1em]"
                data-project-load-more>
                <?= h($copy['selected_work']['load_more']) ?>
            </button>
        </div>
    <?php endif; ?>

    <?php foreach ($projects as $project): ?>
        <?php
        $projectGallery = [];
        $projectTitle = localized_field($project, 'title', $locale);
        $projectDescription = localized_field($project, 'desc', $locale);
        if (!empty($project['gallery']) && is_array($project['gallery'])) {
            $projectGallery = array_values(array_filter($project['gallery'], static fn($image): bool => is_string($image) && $image !== ''));
        } elseif (!empty($project['image'])) {
            $projectGallery = [$project['image']];
        }
        ?>
        <div id="project-modal-<?= h($project['num']) ?>" class="project-modal fixed inset-0 z-40 hidden">
            <div class="absolute inset-0 bg-slate-950/50 backdrop-blur-sm" data-project-modal-close></div>

            <div class="relative flex min-h-full items-start justify-center overflow-y-auto p-4 pt-8 sm:items-center sm:p-6">
                <div class="relative max-h-[calc(100vh-2rem)] w-full max-w-2xl overflow-y-auto rounded-[28px] border border-line bg-white p-5 shadow-hero sm:max-h-[calc(100vh-3rem)] sm:p-6 md:p-7" data-project-modal-content>
                    <button
                        type="button"
                        class="absolute right-4 top-4 z-20 inline-flex h-10 w-10 items-center justify-center rounded-full border border-line bg-white/95 text-lg text-muted shadow-soft backdrop-blur-sm transition hover:text-heading focus:outline-none"
                        aria-label="<?= h($copy['selected_work']['close_label']) ?>"
                        data-project-modal-close>
                        ×
                    </button>

                    <div class="grid gap-5">
                        <div class="relative aspect-video overflow-hidden rounded-[24px] border border-line bg-[linear-gradient(145deg,rgba(31,111,235,0.12),rgba(234,242,251,0.7))]">
                            <?php if ($projectGallery !== []): ?>
                                <div class="project-carousel relative" data-project-carousel>
                                    <div class="flex transition-transform duration-500 ease-out" data-project-carousel-track>
                                        <?php foreach ($projectGallery as $imageIndex => $image): ?>
                                            <div class="min-w-full" data-project-carousel-slide>
                                                <img
                                                    src="<?= h($image) ?>"
                                                    alt="<?= h(sprintf($copy['selected_work']['image_alt'], $projectTitle, $imageIndex + 1)) ?>"
                                                    class="relative block h-full w-full rounded-[20px] object-cover object-top shadow-[0_18px_40px_rgba(17,24,39,0.12)]">
                                            </div>
                                        <?php endforeach; ?>
                                    </div>

                                    <span class="absolute right-4 top-4 z-10 rounded-full border border-white/80 bg-white/90 px-3 py-1 text-[0.72rem] font-bold uppercase tracking-[0.1em] text-muted"><?= h($project['year']) ?></span>

                                    <?php if (count($projectGallery) > 1): ?>
                                        <div class="pointer-events-none absolute inset-x-0 top-1/2 z-10 flex -translate-y-1/2 items-center justify-between px-3">
                                            <button
                                                type="button"
                                                class="pointer-events-auto inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/80 bg-white/92 text-heading shadow-soft backdrop-blur-sm transition hover:-translate-y-0.5 focus:outline-none"
                                                aria-label="<?= h($copy['selected_work']['previous_image']) ?>"
                                                data-project-carousel-prev>
                                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" aria-hidden="true">
                                                    <path d="m15 18-6-6 6-6"></path>
                                                </svg>
                                            </button>
                                            <button
                                                type="button"
                                                class="pointer-events-auto inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/80 bg-white/92 text-heading shadow-soft backdrop-blur-sm transition hover:-translate-y-0.5 focus:outline-none"
                                                aria-label="<?= h($copy['selected_work']['next_image']) ?>"
                                                data-project-carousel-next>
                                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" aria-hidden="true">
                                                    <path d="m9 18 6-6-6-6"></path>
                                                </svg>
                                            </button>
                                        </div>

                                        <div class="absolute inset-x-0 bottom-4 z-10 flex justify-center gap-2 px-4" data-project-carousel-dots>
                                            <?php foreach ($projectGallery as $imageIndex => $_image): ?>
                                                <button
                                                    type="button"
                                                    class="h-2.5 w-2.5 rounded-full bg-white/65 transition focus:outline-none"
                                                    aria-label="<?= h(sprintf($copy['selected_work']['open_image'], $imageIndex + 1)) ?>"
                                                    data-project-carousel-dot="<?= h((string) $imageIndex) ?>"></button>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <div aria-hidden="true" class="absolute inset-x-6 top-5 h-3 rounded-full bg-white/70"></div>
                                <div aria-hidden="true" class="absolute inset-x-10 top-11 h-2 rounded-full bg-white/50"></div>
                                <div class="relative flex h-full items-end justify-between p-5 sm:p-6">
                                    <span class="inline-flex h-16 w-16 items-center justify-center rounded-[20px] bg-white/80 text-[1.9rem] shadow-sm sm:h-[74px] sm:w-[74px] sm:text-[2.15rem]"><?= h($project['icon']) ?></span>
                                    <span class="rounded-full border border-white/70 bg-white/80 px-3 py-1 text-[0.72rem] font-bold uppercase tracking-[0.1em] text-muted"><?= h($project['year']) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="grid gap-3">
                            <div class="flex flex-wrap gap-3">
                                <span class="inline-flex min-h-[38px] items-center rounded-full border border-blue-500/20 bg-blue-500/12 px-3.5 text-[0.74rem] font-bold uppercase tracking-[0.1em] text-primary-deep"><?= h(project_category_label($project['category'], $locale)) ?></span>
                                <span class="inline-flex min-h-[38px] items-center rounded-full border border-line bg-white/80 px-3.5 text-[0.74rem] font-bold uppercase tracking-[0.1em] text-heading"><?= h(project_difficulty_label($project['difficulty'], $locale)) ?></span>
                            </div>
                            <h3 class="pr-10 font-serif text-[1.2rem] font-bold leading-tight text-heading sm:text-[1.35rem]"><?= h($projectTitle) ?></h3>
                            <p class="text-[1rem] leading-8 text-muted"><?= h($projectDescription) ?></p>
                        </div>

                        <div class="grid gap-3">
                            <p class="text-[0.74rem] font-bold uppercase tracking-[0.1em] text-primary"><?= h($copy['selected_work']['tech_stack']) ?></p>
                            <div class="flex flex-wrap gap-3">
                                <?php foreach ($project['primary_tags'] as $tag): ?>
                                    <span class="inline-flex min-h-[38px] items-center rounded-full border border-blue-500/20 bg-blue-500/12 px-3.5 text-[0.74rem] font-bold uppercase tracking-[0.1em] text-primary-deep"><?= h($tag) ?></span>
                                <?php endforeach; ?>
                                <?php foreach ($project['tags'] as $tag): ?>
                                    <span class="inline-flex min-h-[38px] items-center rounded-full border border-line bg-white/80 px-3.5 text-[0.74rem] font-bold uppercase tracking-[0.1em] text-heading"><?= h($tag) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <?php if (!empty($project['links'])): ?>
                            <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                                <?php foreach ($project['links'] as $link): ?>
                                    <a href="<?= h($link['url']) ?>" class="inline-flex min-h-[46px] w-full items-center justify-center gap-2.5 rounded-full border border-green-700/25 bg-green-600/15 px-[18px] text-[0.74rem] font-bold uppercase tracking-[0.1em] text-green-800 shadow-[0_10px_24px_rgba(22,163,74,0.16)] transition hover:-translate-y-0.5 focus:outline-none sm:w-auto">
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-green-700/20" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" focusable="false" class="h-3.5 w-3.5">
                                                <path d="M14 5h5v5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"></path>
                                                <path d="M10 14 19 5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"></path>
                                                <path d="M19 13v4a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h4" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"></path>
                                            </svg>
                                        </span>
                                        <span><?= h(project_link_label($link['label'], $locale)) ?></span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</section>

<section id="faq" class="relative z-10 mt-12 w-full md:mt-[72px] xl:mt-[88px]">
    <div class="mb-8 grid gap-3">
        <p class="text-[0.74rem] font-bold uppercase tracking-[0.1em] text-primary"><?= h($copy['faq']['eyebrow']) ?></p>
        <h2 class="font-serif text-[1.45rem] font-bold leading-[1.04] text-heading sm:text-[1.7rem] md:text-[2.1rem] xl:text-[2.5rem]"><?= h($copy['faq']['title']) ?></h2>
        <p class="text-[1.02rem] leading-8 text-muted"><?= h($copy['faq']['desc']) ?></p>
    </div>

    <div class="grid gap-[18px] md:grid-cols-2 xl:grid-cols-3">
        <?php foreach ($company['faq'] as $item): ?>
            <article class="grid gap-3.5 rounded-3xl border border-line bg-white/85 p-5 shadow-soft backdrop-blur-sm sm:p-6">
                <h3 class="font-serif text-[1.05rem] font-bold leading-tight text-heading"><?= h($item['q']) ?></h3>
                <p class="text-[1.02rem] leading-8 text-muted"><?= h($item['a']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section id="contact" class="relative z-10 mt-12 grid w-full gap-6 md:mt-[72px] xl:mt-[88px] lg:grid-cols-[minmax(0,1.1fr)_minmax(320px,0.9fr)] lg:items-start">
    <div class="grid gap-[18px]">
        <p class="text-[0.74rem] font-bold uppercase tracking-[0.1em] text-primary"><?= h($copy['contact']['eyebrow']) ?></p>
        <h2 class="font-serif text-[1.45rem] font-bold leading-[1.04] text-heading sm:text-[1.7rem] md:text-[2.1rem] xl:text-[2.5rem]"><?= h($copy['contact']['title']) ?></h2>
        <p class="text-[1.02rem] leading-8 text-muted"><?= h($copy['contact']['desc']) ?></p>
    </div>

    <aside class="grid gap-[18px] rounded-3xl border border-line bg-white/85 p-5 shadow-soft backdrop-blur-sm sm:p-6 md:p-7">
        <span class="text-[0.74rem] font-bold uppercase tracking-[0.1em] text-primary"><?= h($copy['contact']['quick_connect']) ?></span>
        <h3 class="font-serif text-[1.18rem] font-bold leading-tight text-heading md:text-[1.35rem] xl:text-[1.55rem]"><?= h($copy['contact']['quick_connect_title']) ?></h3>

        <div class="grid gap-4">
            <div>
                <span class="text-[0.74rem] font-bold uppercase tracking-[0.1em] text-primary"><?= h($copy['contact']['email']) ?></span>
                <p class="text-[1.02rem] leading-8 text-muted"><?= h($company['email']) ?></p>
            </div>
            <div>
                <span class="text-[0.74rem] font-bold uppercase tracking-[0.1em] text-primary"><?= h($copy['contact']['phone']) ?></span>
                <p><a href="tel:<?= h(str_replace(' ', '', $company['phone'])) ?>" class="text-[1.02rem] font-bold leading-8 text-green-700 transition hover:text-green-600 focus:outline-none"><?= h($company['phone']) ?></a></p>
            </div>
            <div>
                <span class="text-[0.74rem] font-bold uppercase tracking-[0.1em] text-primary"><?= h($copy['contact']['location']) ?></span>
                <p class="text-[1.02rem] leading-8 text-muted"><?= h($company['location']) ?></p>
            </div>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap">
            <a class="inline-flex min-h-[52px] w-full items-center justify-center rounded-full bg-primary px-5 text-[0.76rem] font-bold uppercase tracking-[0.08em] text-white shadow-button transition hover:-translate-y-0.5 focus:outline-none sm:w-auto sm:px-6 sm:text-[0.82rem] sm:tracking-[0.1em]" href="mailto:<?= h($company['email']) ?>">
                <?= h($company['email']) ?>
            </a>
            <a class="inline-flex min-h-[52px] w-full items-center justify-center rounded-full border border-green-700/30 bg-green-600/15 px-5 text-[0.76rem] font-bold uppercase tracking-[0.08em] text-green-700 transition hover:-translate-y-0.5 focus:outline-none sm:w-auto sm:px-6 sm:text-[0.82rem] sm:tracking-[0.1em]" href="tel:<?= h(str_replace(' ', '', $company['phone'])) ?>">
                <?= h($company['phone']) ?>
            </a>
        </div>
    </aside>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
