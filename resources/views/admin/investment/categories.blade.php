@extends('admin.layouts.app')

@section('panel')

<div class="row">

    <div class="col-lg-4">

        <div class="card">
            <div class="card-header bg-white">
                <h5>Add Category</h5>
            </div>

            <div class="card-body">

                <form method="POST" action="{{ route('admin.investment.category.save') }}">
    @csrf

    <input type="hidden" name="id" id="category_id">

    <div class="form-group">
        <label>Category Name</label>
        <input type="text" name="name" id="category_name" class="form-control" required>
    </div>

    <button class="btn btn--primary w-100 mt-3">
        Save Category
    </button>

</form>

            </div>
        </div>

    </div>

    <div class="col-lg-8">

        <div class="card">

            <div class="card-header bg-white">
                <h5>Category List</h5>
            </div>

            <div class="card-body p-0">

                <table class="table table-hover">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($categories as $cat)

                            <tr>

                                <td>{{ $cat->id }}</td>

                                <td>{{ $cat->name }}</td>

                                <td>
                                    @if($cat->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>

                                <td>

                                   <button 
                                        class="btn btn-sm btn-primary editBtn"
                                        data-id="{{ $cat->id }}"
                                        data-name="{{ $cat->name }}"
                                    >
                                        Edit
                                    </button>

                                    <form method="POST"
                                        action="{{ route('admin.investment.category.delete', $cat->id) }}"
                                        style="display:inline;">
                                        @csrf
                                        <button class="btn btn-sm btn-danger">
                                            Delete
                                        </button>
                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="100%" class="text-center p-3">
                                    No Categories Found
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>
@push('script')
<script>
(function ($) {
    "use strict";

    $('.editBtn').on('click', function () {

        let id = $(this).data('id');
        let name = $(this).data('name');

        $('#category_id').val(id);
        $('#category_name').val(name);

        $('html, body').animate({
            scrollTop: $(".card").offset().top
        }, 300);

    });

})(jQuery);
</script>
@endpush
@endsection