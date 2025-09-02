<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/roles.php';

require_login();
require_role('admin');

// Fetch categories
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
    $stock = $_POST['stock'] ?? 0;
    $category = $_POST['category'] ?? '';
    $imageName = null;

    // Upload image
    if (!empty($_FILES['image']['name'])) {
        $targetDir = __DIR__ . "/../uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $imageName;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
    }

    // Insert product (hapa tumeongeza stock)
    $stmt = $pdo->prepare("INSERT INTO products (name, description, price, stock, category, image) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $description, $price, $stock, $category, $imageName]);

    $_SESSION['success'] = "✅ Bidhaa imeongezwa kwa mafanikio!";
    header("Location: products.php");
    exit;
}

include __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3 rounded-top-4">
                    <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Ongeza Bidhaa Mpya</h4>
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
                            <input type="text" name="name" class="form-control form-control-lg" placeholder="Ingiza jina la bidhaa" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="bi bi-cash-stack"></i> Bei (TZS)</label>
                            <input type="number" name="price" class="form-control form-control-lg" placeholder="Ingiza bei" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="bi bi-123"></i> Stock (Idadi ya Bidhaa)</label>
                            <input type="number" name="stock" class="form-control form-control-lg" placeholder="Weka idadi ya bidhaa" min="0" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="bi bi-tags"></i> Kategoria</label>
                            <select name="category" id="category_id" class="form-select form-select-lg" required>
                                <option value="">-- Chagua Kategoria --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="bi bi-card-text"></i> Maelezo ya Bidhaa</label>
                            <select name="description" id="description" class="form-select form-select-lg">
                                <option value="">-- Chagua Maelezo --</option>
                            </select>
                            <small class="text-muted">Au unaweza kuandika mwenyewe:</small>
                            <input type="text" id="custom_description" class="form-control mt-2" placeholder="Andika maelezo yako hapa...">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="bi bi-image"></i> Picha ya Bidhaa</label>
                            <input type="file" name="image" class="form-control form-control-lg">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg rounded-pill">
                                <i class="bi bi-save"></i> Hifadhi Bidhaa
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
      "Kifaa chenye uimara wa kipekee.",
      "Rahisi kutumia na salama.",
      "Bidhaa salama na thabiti kwa wote.",
      "Inakupa thamani kubwa kwa bei nafuu.",
      "Teknolojia inayoongeza ufanisi wa kazi zako.",
      "Rahisi kubeba na kutumia mahali popote.",
      "Ubora unaoendana na mahitaji ya sasa.",
      "Inadumu muda mrefu bila kupoteza ubora."
    ],
    "Fashion": [
      "Vazi la kisasa linalokupa muonekano wa kuvutia.",
      "Ubunifu wa kipekee kwa mtu wa kisasa.",
      "Rahisi kuvaa na linaendana na hafla zote.",
      "Nyenzo za ubora wa juu zinazodumu muda mrefu.",
      "Vazi linaloleta ujasiri na mvuto wa kipekee.",
      "Mtindo wa kipekee popote uendapo.",
      "Muundo wa kupendeza kwa wapenzi wa mitindo.",
      "Faraja na mvuto wa asili.",
      "Bora kwa sherehe na matumizi ya kila siku.",
      "Ni zawadi bora kwa mtu unayemjali."
    ],
    "Groceries": [
      "Vyakula safi na bora kwa afya ya familia yako.",
      "Lishe kamili kwa kila mlo wa siku.",
      "Bidhaa salama na zilizohakikiwa kiafya.",
      "Thamani kubwa kwa gharama nafuu.",
      "Vyakula vinavyohifadhiwa vizuri kwa ubora.",
      "Vifaa muhimu vya jikoni kwa matumizi ya kila siku.",
      "Bidhaa safi kutoka shambani hadi mezani.",
      "Rahisi kupika na kufurahisha familia.",
      "Hupatikana kwa ladha halisi.",
      "Inahakikisha familia inapata virutubishi vyote."
    ],
    "Home": [
      "Bidhaa bora kwa matumizi ya nyumbani.",
      "Zenye uimara na kudumu muda mrefu.",
      "Rahisi kutumia na kuifanya nyumba ya kisasa.",
      "Muundo wa kuvutia unaoendana na makazi.",
      "Inarahisisha kazi zako za kila siku.",
      "Inafanya nyumba yako ionekane maridadi.",
      "Rahisi kusafisha na kuhifadhi.",
      "Bidhaa salama kwa familia na watoto.",
      "Ni bora kwa mapambo ya nyumba.",
      "Thamani kubwa kwa bei nafuu."
    ],
    "Beauty": [
      "Bidhaa bora za urembo zenye viwango vya kimataifa.",
      "Hukuza mvuto wa asili na ngozi yenye afya.",
      "Rahisi kutumia kila siku kwa matokeo bora.",
      "Zimeundwa kwa usalama na uthibitisho wa viwango.",
      "Hukuongezea urembo na ujasiri.",
      "Harufu ya kuvutia na ladha ya kipekee.",
      "Ubunifu wa kitaalamu kwa matokeo bora.",
      "Zinazodumu muda mrefu bila kuharibika.",
      "Bora kwa ngozi nyeti na nywele.",
      "Hukupa mwonekano safi na wa kuvutia."
    ],
    "Vyakula na Vinywaji": [
      "Chakula kitamu na salama kwa afya yako.",
      "Vinywaji baridi vinavyokupa burudani muda wote.",
      "Vyakula safi vilivyopikwa kwa viwango vya juu.",
      "Ladha ya kipekee kwa familia na marafiki.",
      "Kifurushi kamili cha mlo wa kila siku.",
      "Vinywaji vinavyokupa nguvu na uhai.",
      "Vyakula vilivyohifadhiwa vizuri kwa ladha bora.",
      "Vinavyofaa kwa sherehe na hafla mbalimbali.",
      "Ni bora kwa afya na ladha nzuri.",
      "Vyakula na vinywaji vya kisasa kwa bei nafuu."
    ]
  };

  categorySelect.addEventListener("change", function(){
    const selected = categorySelect.value;
    descriptionSelect.innerHTML = "<option value=''>-- Chagua Maelezo --</option>";
    if(suggestions[selected]){
      suggestions[selected].forEach(desc => {
        let option = document.createElement("option");
        option.value = desc;
        option.textContent = desc;
        descriptionSelect.appendChild(option);
      });
    }
  });

  // Custom description overwrite
  customDescription.addEventListener("input", function(){
    if(customDescription.value.trim() !== ""){
      descriptionSelect.value = customDescription.value;
    }
  });
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
