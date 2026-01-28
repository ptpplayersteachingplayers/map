<?php
/**
 * PTP Camp Product Template v9.8.0 CSS - MOBILE OPTIMIZED
 *
 * @version 9.8.0-MOBILE-OPT
 * @package PTP_Training_Platform
 */
?>
<style>
/* ========================================
   CRITICAL: MOBILE VISIBILITY FIX
======================================== */
/* Force body and html to expand on mobile */
html,
body {
    height: auto !important;
    min-height: 100vh !important;
    overflow-y: visible !important;
}

body.ptp-camp-page,
body.ptp-camp-product,
body.single-product.ptp-camp-page,
body.single-product.ptp-template-v9-8 {
    min-height: 100vh !important;
    height: auto !important;
    overflow-y: visible !important;
    overflow-x: hidden !important;
}

/* Expand ALL parent containers */
body.ptp-camp-page #page,
body.ptp-camp-page #content,
body.ptp-camp-page #primary,
body.ptp-camp-page #main,
body.ptp-camp-page .site,
body.ptp-camp-page .site-inner,
body.ptp-camp-page .site-content,
body.ptp-camp-page .content-area,
body.ptp-camp-page .site-main,
body.ptp-camp-page main,
body.ptp-camp-page article,
body.ptp-camp-page .entry-content,
body.ptp-camp-page .product,
body.ptp-camp-page div.product,
body.ptp-camp-page .woocommerce,
body.ptp-camp-page .product-container,
body.ptp-camp-page .product-wrapper,
body.ptp-camp-page .content-wrapper,
body.ptp-camp-page .page-wrapper,
body.ptp-camp-page .main-content,
body.ptp-camp-page #wrapper,
body.ptp-camp-page .wrapper,
body.ptp-camp-page .container,
body.ptp-camp-page .wrap {
    height: auto !important;
    min-height: 0 !important;
    max-height: none !important;
    overflow: visible !important;
    overflow-y: visible !important;
    overflow-x: hidden !important;
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    max-width: none !important;
    width: 100% !important;
    padding-left: 0 !important;
    padding-right: 0 !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
}

body.ptp-camp-page #secondary,
body.ptp-camp-page .sidebar {
    display: none !important;
}

body.ptp-camp-page .woocommerce-product-gallery,
body.ptp-camp-page div.product > div.images,
body.ptp-camp-page div.product > div.summary,
body.ptp-camp-page .woocommerce-tabs,
body.ptp-camp-page .related.products,
body.ptp-camp-page .product_meta,
body.ptp-camp-page #reviews,
body.ptp-camp-page .onsale {
    display: none !important;
}

/* ========================================
   WRAPPER - FULL WIDTH BREAKOUT
======================================== */
#ptp-camp-wrapper.ptp-v98 {
    font-family: 'Inter', sans-serif !important;
    background: #0A0A0A !important;
    color: #FFFFFF !important;
    -webkit-font-smoothing: antialiased !important;
    width: 100vw !important;
    max-width: 100vw !important;
    margin-left: calc(-50vw + 50%) !important;
    margin-right: calc(-50vw + 50%) !important;
    padding: 0 !important;
    height: auto !important;
    min-height: 0 !important;
    max-height: none !important;
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    overflow-x: hidden !important;
    overflow-y: visible !important;
    position: relative !important;
}

#ptp-camp-wrapper.ptp-v98 * {
    box-sizing: border-box !important;
}

#ptp-camp-wrapper.ptp-v98 > *,
#ptp-camp-wrapper.ptp-v98 section {
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    height: auto !important;
    overflow: visible !important;
}

/* ========================================
   CSS VARIABLES
======================================== */
:root {
    --gold: #FCB900;
    --black: #0A0A0A;
    --white: #FFFFFF;
    --gray-50: #FAFAFA;
    --gray-100: #F5F5F5;
    --gray-200: #E5E5E5;
    --gray-400: #A3A3AF;
    --gray-500: #737373;
    --gray-600: #525252;
    --gray-800: #262626;
    --gray-900: #171717;
    --green: #22C55E;
    --red: #EF4444;
    --font-display: 'Oswald', sans-serif;
    --font-body: 'Inter', sans-serif;
}

