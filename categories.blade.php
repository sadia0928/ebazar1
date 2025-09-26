<!-- Include Modal Fixes CSS -->
<link rel="stylesheet" href="{{ asset('frontend/css/modal-fixes.css') }}">

<!-- CSRF Token for AJAX requests -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Categories Management Section -->
<section class="categories-section">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Categories Management</h3>
    <button class="cus-btn" data-bs-toggle="modal" data-bs-target="#addCategoryModal">Add New Category</button>
  </div>

  <!-- Categories Table -->
  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th style="width: 60px;">ID</th>
          <th style="width: 100px;">Picture</th>
          <th>Category Name</th>
          <th>Description</th>
          <th style="width: 140px;">Products Count</th>
          <th style="width: 120px;">Status</th>
          <th style="width: 160px;">Actions</th>
        </tr>
      </thead>
      <tbody id="categoriesGrid">
        @forelse ($categories ?? [] as $key => $category)
        <tr data-category-id="{{ $category->id }}">
          <td>{{ $category->id }}</td>
          <td>
            <img width="60" height="60" class="rounded" src="{{ title_image($category->image) }}" alt="{{ $category->name }}">
          </td>
          <td>{{ $category->name }}</td>
          <td class="text-muted">{{ Str::limit($category->description, 60) }}</td>
          <td>{{ $category->products_count ?? 0 }}</td>
          <td>
            <button class="btn btn-sm btn-outline-{{ $category->status ? 'success' : 'secondary' }} toggle-status" data-id="{{ $category->id }}">
              {{ $category->status ? 'Active' : 'Inactive' }}
            </button>
          </td>
          <td>
            <div class="btn-group">
              <button class="btn btn-sm btn-outline-primary" onclick="editCategory({{ $category->id }})">Edit</button>
              <button class="btn btn-sm btn-outline-danger" onclick="deleteCategory({{ $category->id }})">Delete</button>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="7" class="text-center text-muted">No categories found. <a href="#" data-bs-toggle="modal" data-bs-target="#addCategoryModal">Add your first category</a></td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>


<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addCategoryModalLabel">Add New Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="addCategoryForm" method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label for="categoryName" class="form-label">Category Name *</label>
            <input type="text" class="form-control" id="categoryName" name="name" required>
            <div class="mt-2">
              <label class="form-label mb-0">Slug</label>
              <input type="text" class="form-control" id="categorySlug" name="slug" readonly>
            </div>
          </div>
          <div class="mb-3">
            <label for="categoryDescription" class="form-label">Description</label>
            <textarea class="form-control" id="categoryDescription" name="description" rows="3"></textarea>
          </div>
              <div class="mb-3">
                <label class="form-label">Category Image</label>
                <input type="file" class="filepond" name="image" accept="image/png, image/jpeg, image/gif" />
                <div class="form-text">Accepted formats: JPEG, PNG, JPG, GIF. Max size: 2MB</div>
              </div>
          <div class="mb-3">
            <label for="categoryStatus" class="form-label">Status</label>
            <select class="form-select" id="categoryStatus" name="status" required>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Add Category</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editCategoryModalLabel">Edit Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editCategoryForm" method="POST" action="" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" id="editCategoryId" name="id">
        <div class="modal-body">
          <div class="mb-3">
            <label for="editCategoryName" class="form-label">Category Name *</label>
            <input type="text" class="form-control" id="editCategoryName" name="name" required>
            <div class="mt-2">
              <label class="form-label mb-0">Slug</label>
              <input type="text" class="form-control" id="editCategorySlug" name="slug" readonly>
            </div>
          </div>
          <div class="mb-3">
            <label for="editCategoryDescription" class="form-label">Description</label>
            <textarea class="form-control" id="editCategoryDescription" name="description" rows="3"></textarea>
          </div>
          <div class="mb-3">
            <label for="editCategoryImage" class="form-label">Category Image</label>
            <input type="file" class="filepond" name="image" accept="image/png, image/jpeg, image/gif" />
            <div class="form-text">Accepted formats: JPEG, PNG, JPG, GIF. Max size: 2MB</div>
          </div>
          <div class="mb-3">
            <label for="editCategoryStatus" class="form-label">Status</label>
            <select class="form-select" id="editCategoryStatus" name="status" required>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Update Category</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
