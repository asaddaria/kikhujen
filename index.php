<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>কি খুঁজেন? - আপনার স্থানীয় ডিরেক্টরি</title>
    <?php include 'header/link.php'; ?>
</head>
<body>

    <?php include 'topbar/navbar.php'; ?>

    <header class="hero-section text-center">
        <div class="container">
            <h1 class="display-6 fw-bold">সহজেই খুঁজে নিন <span class="text-primary">প্রয়োজনীয় সেবা</span></h1>
            <div class="mt-4 col-md-8 mx-auto">
                <div class="input-group input-group-lg shadow-sm border rounded">
                    <input type="text" class="form-control border-0" placeholder="কি খুঁজছেন? যেমন: ডাক্তার, রেস্টুরেন্ট...">
                    <button class="btn btn-primary px-5">খুঁজুন</button>
                </div>
            </div>
        </div>
    </header>

    <main class="container fluid my-5 px-md-2">
        <div class="row">
            <div class="col-md-8">
                <h4 class="fw-bold mb-4 text-secondary text-uppercase">শীর্ষ ক্যাটাগরি</h4>
                <div class="row g-4 text-center">
                    <div class="col-6 col-sm-4">
                        <a href="#" class="category-card shadow-sm">
                            <h6 class="mb-0">রেস্টুরেন্ট</h6>
                        </a>
                    </div>
                    <div class="col-6 col-sm-4">
                        <a href="#" class="category-card shadow-sm">
                            <h6 class="mb-0">হাসপাতাল</h6>
                        </a>
                    </div>
                    <div class="col-6 col-sm-4">
                        <a href="#" class="category-card shadow-sm">
                            <h6 class="mb-0">ব্যাংক</h6>
                        </a>
                    </div>
                    <div class="col-6 col-sm-4">
                        <a href="#" class="category-card shadow-sm">
                            <h6 class="mb-0">শিক্ষা</h6>
                        </a>
                    </div>
                    <div class="col-6 col-sm-4">
                        <a href="#" class="category-card shadow-sm">
                            <h6 class="mb-0">শপিং মল</h6>
                        </a>
                    </div>
                    <div class="col-6 col-sm-4">
                        <a href="#" class="category-card shadow-sm">
                            <h6 class="mb-0">পার্কিং</h6>
                        </a>
                    </div>
                </div>
            </div>

            <?php include 'rightsidebar.php'; ?>
        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>