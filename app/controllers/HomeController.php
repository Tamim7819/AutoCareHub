<?php
class HomeController extends Controller
{
    public function index(): void
    {
        // Real photos: put .jpg / .png / .webp files into public/images/hero/ and they replace the illustrations.
        $photos = [];
        $dir = ROOT_PATH . '/public/images/hero';
        if (is_dir($dir)) {
            foreach (scandir($dir) ?: [] as $file) {
                if (preg_match('/^\w[\w\-. ]*\.(jpe?g|png|webp)$/i', $file)) {
                    $photos[] = asset('images/hero/' . rawurlencode($file));
                }
            }
            sort($photos);
            $photos = array_slice($photos, 0, 8);
        }
        $this->view('landing/index', ['title' => 'Smart Vehicle Maintenance', 'photos' => $photos], 'public');
    }

    /** Setup check page for development. Disabled when APP_DEBUG is false. */
    public function status(): void
    {
        if (!APP_DEBUG) {
            $this->abort(404);
        }
        $db = Database::connection();
        $tableNames = ['users', 'cars', 'service_types', 'service_records', 'maintenance_reminders'];   // fixed list, never user input
        $counts = [];
        foreach ($tableNames as $table) {
            $counts[$table] = (int) $db->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
        }
        $this->view('status/index', [
            'title'        => 'System status',
            'dbVersion'    => (string) $db->query('SELECT VERSION()')->fetchColumn(),
            'counts'       => $counts,
            'serviceTypes' => (new ServiceType())->all(),
        ], 'app');
    }
}
