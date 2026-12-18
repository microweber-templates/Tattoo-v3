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
</style>
@endsection

@section('content')

    <div class="edit" data-layout-container field="content" rel="content">

     </div>

@endsection
