<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductImportSeeder extends Seeder
{
    public function run(): void
    {
        $csvPath = database_path('seeders/products.csv');
        $imageDirectory = storage_path('app/public/products');

        if (!file_exists($csvPath)) {
            $this->command->error('products.csv was not found.');
            return;
        }

        if (!is_dir($imageDirectory)) {
            $this->command->error('Product images folder was not found.');
            return;
        }

        $handle = fopen($csvPath, 'r');

        // Read CSV headers
        $headers = fgetcsv($handle);

        if (!$headers) {
            $this->command->error('CSV file is empty.');
            fclose($handle);
            return;
        }

        // Remove UTF-8 BOM and normalize headers
        $headers = array_map(function ($header) {
            return strtolower(trim(
                preg_replace('/^\xEF\xBB\xBF/', '', $header)
            ));
        }, $headers);

        $nameIndex = array_search('product name', $headers);
        $categoryIndex = array_search('category', $headers);
        $priceIndex = array_search('price', $headers);

        if ($nameIndex === false || $categoryIndex === false || $priceIndex === false) {
            $this->command->error('CSV headers must be Product Name, Category, and Price.');
            fclose($handle);
            return;
        }

        // Get all PNG images
        $images = glob($imageDirectory . '/*.png');

        // Normalize names for image matching
        $normalize = function ($value) {
            return preg_replace('/[^a-z0-9]/', '', strtolower($value));
        };

        $imported = 0;
        $skipped = 0;

        while (($row = fgetcsv($handle)) !== false) {

            $name = trim($row[$nameIndex] ?? '');
            $categoryName = trim($row[$categoryIndex] ?? '');
            $price = trim($row[$priceIndex] ?? '');

            if ($name === '' || $categoryName === '' || $price === '') {
                $skipped++;
                continue;
            }

            // Find or create category
            $category = Category::firstOrCreate([
                'name' => $categoryName,
            ]);

            // Match image using product name
            $matchingImage = null;
            $normalizedName = $normalize($name);

            foreach ($images as $imagePath) {
                $filename = pathinfo($imagePath, PATHINFO_FILENAME);
                $normalizedFilename = $normalize($filename);

                if (str_starts_with($normalizedFilename, $normalizedName)) {
                    $matchingImage = basename($imagePath);
                    break;
                }
            }

            if (!$matchingImage) {
                $this->command->warn("Image not found: {$name}");
                $skipped++;
                continue;
            }

            // Clean price
            $price = preg_replace('/[^0-9.]/', '', $price);

            // Insert product without creating duplicates
            $product = Product::firstOrNew([
                'name' => $name,
                'category_id' => $category->id,
                ]);

            $product->price = (float) $price;
            $product->image = 'products/' . $matchingImage;

            if (!$product->exists) {
                $product->description = null;
                $product->stock = 0;
                }

            $product->save();

            $imported++;
        }

        fclose($handle);

        $this->command->info("Import completed. Products processed: {$imported}");
        $this->command->info("Rows skipped: {$skipped}");
    }
}
