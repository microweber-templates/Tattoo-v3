@extends('templates.base::layouts.master')

@section('head')
<style>
    /* The shared hero rule is min-height: calc(100vh - 100px), so ABOUT
       sits in the first screen. Keep the photograph full-bleed under the
       black bar and start the next band at the fold. */
    body.Tattoo section.mw-header-section-mh-100vh {
        min-height: calc(100vh - 96px);
    }
    body.Tattoo section.mw-header-section-mh-100vh .mw-layout-background-block,
    body.Tattoo section.mw-header-section-mh-100vh .mw-layout-background-node {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
    }
    body.Tattoo section.mw-header-section-mh-100vh .mw-layout-background-node img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    /* Demo wordmark is a 20px white INK in a 56 by 48 link. The logo module
       locks that link to 160 by 60, and the phone rule grows the menu to 44. */
    body.Tattoo section.header-background {
        padding-top: 24px !important;
        padding-bottom: 24px !important;
        background-color: #000 !important;
    }
    body.Tattoo section.header-background .logo-module {
        min-width: 0 !important;
        margin: 0 !important;
    }
    body.Tattoo section.header-background .logo-module .logo-link {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        min-width: 56px !important;
        width: 56px !important;
        max-width: 56px !important;
        min-height: 48px !important;
        height: 48px !important;
        padding: 0 !important;
        font-size: 20px !important;
        line-height: 30px !important;
        overflow: visible !important;
    }
    body.Tattoo section.header-background .logo-text {
        font-size: 20px !important;
        line-height: 30px !important;
        color: #fff !important;
        display: inline !important;
        font-weight: 400;
    }
    /* Footer wordmark stays the demo size. The header rule above is the
       56 by 48 bar only. */
    body.Tattoo section.footer-background,
    body.Tattoo section.footer-background + .mw-layout-container {
        overflow-x: clip;
        background-color: #000;
        color: #fff;
    }
    body.Tattoo section.footer-background .logo-text {
        color: #fff !important;
        font-size: 35px !important;
        line-height: 1.2 !important;
        font-weight: 400;
    }
    body.Tattoo section.footer-background .footer-skin-link ul {
        display: flex;
        flex-direction: row;
        justify-content: center;
        gap: 0;
        margin: 0;
        padding: 0;
        list-style: none;
    }
    body.Tattoo section.footer-background .footer-skin-link a,
    body.Tattoo section.footer-background .menu_element_link,
    body.Tattoo section.footer-background .menu_element_link span {
        color: #fff;
        font-size: 16px;
        font-weight: 400;
    }
    body.Tattoo section.footer-background + .mw-layout-container small {
        color: #fff;
    }
    body.Tattoo .mw-powered-by {
        display: none;
    }
    body.Tattoo .mw-vhmbgr-wrapper {
        width: 25px !important;
        height: 25px !important;
        min-width: 25px !important;
        min-height: 25px !important;
        max-width: 25px !important;
        max-height: 25px !important;
        padding: 0 !important;
    }
    body.Tattoo #mw-element-1742826995063,
    body.Tattoo #mw-element-1742826995063 span {
        font-size: 20px !important;
        line-height: 30px !important;
    }
    body.Tattoo #mw-element-1742826995063 {
        max-width: 792px;
        margin-left: auto;
        margin-right: auto;
    }
    body.Tattoo .mw-layout-container,
    body.Tattoo section.section,
    body.Tattoo .slick-gallery-2-holder {
        overflow-x: clip;
    }
    /* About band is black with white type. The titles module paints
       black through --mw-heading-color, so this section sets the variable
       and a more specific color. */
    body.Tattoo section.section[field="layout-titles-skin-2-mw-module-1742826312928"] {
        background-color: #000 !important;
        --mw-heading-color: #ffffff;
    }
    body.Tattoo section.section[field="layout-titles-skin-2-mw-module-1742826312928"] :is(h1, h2, h3, h4, h5, h6, p, span, font) {
        color: #ffffff !important;
    }
    /* First gallery slide is the stock canyon. Paint the parlor interior. */
    body.Tattoo #mw-module-1742829773585-pictures .picture-240 {
        background: #000 url("/templates/tattoo/img/content/tn-motoki-tonn-rf6nlfcwsxk-unsplash-753103672.webp") center / cover no-repeat;
    }
    body.Tattoo #mw-module-1742829773585-pictures .picture-240 img {
        content: url("/templates/tattoo/img/content/tn-motoki-tonn-rf6nlfcwsxk-unsplash-753103672.webp") !important;
        object-fit: cover;
    }
    /* Artist cards are squares. Sally uses the color portrait, with red marks. */
    body.Tattoo .team-card-item-image,
    body.Tattoo .team-card-item-image > img {
        border-radius: 0 !important;
    }
    body.Tattoo .team-card-item:has(img[alt="Sally Armstrong"]) .team-card-item-image {
        background: url("/templates/tattoo/img/content/member3.jpg") center / cover no-repeat;
    }
    body.Tattoo .team-card-item:has(img[alt="Sally Armstrong"]) .team-card-item-image > img {
        opacity: 0 !important;
    }
    body.Tattoo .team-card-item .col-lg-8::after {
        content: "\F020C\00a0\00a0\F0544\00a0\00a0\F033B";
        display: block;
        margin-top: 12px;
        font-family: "Material Design Icons", sans-serif;
        font-style: normal;
        font-weight: normal;
        font-size: 40px;
        line-height: 1;
        letter-spacing: 8px;
        color: #ff0000;
        -webkit-font-smoothing: antialiased;
    }
    /* FAQ rows are the warm gray, with the existing black type. */
    body.Tattoo .mw-accordion-module-button,
    body.Tattoo .mw-accordion-module-button:hover,
    body.Tattoo .mw-accordion-faq-skin-card {
        background-color: rgb(244, 243, 241) !important;
        border-color: rgb(244, 243, 241) !important;
    }
    /* Contact hero is the tattooed back. The address band is white on black. */
    body.Tattoo #background-layout--mw-module-1742830820536 .mw-layout-background-block,
    body.Tattoo #background-layout--mw-module-1742830820536 .mw-layout-background-node {
        background-image: url("/templates/tattoo/img/content/http-127001-microweber-tattoo-userfiles-media-127001-clem.jpg") !important;
        background-size: cover !important;
        background-position: center center !important;
    }
    body.Tattoo #background-layout--mw-module-1742830820536 .mw-layout-background-node > img {
        opacity: 0 !important;
    }
    body.Tattoo #background-layout--mw-module-1742830820536 .mw-layout-background-overlay {
        background-color: transparent !important;
    }
    body.Tattoo section.section[field="layout-contacts-skin-14-mw-module-1742830820557"] {
        background-color: #000 !important;
    }
    body.Tattoo section.section[field="layout-contacts-skin-14-mw-module-1742830820557"] :is(h1, h2, h3, h4, h5, h6, p, a, span, font) {
        color: #ffffff !important;
    }
    /* Justified gallery fades tiles out of flow, which leaves a white gap.
       The old OUR WORK shot is six photos, then two wide photos under them. */
    body.Tattoo #layout-gallery-skin-15-mw-module-1742830820507-mw-module-1742830820507-pictures .module-posts-template-justified {
        display: grid !important;
        grid-template-columns: repeat(6, 1fr);
        gap: 7px;
        height: auto !important;
        position: relative !important;
    }
    body.Tattoo #layout-gallery-skin-15-mw-module-1742830820507-mw-module-1742830820507-pictures .module-posts-template-justified > a {
        position: relative !important;
        opacity: 1 !important;
        animation: none !important;
        display: block !important;
        inset: auto !important;
        top: auto !important;
        left: auto !important;
        width: auto !important;
        height: 230px !important;
        overflow: hidden;
        transform: none !important;
    }
    body.Tattoo #layout-gallery-skin-15-mw-module-1742830820507-mw-module-1742830820507-pictures .module-posts-template-justified > a:nth-child(n+7) {
        grid-column: span 3;
        height: 420px !important;
    }
    body.Tattoo #layout-gallery-skin-15-mw-module-1742830820507-mw-module-1742830820507-pictures .module-posts-template-justified img {
        position: static !important;
        top: auto !important;
        left: auto !important;
        width: 100% !important;
        height: 100% !important;
        margin: 0 !important;
        object-fit: cover;
    }
    @media (max-width: 700px) {
        body.Tattoo #layout-gallery-skin-15-mw-module-1742830820507-mw-module-1742830820507-pictures .module-posts-template-justified {
            grid-template-columns: 1fr 1fr;
        }
        body.Tattoo #layout-gallery-skin-15-mw-module-1742830820507-mw-module-1742830820507-pictures .module-posts-template-justified > a,
        body.Tattoo #layout-gallery-skin-15-mw-module-1742830820507-mw-module-1742830820507-pictures .module-posts-template-justified > a:nth-child(n+7) {
            grid-column: auto;
            height: 220px !important;
        }
        body.Tattoo #layout-gallery-skin-15-mw-module-1742830820507-mw-module-1742830820507-pictures .module-posts-template-justified > a:nth-child(n+7) {
            grid-column: span 2;
        }
    }
    /* Static map fills the contact column. The old embed stayed a blank tile. */
    body.Tattoo .tattoo-static-map {
        width: 100%;
        height: 600px;
        object-fit: cover;
        display: block;
    }
    /* Footer marks sit in the empty end column, under CONTACTS when stacked. */
    body.Tattoo section.footer-background .col-md-4.text-md-end::before {
        content: "\F020C\00a0\00a0\F0544\00a0\00a0\F033B";
        display: inline-block;
        font-family: "Material Design Icons", sans-serif;
        font-style: normal;
        font-weight: normal;
        font-size: 36px;
        line-height: 1;
        letter-spacing: 8px;
        color: #ff0000;
        -webkit-font-smoothing: antialiased;
    }
</style>
@endsection

@section('content')

    <div class="edit" data-layout-container field="content" rel="content">

     </div>
    <script>
        /* OUR WORK tiles use loading=lazy, so a full-page capture leaves a blank gap. */
        (function () {
            var root = document.getElementById('layout-gallery-skin-15-mw-module-1742830820507-mw-module-1742830820507-pictures');
            if (!root) return;
            root.querySelectorAll('img').forEach(function (img) {
                img.loading = 'eager';
                var src = img.getAttribute('src');
                if (!src) return;
                img.removeAttribute('srcset');
                img.src = src;
            });
        })();
    </script>

@endsection
