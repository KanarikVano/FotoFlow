<?php include 'header.php'; 

$stmt1 = $pdo->prepare("SELECT photos.*, users.login, users.avatar_path FROM photos INNER JOIN users ON photos.user_id=users.id ORDER BY photos.uploaded_at DESC");
$stmt1->execute();
$photos = $stmt1->fetchAll(PDO::FETCH_ASSOC);

$stmt2 = $pdo->prepare("SELECT * FROM categories");
$stmt2->execute();
$categories = $stmt2->fetchAll(PDO::FETCH_ASSOC);

$stmt3 = $pdo->prepare("SELECT comments.*, users.login, users.avatar_path FROM comments INNER JOIN users ON comments.user_id=users.id INNER JOIN photos ON comments.photo_id=photos.id");
$stmt3->execute();
$comments = $stmt3->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="wrapper py-5">

    <div class="container mt-4">
        <h1 class="visually-hidden">FotoFlow - Лучший фотохостинг</h1>
        <div class="row">
            <div class="col-md-8">
                <p class="lead">Добро пожаловать на FotoFlow - платформу для публикации и обмена фотографиями. 
                Присоединяйтесь к нашему сообществу фотографов!</p>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="autoplay">
        <?php foreach($photos as $photo) { ?>
            <img src="<?=$photo['file_path']?>" alt="<?=$photo['title']?>" class="img-md p-3 rounded">
        <?php } ?>
        </div>
    </div>

    <!-- Поисковая панель -->
    <div class="container search-container">
        <div class="search-card">
            <div class="row g-3">
                <div class="col-md-8">
                    <input type="text" id="searchInput" class="form-control form-control-lg" 
                           placeholder="Введите название фотографии...">
                </div>
                <div class="col-md-4">
                    <select id="categorySelect" class="form-select form-select-lg">
                        <option value="all">Все категории</option>
                        <?php foreach($categories as $category) { ?>
                            <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Индикатор загрузки -->
    <div id="loadingIndicator" class="text-center my-5" style="display: none;">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="visually-hidden">Загрузка...</span>
        </div>
        <p class="mt-2">Идет поиск...</p>
    </div>

    <!-- Результаты поиска -->
    <div class="container">
        <div id="searchResults" class="row">
            <!-- Здесь будут отображаться результаты -->
            <?php include 'photo_grid.php'; ?>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const categorySelect = document.getElementById('categorySelect');
            const searchResults = document.getElementById('searchResults');
            const loadingIndicator = document.getElementById('loadingIndicator');

            // Поиск при изменении ввода или категории
            searchInput.addEventListener('input', debounce(performSearch, 300));
            categorySelect.addEventListener('change', performSearch);

            // Функция выполнения поиска
            async function performSearch() {
                const query = searchInput.value.trim();
                const categoryId = categorySelect.value;
                
                showLoading(true);
                
                try {
                    // Формируем URL с параметрами
                    const url = new URL('search.php', window.location.origin);
                    if (query) url.searchParams.append('query', query);
                    if (categoryId !== 'all') url.searchParams.append('category_id', categoryId);
                    
                    const response = await fetch(url);
                    if (!response.ok) throw new Error('Ошибка поиска');
                    
                    const html = await response.text();
                    searchResults.innerHTML = html;
                } catch (error) {
                    console.error('Ошибка:', error);
                    searchResults.innerHTML = `
                        <div class="col-12 text-center py-5">
                            <div class="alert alert-danger">Произошла ошибка при поиске</div>
                        </div>
                    `;
                } finally {
                    showLoading(false);
                }
            }

            // Показать/скрыть индикатор загрузки
            function showLoading(show) {
                loadingIndicator.style.display = show ? 'block' : 'none';
            }

            // Функция debounce для ограничения частоты запросов
            function debounce(func, wait) {
                let timeout;
                return function() {
                    const context = this, args = arguments;
                    clearTimeout(timeout);
                    timeout = setTimeout(() => {
                        func.apply(context, args);
                    }, wait);
                };
            }
        });
    </script>

    <script type="text/javascript" src="jquery-3.7.1.min.js"></script>
    <script type="text/javascript" src="./slick-1.8.1/slick/slick.min.js"></script>

    <script type="text/javascript">
        $('.autoplay').slick({
            centerMode: true,
            centerPadding: '60px',
            slidesToShow: 5,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 2000,
            arrows: true,
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 4,
                        slidesToScroll: 1,
                        centerPadding: '40px'
                    }
                },
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 3,
                        slidesToScroll: 1,
                        centerPadding: '30px'
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 1,
                        centerPadding: '20px'
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        centerPadding: '20px'
                    }
                }
            ]
        });
    </script>
    
</main>

<?php include 'footer.php'; ?>