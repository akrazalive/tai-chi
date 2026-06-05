This README explains how to convert `public/admin_assets/*.html` static admin templates into Laravel Blade views using the project's `resources/views/admin/templates/layout.blade.php` layout.

Process (manual):
1. Identify the static page in `public/admin_assets/`, e.g., `public/admin_assets/live-chat.html`.
2. Open the static HTML and locate the main content block. Typically this is inside `<div class="page-content"><div class="container-fluid">`.
3. Create a Blade view under `resources/views/admin/{page}.blade.php`.
   - Start with `@extends('admin.templates.layout')`.
   - Add `@section('content')` and paste content from step 2, then `@stop`.
   - If the static page included page-specific JS, place it into `@section('script')`.
   - For any per-page CSS, place it into `@section('head')`.
4. Update all asset paths within the content from `assets/` to absolute `{{ asset('admin_assets/assets/...') }}` or `/admin_assets/assets/...`.
   - Example: `<img src="assets/images/users/avatar-1.jpg" />` -> `<img src="{{ asset('admin_assets/assets/images/users/avatar-1.jpg') }}" />`.
5. Create a route inside `routes/web.php` in the `admin` group to render the new view, e.g.,

   Route::get('live-chat', function(){
       $page_heading = 'Live Chat';
       return view('admin.live_chat', compact('page_heading'));
   })->name('live_chat');

6. Optionally add a navigation menu item in `resources/views/admin/templates/layout.blade.php` to point to the new route.

Automation (semi):
- You can write a small script to loop over `public/admin_assets/*.html`, automatically extract the content between `<div class="page-content">` and `</div>`, and generate a blade file.
- However, linking, asset path updates, and per-page scripts usually require manual tweaks.

Cleanup:
- Remove or archive static `public/admin_assets/*.html` files after converting them to Blade to avoid confusion.
