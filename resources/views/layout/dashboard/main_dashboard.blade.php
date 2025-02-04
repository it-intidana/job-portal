@include('layout.dashboard.header')

<body id="page-top" class="dark-sidebar">
    <div class="page-wrapper">
        <div class="page-content-tab">
            <div id="wrapper">
                @include('layout.dashboard.sidebar')
                <div id="content-wrapper" class="d-flex flex-column">
                    @include('layout.dashboard.topbar')
                    @include('layout.alert')
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    <script src="{{ asset('js/sb-admin-2.js') }}"></script>
    <script src="{{ asset('js/Chart.js') }}"></script>
    <script src="{{ asset('js/chart-area-demo.js') }}"></script>
    <script src="{{ asset('js/chart-pie-demo.js') }}"></script>
    <script src="{{ asset('js/datatable.init.js') }}"></script>
    <script src="{{ asset('js/simple-datatables.js') }}"></script>
    @include('layout.sweet-alert')
    <script>
        $(document).ready(function () {
            $('#sidebarToggle').click(function () {
                if ($('#accordionSidebar').hasClass('toggled')) {
                    $('#logo-large').hide();
                    $('#logo-small').show();
                } else {
                    $('#logo-large').show();
                    $('#logo-small').hide();
                }
            });
        });
    </script>
    @yield('script')
</body>

</html>