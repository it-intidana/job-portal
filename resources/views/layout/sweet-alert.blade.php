@if (session('message'))
<script>
    Swal.fire({
        title: 'Success!',
        text: '{{ session('message') }}',
        icon: 'success',
        confirmButtonText: 'OK'
    });
</script>
@endif

@if (session('error'))
<script>
    Swal.fire({
        title: 'Oops...',
        text: '{{ session('error') }}',
        icon: 'error',
        confirmButtonText: 'OK'
    });
</script>
@endif

@if (session('info'))
<script>
    Swal.fire({
        title: 'Information',
        text: '{{ session('info') }}',
        icon: 'info',
        confirmButtonText: 'OK'
    });
</script>
@endif
