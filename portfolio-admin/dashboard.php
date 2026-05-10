<?php
/**
 * Portfolio Admin dashboard — list, create, edit, delete projects.
 * Reads/writes /data/projects.json. Stores uploaded images under
 * /images/projects/uploads/.
 */
declare(strict_types=1);
require_once __DIR__ . '/lib/util.php';

pa_require_auth();

$action = (string)($_GET['action'] ?? $_POST['action'] ?? 'list');
$err = '';
$ok  = '';

$projectsPath = pa_projects_path();
pa_ensure_dir(dirname($projectsPath));
$data = pa_read_json($projectsPath, ['projects' => []]);
if (!isset($data['projects']) || !is_array($data['projects'])) $data['projects'] = [];

/** Find project index by id, or -1. */
function pa_find_idx(array $list, string $id): int {
    foreach ($list as $i => $p) {
        if (isset($p['id']) && $p['id'] === $id) return $i;
    }
    return -1;
}

/* ---------------- Save / Delete actions ---------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!pa_csrf_check($_POST['csrf'] ?? '')) {
        $err = 'Session expired. Reload the page.';
    } elseif ($action === 'save') {
        $id          = trim((string)($_POST['id'] ?? ''));
        $title       = trim((string)($_POST['title'] ?? ''));
        $location    = trim((string)($_POST['location'] ?? ''));
        $category    = trim((string)($_POST['category'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $altDefault  = trim((string)($_POST['alt_text'] ?? ''));
        $existingImg = $_POST['existing_images'] ?? [];
        if (!is_array($existingImg)) $existingImg = [];

        if ($title === '') $err = 'Title is required.';
        elseif (mb_strlen($title) > 120) $err = 'Title must be 120 characters or fewer.';
        elseif (mb_strlen($location) > 80) $err = 'Location must be 80 characters or fewer.';
        elseif (mb_strlen($category) > 60) $err = 'Category must be 60 characters or fewer.';
        elseif ($description !== '' && pa_words($description) > 70) $err = 'Description should be ~50 words; please tighten (max 70).';

        if (!$err) {
            $slug = $id !== '' ? $id : pa_slugify($title);
            // Build images list — keep submitted order
            $images = [];
            foreach ($existingImg as $url) {
                $u = trim((string)$url);
                if ($u !== '') $images[] = ['url' => $u, 'alt' => $altDefault];
            }
            // Handle new uploads
            if (!empty($_FILES['new_images']['name']) && is_array($_FILES['new_images']['name'])) {
                $count = count($_FILES['new_images']['name']);
                for ($i = 0; $i < $count; $i++) {
                    if (($_FILES['new_images']['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) continue;
                    $f = [
                        'name'     => $_FILES['new_images']['name'][$i],
                        'type'     => $_FILES['new_images']['type'][$i],
                        'tmp_name' => $_FILES['new_images']['tmp_name'][$i],
                        'error'    => $_FILES['new_images']['error'][$i],
                        'size'     => $_FILES['new_images']['size'][$i],
                    ];
                    [$success, $msg, $url] = pa_save_uploaded_image($f, $slug);
                    if (!$success) { $err = 'Image upload: ' . $msg; break; }
                    $images[] = ['url' => $url, 'alt' => $altDefault];
                }
            }
            if (!$err) {
                $payload = [
                    'id'          => $slug,
                    'title'       => $title,
                    'location'    => $location,
                    'category'    => $category,
                    'description' => $description,
                    'alt'         => $altDefault,
                    'images'      => $images,
                    'updated'     => date('c'),
                ];
                $idx = pa_find_idx($data['projects'], $slug);
                if ($idx >= 0) {
                    // Preserve created date if present
                    $payload['created'] = $data['projects'][$idx]['created'] ?? date('c');
                    $data['projects'][$idx] = $payload;
                } else {
                    $payload['created'] = date('c');
                    array_unshift($data['projects'], $payload);
                }
                if (!pa_write_json($projectsPath, $data)) {
                    $err = 'Failed to write data/projects.json. Check directory write permissions.';
                } else {
                    header('Location: /portfolio-admin/dashboard.php?ok=' . rawurlencode('Saved: ' . $title));
                    exit;
                }
            }
        }
        $action = 'edit'; // re-show form on error
    } elseif ($action === 'delete') {
        $id = (string)($_POST['id'] ?? '');
        $idx = pa_find_idx($data['projects'], $id);
        if ($idx >= 0) {
            array_splice($data['projects'], $idx, 1);
            pa_write_json($projectsPath, $data);
        }
        header('Location: /portfolio-admin/dashboard.php?ok=' . rawurlencode('Deleted'));
        exit;
    } elseif ($action === 'logout') {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        header('Location: /portfolio-admin/index.php');
        exit;
    }
}

if (isset($_GET['ok'])) $ok = (string)$_GET['ok'];

$csrf = pa_csrf_token();

/* Load record for edit */
$editing = null;
if ($action === 'edit' || $action === 'new') {
    if ($action === 'edit') {
        $id = (string)($_GET['id'] ?? $_POST['id'] ?? '');
        $idx = pa_find_idx($data['projects'], $id);
        if ($idx >= 0) {
            $editing = $data['projects'][$idx];
        } else {
            $err = 'Project not found.';
            $action = 'list';
        }
    } else {
        $editing = ['id' => '', 'title' => '', 'location' => '', 'category' => '', 'description' => '', 'alt' => '', 'images' => []];
    }
    // If POST returned an error, hydrate from POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $err) {
        $editing = array_merge($editing, [
            'id'          => (string)($_POST['id'] ?? $editing['id']),
            'title'       => (string)($_POST['title'] ?? $editing['title']),
            'location'    => (string)($_POST['location'] ?? $editing['location']),
            'category'    => (string)($_POST['category'] ?? $editing['category']),
            'description' => (string)($_POST['description'] ?? $editing['description']),
            'alt'         => (string)($_POST['alt_text'] ?? $editing['alt']),
        ]);
    }
}
?><!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex,nofollow">
<title>Portfolio Admin — EZZO.SG</title>
<link rel="stylesheet" href="/portfolio-admin/views/admin.css">
</head>
<body class="admin-body">
<header class="admin-top">
  <div class="admin-top__left">
    <strong>EZZO.SG Portfolio Admin</strong>
    <span class="admin-top__sub">Signed in as <?= h((string)($_SESSION['user'] ?? '')) ?></span>
  </div>
  <form method="POST" class="admin-top__right">
    <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
    <input type="hidden" name="action" value="logout">
    <button type="submit" class="btn btn--ghost">Sign out</button>
  </form>
