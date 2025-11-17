<?php
session_start();

// لو مش مسجل دخول نرجع للـ login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$name = htmlspecialchars($_SESSION['username'], ENT_QUOTES);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TetoHaven - المكتبة</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="BOOKS.css">
    <link rel="stylesheet" href="auth.css">


    <!-- Vue.js -->
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
</head>
<body>
<div id="app">


    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-gradient" href="#">TetoHaven</a>
            <span class="ms-3 text-secondary">مرحبا، <?php echo $name; ?></span>
            <form class="d-flex w-50 ms-auto" @submit.prevent>
                <input v-model="searchQuery" class="form-control" type="search" placeholder="ابحث عن رواية...">
            </form>
            <a href="logout.php" class="btn btn-outline-secondary ms-3">Logout</a>
        </div>
    </nav>
<div class="container mt-5 pt-4">

    <!-- Toggle Favorites -->
    <div class="text-center mb-4">
        <button class="btn btn-read" @click="showFavorites = !showFavorites">
            {{ showFavorites ? 'عرض جميع الكتب' : 'عرض المفضلة' }}
        </button>
    </div>

    <!-- Books -->
    <div class="row justify-content-center">
        <div v-for="book in displayedBooks" :key="book.id" class="card col-10 col-sm-6 col-md-4 col-lg-3 mb-4 p-0">
            <img :src="book.image" class="card-img-top" :alt="book.title">
            <div class="card-body">
                <h5 class="card-title">{{ book.title }}</h5>
                <h6 class="card-subtitle mb-2 text-muted text-center">للكاتبة / {{ book.author }}</h6>
                <p class="card-text text-center">{{ book.description }}</p>

                <div class="text-center mb-2">
                    <span v-for="n in 5" :key="n" class="text-warning" @click="book.rating = n" style="cursor:pointer">
                        {{ n <= book.rating ? '★' : '☆' }}
                    </span>
                </div>

                <div class="text-center">
                    <button class="btn btn-read" @click="openBook(book)">اقرأ الآن</button>
                    <button class="btn btn-outline-danger ms-2" @click="toggleFavorite(book)">
                        {{ book.isFavorite ? 'إزالة من المفضلة' : 'أضف للمفضلة' }}
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

  

    <!-- Modal -->
    <div class="modal fade" id="bookModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ currentBook.title }}</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <iframe v-if="currentBook.pdf" :src="currentBook.pdf" width="100%" height="600px"></iframe>
                    <div v-else class="text-center py-4">لا يوجد ملف PDF لهذا الكتاب.</div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS -->
<script src="BOOKS.js"></script>
</body>
</html>
