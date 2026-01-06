<?php



use App\Models\Jasa;
use App\Models\gallery;
use App\Models\Pelatihan;
use App\Http\Middleware\LogVisitor;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JasaController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelatihanController;
use App\Http\Controllers\LeadPublicController;

route::resource('Jasa',JasaController::class);
route::resource('Pelatihan',PelatihanController::class);
route::resource('Project',ProjectController::class);
route::resource('gallery', GalleryController::class);
route::resource('article', ArticleController::class);

// sitemap
Route::get('/sitemap.xml', function () {
    $jasa = \App\Models\Jasa::all(); // ambil data dari tabel Post
    $pelatihan = \App\Models\Pelatihan::all(); // ambil data dari tabel Post
    $project = \App\Models\Project::all(); // ambil data dari tabel Post
    $content = '<?xml version="1.0" encoding="UTF-8"?>';
    $content .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

    // Halaman statis
    $urls = [
        'http://127.0.0.1:8000/',
        'http://127.0.0.1:8000/layanan#jasa',
        'http://127.0.0.1:8000/layanan#pelatihan',
        'http://127.0.0.1:8000/project'
    ];

    foreach ($urls as $url) {
        $content .= '<url>';
        $content .= '<loc>' . $url . '</loc>';
        $content .= '<changefreq>weekly</changefreq>';
        $content .= '<priority>1.0</priority>';
        $content .= '</url>';
    }

    foreach ($jasa as $post) {
        $content .= '<url>';
        $content .= '<loc>http://127.0.0.1:8000/pelatihan/' . $post->id . '</loc>';
        $content .= '<lastmod>' . $post->updated_at->toAtomString() . '</lastmod>';
        $content .= '<changefreq>weekly</changefreq>';
        $content .= '<priority>0.8</priority>';
        $content .= '</url>';
    }

    // Halaman dinamis dari database
    foreach ($pelatihan as $post) {
        $content .= '<url>';
        $content .= '<loc>http://127.0.0.1:8000/pelatihan/' . $post->id . '</loc>';
        $content .= '<lastmod>' . $post->updated_at->toAtomString() . '</lastmod>';
        $content .= '<changefreq>weekly</changefreq>';
        $content .= '<priority>0.8</priority>';
        $content .= '</url>';
    }

    foreach ($project as $post) {
        $content .= '<url>';
        $content .= '<loc>http://127.0.0.1:8000/pelatihan/' . $post->id . '</loc>';
        $content .= '<lastmod>' . $post->updated_at->toAtomString() . '</lastmod>';
        $content .= '<changefreq>weekly</changefreq>';
        $content .= '<priority>0.8</priority>';
        $content .= '</url>';
    }

    $content .= '</urlset>';

    return response($content, 200)->header('Content-Type', 'application/xml');
});

// Bagian User
Route::post('/lead/store', [LeadPublicController::class, 'store']);
Route::patch('/leads/{lead}/status', [LeadPublicController::class, 'updateStatus'])
    ->name('leads.update-status');

Route::middleware([LogVisitor::class])->group(function () {
    Route::get('/', [GalleryController::class, 'landingpage'])->name('index');
    Route::get('/all/artikel', [ArticleController::class, 'artikel'])->name('artikel');
    Route::get('/baca/article/{id}', [ArticleController::class, 'baca'])->name('baca');

    Route::get('/layanan', function () {
        $jasa = Jasa::latest()->get();
        $pelatihan = Pelatihan::all();
        $gallery3 = Gallery::where('status', 1)
            ->where('tipe', 'gambar_3')
            ->first();
        return view('user.layanan', compact('jasa', 'pelatihan', 'gallery3')); 
    })->name('layanan');

    Route::get('/beli', function () {
        $jasa = Jasa::latest()->get();
        $pelatihan = Pelatihan::latest()->get();
        return view('user.beli', compact('pelatihan','jasa'));
    })->name('beli');

    Route::get('/detail-paket/{id}', [JasaController::class, 'detail'])->name('detailJasa');
    Route::get('/detail-pelatihan/{id}', [PelatihanController::class, 'show'])->name('details');
    Route::get('/projects', [ProjectController::class, 'katalogProject'])->name('projects');
    Route::get('/detail-projects/{id}', [ProjectController::class, 'show'])->name('detailsProject');
});

// Bagian Admin
Route::middleware([AdminMiddleware::class])->group(function () {
    Route::get('/profile', [DashboardController::class, 'settingMenu'])->name('settings');
    Route::put('/profileupdate', [ProfileController::class, 'updateProfile'])->name('update.Profile');
    Route::get('/dashboard/total-visitor',[DashboardController::class, 'totalVisitorRealtime']);
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/visitor-chart', [DashboardController::class, 'getVisitorTimeSeries'])
         ->name('visitor.chart');

    // Jasa
    Route::get('/jasa', [JasaController::class, 'index'])->name('jasa');
    Route::get('/jasa-add', [JasaController::class, 'create'])->name('jasaAdd');
    Route::get('/jasa/edit/{id}', [JasaController::class, 'edit'])->name('jasaEdit');

    // Pelatihan
    Route::get('/pelatihan', [PelatihanController::class, 'index'])->name('adminPelatihan');
    Route::get('/pelatihan/add', [PelatihanController::class, 'create'])->name('PelatihanAdd');
    Route::get('/pelatihan/edit/{id}', [PelatihanController::class, 'edit'])->name('PelatihanEdit');

    // Project
    Route::get('/projecttable', [ProjectController::class, 'index'])->name('adminProject');
    Route::get('/projecttable/add', [ProjectController::class, 'create'])->name('ProjectAdd');
    Route::get('/projecttable/edit/{id}', [ProjectController::class, 'edit'])->name('ProjectEdit');

    // gallery
    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
    Route::get('/gallery/add', [GalleryController::class, 'create'])->name('galleryAdd');
    Route::get('/gallery/edit/{id}', [GalleryController::class, 'edit'])->name('galleryEdit');
    Route::post('/gallery/{id}/publish', [GalleryController::class, 'publish'])->name('galleryActive');

    // Leads
    Route::get('/leads', [LeadPublicController::class, 'index'])->name('leads');
    Route::get('/export-bulanan/{year}/{month}', [ExportController::class, 'exportPerBulan'])
    ->name('export.bulanan');

    // articlr
    Route::get('/article', [ArticleController::class, 'index'])->name('article');
    Route::get('/article/create', [ArticleController::class, 'create'])->name('articleAdd');
    Route::get('/article/edit/{id}', [ArticleController::class, 'edit'])->name('articleEdit');
});


require __DIR__.'/auth.php';