(function() {
    // Function to generate slug from name
    function generateSlug(text) {
        return text
            .toString()
            .toLowerCase()
            .replace(/\s+/g, '-')           // Replace spaces with -
            .replace(/[^\w\-]+/g, '')       // Remove all non-word chars
            .replace(/\-\-+/g, '-')         // Replace multiple - with single -
            .replace(/^-+/, '')             // Trim - from start of text
            .replace(/-+$/, '');            // Trim - from end of text
    }

    // Auto-generate slug when category name changes
    document.getElementById('categoryName').addEventListener('input', function() {
        const slug = generateSlug(this.value);
        document.getElementById('categorySlug').value = slug;
    });

    document.getElementById('editCategoryName').addEventListener('input', function() {
        const slug = generateSlug(this.value);
        document.getElementById('editCategorySlug').value = slug;
    });

    // Add Category Form (bind once)
    if (!window.__categoryAddBound && document.getElementById('addCategoryForm')) {
    document.getElementById('addCategoryForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const pond = this.pond;

        // Append FilePond files to FormData
        if (pond) {
            pond.getFiles().forEach(fileItem => {
                if (fileItem.file) {
                    formData.append('image', fileItem.file);
                }
            });
        }

        // Log FormData contents for diagnosis
        console.log('Add FormData entries:', Array.from(formData.entries()));

        fetch('/admin/categories', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            credentials: 'same-origin'
        })
        .then(async response => {
            let data;
            try { data = await response.json(); } catch (e) { data = {}; }
            if (response.ok && data && data.success) {
                bootstrap.Modal.getInstance(document.getElementById('addCategoryModal')).hide();
                if (pond) pond.removeFiles();
                this.reset();
                showAlert('Category added successfully!', 'success');
                setTimeout(() => window.location.reload(), 1000);
            } else {
                const firstError = data && data.errors ? Object.values(data.errors)[0][0] : (data && data.message ? data.message : 'Error adding category. Please try again.');
                showAlert(firstError, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('An error occurred. Please try again.', 'danger');
        });
    });
    window.__categoryAddBound = true;
    }

    // Edit Category
    window.editCategory = function(id) {
        fetch(`/admin/categories/${id}`, {
            headers: {
                'Accept': 'application/json'
            },
            credentials: 'same-origin'
        })
        .then(response => response.json())
        .then(category => {
            document.getElementById('editCategoryId').value = category.id;
            document.getElementById('editCategoryName').value = category.name;
            document.getElementById('editCategorySlug').value = category.slug;
            document.getElementById('editCategoryDescription').value = category.description || '';
            document.getElementById('editCategoryStatus').value = category.status;

            new bootstrap.Modal(document.getElementById('editCategoryModal')).show();
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error loading category data. Please try again.', 'danger');
        });
    };

    // Update Category (bind once)
    if (!window.__categoryEditBound && document.getElementById('editCategoryForm')) {
    document.getElementById('editCategoryForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const categoryId = document.getElementById('editCategoryId').value;
        const pond = this.pond;

        // Append FilePond files to FormData
        if (pond) {
            pond.getFiles().forEach(fileItem => {
                if (fileItem.file) {
                    formData.append('image', fileItem.file);
                }
            });
        }

        // Log FormData contents for diagnosis
        console.log('Edit FormData entries:', Array.from(formData.entries()));

        fetch(`/admin/categories/${categoryId}`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
                'X-HTTP-Method-Override': 'PUT'
            },
            credentials: 'same-origin'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('editCategoryModal')).hide();
                if (pond) pond.removeFiles();
                showAlert('Category updated successfully!', 'success');
                setTimeout(() => window.location.reload(), 1000);
            } else {
                showAlert('Error updating category. Please try again.', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('An error occurred. Please try again.', 'danger');
        });
    });
    window.__categoryEditBound = true;
    }

    // Toggle Status (delegated, bind once)
    if (!window.__categoryToggleBound) {
        document.addEventListener('click', function(e) {
            const target = e.target.closest('.toggle-status');
            if (!target) return;

            const id = target.getAttribute('data-id');
            fetch(`/admin/categories/${id}/status`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    target.classList.toggle('btn-outline-success', data.status);
                    target.classList.toggle('btn-outline-secondary', !data.status);
                    target.textContent = data.status ? 'Active' : 'Inactive';
                } else {
                    showAlert('Error updating status.', 'danger');
                }
            })
            .catch(err => {
                console.error(err);
                showAlert('Error updating status.', 'danger');
            });
        });
        window.__categoryToggleBound = true;
    }

    // Delete Category
    window.deleteCategory = function(id) {
        if (confirm('Are you sure you want to delete this category?')) {
            fetch(`/admin/categories/${id}`, {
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
                    showAlert('Category deleted successfully!', 'success');
                    // Remove the category row from the table
                    const categoryRow = document.querySelector(`[data-category-id="${id}"]`);
                    if (categoryRow) {
                        categoryRow.remove();
                    }
                    // If no categories left, show empty message
                    const categoriesGrid = document.getElementById('categoriesGrid');
                    const remainingRows = categoriesGrid.querySelectorAll('tr[data-category-id]');
                    if (remainingRows.length === 0) {
                        categoriesGrid.innerHTML = `
                            <tr>
                                <td colspan="7" class="text-center text-muted">No categories found. <a href="#" data-bs-toggle="modal" data-bs-target="#addCategoryModal">Add your first category</a></td>
                            </tr>
                        `;
                    }
                } else {
                    showAlert('Error deleting category. Please try again.', 'danger');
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
        // Remove existing alerts to avoid stacked/conflicting messages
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

    // No static FilePond initialization - handled dynamically in dashboard.blade.php

})();
</script>
