<script>
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e){
            e.preventDefault();
            Swal.fire({
                title: 'Are you sure?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // @foreach(['success', 'error', 'info', 'warning'] as $msg)
    //     @if(session($msg))
    //         Swal.fire({
    //             icon: '{{ $msg == "error" ? "error" : $msg }}',
    //             title: '{{ ucfirst($msg) }}',
    //             text: '{{ session($msg) }}',
    //             timer: 3000,
    //             timerProgressBar: true,
    //             showConfirmButton: false
    //         });
    //     @endif
    // @endforeach

});
</script>
