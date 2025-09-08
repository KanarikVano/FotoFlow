<?php
include 'header.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM categories");
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="wrapper py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h2 class="mb-0"><i class="bi bi-cloud-upload"></i> Загрузить фото</h2>
                    </div>
                    <div class="card-body p-4" itemscope itemtype="http://schema.org/ImageGallery">
                        <form id="uploadForm" action="upload_photo.php" method="post" enctype="multipart/form-data">
                            <div class="mb-4">
                                <label for="photo" class="form-label">Выберите фото</label>
                                <input type="file" class="form-control" name="photo" id="photo" accept="image/jpeg, image/png, image/gif" required>
                                <div class="form-text">Максимальный размер: 5MB. Допустимые форматы: JPG, PNG, GIF</div>
                                <div id="photoError" class="invalid-feedback"></div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="category" class="form-label">Категория</label>
                                <select name="category" id="category" class="form-select" required>
                                    <option value="" disabled selected>Выберите категорию</option>
                                    <?php foreach ($categories as $category) { ?>
                                        <option value="<?= htmlspecialchars($category['name']) ?>">
                                            <?= htmlspecialchars($category['name']) ?>
                                        </option>
                                    <?php } ?>
                                </select>
                                <div id="categoryError" class="invalid-feedback"></div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="title" class="form-label">Заголовок</label>
                                <input type="text" class="form-control" name="title" id="title" maxlength="255" required>
                                <div id="titleError" class="invalid-feedback"></div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="description" class="form-label">Описание</label>
                                <textarea class="form-control" name="description" id="description" rows="3" maxlength="1000"></textarea>
                                <div id="descriptionError" class="invalid-feedback"></div>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-upload"></i> Загрузить фото
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('uploadForm');
    const photoInput = document.getElementById('photo');
    const maxSize = 5 * 1024 * 1024; // 5MB

    // Валидация при отправке формы
    form.addEventListener('submit', function(e) {
        let isValid = true;

        // Валидация фото
        if (photoInput.files.length === 0) {
            showError(photoInput, 'photoError', 'Пожалуйста, выберите фото');
            isValid = false;
        } else {
            const file = photoInput.files[0];
            const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
            
            if (!validTypes.includes(file.type)) {
                showError(photoInput, 'photoError', 'Допустимы только JPG, PNG или GIF');
                isValid = false;
            } else if (file.size > maxSize) {
                showError(photoInput, 'photoError', 'Файл слишком большой (макс. 5MB)');
                isValid = false;
            } else {
                clearError(photoInput, 'photoError');
            }
        }

        // Валидация категории
        const categorySelect = document.getElementById('category');
        if (!categorySelect.value) {
            showError(categorySelect, 'categoryError', 'Пожалуйста, выберите категорию');
            isValid = false;
        } else {
            clearError(categorySelect, 'categoryError');
        }

        // Валидация заголовка
        const titleInput = document.getElementById('title');
        if (!titleInput.value.trim()) {
            showError(titleInput, 'titleError', 'Пожалуйста, введите заголовок');
            isValid = false;
        } else if (titleInput.value.trim().length > 255) {
            showError(titleInput, 'titleError', 'Заголовок слишком длинный (макс. 255 символов)');
            isValid = false;
        } else {
            clearError(titleInput, 'titleError');
        }

        // Валидация описания
        const descriptionInput = document.getElementById('description');
        if (descriptionInput.value.length > 1000) {
            showError(descriptionInput, 'descriptionError', 'Описание слишком длинное (макс. 1000 символов)');
            isValid = false;
        } else {
            clearError(descriptionInput, 'descriptionError');
        }

        if (!isValid) {
            e.preventDefault();
        }
    });

    // Валидация при изменении полей
    photoInput.addEventListener('change', validatePhoto);
    document.getElementById('category').addEventListener('change', validateCategory);
    document.getElementById('title').addEventListener('input', validateTitle);
    document.getElementById('description').addEventListener('input', validateDescription);

    function validatePhoto() {
        const file = photoInput.files[0];
        if (!file) return;

        const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
        
        if (!validTypes.includes(file.type)) {
            showError(photoInput, 'photoError', 'Допустимы только JPG, PNG или GIF');
        } else if (file.size > maxSize) {
            showError(photoInput, 'photoError', 'Файл слишком большой (макс. 5MB)');
        } else {
            clearError(photoInput, 'photoError');
        }
    }

    function validateCategory() {
        const select = document.getElementById('category');
        if (!select.value) {
            showError(select, 'categoryError', 'Пожалуйста, выберите категорию');
        } else {
            clearError(select, 'categoryError');
        }
    }

    function validateTitle() {
        const input = document.getElementById('title');
        const value = input.value.trim();
        
        if (!value) {
            showError(input, 'titleError', 'Пожалуйста, введите заголовок');
        } else if (value.length > 255) {
            showError(input, 'titleError', 'Заголовок слишком длинный (макс. 255 символов)');
        } else {
            clearError(input, 'titleError');
        }
    }

    function validateDescription() {
        const input = document.getElementById('description');
        if (input.value.length > 1000) {
            showError(input, 'descriptionError', 'Описание слишком длинное (макс. 1000 символов)');
        } else {
            clearError(input, 'descriptionError');
        }
    }

    function showError(input, errorElementId, message) {
        input.classList.add('is-invalid');
        document.getElementById(errorElementId).textContent = message;
    }

    function clearError(input, errorElementId) {
        input.classList.remove('is-invalid');
        document.getElementById(errorElementId).textContent = '';
    }
});
</script>

<?php include 'footer.php'; ?>