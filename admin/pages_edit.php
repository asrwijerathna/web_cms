<?php
require_once 'includes/auth.php';
require_once '../includes/db.php';

if (!hasMenuPermission('pages')) {
    header("Location: index.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$pageData = ['title' => '', 'slug' => '', 'content' => ''];
$error = '';

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM pages WHERE id = ?");
    $stmt->execute([$id]);
    $pageData = $stmt->fetch();
    if (!$pageData) {
        die("Page not found.");
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    verify_csrf_token($_POST['csrf_token'] ?? '');

    $title = trim($_POST['title']);
    $slug = trim($_POST['slug']);
    // Sanitize rich-text content to prevent Stored XSS while allowing basic formatting
    $allowed_tags = '<p><br><b><i><strong><em><u><h1><h2><h3><h4><h5><h6><ul><ol><li><a><img><table><thead><tbody><tr><td><th><span><div><hr><strike><blockquote>';
    $content = strip_tags($_POST['content'], $allowed_tags);

    if (empty($title) || empty($slug)) {
        $error = "Title and Slug are required.";
    } else {
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE pages SET title=?, slug=?, content=? WHERE id=?");
            $stmt->execute([$title, $slug, $content, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO pages (title, slug, content) VALUES (?, ?, ?)");
            $stmt->execute([$title, $slug, $content]);
        }
        header("Location: pages.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $id > 0 ? 'Edit' : 'Add'; ?> Page - Gov Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Summernote CSS for WYSIWYG Editor -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
</head>
<body class="bg-light">
        <div class="container-fluid">
        <div class="row">
            <?php include 'includes/sidebar.php'; ?>
            <!-- Main Content -->
            <main class="col-md-9 col-lg-10 px-md-4 py-4">

    <div class="container mt-4 mb-5">
        <h2><?php echo $id > 0 ? 'Edit' : 'Add New'; ?> Page</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    <div class="mb-3">
                        <label class="form-label">Page Title</label>
                        <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($pageData['title']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL Slug (e.g., about-us)</label>
                        <input type="text" class="form-control" name="slug" value="<?php echo htmlspecialchars($pageData['slug']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Page Content</label>
                        <textarea id="summernote" name="content"><?php echo htmlspecialchars($pageData['content']); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Page</button>
                    <a href="pages.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script>
      $('#summernote').summernote({
        placeholder: 'Enter page content here...',
        tabsize: 2,
        height: 300,
        toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]
      });
    </script>

            </main>
        </div>
    </div>
</body>
</html>
