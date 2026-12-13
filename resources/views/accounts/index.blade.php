
@extends('layouts.app')

@section('title', '')

@push('head')
<style>
/* CIZPAY_UNIFIED_MOBILE_PALETTE_V2 */
/* =========================================================
   GROW97 — PREMIUM UPI ACCOUNTS
   Compact dashboard design system
========================================================= */

.accounts-page {
    --purple: #0f8f7a;
    --purple-dark: #087865;
    --text: #273249;
    --muted: #818b9d;
    --border: #e9e8ef;

    width: 100%;
    max-width: 1550px;
    margin: 0 auto;
    color: var(--text);

    background:
        radial-gradient(ellipse at 0% 0%, rgba(169,145,235,.11), transparent 34%),
        radial-gradient(ellipse at 100% 20%, rgba(248,185,154,.09), transparent 32%),
        radial-gradient(ellipse at 55% 100%, rgba(112,204,165,.08), transparent 34%),
        linear-gradient(180deg, #fcfaff 0%, #fffdfb 52%, #f8fcf9 100%);
}

.accounts-page,
.accounts-page * {
    box-sizing: border-box;
}

main:has(.accounts-page) {
    padding-top: 23px !important;
    padding-left: 12px !important;
    padding-right: 12px !important;
}

main:has(.accounts-page) > .flex.flex-wrap.items-end.justify-between.gap-4.mb-8 {
    display: none !important;
}

.accounts-page svg {
    display: block;
    flex-shrink: 0;
}

/* =========================================================
   HERO BANNER
========================================================= */

.accounts-hero {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    margin-bottom: 19px;
    padding: 17px 19px 15px;
    border: 1px solid rgba(101,75,210,.17);
    border-radius: 16px;
    color: #fff;

    background:
        radial-gradient(circle at 94% 0%, rgba(255,255,255,.19), transparent 33%),
        linear-gradient(112deg, #5140b8 0%, #674dc9 55%, #795fd4 100%);

    box-shadow: 0 6px 18px rgba(91,66,184,.12);
    animation: accountsFadeUp .45s ease both;
}

.accounts-hero::before {
    content: "";
    position: absolute;
    z-index: -1;
    top: -120px;
    right: -45px;
    width: 190px;
    height: 190px;
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 50%;
    box-shadow:
        0 0 0 20px rgba(255,255,255,.03),
        0 0 0 42px rgba(255,255,255,.025);
    pointer-events: none;
}

.accounts-hero::after {
    content: "";
    position: absolute;
    z-index: -1;
    right: 25%;
    bottom: -120px;
    width: 155px;
    height: 155px;
    border: 1px solid rgba(255,255,255,.10);
    border-radius: 50%;
    pointer-events: none;
}

.accounts-hero-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.accounts-hero-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

.accounts-hero-icon {
    display: grid;
    place-items: center;
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    border: 1px solid rgba(255,255,255,.3);
    border-radius: 12px;
    color: #fff;
    background: rgba(255,255,255,.16);
    box-shadow: inset 0 1px 0 rgba(255,255,255,.15);
}

.accounts-hero-icon svg {
    width: 23px;
    height: 23px;
}

.accounts-hero-title {
    color: #fff;
    font-size: 26px;
    font-weight: 850;
    line-height: 1.2;
    letter-spacing: -.6px;
}

.accounts-hero-description {
    max-width: 650px;
    margin-top: 4px;
    color: rgba(255,255,255,.86);
    font-size: 13px;
    font-weight: 500;
    line-height: 1.5;
}

.accounts-hero-add {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 41px;
    padding: 9px 14px;
    flex-shrink: 0;
    border: 1px solid rgba(255,255,255,.43);
    border-radius: 10px;
    color: #5941bd;
    background: #fff;
    font-size: 12px;
    font-weight: 850;
    text-decoration: none;
    transition: transform .2s ease, background .2s ease;
}

.accounts-hero-add:hover {
    color: #4932a9;
    background: #f5f1ff;
    transform: translateY(-2px);
}

.accounts-hero-add svg {
    width: 17px;
    height: 17px;
}

/* =========================================================
   HERO OVERVIEW
========================================================= */

.accounts-hero-stats {
    display: grid;
    grid-template-columns: repeat(3,minmax(0,1fr));
    gap: 10px;
    margin-top: 15px;
}

.accounts-hero-stat {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
    min-height: 61px;
    padding: 9px 11px;
    border: 1px solid rgba(255,255,255,.20);
    border-radius: 11px;
    background: rgba(255,255,255,.12);
    animation: accountsStatIn .5s ease both;
}

.accounts-hero-stat:nth-child(1) { animation-delay: .04s; }
.accounts-hero-stat:nth-child(2) { animation-delay: .10s; }
.accounts-hero-stat:nth-child(3) { animation-delay: .16s; }

.accounts-hero-stat-icon {
    display: grid;
    place-items: center;
    width: 34px;
    height: 34px;
    flex-shrink: 0;
    border-radius: 9px;
    color: #6049c8;
    background: #e7f8f3;
}

.accounts-hero-stat:nth-child(2) .accounts-hero-stat-icon {
    color: #12845a;
    background: #ddf7e9;
}

.accounts-hero-stat:nth-child(3) .accounts-hero-stat-icon {
    color: #a36a16;
    background: #fff0d2;
}

.accounts-hero-stat-icon svg {
    width: 17px;
    height: 17px;
}

.accounts-hero-stat-content {
    min-width: 0;
}

.accounts-hero-stat-value {
    color: #fff;
    font-size: 17px;
    font-weight: 850;
    line-height: 1.2;
    overflow-wrap: anywhere;
}

.accounts-hero-stat-label {
    margin-top: 3px;
    color: rgba(255,255,255,.85);
    font-size: 10px;
    font-weight: 700;
    line-height: 1.3;
}

/* =========================================================
   ROTATION CARD
========================================================= */

.account-rotation-card {
    margin: 0 0 21px !important;
    padding: 15px !important;
    border: 1px solid #e6e4ef;
    border-radius: 14px !important;
    background: #fff;
    box-shadow: 0 3px 12px rgba(35,35,65,.035);
    animation: accountsFadeUp .5s ease both;
}

.account-rotation-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
}

.account-rotation-icon {
    display: grid;
    place-items: center;
    width: 35px;
    height: 35px;
    flex-shrink: 0;
    border-radius: 10px;
    color: #654bd2;
    background: #f0ecff;
}

.account-rotation-icon svg {
    width: 18px;
    height: 18px;
}

.account-rotation-title {
    color: #303b51;
    font-size: 14px;
    font-weight: 850;
}

.account-rotation-description {
    margin-top: 3px;
    color: #8991a0;
    font-size: 11px;
}

.account-rotation-options {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 10px;
    width: 100%;
}

.account-rotation-options label {
    display: block;
    width: 100%;
    cursor: pointer;
}

.account-rotation-options input {
    position: absolute;
    width: 1px;
    height: 1px;
    opacity: 0;
    pointer-events: none;
}

.account-rotation-options .rotation-button {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    width: 100%;
    min-height: 45px;
    padding: 9px 12px;
    border: 1px solid #e0e2eb;
    border-radius: 10px;
    color: #46536b;
    background: #f8f8fb;
    font-size: 12px;
    font-weight: 800;
    text-align: center;
    transition: background .2s ease, border-color .2s ease, transform .2s ease;
}

.account-rotation-options .rotation-button svg {
    width: 18px;
    height: 18px;
}

.account-rotation-options .rotation-button:active {
    transform: scale(.985);
}

.account-rotation-options input:checked + .rotation-button {
    border-color: var(--purple);
    color: #fff;
    background: var(--purple);
    box-shadow: 0 4px 12px rgba(81,69,220,.17);
}

.account-rotation-options input:focus-visible + .rotation-button {
    outline: 3px solid rgba(81,69,220,.2);
    outline-offset: 2px;
}

/* =========================================================
   SECTION HEADING
========================================================= */

.accounts-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 13px;
    margin: 23px 0 15px;
    padding: 13px 15px;
    border: 1px solid #e7e5ef;
    border-left: 4px solid #654bd2;
    border-radius: 13px;
    background: linear-gradient(100deg,#fff 0%,#faf8ff 100%);
    box-shadow: 0 3px 11px rgba(35,35,65,.035);
    animation: accountsFadeUp .5s ease both;
}

.accounts-section-heading-main {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
}

.accounts-section-heading-icon {
    display: grid;
    place-items: center;
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    border: 1px solid #e3defe;
    border-radius: 10px;
    color: #614bc7;
    background: #eaf9f5;
}

.accounts-section-heading-icon svg {
    width: 19px;
    height: 19px;
}

.accounts-section-heading h2 {
    color: #28344c;
    font-size: 16px;
    font-weight: 850;
    line-height: 1.35;
}

.accounts-section-heading p {
    margin-top: 3px;
    color: #818b9e;
    font-size: 11px;
    line-height: 1.4;
}

.accounts-section-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 35px;
    height: 32px;
    padding: 0 10px;
    border: 1px solid #d7cffb;
    border-radius: 9px;
    color: #5943bf;
    background: #eaf9f5;
    font-size: 12px;
    font-weight: 850;
}