/* ========================================
   TYPOGRAPHY
======================================== */
.label {
    font-family: var(--font-display);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--gold);
}

.headline {
    font-family: var(--font-display);
    font-size: 28px;
    font-weight: 700;
    line-height: 1.0;
    text-transform: uppercase;
}

.headline span {
    color: var(--gold);
}

/* ========================================
   HERO SECTION - MOBILE OPTIMIZED 4:5
======================================== */
.hero {
    position: relative;
    width: 100%;
    aspect-ratio: 4/5;
    max-height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 0 16px 24px;
    overflow: hidden;
}

.hero-video {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: 1;
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.85) 70%);
    z-index: 2;
}

.hero-content {
    position: relative;
    z-index: 10;
}

.hero-top {
    position: absolute;
    top: 16px;
    left: 16px;
    right: 16px;
    display: flex;
    justify-content: space-between;
    gap: 8px;
    z-index: 10;
    flex-wrap: wrap;
}

.hero-badge-top {
    display: flex;
    align-items: center;
    gap: 5px;
    background: rgba(0,0,0,0.6);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    padding: 6px 10px;
    border-radius: 100px;
    color: var(--white);
    font-size: 11px;
    font-weight: 600;
}

/* HERO SOUND TOGGLE - Mobile Optimized */
.hero-sound-toggle {
    position: absolute;
    bottom: 90px;
    right: 16px;
    z-index: 50;
    width: 56px;
    height: 56px;
    background: rgba(0,0,0,0.7);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 2px solid rgba(252,185,0,0.4);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s;
    -webkit-tap-highlight-color: transparent;
}

.hero-sound-toggle:hover,
.hero-sound-toggle:active {
    background: rgba(0,0,0,0.9);
    border-color: var(--gold);
    transform: scale(1.05);
}

.hero-sound-toggle.unmuted {
    background: var(--gold);
    border-color: var(--gold);
}

.hero-sound-toggle svg {
    width: 24px;
    height: 24px;
    fill: var(--white);
    transition: fill 0.2s;
}

.hero-sound-toggle.unmuted svg {
    fill: var(--black);
}

.hero-badge {
    display: inline-block;
    background: var(--gold);
    color: var(--black);
    font-family: var(--font-display);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.5px;
    padding: 8px 14px;
    border-radius: 4px;
    margin-bottom: 12px;
}

.hero-headline {
    font-family: var(--font-display);
    font-size: 36px;
    font-weight: 700;
    color: var(--white);
    line-height: 0.95;
    text-transform: uppercase;
    margin-bottom: 10px;
}

.hero-headline span {
    color: var(--gold);
}

.hero-sub {
    color: rgba(255,255,255,0.85);
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 16px;
    line-height: 1.4;
}

.hero-sub strong {
    color: var(--white);
}

.hero-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 16px;
}

.pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.25);
    color: var(--white);
    font-size: 11px;
    font-weight: 600;
    padding: 6px 10px;
    border-radius: 100px;
}

.pill svg {
    width: 13px;
    height: 13px;
    fill: currentColor;
}

