<?php

/*
  type: layout
  content_type: static
  name: Home
  position: 1
  description: Home
*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MG Violin Maker — Gregorio Martini</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap">

    {{-- Standalone child does not inherit Base's framework: link the Bootstrap grid first,
         because the header/footer/content layout skins below use container/row/col classes. --}}
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">

    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="{{ template_asset('css/mgviolinmaker.css') }}">

    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mw-icons-mind/line/style.css">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
</head>
<body class="Mgviolinmaker">
<div class="main">

    <header class="navigation-holder position-relative">
        <module type="layouts" template="menus/skin-1" template-filter="menus" id="header-layout"/>
    </header>

    <main>
        <div class="edit main-content" data-layout-container rel="content" field="content">
            <module type="layouts" template="header/skin-1"/>
            <module type="layouts" template="features/skin-2"/>
            <module type="layouts" template="videos/skin-1"/>
            <module type="layouts" template="gallery/skin-3"/>
            <module type="layouts" template="content/skin-2"/>
            <module type="layouts" template="blog/skin-1"/>
            <module type="layouts" template="testimonials/skin-3"/>
        </div>
    </main>

    <footer>
        <module type="layouts" template="footers/skin-19" template-filter="footers" id="footer-layout"/>
    </footer>

</div>

<button id="to-top" class="btn btn-primary btn-square" type="button" aria-label="Back to top">
    <i class="mdi mdi-arrow-up mdi-18px lh-1 m-0"></i>
</button>

<script>
    (function () {
        var btn = document.getElementById('to-top');
        if (!btn) return;
        function toggle() {
            btn.style.display = window.scrollY > 400 ? 'block' : 'none';
        }
        toggle();
        window.addEventListener('scroll', toggle, { passive: true });
        btn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    })();
</script>

</body>
</html>
