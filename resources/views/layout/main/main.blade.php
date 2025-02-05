@include('layout.main.header')

<body id="body" class="dark-sidebar">
    @include('layout.main.topbar')    
    <div class="page-wrapper">
        <div class="page-content-tab">
            @include('layout.alert')
            @yield('content')
            @include('layout.main.footer')
        </div>
    </div>

    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    @include('layout.sweet-alert')
    @yield('script')
</body>

</html>