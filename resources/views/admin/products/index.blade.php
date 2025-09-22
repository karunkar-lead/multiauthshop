@extends('layouts.adminlayout')
@section('style')
    <style>
        @media (max-width:567px){
            #productsTable td {
                white-space: normal !important;
                word-break: break-word;
            }

            #productsTable .btn {
                padding: 0.25rem 0.5rem;
                font-size: 0.8rem;
            }
        }
    </style>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            @session('success')
                <div class="alert alert-success">{{session('success')}}</div>
            @endsession
            <div class="card">
                <div class="card-header">
                    <h4>
                        Products List
                        <a class="btn btn-info float-end" href="javascript:void(0);" id="addProductBtn">Add Prdoduct</a>
                        <a class="btn btn-success float-end me-2" href="{{ route('admin.import.show') }}" >Import Prdoducts</a>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-stiped table-bordered" id="productsTable">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>price</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('admin.products.modal')
    @include('admin.products.showmodal')
@endsection

@section('script')

    <script>
        
        $(document).ready(function() {
            const products = @json($products);
            var SITEURL = "{{url('/')}}";
            
            function populateTable(products) {
                const tableBody = document.querySelector("#productsTable tbody");
                console.log(products);
                
                tableBody.innerHTML = "";
    
                products.forEach(product => {
                    const row = document.createElement("tr");
                    row.innerHTML = `
                        <td>${product.id}</td>
                        <td>${product.name}</td>
                        <td>${product.description}</td>
                        <td>${product.price}</td>
                        <td>
                            <a href="javascript:void(0);" data-id="${product.id}" class="btn btn-info productEditBtn">Edit</a>
                            <a href="javascript:void(0);" data-id="${product.id}" class="btn btn-success productShowBtn">Show</a>
                            <a href="javascript:void(0);" data-id="${product.id}" class="btn btn-danger productDeleteBtn">Delete</a>
                        </td>
                    `;
    
                    tableBody.appendChild(row);
                });

                $('#productsTable').DataTable({
                    responsive: true,
                    pageLength: 10,
                    lengthMenu: [10, 25, 50, 100],
                    // searching: true,
                    ordering: true,
                    order: [],
                    columnDefs: [{ targets: 4, orderable: false }],
                    destroy: true
                });
            }

            $('#searchInput').on('keyup', function() {
                const query = $(this).val().toLowerCase();

                $('#productsTable tbody tr').filter(function() {
                    const rowText = $(this).text().toLowerCase();
                    $(this).toggle(rowText.indexOf(query) > -1);
                });
            });
    
            populateTable(products);

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            
            $('body').on('click', '#addProductBtn', function () {
                $('#productform')[0].reset();
                $('.modal-title').html('Create Product');
                $('#btnsave').html('Save');

                $('#myModal').modal('show');

            });

            $('#image').on('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        $('#previewWrapper').show();
                        $('#previewImage').attr('src', event.target.result);
                        $('#currentFileName').text("Selected file: " + file.name);
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Delete existing image
            $('#deleteImageBtn').on('click', function() {
                $('#previewWrapper').hide();
                $('#currentFileName').text("Image will be removed on save");
                // mark delete in a hidden input
                if ($('#deleteImageFlag').length === 0) {
                    $('<input>').attr({
                        type: 'hidden',
                        id: 'deleteImageFlag',
                        name: 'delete_image',
                        value: '1'
                    }).appendTo('#productform');
                } else {
                    $('#deleteImageFlag').val('1');
                }
            });
            
            $('body').on('click', '.productEditBtn', function () {
                $('#productform')[0].reset();
                let productId = $(this).data('id');

                $.ajax({
                    url: `${SITEURL}/admin/products/edit/${productId}`,
                    method: 'GET',
                    success: function(response){

                        $('#productId').val(response.product.id);
                        $('#name').val(response.product.name);
                        $('#description').html(response.product.description);
                        $('#price').val(parseInt(response.product.price));
                        $('#stock').val(response.product.stock);
                        $('#category').val(response.product.category);
                        
                        // image showing 
                        if (response.product.imagsrc) {
                            $('#previewWrapper').show();
                            $('#previewImage').attr('src', response.product.imagsrc);
                            $('#currentFileName').text("Current file: " + response.product.imagsrc.split('/').pop());
                        } else {
                            $('#previewWrapper').hide();
                        }

                        $('.modal-title').html('Edit Product');
                        $('#btnsave').html('Update');

                        $('#myModal').modal('show');
                    },
                    error: function(response){
                        console.log('Error response',response);
                        toastr.error(response.error)
                    }
                })

            });

            $('body').on('click', '.productShowBtn', function () {
                // $('#ShowModal')[0].reset();
                let productId = $(this).data('id');

                $.ajax({
                    url: `${SITEURL}/admin/products/edit/${productId}`,
                    method: 'GET',
                    success: function(response){
                        console.log('response',response);
                        
                        $('#nameshow').html(response.product.name);
                        $('#descriptionshow').html(response.product.description);
                        $('#priceshow').html(response.product.price);

                        $('#stockshow').html(response.product.stock);
                        $('#categoryshow').html(response.product.category);
                        
                        // ✅ Image showing
                        if (response.product.imagsrc) {
                            $('#showImage').attr('src', response.product.imagsrc).show();
                        } else {
                            $('#showImage').attr('src', '').hide();
                        }
                        
                        $('#ShowModal').modal('show');
                    },
                    error: function(response){
                        console.log('Error response',response);
                        toastr.error(response.error)
                    }
                })

            });
            
            $('body').on('submit', '#productform', function (e) {
                e.preventDefault();

                var formData = new FormData(this);

                $.ajax({ 
                    url: "{{ url('admin/products/update') }}",
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        toastr.success(response.success);
                        populateTable(response.products);
                        $('#myModal').modal('hide');
                    },
                    error: function (response) {
                        console.error('Error response', response);
                        $('#nameError').html(response.responseJSON.errors.name);
                        $('#descriptionError').html(response.responseJSON.errors.description);
                        $('#priceError').html(response.responseJSON.errors.price);
                        // toastr.error(response.error);    
                    }
                });
            });

            $('body').on('click', '.productDeleteBtn', function () {
                let productId = $(this).data('id');

                if (confirm('Are you sure you want to delete this product?')) {
                    $.ajax({
                        url: `${SITEURL}/admin/products/delete/${productId}`,
                        method: 'DELETE',
                        success: function (response) {
                            toastr.success(response.success);

                            populateTable(response.products);
                        },
                        error: function (error) {
                            console.error('Error deleting product:', error);
                            toastr.success(response.error);
                            // alert('Failed to delete product.');
                        }
                    });
                }
            });
        });
    </script>
@endsection
