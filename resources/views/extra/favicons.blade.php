@php
/** @var \Illuminate\Filesystem\LocalFilesystemAdapter $storage */
@endphp

<link rel="icon" type="image/png" sizes="16x16" href="{{ $storage->url('favicons/favicon-16x16.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ $storage->url('favicons/favicon-32x32.png') }}">
<link rel="icon" type="image/x-icon" href="{{ $storage->url('favicons/favicon.ico') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ $storage->url('favicons/apple-touch-icon.png') }}">
<link rel="manifest" href="{{ $storage->url('favicons/site.webmanifest') }}">
