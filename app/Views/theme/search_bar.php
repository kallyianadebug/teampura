<!-- Search Bar Component -->
<div class="search-container mb-4">
    <div class="card shadow-sm">
        <div class="card-body py-3">
            <form method="GET" action="<?= current_url() ?>" class="row g-3 align-items-center">
                <div class="col-md-9">
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control form-control-lg" 
                               placeholder="<?= $search_placeholder ?? 'Search...' ?>" 
                               value="<?= $search ?? '' ?>"
                               autocomplete="off">
                        <?php if(!empty($search)): ?>
                            <a href="<?= current_url() ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <?php if(!empty($search)): ?>
        <div class="alert alert-info mt-3">
            <i class="fas fa-filter"></i> Showing results for: <strong>"<?= esc($search) ?>"</strong>
            <a href="<?= current_url() ?>" class="float-end text-decoration-none">Clear search</a>
        </div>
    <?php endif; ?>
</div>

<style>
.search-container .card {
    border: none;
    border-radius: 15px;
}
.search-container .input-group-text {
    border-radius: 10px 0 0 10px;
    border-right: none;
}
.search-container .form-control {
    border-left: none;
    border-radius: 0;
}
.search-container .form-control:focus {
    box-shadow: none;
    border-color: #ff6b35;
}
.search-container .btn-primary {
    background-color: #ff6b35;
    border-color: #ff6b35;
    border-radius: 10px;
}
.search-container .btn-primary:hover {
    background-color: #e55a2b;
    border-color: #e55a2b;
}
</style>