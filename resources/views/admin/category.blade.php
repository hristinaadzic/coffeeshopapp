@extends('layouts.layout')
@section('content')
    <div class="container mt-5">
        <h2>Manage Categories</h2>

        <!-- New Category Form -->
        <form id="categoryForm" class="mb-4">
            @csrf
            <div class="input-group">
                <input type="text" name="name" class="form-control" placeholder="Category name" required>
                <button type="submit" class="btn btn-primary">Add Category</button>
            </div>
        </form>

        <table class="table table-bordered">
            <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody id="categoriesTable">
            @foreach($categories as $category)
                <tr data-id="{{ $category->id }}">
                    <td>{{ $category->id }}</td>
                    <td class="category-name">{{ $category->name }}</td>
                    <td class="category-status">{{ $category->is_active ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <button class="btn btn-sm btn-info edit-btn" type="button" data-id="{{ $category->id }}">
                            Edit
                        </button>
                        <button class="btn btn-sm btn-warning toggle-btn" type="button">
                            {{ $category->is_active ? 'Deactivate' : 'Activate' }}
                        </button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <!-- Edit Category Modal -->
    <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editCategoryModalLabel">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editCategoryForm">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="editCategoryId" name="id">

                        <div class="mb-3">
                            <label for="editCategoryName" class="form-label">Name</label>
                            <input type="text" class="form-control" id="editCategoryName" name="name" required>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="editCategoryActive" name="is_active">
                            <label class="form-check-label" for="editCategoryActive">Active</label>
                        </div>

                        <button type="submit" class="btn btn-coffee">Save changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