/* ========================================
   URGENCY BANNER - Mobile Optimized
======================================== */
.urgency {
    background: linear-gradient(90deg, #B91C1C, #DC2626);
    color: var(--white);
    padding: 12px 14px;
    border-radius: 8px;
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
}

.urgency-text {
    font-size: 12px;
    font-weight: 700;
}

.urgency-text strong {
    color: var(--gold);
}

.countdown {
    display: flex;
    gap: 5px;
}

.countdown-box {
    background: rgba(0,0,0,0.3);
    padding: 5px 8px;
    border-radius: 4px;
    text-align: center;
    min-width: 40px;
}

.countdown-num {
    font-family: var(--font-display);
    font-size: 16px;
    font-weight: 700;
    display: block;
}

.countdown-label {
    font-size: 8px;
    text-transform: uppercase;
    opacity: 0.7;
}

/* ========================================
   CTA BUTTONS - Mobile Optimized
======================================== */
.cta-primary {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    background: var(--gold);
    color: var(--black);
    font-family: var(--font-display);
    font-size: 15px;
    font-weight: 700;
    padding: 16px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: transform 0.2s, background 0.2s;
    min-height: 56px;
}

.cta-primary:active {
    transform: scale(0.98);
}

.cta-price {
    background: var(--black);
    color: var(--gold);
    padding: 4px 10px;
    border-radius: 4px;
    font-size: 13px;
}

.guarantee {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    color: rgba(255,255,255,0.65);
    font-size: 11px;
    margin-top: 10px;
}

.guarantee svg {
    fill: var(--green);
}

/* ========================================
   SECTIONS
======================================== */
section {
    padding: 40px 16px;
    width: 100%;
}

.bg-white {
    background: var(--white);
    color: var(--gray-900);
}

.bg-gray {
    background: var(--gray-50);
    color: var(--gray-900);
}

.bg-dark {
    background: var(--gray-900);
}

.bg-black {
    background: var(--black);
}

.section-header {
    margin-bottom: 20px;
}

.section-header.center {
    text-align: center;
}

/* ========================================
   MISSION QUOTE
======================================== */
.mission {
    padding: 40px 16px;
    text-align: center;
    background: var(--black);
}

.mission-quote {
    font-family: var(--font-display);
    font-size: 22px;
    font-weight: 700;
    line-height: 1.15;
    color: var(--white);
    margin-bottom: 14px;
}

.mission-quote span {
    color: var(--gold);
}

.mission-author {
    color: var(--gray-400);
    font-size: 13px;
    line-height: 1.5;
}

.mission-author strong {
    color: var(--white);
    display: block;
}

/* ========================================
   VIDEO REELS - Mobile Optimized
======================================== */
.reels {
    padding: 32px 0;
    background: var(--black);
    width: 100%;
}

.reels-header {
    padding: 0 16px;
    margin-bottom: 16px;
}

.reels-header .headline {
    color: var(--white);
    font-size: 24px;
    margin-top: 4px;
}

.reels-scroll {
    display: flex;
    gap: 10px;
    overflow-x: auto;
    padding: 0 16px 16px;
    -webkit-overflow-scrolling: touch;
    scroll-snap-type: x mandatory;
    scrollbar-width: none;
}

.reels-scroll::-webkit-scrollbar {
    display: none;
}

.reel {
    flex-shrink: 0;
    width: 160px;
    scroll-snap-align: start;
}

.reel-wrap {
    position: relative;
    aspect-ratio: 9/16;
    border-radius: 12px;
    overflow: hidden;
    background: var(--gray-800);
    cursor: pointer;
}

.reel video {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.reel-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.35);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: opacity 0.3s;
}

.reel.playing .reel-overlay {
    opacity: 0;
    pointer-events: none;
}

.reel-play {
    width: 48px;
    height: 48px;
    background: var(--gold);
    border: none;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: transform 0.2s;
}

.reel-play svg {
    width: 18px;
    height: 18px;
    fill: var(--black);
    margin-left: 2px;
}

.reel-sound {
    position: absolute;
    bottom: 8px;
    right: 8px;
    width: 40px;
    height: 40px;
    background: rgba(0,0,0,0.7);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: 2px solid rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    opacity: 0;
    transition: opacity 0.3s, background 0.2s;
    -webkit-tap-highlight-color: transparent;
}

.reel.playing .reel-sound {
    opacity: 1;
}

.reel-sound:active {
    transform: scale(0.95);
}

.reel-sound svg {
    width: 16px;
    height: 16px;
    fill: var(--white);
}

.reel-sound.unmuted {
    background: var(--gold);
    border-color: var(--gold);
}

.reel-sound.unmuted svg {
    fill: var(--black);
}

.reel-caption {
    color: var(--white);
    font-size: 11px;
    font-weight: 600;
    text-align: center;
    margin-top: 8px;
    line-height: 1.3;
}