</header>

<main class="admin-main">
  <?php if ($ok): ?><div class="alert alert--ok"><?= h($ok) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="alert alert--error"><?= h($err) ?></div><?php endif; ?>

<?php if ($action === 'list'): ?>
  <div class="admin-bar">
    <h1>Projects</h1>
    <a href="/portfolio-admin/dashboard.php?action=new" class="btn btn--primary">+ Add project</a>
  </div>

  <?php if (empty($data['projects'])): ?>
    <p class="admin-empty">No projects yet. Add your first one to populate <code>/data/projects.json</code>.</p>
  <?php else: ?>
    <table class="admin-table">
      <thead>
        <tr><th>Title</th><th>Location</th><th>Category</th><th>Images</th><th>Updated</th><th></th></tr>
      </thead>
      <tbody>
      <?php foreach ($data['projects'] as $p): ?>
        <tr>
          <td><strong><?= h((string)($p['title'] ?? '')) ?></strong><br><code class="muted"><?= h((string)($p['id'] ?? '')) ?></code></td>
          <td><?= h((string)($p['location'] ?? '')) ?></td>
          <td><?= h((string)($p['category'] ?? '')) ?></td>
          <td><?= count($p['images'] ?? []) ?></td>
          <td><?= h((string)($p['updated'] ?? $p['created'] ?? '')) ?></td>
          <td class="admin-table__actions">
            <a href="/portfolio-admin/dashboard.php?action=edit&amp;id=<?= rawurlencode((string)$p['id']) ?>" class="btn btn--ghost">Edit</a>
            <form method="POST" style="display:inline" onsubmit="return confirm('Delete this project?');">
              <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= h((string)$p['id']) ?>">
              <button type="submit" class="btn btn--danger">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

<?php elseif ($editing !== null): ?>
  <div class="admin-bar">
    <h1><?= $action === 'new' ? 'Add project' : 'Edit project' ?></h1>
    <a href="/portfolio-admin/dashboard.php" class="btn btn--ghost">Back</a>
  </div>

  <form method="POST" enctype="multipart/form-data" class="admin-form" autocomplete="off">
    <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= h((string)$editing['id']) ?>">

    <label>Project title *
      <input type="text" name="title" required maxlength="120" value="<?= h((string)$editing['title']) ?>">
    </label>

    <div class="admin-form__row">
      <label>Location
        <input type="text" name="location" maxlength="80" value="<?= h((string)$editing['location']) ?>" placeholder="e.g. Bukit Timah, Singapore">
      </label>
      <label>Category
        <input type="text" name="category" maxlength="60" value="<?= h((string)$editing['category']) ?>" placeholder="e.g. Bungalow / Landed">
      </label>
    </div>

    <label>Description (~50 words)
      <textarea name="description" rows="4" placeholder="A concise description of the project, scope, and product systems used."><?= h((string)$editing['description']) ?></textarea>
      <span class="form-hint">Aim for around 50 words. Hard cap is 70 words.</span>
    </label>

    <label>Default alt text for images
      <input type="text" name="alt_text" maxlength="160" value="<?= h((string)$editing['alt']) ?>" placeholder="e.g. EZZO aluminium sliding door installed at landed home">
    </label>

    <fieldset class="admin-form__images">
      <legend>Existing images</legend>
      <?php if (empty($editing['images'])): ?>
        <p class="form-hint">No images yet. Add at least one below.</p>
      <?php else: ?>
        <ul class="admin-images">
          <?php foreach ($editing['images'] as $img): ?>
            <li class="admin-images__item">
              <img src="<?= h((string)$img['url']) ?>" alt="">
              <label><input type="checkbox" name="existing_images[]" value="<?= h((string)$img['url']) ?>" checked> Keep</label>
              <code class="muted"><?= h((string)$img['url']) ?></code>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </fieldset>

    <fieldset class="admin-form__images">
      <legend>Add new images (JPG / PNG / WEBP, max 8 MB each)</legend>
      <input type="file" name="new_images[]" multiple accept="image/jpeg,image/png,image/webp">
    </fieldset>

    <div class="admin-form__actions">
      <button type="submit" class="btn btn--primary">Save</button>
      <a href="/portfolio-admin/dashboard.php" class="btn btn--ghost">Cancel</a>
    </div>
  </form>
<?php endif; ?>

</main>
</body>
</html>
