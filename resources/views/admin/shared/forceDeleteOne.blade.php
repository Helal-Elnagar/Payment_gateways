<script>
    $(document).on('click' , '.force-delete-row', function (e) {
        e.preventDefault()
        Swal.fire({
            title: "{{__('هل تريد الاستمرار ؟')}}",
            text: "{{__('هل انت متأكد انك تريد حذف هذا العنصر نهائياً؟ لا يمكن التراجع عن هذا الإجراء')}}",
            type: 'error',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: '{{__('admin.confirm')}}',
            confirmButtonClass: 'btn btn-danger',
            cancelButtonText: '{{__('admin.cancel')}}',
            cancelButtonClass: 'btn btn-primary ml-1',
            buttonsStyling: false,
            }).then( (result) => {
            if (result.value) {
                $.ajax({
                    type: "delete",
                    url: $(this).data('url'),
                    data: {
                        '_token': '{{ csrf_token() }}'
                    },
                    dataType: "json",
                    success:  (response) => {
                        Swal.fire(
                        {
                            position: 'top-start',
                            type: 'success',
                            title: '{{__('admin.the_selected_has_been_permanently_deleted')}}',
                            showConfirmButton: false,
                            timer: 1500,
                            confirmButtonClass: 'btn btn-primary',
                            buttonsStyling: false,
                        })
                        getData({'searchArray' : searchArray()} )
                    }
                });
            }
        })
    });
</script>
