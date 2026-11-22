<!DOCTYPE html>
<html lang="zh-TW">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

        {{-- UBold 主題樣式（Bootstrap 4 + 圖示字型），互動邏輯全部改由 Vue 處理，不再載入 jQuery --}}
        <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-modern.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/app-modern.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/icons.min.css') }}">

        @vite(['resources/css/app.css', 'resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
        <x-inertia::head>
            <title>{{ config('app.name', 'Laravel') }}</title>
        </x-inertia::head>
    </head>
    <body data-layout-mode="detached"
          data-layout-width="fluid"
          data-layout-menu-position="fixed"
          data-sidebar-color="light"
          data-sidebar-size="default"
          data-sidebar-showuser="true"
          data-topbar-color="dark">
        <x-inertia::app />
    </body>
</html>
