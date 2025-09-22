<!-- The Modal -->
<div class="modal" id="ShowModal">
    <div class="modal-dialog">
      <div class="modal-content">
  
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Show Product Details</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>  
  
        <!-- Modal body -->
        <div class="modal-body">
            <div class="mb-3">
                <label>Name :</label> <span id="nameshow" class="text-primary"></span>
            </div>  
            <div class="mb-3">
                <label>Description :</label> <span id="descriptionshow" class="text-primary"></span>
            </div>
            <div class="mb-3">
                <label>Price :</label> <span id="priceshow" class="text-primary"></span>
            </div>

            <div class="mb-3">
                <label>Stock :</label> <span id="stockshow" class="text-primary"></span>
            </div>

            <div class="mb-3">
                <label>Category :</label> <span id="categoryshow" class="text-primary"></span>
            </div>

            <div class="mb-3">
                <label>Image :</label> <img id="showImage" src="" width="120" class="mb-2 border rounded">
            </div>
            
            <!-- Modal footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
  
  
      </div>
    </div>
</div>
