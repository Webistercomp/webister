<?php

declare(strict_types=1);
?>
<!doctype html>
<html lang="<?= h($locale) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= h($pageDescription) ?>">
    <title><?= h($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    screens: {
                        nav: '992px',
                    },
                    colors: {
                        ink: '#12263a',
                        heading: '#173b72',
                        muted: '#5c7187',
                        primary: '#1f6feb',
                        'primary-deep': '#174ea6',
                        line: '#d8e5f2',
                        'line-strong': '#b6cbe1',
                        'surface-muted': '#f4f8fc',
                        'surface-strong': '#eaf2fb',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
                        serif: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
                    },
                    boxShadow: {
                        soft: '0 20px 50px rgba(18, 38, 58, 0.08)',
                        hero: '0 30px 90px rgba(23, 59, 114, 0.12)',
                        glass: '0 18px 42px rgba(8, 18, 42, 0.24)',
                        button: '0 16px 32px rgba(31, 111, 235, 0.22)',
                        whatsapp: '0 18px 38px rgba(22, 101, 52, 0.24)',
                    },
                    keyframes: {
                        ambientOne: {
                            '0%': { transform: 'translate3d(-6vw, -4vh, 0) scale(1)' },
                            '35%': { transform: 'translate3d(3vw, 6vh, 0) scale(1.08)' },
                            '65%': { transform: 'translate3d(-10vw, 14vh, 0) scale(0.94)' },
                            '100%': { transform: 'translate3d(7vw, -2vh, 0) scale(1.04)' },
                        },
                        ambientTwo: {
                            '0%': { transform: 'translate3d(-2vw, 0, 0) scale(1)' },
                            '30%': { transform: 'translate3d(12vw, -10vh, 0) scale(0.9)' },
                            '68%': { transform: 'translate3d(18vw, 12vh, 0) scale(1.06)' },
                            '100%': { transform: 'translate3d(3vw, 18vh, 0) scale(0.96)' },
                        },
                        ambientThree: {
                            '0%': { transform: 'translate3d(0, 0, 0) scale(0.96)' },
                            '42%': { transform: 'translate3d(-8vw, -12vh, 0) scale(1.08)' },
                            '75%': { transform: 'translate3d(5vw, -4vh, 0) scale(0.92)' },
                            '100%': { transform: 'translate3d(-4vw, 10vh, 0) scale(1.02)' },
                        },
                        stripScroll: {
                            from: { transform: 'translateX(0)' },
                            to: { transform: 'translateX(-25%)' },
                        },
                    },
                    animation: {
                        'ambient-one': 'ambientOne 28s ease-in-out infinite alternate',
                        'ambient-two': 'ambientTwo 34s ease-in-out infinite alternate',
                        'ambient-three': 'ambientThree 22s ease-in-out infinite alternate',
                        'strip-scroll': 'stripScroll 32s linear infinite',
                    },
                },
            },
        };
    </script>
</head>
<body class="min-h-screen overflow-x-hidden bg-[radial-gradient(circle_at_top_left,rgba(31,111,235,0.16),transparent_24%),linear-gradient(180deg,#fcfdff_0%,#f6faff_45%,#eef4fb_100%)] font-sans text-ink">
<main class="relative isolate w-full px-4 pb-14 pt-5 sm:px-6 md:px-10 md:pb-16 md:pt-8 lg:px-14 xl:px-24 2xl:px-[200px]">
