<?= $this->include('layouts/sidebar') ?>

<style>
    .page-header {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 28px;
        padding: 2.5rem 3rem;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-xl);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
        border: 1px solid rgba(255, 255, 255, 0.5);
    }

    .page-header-content h1 {
        font-size: 2.1rem;
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.875rem;
    }

    .page-header-content h1 i {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        filter: drop-shadow(0 4px 12px rgba(99, 102, 241, 0.3));
    }

    .page-header-content p {
        color: var(--gray-600);
        font-size: 1rem;
        font-weight: 500;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.625rem;
        padding: 0.9375rem 1.875rem;
        border-radius: 16px;
        font-weight: 700;
        font-size: 0.98rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
        text-decoration: none;
    }

    .btn-outline-secondary {
        background: linear-gradient(135deg, rgba(107, 114, 128, 0.1), rgba(107, 114, 128, 0.15));
        color: #4b5563;
        border: 2px solid rgba(107, 114, 128, 0.3);
    }

    .btn-outline-secondary:hover {
        background: linear-gradient(135deg, #6b7280, #4b5563);
        color: white;
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
        box-shadow: 0 8px 25px rgba(99, 102, 241, 0.45);
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(99, 102, 241, 0.55);
    }

    .form-container {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 28px;
        padding: 3rem;
        box-shadow: var(--shadow-xl);
        border: 1px solid rgba(255, 255, 255, 0.5);
        position: relative;
        overflow: hidden;
    }

    .form-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
    }

    .form-group {
        margin-bottom: 2.25rem;
    }

    .form-label {
        display: block;
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--gray-700);
        margin-bottom: 0.875rem;
        display: flex;
        align-items: center;
        gap: 0.625rem;
    }

    .form-label i {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 1.1rem;
    }

    .form-control {
        width: 100%;
        padding: 1.125rem 1.5rem;
        border: 2px solid var(--gray-200);
        border-radius: 16px;
        font-size: 1rem;
        font-weight: 500;
        color: var(--dark);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: var(--gray-50);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        background: white;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.12);
        transform: translateY(-2px);
    }

    .form-control::placeholder {
        color: var(--gray-400);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 140px;
        line-height: 1.6;
    }

    .form-actions {
        display: flex;
        gap: 1.25rem;
        margin-top: 3rem;
        padding-top: 2rem;
        border-top: 2px solid var(--gray-100);
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in {
        animation: fadeInUp 0.6s ease backwards;
    }

    .fade-in:nth-child(1) { animation-delay: 0.1s; }
    .fade-in:nth-child(2) { animation-delay: 0.2s; }
</style>

<div class="fade-in page-header">
    <div class="page-header-content">
        <h1>
            <i class="fas fa-edit"></i>
            Edit Category
        </h1>
        <p>Update your category information</p>
    </div>
    <a href="/categories" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i>
        Back
    </a>
</div>

<div class="fade-in form-container">
    <form action="/categories/<?= $category['id'] ?>" method="post">
        <input type="hidden" name="_method" value="PUT">
        <?= csrf_field() ?>
        
        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-tag"></i>
                Category Name
            </label>
            <input type="text" class="form-control" name="name" value="<?= esc($category['name']) ?>" required placeholder="Enter category name...">
        </div>
        
        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-align-left"></i>
                Description
            </label>
            <textarea class="form-control" name="description" rows="4" placeholder="Enter category description..."><?= esc($category['description']) ?></textarea>
        </div>
        
        <div class="form-actions">
            <a href="/categories" class="btn btn-outline-secondary">
                <i class="fas fa-times"></i>
                Cancel
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i>
                Update Category
            </button>
        </div>
    </form>
</div>

<?= $this->include('layouts/sidebar_footer') ?>
