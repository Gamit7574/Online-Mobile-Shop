$(document).ready(function () {
        // Initialize select2 on selects
        $('#company_id, #remove_company_id').select2({
            width: '100%'
        });

        // Confirmation on delete product
        $('.delete-form').on('submit', function (e) {
            e.preventDefault();
            const form = this;
            Swal.fire({
                title: 'Are you sure?',
                text: "This will delete the product permanently!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e74c3c',
                cancelButtonColor: '#95a5a6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });