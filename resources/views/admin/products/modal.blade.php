<!-- Product Modal -->
<div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered"><!-- centered + wider -->
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title" id="productModalLabel">Add / Edit Product</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form id="productform" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="productId" id="productId">

                    <div class="mb-3">
                        <label>Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control">
                        <span id="nameError" class="text-danger"></span>
                    </div>

                    <div class="mb-3">
                        <label>Description <span class="text-danger">*</span></label>
                        <textarea name="description" id="description" rows="4" class="form-control"></textarea>
                        <span id="descriptionError" class="text-danger"></span>
                    </div>

                    <div class="mb-3">
                        <label>Price <span class="text-danger">*</span></label>
                        <input type="number" name="price" id="price" class="form-control">
                        <span id="priceError" class="text-danger"></span>
                    </div>

                    <div class="mb-3">
                        <label>Stock <span class="text-danger">*</span></label>
                        <input type="number" name="stock" id="stock" class="form-control">
                        <span id="stockError" class="text-danger"></span>
                    </div>

                    <div class="mb-3">
                        <label>Category</label>
                        <input type="text" name="category" id="category" class="form-control">
                        <span id="categoryError" class="text-danger"></span>
                    </div>

                    {{-- <div class="mb-3">
                        <label>Image</label>
                        <input type="file" name="image" id="image" class="form-control">
                        <div class="mt-2">
                            <img id="previewImage" src="" alt="Preview" style="max-width: 120px; display: none; border: 1px solid #ccc; padding: 4px; border-radius: 6px;">
                        </div>
                        <span id="imageError" class="text-danger"></span>
                    </div> --}}
                    <div class="mb-3">
                        <label>Image</label>
                        <input type="file" name="image" id="image" class="form-control">
                        <small id="currentFileName" class="d-block mt-1 text-muted"></small>
                        <div class="mt-2" id="previewWrapper" style="display:none;">
                            <img id="previewImage" src="" width="120" class="mb-2 border rounded">
                            <a type="button" id="deleteImageBtn" class="btn btn-sm btn-danger rounded-circle"><i class="bi bi-trash"></i></a>
                        </div>
                        <span id="imageError" class="text-danger"></span>
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="submit" form="productform" class="btn btn-success" id="btnsave">Save</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>
