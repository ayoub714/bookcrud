<?php

include '../../Controllers/BookController.php';
include '../../Controllers/CategoryController.php';
require_once __DIR__ . '/../../Models/Book.php';
require_once __DIR__ . '/../../Models/Category.php';

$bookController = new BookController();
$categoryController = new CategoryController();
$categories = $categoryController->listCategories();

$error = '';
$editMode = false;
$book = null;

if (isset($_GET['edit']) && $_GET['edit'] == '1' && isset($_GET['id'])) {
    $editMode = true;
    $book = $bookController->getBookById($_GET['id']);
    if (!$book) {
        $error = 'Livre introuvable.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $publication_date = trim($_POST['publication_date'] ?? '');
    $language = trim($_POST['language'] ?? '');
    $status = isset($_POST['status']) ? 1 : 0;
    $number_of_copies = intval($_POST['number_of_copies'] ?? 0);
    $category_id = intval($_POST['category_id'] ?? 0);

    if ($title === '' || $author === '' || $publication_date === '' || $language === '' || $category_id <= 0) {
        $error = 'Veuillez remplir tous les champs obligatoires (titre, auteur, date, langue, catégorie).';
    } else {
        $bookObj = new Book($title, $author, $publication_date, $language, $status, $number_of_copies, $category_id);
        if ($editMode && isset($_GET['id'])) {
            $bookController->updateBook($bookObj, $_GET['id']);
        } else {
            $bookController->addBook($bookObj);
        }
        header('Location: bookList.php');
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="en">


<head>
    <title><?php echo $editMode ? 'Modifier un livre' : 'Ajouter un livre'; ?></title>

    
    <meta charset="utf-8" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="Webestica.com" />
    <meta
        name="description"
        content="Booking - Multipurpose Online Booking Theme" />


    <script>
        const storedTheme = localStorage.getItem("theme");

        const getPreferredTheme = () => {
            if (storedTheme) {
                return storedTheme;
            }
            return window.matchMedia("(prefers-color-scheme: dark)").matches ?
                "dark" :
                "light";
        };

        const setTheme = function(theme) {
            if (
                theme === "auto" &&
                window.matchMedia("(prefers-color-scheme: dark)").matches
            ) {
                document.documentElement.setAttribute("data-bs-theme", "dark");
            } else {
                document.documentElement.setAttribute("data-bs-theme", theme);
            }
        };

        setTheme(getPreferredTheme());

        window.addEventListener("DOMContentLoaded", () => {
            var el = document.querySelector(".theme-icon-active");
            if (el != "undefined" && el != null) {
                const showActiveTheme = (theme) => {
                    const activeThemeIcon = document.querySelector(
                        ".theme-icon-active use",
                    );
                    const btnToActive = document.querySelector(
                        `[data-bs-theme-value="${theme}"]`,
                    );
                    const svgOfActiveBtn = btnToActive
                        .querySelector(".mode-switch use")
                        .getAttribute("href");

                    document
                        .querySelectorAll("[data-bs-theme-value]")
                        .forEach((element) => {
                            element.classList.remove("active");
                        });

                    btnToActive.classList.add("active");
                    activeThemeIcon.setAttribute("href", svgOfActiveBtn);
                };

                window
                    .matchMedia("(prefers-color-scheme: dark)")
                    .addEventListener("change", () => {
                        if (storedTheme !== "light" || storedTheme !== "dark") {
                            setTheme(getPreferredTheme());
                        }
                    });

                showActiveTheme(getPreferredTheme());

                document
                    .querySelectorAll("[data-bs-theme-value]")
                    .forEach((toggle) => {
                        toggle.addEventListener("click", () => {
                            const theme = toggle.getAttribute("data-bs-theme-value");
                            localStorage.setItem("theme", theme);
                            setTheme(theme);
                            showActiveTheme(theme);
                        });
                    });
            }
        });
    </script>

    <!-- Favicon -->
    <link rel="shortcut icon" href="../assets/images/favicon.ico" />

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com/" />
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin />
    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;family=Poppins:wght@400;500;700&amp;display=swap" />

    <!-- Plugins CSS -->
    <link
        rel="stylesheet"
        type="text/css"
        href="../assets/vendor/font-awesome/css/all.min.css" />
    <link
        rel="stylesheet"
        type="text/css"
        href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" />
    <link
        rel="stylesheet"
        type="text/css"
        href="../assets/vendor/apexcharts/css/apexcharts.css" />
    <link
        rel="stylesheet"
        type="text/css"
        href=../assets/vendor/choices/css/choices.min.css" />

    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css" />
</head>

<body>
    <!-- Header END -->
    <main>
        <!-- =======================
Menu item START -->
        <section class="pt-4">
            <div class="container">
                <div class="card rounded-3 border p-3 pb-2">
                    <div class="d-sm-flex align-items-center">
                        <div class="avatar avatar-xl mb-2 mb-sm-0">
                            <img
                                class="avatar-img rounded-circle"
                                src="../assets/images/avatar/01.jpg"
                                alt="" />
                        </div>
                        <h4 class="mb-2 mb-sm-0 ms-sm-3">
                            <span class="fw-light">Hi</span> Jacqueline Miller
                        </h4>
                        <a
                            href="bookList.php"
                            class="btn btn-sm btn-primary-soft mb-0 ms-auto flex-shrink-0"><i class="bi bi-arrow-left fa-fw me-2"></i>Retour à la liste</a>
                    </div>
    
                    <button
                        class="btn btn-primary w-100 d-block d-xl-none mt-2"
                        type="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#dashboardMenu"
                        aria-controls="dashboardMenu">
                        <i class="bi bi-list"></i> Dashboard Menu
                    </button>

                    
                    <div
                        class="offcanvas-xl offcanvas-end mt-xl-3"
                        tabindex="-1"
                        id="dashboardMenu">
                        <div class="offcanvas-header border-bottom p-3">
                            <h5 class="offcanvas-title">Menu</h5>
                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="offcanvas"
                                data-bs-target="#dashboardMenu"
                                aria-label="Close"></button>
                        </div>
                        
                        <div class="offcanvas-body p-3 p-xl-0">
                            
                            <div class="navbar navbar-expand-xl">
                                <ul class="navbar-nav navbar-offcanvas-menu">
                                    <li class="nav-item">
                                        <a class="nav-link active" href="agent-dashboard.html"><i class="bi bi-house-door fa-fw me-1"></i>Dashboard</a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link" href="agent-listings.html"><i class="bi bi-journals fa-fw me-1"></i>Listings</a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link" href="agent-bookings.html"><i class="bi bi-bookmark-heart fa-fw me-1"></i>Bookings</a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link" href="agent-activities.html"><i class="bi bi-bell fa-fw me-1"></i>Activities</a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link" href="agent-earnings.html"><i class="bi bi-graph-up-arrow fa-fw me-1"></i>Earnings</a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link" href="agent-reviews.html"><i class="bi bi-star fa-fw me-1"></i>Reviews</a>
                                    </li>

                                    <li>
                                        <a class="nav-link" href="agent-settings.html"><i class="bi bi-gear fa-fw me-1"></i>Settings</a>
                                    </li>

                                    <li class="nav-item dropdown">
                                        <a
                                            class="nav-link dropdown-toggle"
                                            href="#"
                                            id="dropdoanMenu"
                                            data-bs-toggle="dropdown"
                                            aria-haspopup="true"
                                            aria-expanded="false">
                                            <i class="bi bi-list-ul fa-fw me-1"></i>Dropdown
                                        </a>
                                        <ul class="dropdown-menu" aria-labelledby="dropdoanMenu">
                                            <!-- Dropdown menu -->
                                            <li><a class="dropdown-item" href="#">Item 1</a></li>
                                            <li><a class="dropdown-item" href="#">Item 2</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- Nav links END -->
                </div>
            </div>
        </section>
        <!-- =======================
Menu item END -->

        <!-- =======================
Content START -->
        <section class="pt-0">
            <div class="container vstack gap-4">
                <!-- Title START -->
                <div class="row">
                    <div class="col-12">
                        <h1 class="fs-4 mb-0">
                            <i class="bi bi-journals fa-fw me-1"></i><?php echo $editMode ? 'Modifier un livre' : 'Ajouter un livre'; ?>
                        </h1>
                    </div>
                </div>
                <div class="content mt-4">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Titre <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($_POST['title'] ?? ($editMode ? $book['title'] : '')) ?>" placeholder="Titre du livre">
                                </div>

                                <div class="mb-3">
                                    <label for="author" class="form-label">Auteur <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="author" name="author" value="<?= htmlspecialchars($_POST['author'] ?? ($editMode ? $book['author'] : '')) ?>" placeholder="Nom de l'auteur">
                                </div>

                                <div class="mb-3">
                                    <label for="publication_date" class="form-label">Date de publication <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="publication_date" name="publication_date" value="<?= htmlspecialchars($_POST['publication_date'] ?? ($editMode ? $book['publication_date'] : '')) ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="language" class="form-label">Langue <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="language" name="language" value="<?= htmlspecialchars($_POST['language'] ?? ($editMode ? $book['language'] : '')) ?>" placeholder="Ex: Français">
                                </div>

                                <div class="mb-3">
                                    <label for="category_id" class="form-label">Catégorie <span class="text-danger">*</span></label>
                                    <select class="form-select" id="category_id" name="category_id">
                                        <option value="">-- Choisir une catégorie --</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?= $cat->getId() ?>" <?= (isset($_POST['category_id']) && $_POST['category_id'] == $cat->getId()) || ($editMode && $book['category_id'] == $cat->getId()) ? 'selected' : '' ?>><?= htmlspecialchars($cat->getTitle()) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="number_of_copies" class="form-label">Nombre de copies</label>
                                    <input type="number" min="0" class="form-control" id="number_of_copies" name="number_of_copies" value="<?= htmlspecialchars($_POST['number_of_copies'] ?? ($editMode ? $book['number_of_copies'] : 1)) ?>">
                                </div>

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" value="1" id="status" name="status" <?= isset($_POST['status']) || ($editMode && $book['status'] == 1) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="status">
                                        Disponible (cochez si le livre est disponible)
                                    </label>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-<?php echo $editMode ? 'pencil' : 'plus-circle'; ?>"></i> <?php echo $editMode ? 'Modifier le livre' : 'Ajouter le livre'; ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <div class="back-top"></div>

    <script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

    <script src="../assets/vendor/apexcharts/js/apexcharts.min.js"></script>
    <script src="../assets/vendor/choices/js/choices.min.js"></script>

    <script src="../assets/js/functions.js"></script>
</body>

</html>
