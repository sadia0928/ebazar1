<!-- Include Modal Fixes CSS -->
<link rel="stylesheet" href="{{ asset('frontend/css/modal-fixes.css') }}">

<!-- CSRF Token for AJAX requests -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Products Management Section -->
<section class="products-section">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Products Management</h3>
    <button class="cus-btn" data-bs-toggle="modal" data-bs-target="#addProductModal">Add New Product</button>
  </div>

  <!-- Products Table -->
  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th style="width:60px;">ID</th>
          <th style="width:100px;">Image</th>
          <th>Name</th>
          <th>Category</th>
          <th style="width:120px;">Price</th>
          <th style="width:120px;">Status</th>
          <th style="width:160px;">Actions</th>
        </tr>
      </thead>
      <tbody id="productsGrid">
        @forelse ($products ?? [] as $key => $product)
        <tr data-product-id="{{ $product->id }}">
          <td>{{ $product->id }}</td>
          <td>
            <img width="60" height="60" class="rounded" src="{{ title_image($product->image) }}" alt="{{ $product->name }}">
          </td>
          <td>{{ $product->name }}</td>
          <td>{{ optional($product->category)->name }}</td>
          <td>${{ number_format($product->price, 2) }}</td>
          <td>
            <button class="btn btn-sm btn-outline-{{ $product->status ? 'success' : 'secondary' }} toggle-product-status" data-id="{{ $product->id }}">
              {{ $product->status ? 'Active' : 'Inactive' }}
            </button>
          </td>
          <td>
            <div class="btn-group">
              <button class="btn btn-sm btn-outline-primary" onclick="editProduct({{ $product->id }})">Edit</button>
              <button class="btn btn-sm btn-outline-danger" onclick="deleteProduct({{ $product->id }})">Delete</button>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="7" class="text-center text-muted">No products found. <a href="#" data-bs-toggle="modal" data-bs-target="#addProductModal">Add your first product</a></td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addProductModalLabel">Add New Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="addProductForm" method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="productName" class="form-label">Product Name *</label>
                <input type="text" class="form-control" id="productName" name="name" required>
              </div>
              <div class="mb-3">
                <label for="productDescription" class="form-label">Description</label>
                <textarea class="form-control" id="productDescription" name="description" rows="3"></textarea>
              </div>
              <div class="mb-3">
                <label for="productPrice" class="form-label">Price *</label>
                <input type="number" class="form-control" id="productPrice" name="price" step="0.01" min="0" required>
              </div>
              <div class="mb-3">
                <label for="productStock" class="form-label">Stock Quantity</label>
                <input type="number" class="form-control" id="productStock" name="quantity" min="0" value="0">
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="productCategory" class="form-label">Category *</label>
                <select class="form-select" id="productCategory" name="category_id" required>
                  <option value="">Select a category...</option>
                  <!-- Categories will be loaded here -->
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label">Featured Image *</label>
                <input type="file" name="image" accept="image/png, image/jpeg, image/gif" />
                <div class="form-text">Accepted formats: JPEG, PNG, JPG, GIF. Max size: 2MB</div>
              </div>
              <div class="mb-3">
                <label class="form-label">Gallery Images</label>
                <input type="file" name="gallery_images[]" multiple accept="image/png, image/jpeg, image/gif" />
                <div class="form-text">Select multiple images for product gallery. Accepted formats: JPEG, PNG, JPG, GIF. Max size: 2MB per image</div>
              </div>
              <div class="mb-3">
                <label for="productStatus" class="form-label">Status</label>
                <select class="form-select" id="productStatus" name="status" required>
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                </select>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Add Product</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editProductModalLabel">Edit Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editProductForm" method="POST" action="" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" id="editProductId" name="id">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="editProductName" class="form-label">Product Name *</label>
                <input type="text" class="form-control" id="editProductName" name="name" required>
              </div>
              <div class="mb-3">
                <label for="editProductDescription" class="form-label">Description</label>
                <textarea class="form-control" id="editProductDescription" name="description" rows="3"></textarea>
              </div>
              <div class="mb-3">
                <label for="editProductPrice" class="form-label">Price *</label>
                <input type="number" class="form-control" id="editProductPrice" name="price" step="0.01" min="0" required>
              </div>
              <div class="mb-3">
                <label for="editProductStock" class="form-label">Stock Quantity</label>
                <input type="number" class="form-control" id="editProductStock" name="quantity" min="0">
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="editProductCategory" class="form-label">Category *</label>
                <select class="form-select" id="editProductCategory" name="category_id" required>
                  <option value="">Select a category...</option>
                  <!-- Categories will be loaded here -->
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label">Featured Image</label>
                <input type="file" name="image" accept="image/png, image/jpeg, image/gif" />
                <div class="form-text">Accepted formats: JPEG, PNG, JPG, GIF. Max size: 2MB</div>
              </div>
              <div class="mb-3">
                <label class="form-label">Gallery Images</label>
                <input type="file" name="gallery_images[]" multiple accept="image/png, image/jpeg, image/gif" />
                <div class="form-text">Select multiple images for product gallery. Accepted formats: JPEG, PNG, JPG, GIF. Max size: 2MB per image</div>
              </div>
              <div class="mb-3">
                <label for="editProductStatus" class="form-label">Status</label>
                <select class="form-select" id="editProductStatus" name="status" required>
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                </select>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Update Product</button>
        </div>
      </form>
    </div>
  </div>
</div>