/* =========================================================
   ACCOUNT GRID
========================================================= */

.accounts-grid {
    display: grid;
    grid-template-columns: repeat(3,minmax(0,1fr));
    align-items: start;
    gap: 17px;
}

.account-card {
    min-width: 0;
    overflow: hidden;
    border: 1px solid #e1e5ed;
    border-radius: 15px !important;
    background: #fff;
    box-shadow: 0 4px 14px rgba(24,33,58,.045);
    transition:
        border-color .2s ease,
        box-shadow .2s ease,
        transform .2s ease;
    animation: accountsCardIn .45s ease both;
    animation-delay: calc(var(--card-index, 0) * 55ms);
}

.account-card:hover {
    border-color: #c9c0f0;
    box-shadow: 0 7px 20px rgba(24,33,58,.07);
    transform: translateY(-2px);
}

.account-card[open] {
    border-color: #a69ce7;
    box-shadow: 0 7px 20px rgba(81,69,220,.09);
}

.account-card.is-default-active:not([open]) {
    border-color: #c8c1f1;
}

/* =========================================================
   ACCOUNT SUMMARY
========================================================= */

.account-card-summary {
    display: grid;
    grid-template-columns: 45px minmax(0,1fr) auto 20px;
    align-items: center;
    gap: 10px;
    min-height: 87px;
    padding: 13px;
    cursor: pointer;
    list-style: none;
    background: #fff;
    transition: background .2s ease;
}

.account-card-summary::-webkit-details-marker {
    display: none;
}

.account-card-summary::marker {
    display: none;
    content: "";
}

.account-card-summary:hover {
    background: #fdfcff;
}

.account-card-icon {
    display: grid;
    place-items: center;
    width: 45px;
    height: 45px;
    flex-shrink: 0;
    border-radius: 12px;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.5);
}

.account-card-icon svg {
    width: 22px;
    height: 22px;
}

.account-card-info {
    min-width: 0;
}

.account-card-title {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
}

.account-card-label {
    color: #35425b;
    font-size: 13px;
    font-weight: 750;
    overflow-wrap: anywhere;
}

.account-id {
    padding: 3px 6px;
    border: 1px solid #e5e1ff;
    border-radius: 6px;
    color: #6258bf;
    background: #f2f0ff;
    font-size: 10px;
    font-weight: 650;
}

.account-default-star {
    color: #d99b00;
}

.account-default-star svg {
    width: 16px;
    height: 16px;
}

.account-upi-line {
    display: flex;
    align-items: center;
    min-width: 0;
    margin-top: 5px;
}