/* ========================================
   STATS BAR
======================================== */
.stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    padding: 28px 16px;
    background: var(--gold);
}

.stat {
    text-align: center;
}

.stat-value {
    font-family: var(--font-display);
    font-size: 28px;
    font-weight: 700;
    color: var(--black);
}

.stat-label {
    font-size: 10px;
    font-weight: 600;
    color: var(--black);
    opacity: 0.7;
    text-transform: uppercase;
}

/* ========================================
   DIFFERENTIATORS
======================================== */
.diff-grid {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.diff-card {
    background: var(--gray-800);
    border-left: 4px solid var(--gold);
    border-radius: 0 10px 10px 0;
    padding: 20px 16px;
}

.diff-eyebrow {
    font-family: var(--font-display);
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 1.5px;
    color: var(--gold);
    margin-bottom: 6px;
}

.diff-title {
    font-family: var(--font-display);
    font-size: 18px;
    font-weight: 700;
    text-transform: uppercase;
    color: var(--white);
    margin-bottom: 8px;
    line-height: 1.1;
}

.diff-desc {
    color: var(--gray-400);
    font-size: 13px;
    line-height: 1.5;
}

.diff-desc strong {
    color: var(--gold);
}

/* ========================================
   GALLERY - Mobile Optimized
======================================== */
.gallery {
    padding: 32px 0;
    background: var(--black);
}

.gallery-header {
    padding: 0 16px;
    margin-bottom: 14px;
}

.gallery-scroll {
    display: flex;
    gap: 8px;
    overflow-x: auto;
    padding: 0 16px 16px;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
    scroll-snap-type: x mandatory;
}

.gallery-scroll::-webkit-scrollbar {
    display: none;
}

.gallery-item {
    flex-shrink: 0;
    width: 240px;
    aspect-ratio: 4/3;
    border-radius: 10px;
    overflow: hidden;
    scroll-snap-align: start;
}

.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 4px;
    padding: 0 16px;
}

.gallery-grid-item {
    aspect-ratio: 1;
    overflow: hidden;
    border-radius: 8px;
}

.gallery-grid-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.gallery-grid-item.wide {
    grid-column: span 2;
    aspect-ratio: 2/1;
}

/* ========================================
   WORLD CUP EXPERIENCE
======================================== */
.wc-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 8px;
}

.wc-card {
    background: var(--white);
    border: 2px solid var(--gray-200);
    border-radius: 10px;
    padding: 18px 14px;
    text-align: center;
}

.wc-icon {
    font-size: 32px;
    margin-bottom: 6px;
}

.wc-title {
    font-family: var(--font-display);
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    color: var(--gray-800);
}

/* ========================================
   WEEK SCHEDULE - Mobile Optimized
======================================== */
.week-scroll {
    display: flex;
    gap: 10px;
    overflow-x: auto;
    padding: 0 16px 16px;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
    scroll-snap-type: x mandatory;
}

.week-scroll::-webkit-scrollbar {
    display: none;
}

.week-card {
    flex-shrink: 0;
    width: 240px;
    background: var(--white);
    border: 2px solid var(--gray-200);
    border-radius: 10px;
    overflow: hidden;
    scroll-snap-align: start;
}

.week-card.highlight {
    border-color: var(--gold);
    box-shadow: 0 0 0 2px rgba(252,185,0,0.2);
}

.week-header {
    background: var(--gray-900);
    color: var(--white);
    padding: 12px 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.week-card.highlight .week-header {
    background: var(--gold);
    color: var(--black);
}

.week-day {
    font-family: var(--font-display);
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
}

.week-theme {
    font-size: 10px;
    font-weight: 700;
    background: rgba(255,255,255,0.2);
    padding: 3px 7px;
    border-radius: 4px;
}

.week-card.highlight .week-theme {
    background: rgba(0,0,0,0.2);
}

.week-body {
    padding: 14px;
}

.week-skill {
    display: inline-block;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 0.5px;
    color: #B45309;
    background: #FEF3C7;
    padding: 4px 7px;
    border-radius: 4px;
    margin-bottom: 7px;
}

.week-focus {
    font-weight: 700;
    font-size: 13px;
    color: var(--gray-900);
    margin-bottom: 4px;
    line-height: 1.2;
}

.week-desc {
    font-size: 12px;
    color: var(--gray-500);
    line-height: 1.4;
}

/* ========================================
   DAILY SCHEDULE
======================================== */
.schedule-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--gray-800);
    color: var(--white);
    font-family: var(--font-display);
    font-size: 12px;
    font-weight: 700;
    padding: 8px 14px;
    border-radius: 100px;
    margin-bottom: 16px;
}