<script>
(function() {
    // Load categories for dropdown
    loadCategories();

    // Load Categories Function
    function loadCategories() {
        fetch('/admin/categories-active')
            .then(response => response.json())
            .then(categories => {
                const categorySelects = ['productCategory', 'editProductCategory'];

                categorySelects.forEach(selectId => {
                    const select = document.getElementById(selectId);
                    if (select) {
                        select.innerHTML = '<option value="">Select a category...</option>';

                        categories.forEach(category => {
                            const option = document.createElement('option');
                            option.value = category.id;
                            option.textContent = category.name;
                            select.appendChild(option);
                        });
                    }
                });
            })
            .catch(error => {
                console.error('Error loading categories:', error);
                showAlert('Error loading categories. Please refresh the page.', 'danger');
            });
    }

    // Add Product Form Submission (bind once)
    if (!window.__productAddBound && document.getElementById('addProductForm')) {
    document.getElementById('addProductForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch('/admin/products', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            credentials: 'same-origin'
        })
        .then(async response => {
            let data; try { data = await response.json(); } catch(e) { data = {}; }
            if (response.ok && data && data.success) {
                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('addProductModal'));
                modal.hide();

                // Reset form
                this.reset();

                // Show success message
                showAlert('Product added successfully!', 'success');

                // Reload page to show new product
                setTimeout(() => window.location.reload(), 1000);
            } else {
                const firstError = data && data.errors ? Object.values(data.errors)[0][0] : (data && data.message ? data.message : 'Error adding product. Please try again.');
                showAlert(firstError, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('An error occurred. Please try again.', 'danger');
        });
    });
    window.__productAddBound = true;
    }

    // Edit Product Function
    window.editProduct = function(id) {
        fetch(`/admin/products/${id}`, {
            headers: { 'Accept': 'application/json' },
            credentials: 'same-origin'
        })
        .then(response => response.json())
        .then(product => {
            document.getElementById('editProductId').value = product.id;
            document.getElementById('editProductName').value = product.name;
            document.getElementById('editProductDescription').value = product.description || '';
            document.getElementById('editProductPrice').value = product.price;
            document.getElementById('editProductStock').value = product.quantity || 0;
            document.getElementById('editProductCategory').value = product.category_id;
            document.getElementById('editProductStatus').value = product.status ? 'active' : 'inactive';

            new bootstrap.Modal(document.getElementById('editProductModal')).show();
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error loading product data. Please try again.', 'danger');
        });
    };

    // Update Product Form Submission (bind once)
    if (!window.__productEditBound && document.getElementById('editProductForm')) {
    document.getElementById('editProductForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const productId = document.getElementById('editProductId').value;

        fetch(`/admin/products/${productId}`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
                'X-HTTP-Method-Override': 'PUT'
            },
            credentials: 'same-origin'
        })
        .then(async response => {
            let data; try { data = await response.json(); } catch(e) { data = {}; }
            if (response.ok && data && data.success) {
                bootstrap.Modal.getInstance(document.getElementById('editProductModal')).hide();
                showAlert('Product updated successfully!', 'success');
                setTimeout(() => window.location.reload(), 1000);
            } else {
                const firstError = data && data.errors ? Object.values(data.errors)[0][0] : (data && data.message ? data.message : 'Error updating product. Please try again.');
                showAlert(firstError, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('An error occurred. Please try again.', 'danger');
        });
    });
    window.__productEditBound = true;
    }

    // Toggle Status (delegated)
    if (!window.__productToggleBound) {
        document.addEventListener('click', function(e) {
            const target = e.target.closest('.toggle-product-status');
            if (!target) return;
            const id = target.getAttribute('data-id');
            fetch(`/admin/products/${id}/status`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    target.classList.toggle('btn-outline-success', data.status);
                    target.classList.toggle('btn-outline-secondary', !data.status);
                    target.textContent = data.status ? 'Active' : 'Inactive';
                } else {
                    showAlert('Error updating status.', 'danger');
                }
            })
            .catch(() => showAlert('Error updating status.', 'danger'));
        });
        window.__productToggleBound = true;
    }

    // Delete Product Function
    window.deleteProduct = function(id) {
        if (confirm('Are you sure you want to delete this product?')) {
            fetch(`/admin/products/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert('Product deleted successfully!', 'success');
                    // Remove the product row from the table
                    const productRow = document.querySelector(`[data-product-id="${id}"]`);
                    if (productRow) {
                        productRow.remove();
                    }
                    // If no products left, show empty message
                    const productsGrid = document.getElementById('productsGrid');
                    const remainingRows = productsGrid.querySelectorAll('tr[data-product-id]');
                    if (remainingRows.length === 0) {
                        productsGrid.innerHTML = `
                            <tr>
                                <td colspan="7" class="text-center text-muted">No products found. <a href="#" data-bs-toggle="modal" data-bs-target="#addProductModal">Add your first product</a></td>
                            </tr>
                        `;
                    }
                } else {
                    showAlert('Error deleting product. Please try again.', 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('An error occurred. Please try again.', 'danger');
            });
        }
    };

    // Show Alert Function
    function showAlert(message, type) {
        document.querySelectorAll('.alert.position-fixed').forEach(a => a.remove());
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(alertDiv);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 5000);
    }

    // Modal event listeners are now handled centrally in dashboard.blade.php

    // FilePond initialization function is defined globally in dashboard.blade.php
})();
</script>
