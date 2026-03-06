<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// Fetch all categories (tags) that have files, plus a special pseudo-tag for Uncategorized (tag_id IS NULL)
$stmt = $pdo->query("
    SELECT d.*, IFNULL(t.tag_name, 'General Files') as category_name 
    FROM downloads d 
    LEFT JOIN download_tags t ON d.tag_id = t.id 
    ORDER BY category_name ASC, d.uploaded_at DESC
");
$allDownloads = $stmt->fetchAll();

// Group files by category in PHP for easier display
$groupedDownloads = [];
foreach($allDownloads as $file) {
    $cat = $file['category_name'];
    if (!isset($groupedDownloads[$cat])) {
        $groupedDownloads[$cat] = [];
    }
    $groupedDownloads[$cat][] = $file;
}
?>

<div class="row mt-4 mb-5 justify-content-center">
    <div class="col-lg-10">
        <h2 class="section-title mb-4">Official Forms & Downloads</h2>
        <p class="lead text-muted mb-5">Access all the publicly available documents, forms, and reports below. Click download to retrieve the file.</p>
        
        <?php if(empty($groupedDownloads)): ?>
            <div class="text-center py-5 text-muted border rounded bg-white">
                <i class="fas fa-folder-open fa-3x mb-3 text-secondary"></i>
                <h5>No files available for download at the moment.</h5>
            </div>
        <?php else: ?>
            
            <div class="accordion shadow-sm" id="downloadsAccordion">
                <?php 
                $i = 0;
                foreach($groupedDownloads as $category => $files): 
                    $collapseId = "collapseCat" . $i;
                ?>
                <div class="accordion-item border-0 mb-3 rounded overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button <?php echo $i !== 0 ? 'collapsed' : ''; ?> fw-bold fs-5 bg-white text-dark border-bottom" type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo $collapseId; ?>" aria-expanded="<?php echo $i === 0 ? 'true' : 'false'; ?>">
                            <i class="fas fa-tags text-primary me-3"></i> <?php echo htmlspecialchars($category); ?> 
                            <span class="badge bg-secondary ms-auto rounded-pill"><?php echo count($files); ?> File(s)</span>
                        </button>
                    </h2>
                    <div id="<?php echo $collapseId; ?>" class="accordion-collapse collapse <?php echo $i === 0 ? 'show' : ''; ?>" data-bs-parent="#downloadsAccordion">
                        <div class="accordion-body p-0">
                            <div class="table-responsive m-0">
                                <table class="table table-hover align-middle mb-0 border-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="py-3 px-4 border-bottom-0">Document Title</th>
                                            <th class="py-3 px-4 border-bottom-0 text-center">Date Uploaded</th>
                                            <th class="py-3 px-4 border-bottom-0 text-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($files as $file): ?>
                                        <tr>
                                            <td class="py-3 px-4 border-bottom">
                                                <h6 class="mb-1 text-dark fw-bold"><i class="fas fa-file-alt text-secondary me-2"></i> <?php echo htmlspecialchars($file['title']); ?></h6>
                                            </td>
                                            <td class="py-3 px-4 text-center text-muted border-bottom" style="font-size: 0.9rem;">
                                                <?php echo date('M d, Y', strtotime($file['uploaded_at'])); ?>
                                            </td>
                                            <td class="py-3 px-4 text-end border-bottom">
                                                <a href="<?php echo htmlspecialchars($file['file_path']); ?>" target="_blank" class="btn btn-sm btn-outline-success px-3 rounded-pill">
                                                    <i class="fas fa-cloud-download-alt me-1"></i> Download
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                $i++;
                endforeach; 
                ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