.schedule-badge svg {
    fill: currentColor;
}

.schedule-list {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.schedule-item {
    display: flex;
    gap: 10px;
    padding: 12px 14px;
    background: var(--white);
    border-radius: 6px;
}

.schedule-item:nth-child(odd) {
    background: var(--gray-50);
}

.schedule-time {
    flex-shrink: 0;
    width: 55px;
    font-family: var(--font-display);
    font-size: 11px;
    font-weight: 700;
    color: var(--gray-400);
}

.schedule-tag {
    display: inline-block;
    font-size: 8px;
    font-weight: 700;
    letter-spacing: 0.5px;
    padding: 2px 5px;
    border-radius: 3px;
    margin-bottom: 2px;
}

.tag-arrival { background: #DBEAFE; color: #1D4ED8; }
.tag-warmup { background: #FEF3C7; color: #B45309; }
.tag-skill { background: #D1FAE5; color: #047857; }
.tag-gameplay { background: #FCE7F3; color: #BE185D; }
.tag-lunch { background: #E0E7FF; color: #4338CA; }
.tag-tournament { background: #FEE2E2; color: #B91C1C; }
.tag-pickup { background: #F3E8FF; color: #7C3AED; }

.schedule-activity {
    font-weight: 600;
    font-size: 12px;
    color: var(--gray-900);
    line-height: 1.3;
}

.schedule-desc {
    font-size: 11px;
    color: var(--gray-500);
    line-height: 1.3;
}

/* ========================================
   COACHES - Mobile Optimized
======================================== */
.coaches-scroll {
    display: flex;
    gap: 10px;
    overflow-x: auto;
    padding: 0 16px 16px;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
    scroll-snap-type: x mandatory;
}

.coaches-scroll::-webkit-scrollbar {
    display: none;
}

.coach {
    flex-shrink: 0;
    width: 130px;
    text-align: center;
    scroll-snap-align: start;
}

.coach-photo {
    width: 130px;
    height: 170px;
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 8px;
    position: relative;
}

.coach-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.coach-badge {
    position: absolute;
    bottom: 6px;
    left: 6px;
    right: 6px;
    background: var(--gold);
    color: var(--black);
    font-size: 8px;
    font-weight: 700;
    padding: 3px;
    border-radius: 4px;
}

.coach-name {
    font-family: var(--font-display);
    font-size: 12px;
    font-weight: 700;
    color: var(--white);
    margin: 0;
}

.coach-school {
    font-size: 10px;
    color: var(--gray-400);
}

/* ========================================
   TRUST BAR
======================================== */
.trust {
    display: flex;
    justify-content: space-around;
    padding: 20px 16px;
    background: var(--white);
    border-top: 1px solid var(--gray-200);
    border-bottom: 1px solid var(--gray-200);
}

.trust-item {
    text-align: center;
}

.trust-icon {
    width: 32px;
    height: 32px;
    background: var(--gold);
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 5px;
}

.trust-icon svg {
    width: 16px;
    height: 16px;
    fill: var(--black);
}

.trust-value {
    font-family: var(--font-display);
    font-size: 14px;
    font-weight: 700;
    color: var(--gray-900);
}

.trust-label {
    font-size: 9px;
    color: var(--gray-500);
}

/* ========================================
   WHAT'S INCLUDED
======================================== */
.included-list {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.included-item {
    display: flex;
    align-items: center;
    gap: 10px;
    background: var(--white);
    border: 1px solid var(--gray-200);
    border-radius: 8px;
    padding: 12px 14px;
}

.included-check {
    width: 20px;
    height: 20px;
    background: var(--green);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.included-check svg {
    width: 11px;
    height: 11px;
    fill: var(--white);
}

.included-text {
    font-size: 13px;
    font-weight: 500;
    color: var(--gray-900);
}

.bring-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 7px;
    margin-top: 20px;
}

.bring-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 500;
    padding: 9px 10px;
    background: var(--gray-100);
    border-radius: 6px;
    color: var(--gray-900);
}

.bring-item.required {
    background: #FEF2F2;
    border: 1px solid #FECACA;
}

/* ========================================
   REVIEWS - Mobile Optimized
======================================== */
.reviews-scroll {
    display: flex;
    gap: 10px;
    overflow-x: auto;
    padding: 0 16px 16px;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
    scroll-snap-type: x mandatory;
}

.reviews-scroll::-webkit-scrollbar {
    display: none;
}

.review {
    flex-shrink: 0;
    width: 260px;
    background: var(--white);
    border: 1px solid var(--gray-200);
    border-radius: 10px;
    padding: 16px;
    scroll-snap-align: start;
}

.review-header {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 10px;
}

.review-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    object-fit: cover;
}

.review-name {
    font-weight: 600;
    font-size: 12px;
    color: var(--gray-900);
}

.review-stars {
    color: var(--gold);
    font-size: 10px;
}

.review-text {
    font-size: 12px;
    color: var(--gray-600);
    line-height: 1.5;
    margin: 0;
}

.review-text strong {
    color: var(--gray-900);
}

/* ========================================
   LOCATION
======================================== */
.location-card {
    background: var(--white);
    border: 1px solid var(--gray-200);
    border-radius: 12px;
    overflow: hidden;
}

.location-map {
    height: 160px;
    background: var(--gray-100);
}

.location-map iframe {
    width: 100%;
    height: 100%;
    border: 0;
}

.location-info {
    padding: 16px;
}

.location-row {
    display: flex;
    gap: 10px;
    padding: 9px 0;
    border-bottom: 1px solid var(--gray-100);
    font-size: 12px;
    color: var(--gray-900);
}

.location-row:last-child {
    border-bottom: none;
}

.location-row svg {
    width: 16px;
    height: 16px;
    fill: var(--gold);
    flex-shrink: 0;
}

.location-row strong {
    display: block;
    font-size: 12px;
}

.location-row span {
    color: var(--gray-500);
    font-size: 11px;
}

.location-btn {
    width: 100%;
    background: var(--gray-900);
    color: var(--white);
    font-weight: 600;
    font-size: 12px;
    padding: 11px;
    border: none;
    border-radius: 7px;
    margin-top: 10px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    text-decoration: none;
    min-height: 48px;
}

/* ========================================
   PRICING - Mobile Optimized
======================================== */
.pricing-banner {
    background: linear-gradient(90deg, #B91C1C, #DC2626);
    color: var(--white);
    text-align: center;
    padding: 12px 16px;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 16px;
    border-radius: 8px;
}

.pricing-banner strong {
    color: var(--gold);
}

.pricing-cards {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.pricing-card {
    background: var(--white);
    border: 2px solid var(--gray-200);
    border-radius: 14px;
    padding: 20px 16px;
    position: relative;
}

.pricing-card.featured {
    border-color: var(--gold);
    box-shadow: 0 0 0 2px rgba(252,185,0,0.2);
}

.pricing-badge {
    position: absolute;
    top: -9px;
    left: 50%;
    transform: translateX(-50%);
    background: var(--gold);
    color: var(--black);
    font-family: var(--font-display);
    font-size: 9px;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 100px;
}

.pricing-header {
    text-align: center;
    margin-bottom: 14px;
}

.pricing-name {
    font-family: var(--font-display);
    font-size: 16px;
    font-weight: 700;
    text-transform: uppercase;
    color: var(--gray-900);
}

.pricing-price {
    font-family: var(--font-display);
    font-size: 36px;
    font-weight: 700;
    color: var(--gray-900);
}

.pricing-per {
    font-size: 12px;
    color: var(--gray-500);
}

.pricing-savings {
    display: inline-block;
    background: #DCFCE7;
    color: #16A34A;
    font-size: 11px;
    font-weight: 600;
    padding: 3px 9px;
    border-radius: 100px;
    margin-top: 5px;
}

.pricing-features {
    list-style: none;
    margin-bottom: 14px;
    padding: 0;
}

.pricing-features li {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 12px;
    padding: 7px 0;
    border-bottom: 1px solid var(--gray-100);
    color: var(--gray-600);
}

.pricing-features li:last-child {
    border-bottom: none;
}

.pricing-features svg {
    width: 14px;
    height: 14px;
    fill: var(--green);
    flex-shrink: 0;
}

.pricing-btn {
    width: 100%;
    background: var(--gray-900);
    color: var(--white);
    font-family: var(--font-display);
    font-size: 13px;
    font-weight: 700;
    padding: 13px;
    border: none;
    border-radius: 7px;
    cursor: pointer;
    transition: background 0.2s;
    min-height: 48px;
}

.pricing-btn:active {
    transform: scale(0.98);
}

.pricing-card.featured .pricing-btn {
    background: var(--gold);
    color: var(--black);
}

/* ========================================
   FAQ - Mobile Optimized
======================================== */
.faq-list {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.faq-item {
    background: var(--white);
    border: 1px solid var(--gray-200);
    border-radius: 8px;
    overflow: hidden;
}

.faq-q {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    background: none;
    border: none;
    padding: 14px;
    text-align: left;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    color: var(--gray-900);
    min-height: 52px;
}

.faq-q svg {
    width: 16px;
    height: 16px;
    color: var(--gray-400);
    flex-shrink: 0;
    transition: transform 0.2s;
}

.faq-item.open .faq-q svg {
    transform: rotate(180deg);
}

.faq-a {
    display: none;
    padding: 0 14px 14px;
    font-size: 12px;
    color: var(--gray-600);
    line-height: 1.6;
}

.faq-item.open .faq-a {
    display: block;
}

.faq-a strong {
    color: var(--gray-900);
}

.faq-a a {
    color: var(--gold);
    text-decoration: none;
}

/* ========================================
   FINAL CTA
======================================== */
.final-cta {
    padding: 40px 16px;
    text-align: center;
    background: var(--black);
}

.final-headline {
    font-family: var(--font-display);
    font-size: 28px;
    font-weight: 700;
    color: var(--white);
    text-transform: uppercase;
    line-height: 1.0;
    margin-bottom: 10px;
}

.final-headline span {
    color: var(--gold);
}

.final-sub {
    color: var(--gray-400);
    font-size: 13px;
    margin-bottom: 16px;
}

.final-urgency {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(252,185,0,0.15);
    border: 1px solid var(--gold);
    color: var(--gold);
    font-size: 11px;
    font-weight: 600;
    padding: 8px 14px;
    border-radius: 100px;
    margin-bottom: 14px;
}

.final-btn {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    background: var(--gold);
    color: var(--black);
    font-family: var(--font-display);
    font-size: 15px;
    font-weight: 700;
    padding: 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.2s;
    min-height: 56px;
}

.final-btn:active {
    transform: scale(0.98);
}

.final-guarantee {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    color: var(--gray-500);
    font-size: 10px;
    margin-top: 10px;
}

.final-guarantee svg {
    fill: var(--green);
}

/* ========================================
   STICKY FOOTER - Mobile Only
======================================== */
.sticky {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    z-index: 1000;
    background: var(--white);
    border-top: 1px solid var(--gray-200);
    padding: 10px 16px;
    padding-bottom: calc(10px + env(safe-area-inset-bottom));
    display: none;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 -4px 20px rgba(0,0,0,0.1);
}

.sticky.visible {
    display: flex;
}

.sticky-left {
    display: flex;
    flex-direction: column;
}

.sticky-price {
    font-family: var(--font-display);
    font-size: 18px;
    font-weight: 700;
    color: var(--gray-900);
}

.sticky-date {
    font-size: 10px;
    color: var(--gray-500);
}

.sticky-btn {
    background: var(--gold);
    color: var(--black);
    font-family: var(--font-display);
    font-size: 12px;
    font-weight: 700;
    padding: 11px 18px;
    border: none;
    border-radius: 7px;
    cursor: pointer;
    min-height: 44px;
}

/* ========================================
   TABLET RESPONSIVE (768px+)
======================================== */
@media (min-width: 768px) {
    .hero {
        aspect-ratio: 16/9;
        padding: 0 32px 40px;
    }

    .hero-headline {
        font-size: 56px;
    }

    .headline {
        font-size: 36px;
    }

    section {
        padding: 56px 32px;
    }

    .diff-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .wc-grid {
        grid-template-columns: repeat(4, 1fr);
    }

    .pricing-cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }

    .sticky {
        display: none !important;
    }

    .gallery-grid {
        grid-template-columns: repeat(4, 1fr);
    }
}

/* ========================================
   DESKTOP RESPONSIVE (1024px+)
======================================== */
@media (min-width: 1024px) {
    .hero {
        padding: 0 48px 56px;
    }

    .hero-headline {
        font-size: 72px;
    }

    .headline {
        font-size: 44px;
    }

    section {
        padding: 72px 48px;
    }

    .faq-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    /* Full-width reels on desktop */
    .reels {
        padding: 56px 0;
    }

    .reels-header {
        max-width: 1200px;
        margin: 0 auto 32px;
        padding: 0 48px;
    }

    .reels-scroll {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 48px;
        gap: 16px;
        justify-content: center;
        flex-wrap: wrap;
        overflow-x: visible;
        scroll-snap-type: none;
    }

    .reel {
        width: 220px;
        flex-shrink: 1;
    }

    .reel-wrap {
        border-radius: 16px;
        cursor: pointer;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .reel-wrap:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 40px rgba(252, 185, 0, 0.2);
    }

    .reel-play {
        width: 56px;
        height: 56px;
    }

    .reel-play svg {
        width: 22px;
        height: 22px;
    }

    .reel-sound {
        width: 48px;
        height: 48px;
        bottom: 12px;
        right: 12px;
    }

    .reel-sound svg {
        width: 18px;
        height: 18px;
    }

    .reel-caption {
        font-size: 13px;
        margin-top: 12px;
        text-align: center;
    }
}

/* ========================================
   TOUCH DEVICE OPTIMIZATIONS
======================================== */
@media (hover: none) and (pointer: coarse) {
    .reel-sound {
        opacity: 0.8;
    }

    .reel.playing .reel-sound {
        opacity: 1;
    }
}

/* ========================================
   MOBILE HEIGHT EXPANSION (EXTRA SAFETY)
======================================== */
@media (max-width: 767px) {
    /* Force expansion on mobile */
    html,
    body,
    body.ptp-camp-page,
    body.ptp-camp-page #page,
    body.ptp-camp-page #content,
    body.ptp-camp-page .site,
    body.ptp-camp-page .site-content,
    body.ptp-camp-page main,
    body.ptp-camp-page article,
    body.ptp-camp-page .product {
        height: auto !important;
        min-height: 0 !important;
        max-height: none !important;
        overflow-y: visible !important;
    }

    /* Ensure PTP wrapper expands fully */
    #ptp-camp-wrapper.ptp-v98 {
        min-height: 100vh !important;
        height: auto !important;
    }

    /* All sections should expand */
    #ptp-camp-wrapper.ptp-v98 section,
    #ptp-camp-wrapper.ptp-v98 .hero,
    #ptp-camp-wrapper.ptp-v98 .reels,
    #ptp-camp-wrapper.ptp-v98 .stats,
    #ptp-camp-wrapper.ptp-v98 .mission,
    #ptp-camp-wrapper.ptp-v98 .gallery {
        height: auto !important;
        min-height: auto !important;
        overflow: visible !important;
    }
}
</style>
