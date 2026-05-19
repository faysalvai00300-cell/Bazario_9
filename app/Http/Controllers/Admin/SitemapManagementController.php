<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class SitemapManagementController extends Controller
{
    protected string $sitemapPath;
    protected string $cacheKey = 'sitemap_last_generated';
    protected string $activityKey = 'sitemap_activity_log';

    public function __construct()
    {
        $this->sitemapPath = public_path('sitemap.xml');
    }

    /**
     * Show the sitemap management page.
     */
    public function index()
    {
        $exists        = file_exists($this->sitemapPath);
        $lastGenerated = $exists ? Carbon::createFromTimestamp(filemtime($this->sitemapPath)) : null;
        $fileSize      = $exists ? $this->formatBytes(filesize($this->sitemapPath)) : null;
        $urlCount      = $exists ? $this->countUrls() : 0;
        $sitemapUrl    = url('sitemap.xml');
        $activityLog   = Cache::get($this->activityKey, []);
        $isHealthy     = $exists && $lastGenerated && $lastGenerated->diffInHours(now()) < 24;

        return view('admin.sitemap.index', compact(
            'exists', 'lastGenerated', 'fileSize', 'urlCount',
            'sitemapUrl', 'activityLog', 'isHealthy'
        ));
    }

    /**
     * Generate / regenerate the XML sitemap file.
     */
    public function generate(Request $request)
    {
        try {
            $products   = Product::active()->latest()->get();
            $categories = Category::where('is_active', true)->orderBy('sort_order')->get();

            $xml = $this->buildSitemapXml($products, $categories);

            file_put_contents($this->sitemapPath, $xml);

            // Log the activity
            $this->logActivity('Sitemap Generated Successfully', 'success', 'System Automation');

            return redirect()->route('admin.sitemap.index')
                ->with('success', 'Sitemap generated successfully! ' . ($products->count() + $categories->count() + 5) . ' URLs indexed.');
        } catch (\Exception $e) {
            $this->logActivity('Sitemap Generation Failed: ' . $e->getMessage(), 'error', 'System');
            return redirect()->route('admin.sitemap.index')
                ->with('error', 'Failed to generate sitemap: ' . $e->getMessage());
        }
    }

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------

    private function buildSitemapXml($products, $categories): string
    {
        $baseUrl = rtrim(url('/'), '/');
        $now     = now()->toAtomString();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        // Static pages
        $staticPages = ['/', '/products', '/categories', '/flash-sale', '/faq', '/about-us', '/contact-us', '/privacy-policy', '/terms-of-service', '/return-policy'];
        foreach ($staticPages as $page) {
            $xml .= $this->urlEntry($baseUrl . $page, $now, 'weekly', '0.8');
        }

        // Categories
        foreach ($categories as $cat) {
            $xml .= $this->urlEntry($baseUrl . '/category/' . $cat->slug, $cat->updated_at?->toAtomString() ?? $now, 'weekly', '0.7');
        }

        // Products
        foreach ($products as $product) {
            $xml .= $this->urlEntry($baseUrl . '/products/' . $product->slug, $product->updated_at?->toAtomString() ?? $now, 'weekly', '0.9');
        }

        $xml .= '</urlset>';
        return $xml;
    }

    private function urlEntry(string $loc, string $lastmod, string $changefreq, string $priority): string
    {
        return "  <url>\n" .
               "    <loc>" . htmlspecialchars($loc) . "</loc>\n" .
               "    <lastmod>{$lastmod}</lastmod>\n" .
               "    <changefreq>{$changefreq}</changefreq>\n" .
               "    <priority>{$priority}</priority>\n" .
               "  </url>\n";
    }

    private function countUrls(): int
    {
        $content = file_get_contents($this->sitemapPath);
        return substr_count($content, '<url>');
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) return round($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024)    return round($bytes / 1024, 2) . ' KB';
        return $bytes . ' B';
    }

    private function logActivity(string $message, string $type, string $source): void
    {
        $log = Cache::get($this->activityKey, []);
        array_unshift($log, [
            'message' => $message,
            'type'    => $type,
            'source'  => $source,
            'time'    => now()->toDateTimeString(),
        ]);
        // Keep last 10 entries
        $log = array_slice($log, 0, 10);
        Cache::put($this->activityKey, $log, now()->addDays(7));
    }
}