.account-card-upi {
    display: block;
    min-width: 0;
    overflow: hidden;
    color: #778399;
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 10px;
    font-weight: 500;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* =========================================================
   STATUS BADGES
========================================================= */

.account-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 6px 9px;
    border: 1px solid transparent;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.account-status-dot {
    width: 7px;
    height: 7px;
    flex-shrink: 0;
    border-radius: 50%;
}

.account-status.active {
    border-color: #b9e8d0;
    color: #087b53;
    background: #e5f8ed;
}

.account-status.active .account-status-dot {
    background: #079768;
}

.account-status.primary {
    border-color: #d1c9ff;
    color: #493bc4;
    background: #eeebff;
}

.account-status.primary .account-status-dot {
    background: #594be0;
}

.account-status.standby {
    border-color: #dbe1ea;
    color: #59677f;
    background: #f0f2f6;
}

.account-status.standby .account-status-dot {
    background: #8c99ad;
}

.account-status.disabled {
    border-color: #e0e2e7;
    color: #737f91;
    background: #f2f3f5;
}

.account-status.disabled .account-status-dot {
    background: #a4adba;
}

.account-chevron {
    display: grid;
    place-items: center;
    width: 20px;
    height: 20px;
    color: #737f94;
    transition: transform .22s ease, color .22s ease;
}

.account-chevron svg {
    width: 18px;
    height: 18px;
}

.account-card[open] .account-chevron {
    color: var(--purple);
    transform: rotate(180deg);
}

/* =========================================================
   USAGE BAR
========================================================= */

.account-quick-usage {
    display: none;
    grid-template-columns: auto minmax(0,1fr) auto;
    align-items: center;
    gap: 9px;
    min-width: 0;
    padding: 11px 14px;
    border-top: 1px solid #edf0f6;
    background: linear-gradient(90deg,#fff,#fafaff);
}

.account-card.is-default-active > .account-quick-usage,
.account-card[open] > .account-quick-usage {
    display: grid;
}

.account-quick-label {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #68758e;
    font-size: 10px;
    font-weight: 750;
    white-space: nowrap;
}

.account-quick-label svg {
    width: 14px;
    height: 14px;
    color: #6550ce;
}

.account-quick-track {
    display: block;
    min-width: 0;
    height: 6px;
    overflow: hidden;
    border-radius: 20px;
    background: #e6e9f0;
}

.account-quick-fill {
    position: relative;
    display: block;
    height: 100%;
    border-radius: inherit;
    transition: width .7s ease;
}

.account-quick-fill::after {
    position: absolute;
    content: "";
    top: 0;
    bottom: 0;
    left: -50%;
    width: 45%;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(255,255,255,.7),
        transparent
    );
    animation: accountShimmer 2.4s linear infinite;
}

@keyframes accountShimmer {
    from { left: -50%; }
    to { left: 110%; }
}

.account-quick-amount {
    color: #33415c;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

/* =========================================================
   EXPANDED CONTENT
========================================================= */

.account-card-content {
    padding: 15px;
    border-top: 1px solid #e5e8ef;
    background: linear-gradient(180deg,#fff 0%,#fcfcff 100%);
    animation: accountExpand .22s ease both;
}

@keyframes accountExpand {
    from {
        opacity: .45;
        transform: translateY(-4px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* =========================================================
   ACCOUNT DETAILS GRID
========================================================= */

.account-details-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 13px;
    padding: 14px;
    border: 1px solid #e5e8f0;
    border-radius: 12px;
    background: #f7f8fc;
}

.account-detail-item {
    min-width: 0;
}

.account-detail-label {
    display: block;
    margin-bottom: 5px;
    color: #748097;
    font-size: 11px;
    font-weight: 750;
}

.account-detail-value {
    display: block;
    color: #27344e;
    font-size: 13px;
    font-weight: 800;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.account-detail-value.automatic {
    color: #087b53;
}

.account-detail-value.manual {
    color: #5e6b83;
}

.account-detail-value.official {
    color: #0f9f86;
}

/* =========================================================
   EDIT PANEL TRIGGER
========================================================= */

.account-tools {
    margin-top: 13px;
}

.account-tools-buttons {
    display: grid;
    grid-template-columns: minmax(0,1fr);
    gap: 8px;
}

.account-tool-trigger {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    width: 100%;
    min-width: 0;
    min-height: 44px;
    padding: 10px 12px;
    border: 1px solid #dce1eb;
    border-radius: 10px;
    color: #45526a;
    background: #fff;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: background .18s ease, border-color .18s ease;
}

.account-tool-trigger span {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
}

.account-tool-trigger span svg {
    width: 17px;
    height: 17px;
    flex-shrink: 0;
    color: #0f8f7a;
}

.account-tool-trigger > svg {
    width: 17px;
    height: 17px;
    flex-shrink: 0;
    color: #64718a;
    transition: transform .2s ease;
}

.account-tool-trigger[aria-expanded="true"] {
    border-color: #a69be8;
    color: #493bc8;
    background: #e7f8f3;
}

.account-tool-trigger[aria-expanded="true"] > svg {
    color: #0f9f86;
    transform: rotate(180deg);
}

.account-tool-panel {
    width: 100%;
    margin-top: 9px;
    padding: 14px;
    border: 1px solid #dce1ec;
    border-radius: 12px;
    background: #f8f9fc;
    box-shadow: 0 3px 10px rgba(24,33,58,.035);
    animation: accountPanelOpen .2s ease both;
}

.account-tool-panel[hidden] {
    display: none !important;
}

@keyframes accountPanelOpen {
    from {
        opacity: .35;
        transform: translateY(-4px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.account-panel-title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 13px;
    color: #25334f;
    font-size: 14px;
    font-weight: 850;
}

.account-panel-title svg {
    width: 18px;
    height: 18px;
    color: #0f9f86;
}

/* =========================================================
   EDIT FORM
========================================================= */

.account-edit-fields {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 12px;
}

.account-edit-field {
    min-width: 0;
}

.account-edit-field.full {
    grid-column: 1 / -1;
}

.account-edit-field label {
    display: block;
    margin-bottom: 6px;
    color: #53617c;
    font-size: 12px;
    font-weight: 750;
}

.account-edit-field input,
.account-edit-field select {
    width: 100%;
    min-width: 0;
    min-height: 42px;
    padding: 9px 11px;
    border: 1px solid #d5dce8;
    border-radius: 9px;
    background: #fff;
    color: #26334d;
    font-size: 13px;
    outline: none;
    transition: border-color .15s ease, box-shadow .15s ease;
}

.account-edit-field input:focus,
.account-edit-field select:focus {
    border-color: #8170dc;
    box-shadow: 0 0 0 3px rgba(81,69,220,.10);
}

.account-edit-field .saved-indicator {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-top: 6px;
    color: #087b53;
    font-size: 11px;
    font-weight: 750;
}

.account-edit-field .saved-indicator svg {
    width: 13px;
    height: 13px;
}

.account-edit-help {
    margin-top: 11px;
    color: #737e91;
    font-size: 11px;
    line-height: 1.6;
}

.account-edit-save {
    display: flex;
    justify-content: flex-end;
    margin-top: 14px;
}

.account-edit-save button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 42px;
    font-size: 12px;
}

/* =========================================================
   ACCOUNT ACTIONS
========================================================= */

.account-action-footer {
    display: grid;
    grid-template-columns: repeat(3,minmax(0,1fr));
    gap: 8px;
    margin-top: 13px;
    padding-top: 13px;
    border-top: 1px solid #e8eaf0;
}

.account-action-footer.is-default {
    grid-template-columns: repeat(2,minmax(0,1fr));
}

.account-action-footer form {
    width: 100%;
    min-width: 0;
}

.account-action-footer button {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    width: 100%;
    min-height: 41px;
    padding: 7px;
    font-size: 11px;
    font-weight: 800;
    white-space: normal;
}

.account-action-footer button svg {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
}

.account-action-footer .delete-button {
    color: #c5374d;
}

.account-action-footer .delete-button:hover {
    color: #ae2338;
    background: #fff0f2;
}

.account-error {
    margin-bottom: 15px;
    padding: 13px;
    border: 1px solid #f4b6bd;
    border-radius: 11px;
    color: #ae2338;
    background: #fff1f2;
    font-size: 13px;
    font-weight: 750;
}

/* =========================================================
   EMPTY ACCOUNTS
========================================================= */

.accounts-empty-card {
    padding: 28px 18px;
    border: 1px solid #e8e6ef;
    border-radius: 15px;
    background: #fff;
    text-align: center;
    box-shadow: 0 4px 14px rgba(24,33,58,.035);
}

.accounts-empty-icon {
    display: grid;
    place-items: center;
    width: 58px;
    height: 58px;
    margin: 0 auto 13px;
    border-radius: 17px;
    color: #0f8f7a;
    background: #f0ecff;
}

.accounts-empty-icon svg {
    width: 27px;
    height: 27px;
}

.accounts-empty-title {
    color: #27344e;
    font-size: 18px;
    font-weight: 850;
}

.accounts-empty-description {
    margin-top: 6px;
    color: #818b9d;
    font-size: 13px;
    line-height: 1.6;
}

.accounts-empty-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 43px;
    margin-top: 16px;
}

/* =========================================================
   MOBILE ADD BUTTON
========================================================= */

.accounts-add-mobile {
    display: none;
}

/* =========================================================
   ANIMATIONS
========================================================= */

@keyframes accountsFadeUp {
    from {
        opacity: 0;
        transform: translateY(8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes accountsStatIn {
    from {
        opacity: 0;
        transform: translateY(7px) scale(.97);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes accountsCardIn {
    from {
        opacity: 0;
        transform: translateY(7px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* =========================================================
   TABLET
========================================================= */

@media (min-width: 768px) and (max-width: 1100px) {
    .accounts-grid {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }
}

/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 767px) {

    main:has(.accounts-page) {
        padding-top: 19px !important;
        padding-left: 9px !important;
        padding-right: 9px !important;
    }

    .accounts-page {
        margin: 0 auto;
    }

    /* Hero */

    .accounts-hero {
        margin-bottom: 16px;
        padding: 13px;
        border-radius: 14px;
    }

    .accounts-hero-top {
        align-items: flex-start;
        gap: 8px;
    }

    .accounts-hero-heading {
        gap: 9px;
    }

    .accounts-hero-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
    }

    .accounts-hero-icon svg {
        width: 19px;
        height: 19px;
    }

    .accounts-hero-title {
        font-size: 20px;
    }

    .accounts-hero-description {
        margin-top: 3px;
        font-size: 11px;
        line-height: 1.5;
    }

    .accounts-hero-add {
        display: none;
    }

    /* Overview */

    .accounts-hero-stats {
        grid-template-columns: repeat(3,minmax(0,1fr));
        gap: 6px;
        margin-top: 12px;
    }

    .accounts-hero-stat {
        flex-direction: column;
        align-items: flex-start;
        justify-content: center;
        gap: 5px;
        min-height: 70px;
        padding: 8px;
        border-radius: 9px;
    }

    .accounts-hero-stat-icon {
        width: 27px;
        height: 27px;
        border-radius: 7px;
    }

    .accounts-hero-stat-icon svg {
        width: 15px;
        height: 15px;
    }

    .accounts-hero-stat-value {
        font-size: 12px;
        line-height: 1.25;
    }

    .accounts-hero-stat-label {
        margin-top: 3px;
        font-size: 8px;
    }

    /* Rotation */

    .account-rotation-card {
        margin-bottom: 18px !important;
        padding: 11px !important;
        border-radius: 12px !important;
    }

    .account-rotation-header {
        gap: 8px;
        margin-bottom: 10px;
    }

    .account-rotation-icon {
        width: 32px;
        height: 32px;
    }

    .account-rotation-icon svg {
        width: 16px;
        height: 16px;
    }

    .account-rotation-title {
        font-size: 13px;
    }

    .account-rotation-description {
        font-size: 10px;
    }

    .account-rotation-options {
        gap: 7px;
    }

    .account-rotation-options .rotation-button {
        min-height: 42px;
        gap: 6px;
        padding: 7px 5px;
        border-radius: 9px;
        font-size: 10px;
    }

    .account-rotation-options .rotation-button svg {
        width: 15px;
        height: 15px;
    }

    /* Section heading */

    .accounts-section-heading {
        margin: 18px 0 13px;
        padding: 11px;
        border-radius: 11px;
    }

    .accounts-section-heading-main {
        gap: 9px;
    }

    .accounts-section-heading-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
    }

    .accounts-section-heading-icon svg {
        width: 17px;
        height: 17px;
    }

    .accounts-section-heading h2 {
        font-size: 14px;
    }

    .accounts-section-heading p {
        margin-top: 2px;
        font-size: 10px;
    }

    .accounts-section-count {
        min-width: 30px;
        height: 28px;
        padding: 0 7px;
        font-size: 10px;
    }

    /* Account list */

    .accounts-grid {
        grid-template-columns: minmax(0,1fr);
        gap: 13px;
    }

    .account-card {
        border-radius: 13px !important;
    }

    .account-card-summary {
        grid-template-columns: 40px minmax(0,1fr) auto 17px;
        gap: 8px;
        min-height: 83px;
        padding: 11px;
    }

    .account-card-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
    }

    .account-card-icon svg {
        width: 19px;
        height: 19px;
    }

    .account-card-label {
        font-size: 12px;
    }

    .account-id {
        padding: 2px 5px;
        font-size: 9px;
    }

    .account-card-upi {
        font-size: 8px;
    }

    .account-status {
        gap: 4px;
        padding: 5px 7px;
        font-size: 8px;
    }

    .account-status-dot {
        width: 6px;
        height: 6px;
    }

    .account-chevron {
        width: 17px;
        height: 17px;
    }

    .account-chevron svg {
        width: 16px;
        height: 16px;
    }

    /* Usage */

    .account-quick-usage {
        grid-template-columns: auto minmax(0,1fr) auto;
        gap: 7px;
        padding: 10px 11px;
    }

    .account-quick-label {
        gap: 4px;
        font-size: 9px;
    }

    .account-quick-label svg {
        width: 12px;
        height: 12px;
    }

    .account-quick-track {
        height: 5px;
    }

    .account-quick-amount {
        font-size: 8px;
    }

    /* Expand */

    .account-card-content {
        padding: 11px;
    }

    .account-details-grid {
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 11px 9px;
        padding: 11px;
        border-radius: 10px;
    }

    .account-detail-label {
        margin-bottom: 4px;
        font-size: 9px;
    }

    .account-detail-value {
        font-size: 11px;
    }

    /* Edit panel */

    .account-tools {
        margin-top: 11px;
    }

    .account-tool-trigger {
        min-height: 42px;
        padding: 9px 10px;
        border-radius: 9px;
        font-size: 11px;
    }

    .account-tool-panel {
        margin-top: 8px;
        padding: 11px;
        border-radius: 10px;
    }

    .account-panel-title {
        font-size: 12px;
    }

    .account-edit-fields {
        grid-template-columns: minmax(0,1fr);
        gap: 10px;
    }

    .account-edit-field.full {
        grid-column: auto;
    }

    .account-edit-field label {
        font-size: 11px;
    }

    .account-edit-field input,
    .account-edit-field select {
        min-height: 40px;
        font-size: 12px;
    }

    .account-edit-help {
        font-size: 10px;
    }

    .account-edit-save button {
        width: 100%;
        min-height: 41px;
    }

    /* Account actions */

    .account-action-footer {
        grid-template-columns: repeat(3,minmax(0,1fr));
        gap: 5px;
        margin-top: 11px;
        padding-top: 10px;
    }

    .account-action-footer.is-default {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

    .account-action-footer button {
        flex-direction: column;
        gap: 3px;
        min-height: 46px;
        padding: 5px 2px;
        font-size: 8px;
        line-height: 1.2;
    }

    .account-action-footer button svg {
        width: 17px;
        height: 17px;
    }

    /* Add account */

    .accounts-add-mobile {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        min-height: 47px;
        margin-top: 17px;
        border: 1px solid #6046c5;
        border-radius: 11px;
        color: #fff;
        background: linear-gradient(110deg,#5941bd,#7656d3);
        box-shadow: 0 5px 14px rgba(91,66,184,.13);
        font-size: 13px;
        font-weight: 850;
        text-decoration: none;
        transition: transform .18s ease;
    }

    .accounts-add-mobile:active {
        transform: scale(.99);
    }

    .accounts-add-mobile svg {
        width: 18px;
        height: 18px;
    }

    .accounts-empty-card {
        padding: 23px 13px;
        border-radius: 13px;
    }

    .accounts-empty-title {
        font-size: 16px;
    }

    .accounts-empty-description {
        font-size: 12px;
    }
}

/* =========================================================
   SMALL PHONES
========================================================= */

@media (max-width: 360px) {

    .accounts-hero {
        padding: 11px;
    }

    .accounts-hero-title {
        font-size: 18px;
    }

    .accounts-hero-stat {
        padding: 7px;
    }

    .accounts-hero-stat-value {
        font-size: 10px;
    }

    .accounts-section-heading h2 {
        font-size: 12px;
    }

    .account-card-summary {
        grid-template-columns: 36px minmax(0,1fr) auto 15px;
        gap: 6px;
        padding: 10px;
    }

    .account-card-icon {
        width: 36px;
        height: 36px;
    }

    .account-card-label {
        font-size: 11px;
    }

    .account-card-upi {
        font-size: 7px;
    }

    .account-status {
        padding: 4px 5px;
        font-size: 7px;
    }

    .account-quick-label {
        font-size: 8px;
    }

    .account-quick-amount {
        font-size: 7px;
    }

    .account-action-footer button {
        font-size: 7px;
    }
}

/* =========================================================
   ACCESSIBILITY
========================================================= */

@media (prefers-reduced-motion: reduce) {
    .accounts-hero,
    .accounts-hero-stat,
    .account-rotation-card,
    .accounts-section-heading,
    .account-card,
    .account-card-content,
    .account-chevron,
    .account-quick-fill,
    .account-quick-fill::after {
        transition: none !important;
        animation: none !important;
    }
}
</style>
@endpush

@section('content')

<div class="accounts-page">

    {{-- ERROR MESSAGE --}}

    @if ($errors->has('account'))
        <div class="account-error">
            {{ $errors->first('account') }}
        </div>
    @endif

    @if ($accounts->isEmpty())

        <div class="accounts-empty-card">

            <div class="accounts-empty-icon">
                <x-icon name="qr" />
            </div>

            <div class="accounts-empty-title">
                No payment accounts yet
            </div>

            <p class="accounts-empty-description">
                Connect a payment provider or add a UPI ID to start receiving payments.
            </p>

            <a href="{{ route('accounts.create') }}" class="btn btn-primary accounts-empty-button">
                <x-icon name="plus" class="w-4 h-4" />
                Add UPI account
            </a>

        </div>

    @else

        @php
            /*
             * Account order:
             * 1. Active default account.
             * 2. Other active accounts.
             * 3. Disabled accounts.
             *
             * Display order only. No database changes.
             */

            $accounts = $accounts->sortBy(function ($account) {

                $priority = ! $account->is_active
                    ? 2
                    : ($account->is_default ? 0 : 1);

                return sprintf('%d-%010d', $priority, $account->id);

            })->values();

            $activeCount = $accounts->where('is_active', true)->count();

            $totalOrders = $accounts->sum('orders_count');

            $totalLeft = $accounts->where('is_active', true)->sum(
                fn ($a) => $a->remainingToday() ?? INF
            );

            $isRandomRotation = $rotation === 'random';
        @endphp


        {{-- =================================================
             COMPACT HERO + OVERVIEW
        ================================================== --}}

        <section class="accounts-hero">

            <div class="accounts-hero-top">

                <div class="accounts-hero-heading">

                    <div class="accounts-hero-icon">
                        <x-icon name="qr" />
                    </div>

                    <div class="min-w-0">

                        <h1 class="accounts-hero-title">
                            UPI Accounts
                        </h1>

                        <p class="accounts-hero-description">
                            Manage payment accounts, limits and preferences.
                            Payments go directly to your accounts.
                        </p>

                    </div>

                </div>

                <a
                    href="{{ route('accounts.create') }}"
                    class="accounts-hero-add"
                >
                    <x-icon name="plus" />
                    Add account
                </a>

            </div>


            {{-- OVERVIEW STATISTICS --}}

            <div class="accounts-hero-stats">

                <div class="accounts-hero-stat">

                    <div class="accounts-hero-stat-icon">
                        <x-icon name="check" />
                    </div>

                    <div class="accounts-hero-stat-content">

                        <div class="accounts-hero-stat-value">
                            {{ $activeCount }} / {{ $accounts->count() }}
                        </div>

                        <div class="accounts-hero-stat-label">
                            Enabled accounts
                        </div>

                    </div>

                </div>

                <div class="accounts-hero-stat">

                    <div class="accounts-hero-stat-icon">
                        <x-icon name="bolt" />
                    </div>

                    <div class="accounts-hero-stat-content">

                        <div class="accounts-hero-stat-value">
                            {{ number_format($totalOrders) }}
                        </div>

                        <div class="accounts-hero-stat-label">
                            Total orders
                        </div>

                    </div>

                </div>

                <div class="accounts-hero-stat">

                    <div class="accounts-hero-stat-icon">
                        <x-icon name="shield" />
                    </div>

                    <div class="accounts-hero-stat-content">

                        <div class="accounts-hero-stat-value">
                            {{ is_infinite($totalLeft) ? 'Unlimited' : '₹'.number_format($totalLeft, 0) }}
                        </div>

                        <div class="accounts-hero-stat-label">
                            Capacity left today
                        </div>

                    </div>

                </div>

            </div>

        </section>


        {{-- =================================================
             ACCOUNT ROTATION MODE
        ================================================== --}}

        <form
            method="POST"
            action="{{ route('settings.rotation') }}"
            class="account-rotation-card"
        >

            @csrf

            <div class="account-rotation-header">

                <div class="account-rotation-icon">
                    <x-icon name="refresh" />
                </div>

                <div class="min-w-0">

                    <div class="account-rotation-title">
                        Account rotation mode
                    </div>

                    <div class="account-rotation-description">
                        Choose how your payment accounts are selected.
                    </div>

                </div>

            </div>

            <div class="account-rotation-options">

                @foreach (\App\Models\User::ROTATION_MODES as $mode => $label)

                    <label>

                        <input
                            type="radio"
                            name="rotation_mode"
                            value="{{ $mode }}"
                            class="peer sr-only"
                            @checked($rotation === $mode)
                            data-submit-on-change
                        >

                        <span class="rotation-button">

                            @if ($mode === 'random')
                                <x-icon name="refresh" />
                            @else
                                <x-icon name="star" />
                            @endif

                            {{ $label }}

                        </span>

                    </label>

                @endforeach

            </div>

        </form>


        {{-- =================================================
             CONNECTED ACCOUNTS HEADING
        ================================================== --}}

        <div class="accounts-section-heading">

            <div class="accounts-section-heading-main">

                <div class="accounts-section-heading-icon">
                    <x-icon name="qr" />
                </div>

                <div class="min-w-0">

                    <h2>
                        Connected payment accounts
                    </h2>

                    <p>
                        Manage your account details and payment status.
                    </p>

                </div>

            </div>

            <span class="accounts-section-count">
                {{ $accounts->count() }}
            </span>

        </div>


        {{-- =================================================
             ACCOUNT GRID
        ================================================== --}}

        <div class="accounts-grid">

            @foreach ($accounts as $index => $account)

                @php
                    $auto = $account->provider !== 'manual';

                    $icon = [
                        'paytm_business' => 'bolt',
                        'bharatpe_business' => 'bolt',
                        'phonepe_pg' => 'shield',
                        'paytm_pg' => 'shield',
                    ][$account->provider] ?? 'qr';

                    $used = $account->usedToday();

                    $limit = $account->daily_limit === null
                        ? null
                        : (float) $account->daily_limit;

                    $pct = ($limit !== null && $limit > 0)
                        ? min(100, $used / $limit * 100)
                        : 0;

                    $bar = $pct >= 100
                        ? 'bg-red-600'
                        : ($pct >= 80 ? 'bg-amber-500' : 'bg-emerald-600');

                    if (! $account->is_active) {

                        $statusText = 'Disabled';
                        $statusClass = 'disabled';

                    } elseif ($isRandomRotation) {

                        $statusText = 'Active';
                        $statusClass = 'active';

                    } elseif ($account->is_default) {

                        $statusText = 'Primary';
                        $statusClass = 'primary';

                    } else {

                        $statusText = 'Standby';
                        $statusClass = 'standby';

                    }

                    $providerId = match ($account->provider) {
                        'bharatpe_business' => $account->credential('merchant_id'),
                        'phonepe_pg' => $account->credential('client_id'),
                        default => $account->credential('mid'),
                    };

                    $showCollapsedUsage = $account->is_active && $account->is_default;

                    $bharatpeTokenSaved = filled($account->credential('token'));
                    $bharatpeCookieSaved = filled($account->credential('cookie'));
                    $paytmKeySaved = filled($account->credential('merchant_key'));
                    $phonepeSecretSaved = filled($account->credential('client_secret'));
                @endphp

                <details
                    class="account-card {{ $showCollapsedUsage ? 'is-default-active' : '' }}"
                    style="--card-index: {{ min($index, 12) }}"
                >

                    {{-- ACCOUNT SUMMARY --}}

                    <summary class="account-card-summary">

                        <div class="account-card-icon {{ $auto ? 'bg-sky-100 text-sky-800' : 'bg-violet-100 text-violet-800' }}">
                            <x-icon :name="$icon" />
                        </div>

                        <div class="account-card-info">

                            <div class="account-card-title">

                                <span class="account-card-label">
                                    {{ $account->label }}
                                </span>

                                <span class="account-id">
                                    ID {{ $account->id }}
                                </span>

                                @if ($account->is_default)

                                    <span class="account-default-star" title="Default account">
                                        <x-icon name="star" />
                                    </span>

                                @endif

                            </div>

                            <div class="account-upi-line">

                                <span class="account-card-upi">
                                    {{ $account->upi_id ?: $account->providerLabel() }}
                                </span>

                            </div>

                        </div>

                        <span class="account-status {{ $statusClass }}">

                            <span class="account-status-dot"></span>

                            {{ $statusText }}

                        </span>

                        <span class="account-chevron">
                            <x-icon name="chevron-down" />
                        </span>

                    </summary>


                    {{-- ACCOUNT USAGE --}}

                    <div class="account-quick-usage">

                        <span class="account-quick-label">
                            <x-icon name="refresh" />
                            Today
                        </span>

                        <span class="account-quick-track">

                            <span
                                class="account-quick-fill {{ $bar }}"
                                style="width: {{ $limit !== null ? $pct : 0 }}%"
                            ></span>

                        </span>

                        <span class="account-quick-amount">

                            ₹{{ number_format($used, 0) }}

                            @if ($limit !== null)
                                / ₹{{ number_format($limit, 0) }}
                            @else
                                / No limit
                            @endif

                        </span>

                    </div>


                    {{-- EXPANDED CONTENT --}}

                    <div class="account-card-content">

                        {{-- ACCOUNT DETAILS --}}

                        <div class="account-details-grid">

                            <div class="account-detail-item">

                                <span class="account-detail-label">
                                    Payee name
                                </span>

                                <span class="account-detail-value">
                                    {{ $account->payee_name }}
                                </span>

                            </div>

                            <div class="account-detail-item">

                                <span class="account-detail-label">
                                    Verification
                                </span>

                                <span class="account-detail-value {{ $account->isHosted() ? 'official' : ($auto ? 'automatic' : 'manual') }}">

                                    {{ $account->isHosted()
                                        ? 'Official PG'
                                        : ($auto ? 'Automatic' : 'Manual (UTR)') }}

                                </span>

                            </div>

                            <div class="account-detail-item">

                                <span class="account-detail-label">
                                    Rotation priority
                                </span>

                                <span class="account-detail-value">

                                    @if (! $account->is_active)
                                        Not eligible
                                    @elseif ($isRandomRotation)
                                        Random pool
                                    @elseif ($account->is_default)
                                        Primary account
                                    @else
                                        Fallback account
                                    @endif

                                </span>

                            </div>

                            <div class="account-detail-item">

                                <span class="account-detail-label">
                                    Total orders
                                </span>

                                <span class="account-detail-value">
                                    {{ number_format($account->orders_count) }}
                                </span>

                            </div>

                            @if ($providerId)

                                <div class="account-detail-item">

                                    <span class="account-detail-label">

                                        {{ $account->provider === 'bharatpe_business'
                                            ? 'BharatPe Merchant ID'
                                            : ($account->provider === 'phonepe_pg'
                                                ? 'PhonePe Client ID'
                                                : 'Paytm MID') }}

                                    </span>

                                    <span class="account-detail-value font-mono">
                                        {{ Str::mask($providerId, '•', 3, -3) }}
                                    </span>

                                </div>

                            @endif

                            @if ($account->isHosted())

                                <div class="account-detail-item">

                                    <span class="account-detail-label">
                                        Environment
                                    </span>

                                    <span class="account-detail-value {{ $account->environment() === 'production' ? 'automatic' : 'manual' }}">

                                        {{ $account->environment() === 'production'
                                            ? 'Production'
                                            : 'Sandbox' }}

                                    </span>

                                </div>

                            @endif

                        </div>


                        {{-- EDIT DETAILS --}}

                        <div class="account-tools">

                            <div class="account-tools-buttons">

                                <button
                                    type="button"
                                    class="account-tool-trigger"
                                    data-account-tool-trigger="edit"
                                    aria-expanded="false"
                                >

                                    <span>
                                        <x-icon name="edit" />
                                        Edit account details
                                    </span>

                                    <x-icon name="chevron-down" />

                                </button>

                            </div>


                            {{-- EDIT PANEL --}}

                            <div
                                class="account-tool-panel"
                                data-account-tool-panel="edit"
                                hidden
                            >

                                <div class="account-panel-title">
                                    <x-icon name="edit" />
                                    Edit account details
                                </div>

                                <form
                                    method="POST"
                                    action="{{ route('accounts.update', $account) }}"
                                >

                                    @csrf
                                    @method('PUT')

                                    <div class="account-edit-fields">

                                        {{-- ACCOUNT LABEL --}}

                                        <div class="account-edit-field full">

                                            <label>
                                                Account label
                                            </label>

                                            <input
                                                type="text"
                                                name="label"
                                                value="{{ $account->label }}"
                                                maxlength="60"
                                                required
                                            >

                                        </div>


                                        {{-- UPI ID --}}

                                        @unless ($account->isHosted())

                                            <div class="account-edit-field full">

                                                <label>
                                                    UPI ID
                                                </label>

                                                <input
                                                    type="text"
                                                    name="upi_id"
                                                    value="{{ $account->upi_id }}"
                                                    maxlength="100"
                                                    autocomplete="off"
                                                    required
                                                >

                                            </div>

                                        @endunless


                                        {{-- PAYEE NAME --}}

                                        <div class="account-edit-field full">

                                            <label>
                                                Payee / Merchant name
                                            </label>

                                            <input
                                                type="text"
                                                name="payee_name"
                                                value="{{ $account->payee_name }}"
                                                maxlength="60"
                                                required
                                            >

                                        </div>


                                        {{-- PAYTM BUSINESS --}}

                                        @if ($account->provider === 'paytm_business')

                                            <div class="account-edit-field full">

                                                <label>
                                                    Paytm Merchant ID (MID)
                                                </label>

                                                <input
                                                    type="text"
                                                    name="mid"
                                                    value="{{ $account->credential('mid') }}"
                                                    maxlength="40"
                                                    autocomplete="off"
                                                    required
                                                >

                                            </div>


                                        {{-- BHARATPE BUSINESS --}}

                                        @elseif ($account->provider === 'bharatpe_business')

                                            <div class="account-edit-field full">

                                                <label>
                                                    BharatPe Merchant ID
                                                </label>

                                                <input
                                                    type="text"
                                                    name="bharatpe_merchant_id"
                                                    value="{{ $account->credential('merchant_id') }}"
                                                    maxlength="80"
                                                    autocomplete="off"
                                                    required
                                                >

                                            </div>

                                            <div class="account-edit-field full">

                                                <label>
                                                    BharatPe Session Token
                                                </label>

                                                <input
                                                    type="password"
                                                    name="bharatpe_token"
                                                    maxlength="4096"
                                                    autocomplete="new-password"
                                                    placeholder="{{ $bharatpeTokenSaved ? 'Saved securely — enter a new token to replace' : 'Enter session token' }}"
                                                >

                                                @if ($bharatpeTokenSaved)

                                                    <span class="saved-indicator">
                                                        <x-icon name="check-circle" />
                                                        Session token is saved
                                                    </span>

                                                @else

                                                    <p class="account-edit-help">
                                                        No session token is currently saved.
                                                    </p>

                                                @endif

                                            </div>

                                            <div class="account-edit-field full">

                                                <label>
                                                    BharatPe Session Cookie
                                                </label>

                                                <input
                                                    type="password"
                                                    name="bharatpe_cookie"
                                                    maxlength="8192"
                                                    autocomplete="new-password"
                                                    placeholder="{{ $bharatpeCookieSaved ? 'Saved securely — enter a new cookie to replace' : 'Enter session cookie (optional)' }}"
                                                >

                                                @if ($bharatpeCookieSaved)

                                                    <span class="saved-indicator">
                                                        <x-icon name="check-circle" />
                                                        Session cookie is saved
                                                    </span>

                                                @else

                                                    <p class="account-edit-help">
                                                        No session cookie is currently saved.
                                                    </p>

                                                @endif

                                            </div>


                                        {{-- PAYTM PG --}}

                                        @elseif ($account->provider === 'paytm_pg')

                                            <div class="account-edit-field full">

                                                <label>
                                                    Paytm MID
                                                </label>

                                                <input
                                                    type="text"
                                                    name="mid"
                                                    value="{{ $account->credential('mid') }}"
                                                    maxlength="40"
                                                    autocomplete="off"
                                                    required
                                                >

                                            </div>

                                            <div class="account-edit-field full">

                                                <label>
                                                    Paytm Merchant Key
                                                </label>

                                                <input
                                                    type="password"
                                                    name="merchant_key"
                                                    maxlength="100"
                                                    autocomplete="new-password"
                                                    placeholder="{{ $paytmKeySaved ? 'Saved securely — enter a new key to replace' : 'Enter Merchant Key' }}"
                                                >

                                                @if ($paytmKeySaved)

                                                    <span class="saved-indicator">
                                                        <x-icon name="check-circle" />
                                                        Merchant key is saved
                                                    </span>

                                                @endif

                                            </div>

                                            <div class="account-edit-field">

                                                <label>
                                                    Website name
                                                </label>

                                                <input
                                                    type="text"
                                                    name="website_name"
                                                    value="{{ $account->credential('website_name') }}"
                                                    maxlength="40"
                                                >

                                            </div>

                                            <div class="account-edit-field">

                                                <label>
                                                    Environment
                                                </label>

                                                <select name="environment">

                                                    <option
                                                        value="production"
                                                        @selected($account->credential('environment') === 'production')
                                                    >
                                                        Production
                                                    </option>

                                                    <option
                                                        value="sandbox"
                                                        @selected($account->credential('environment') === 'sandbox')
                                                    >
                                                        Sandbox
                                                    </option>

                                                </select>

                                            </div>


                                        {{-- PHONEPE PG --}}

                                        @elseif ($account->provider === 'phonepe_pg')

                                            <div class="account-edit-field full">

                                                <label>
                                                    PhonePe Client ID
                                                </label>

                                                <input
                                                    type="text"
                                                    name="client_id"
                                                    value="{{ $account->credential('client_id') }}"
                                                    maxlength="150"
                                                    autocomplete="off"
                                                    required
                                                >

                                            </div>

                                            <div class="account-edit-field full">

                                                <label>
                                                    PhonePe Client Secret
                                                </label>

                                                <input
                                                    type="password"
                                                    name="client_secret"
                                                    maxlength="200"
                                                    autocomplete="new-password"
                                                    placeholder="{{ $phonepeSecretSaved ? 'Saved securely — enter a new secret to replace' : 'Enter Client Secret' }}"
                                                >

                                                @if ($phonepeSecretSaved)

                                                    <span class="saved-indicator">
                                                        <x-icon name="check-circle" />
                                                        Client secret is saved
                                                    </span>

                                                @endif

                                            </div>

                                            <div class="account-edit-field">

                                                <label>
                                                    Client Version
                                                </label>

                                                <input
                                                    type="text"
                                                    name="client_version"
                                                    value="{{ $account->credential('client_version') }}"
                                                    maxlength="10"
                                                    required
                                                >

                                            </div>

                                            <div class="account-edit-field">

                                                <label>
                                                    Environment
                                                </label>

                                                <select name="environment">

                                                    <option
                                                        value="production"
                                                        @selected($account->credential('environment') === 'production')
                                                    >
                                                        Production
                                                    </option>

                                                    <option
                                                        value="sandbox"
                                                        @selected($account->credential('environment') === 'sandbox')
                                                    >
                                                        Sandbox
                                                    </option>

                                                </select>

                                            </div>

                                        @endif


                                        {{-- DAILY LIMIT --}}

                                        <div class="account-edit-field full">

                                            <label>
                                                Daily limit (₹)
                                            </label>

                                            <input
                                                type="number"
                                                name="daily_limit"
                                                min="1"
                                                max="10000000"
                                                step="1"
                                                value="{{ $limit === null ? '' : (int) $limit }}"
                                                placeholder="Leave empty for no limit"
                                            >

                                        </div>

                                    </div>

                                    <p class="account-edit-help">
                                        Secret values are never displayed. Their saved status is shown above. Leave secret fields blank to keep existing credentials.
                                    </p>

                                    <div class="account-edit-save">

                                        <button
                                            type="submit"
                                            class="btn btn-primary btn-sm"
                                        >
                                            <x-icon name="check" class="w-4 h-4" />
                                            Save account changes
                                        </button>

                                    </div>

                                </form>

                            </div>

                        </div>


                        {{-- ACCOUNT ACTIONS --}}

                        <div class="account-action-footer {{ $account->is_default ? 'is-default' : '' }}">

                            @unless ($account->is_default)

                                <form
                                    method="POST"
                                    action="{{ route('accounts.default', $account) }}"
                                >

                                    @csrf

                                    <button
                                        type="submit"
                                        class="btn btn-ghost btn-sm"
                                        title="Make default"
                                    >
                                        <x-icon name="star" />
                                        <span>Default</span>
                                    </button>

                                </form>

                            @endunless


                            <form
                                method="POST"
                                action="{{ route('accounts.toggle', $account) }}"
                            >

                                @csrf

                                <button
                                    type="submit"
                                    class="btn btn-ghost btn-sm"
                                    title="{{ $account->is_active ? 'Disable account' : 'Enable account' }}"
                                >
                                    <x-icon name="power" />

                                    <span>
                                        {{ $account->is_active ? 'Disable' : 'Enable' }}
                                    </span>

                                </button>

                            </form>


                            <form
                                method="POST"
                                action="{{ route('accounts.destroy', $account) }}"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    data-confirm="{{ $account->orders_count > 0
                                        ? 'This account has linked orders. The server will prevent deletion if orders exist. Continue?'
                                        : 'Are you sure you want to permanently delete this account?' }}"
                                    class="btn btn-ghost btn-sm delete-button"
                                >
                                    <x-icon name="trash" />
                                    <span>Delete</span>
                                </button>

                            </form>

                        </div>

                    </div>

                </details>

            @endforeach

        </div>


        {{-- MOBILE ADD ACCOUNT --}}

        <a
            href="{{ route('accounts.create') }}"
            class="accounts-add-mobile"
        >
            <x-icon name="plus" />
            Add UPI account
        </a>

    @endif

</div>

@endsection


{{-- =========================================================
   ACCOUNT EDIT PANEL BEHAVIOUR
========================================================= --}}

@push('scripts')
<script nonce="{{ $csp_nonce ?? '' }}">
(() => {

    const setupAccountTools = () => {

        document.querySelectorAll('.account-card').forEach((card) => {

            if (card.dataset.toolsInitialized === 'true') {
                return;
            }

            card.dataset.toolsInitialized = 'true';

            const triggers = Array.from(
                card.querySelectorAll('[data-account-tool-trigger]')
            );

            const panels = Array.from(
                card.querySelectorAll('[data-account-tool-panel]')
            );

            const closeAll = () => {

                triggers.forEach((trigger) => {
                    trigger.setAttribute('aria-expanded', 'false');
                });

                panels.forEach((panel) => {
                    panel.hidden = true;
                });

            };

            triggers.forEach((trigger) => {

                trigger.addEventListener('click', () => {

                    const target = trigger.getAttribute(
                        'data-account-tool-trigger'
                    );

                    const panel = panels.find((item) => {
                        return item.getAttribute(
                            'data-account-tool-panel'
                        ) === target;
                    });

                    if (!panel) {
                        return;
                    }

                    const isAlreadyOpen =
                        trigger.getAttribute('aria-expanded') === 'true';

                    closeAll();

                    if (!isAlreadyOpen) {

                        trigger.setAttribute('aria-expanded', 'true');

                        panel.hidden = false;

                    }

                });

            });

        });

    };

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            setupAccountTools,
            { once: true }
        );

    } else {

        setupAccountTools();

    }

})();
</script>
@endpush
