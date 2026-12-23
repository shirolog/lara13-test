@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex justify-content-between align-items-center"
        role="alert">
        <span>{{ session('success') }}</span>

        <button type="button" class="btn p-0 border-0 bg-transparent" data-bs-dismiss="alert" aria-label="閉じる"
            style="font-size: 24px; line-height: 1;">
            &times;
        </button>
    </div>
@endif
