<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/roles.php';

require_login();
require_role('admin');

// Fetch product
$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: products.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    $_SESSION['error'] = "Bidhaa haipo!";
    header("Location: products.php");
    exit;
}

// Categories
$categories = [
    "Electronics",
    "Fashion",
    "Groceries",
    "Home",
    "Beauty",
    "Vyakula na Vinywaji"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? '';
    $category = $_POST['category'] ?? '';
    $stock = $_POST['stock'] ?? 0;
    $imageName = $product['image']; // default: old image

    // Image upload (optional)
    if (!empty($_FILES['image']['name'])) {
        $targetDir = __DIR__ . "/../uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $imageName;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
    }

    // Update
    $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, category=?, stock=?, image=? WHERE id=?");
    $stmt->execute([$name, $description, $price, $category, $stock, $imageName, $id]);

    $_SESSION['success'] = "✅ Bidhaa imehaririwa kwa mafanikio!";
    header("Location: products.php");
    exit;
}

include __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-warning text-dark text-center py-3 rounded-top-4">
                    <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Hariri Bidhaa</h4>
                </div>
                <div class="card-body p-4">

                    <?php if (!empty($_SESSION['error'])): ?>
                        <div class="alert alert-danger">
                            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="bi bi-bag"></i> Jina la Bidhaa</label>
                            <input type="text" name="name" class="form-control form-control-lg" value="<?= htmlspecialchars($product['name']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="bi bi-cash-stack"></i> Bei (TZS)</label>
                            <input type="number" name="price" class="form-control form-control-lg" value="<?= htmlspecialchars($product['price']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="bi bi-stack"></i> Stock</label>
                            <input type="number" name="stock" class="form-control form-control-lg" value="<?= htmlspecialchars($product['stock']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="bi bi-tags"></i> Kategoria</label>
                            <select name="category" id="category_id" class="form-select form-select-lg" required>
                                <option value="">-- Chagua Kategoria --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= htmlspecialchars($cat) ?>" <?= $cat == $product['category'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="bi bi-card-text"></i> Maelezo ya Bidhaa</label>
                            <select name="description" id="description" class="form-select form-select-lg">
                                <option value="">-- Chagua Maelezo --</option>
                            </select>
                            <small class="text-muted">Au unaweza kuandika mwenyewe:</small>
                            <input type="text" name="custom_description" id="custom_description" class="form-control mt-2" placeholder="Andika maelezo yako hapa..." value="<?= htmlspecialchars($product['description']) ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="bi bi-image"></i> Picha ya Bidhaa</label>
                            <?php if ($product['image']): ?>
                                <div class="mb-2">
                                    <img src="../uploads/<?= htmlspecialchars($product['image']) ?>" alt="Product Image" class="img-thumbnail" style="max-width:150px;">
                                </div>
                            <?php endif; ?>
                            <input type="file" name="image" class="form-control form-control-lg">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg rounded-pill">
                                <i class="bi bi-save"></i> Hifadhi Mabadiliko
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function(){
  const categorySelect = document.getElementById("category_id");
  const descriptionSelect = document.getElementById("description");
  const customDescription = document.getElementById("custom_description");

  const suggestions = {
    "Electronics": [
      "Bidhaa bora ya kielektroniki yenye ubora wa hali ya juu.",
      "Teknolojia ya kisasa na ya kudumu.",
      "Kifaa chenye uimara wa kipekee."
    ],
    "Fashion": [
      "Vazi la kisasa linalokupa muonekano wa kuvutia.",
      "Ubunifu wa kipekee kwa mtu wa kisasa.",
      "Rahisi kuvaa na linaendana na hafla zote."
    ],
    "Groceries": [
      "Vyakula safi na bora kwa afya ya familia yako.",
      "Lishe kamili kwa kila mlo wa siku.",
      "Bidhaa salama na zilizohakikiwa kiafya."
    ],
    "Home": [
      "Bidhaa bora kwa matumizi ya nyumbani.",
      "Zenye uimara na kudumu muda mrefu.",
      "Rahisi kutumia na kuifanya nyumba ya kisasa."
    ],
    "Beauty": [
      "Bidhaa bora za urembo zenye viwango vya kimataifa.",
      "Hukuza mvuto wa asili na ngozi yenye afya.",
      "Rahisi kutumia kila siku kwa matokeo bora."
    ],
    "Vyakula na Vinywaji": [
      "Chakula kitamu na salama kwa afya yako.",
      "Vinywaji baridi vinavyokupa burudani muda wote.",
      "Vyakula safi vilivyopikwa kwa viwango vya juu."
    ]
  };

  function loadDescriptions(){
    const selected = categorySelect.value;
    descriptionSelect.innerHTML = "<option value=''>-- Chagua Maelezo --</option>";
    if(suggestions[selected]){
      suggestions[selected].forEach(desc => {
        let option = document.createElement("option");
        option.value = desc;
        option.textContent = desc;
        if(desc === "<?= htmlspecialchars($product['description']) ?>"){
          option.selected = true;
        }
        descriptionSelect.appendChild(option);
      });
    }
  }

  categorySelect.addEventListener("change", loadDescriptions);
  loadDescriptions();

  customDescription.addEventListener("input", function(){
    if(customDescription.value.trim() !== ""){
      descriptionSelect.value = customDescription.value;
    }
  });
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
