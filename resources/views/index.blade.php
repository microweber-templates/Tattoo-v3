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
    body.Tattoo .logo-module {
        min-width: 0 !important;
        margin: 0 !important;
    }
    body.Tattoo .logo-module .logo-link {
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
    body.Tattoo .logo-text {
        font-size: 20px !important;
        line-height: 30px !important;
        color: #fff !important;
        display: inline !important;
        font-weight: 400;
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
</style>
@endsection

@section('content')

    <div class="edit" data-layout-container field="content" rel="content">

     </div>

@endsection
