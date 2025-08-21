<?php

namespace Database\Seeders;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     
    
    public function run()
    {

        DB::table('products')->truncate();
        Product::create([
            'name' => 'Wireless Mouse',
            'details' => 'Ergonomic design with smooth tracking and 2.4GHz wireless connectivity',
            'price' => 999.00,
            'rating' => 4,
            'image' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400&h=400&fit=crop'
        ]);

        Product::create([
            'name' => 'Bluetooth Headphones',
            'details' => 'Premium noise cancelling headphones with 30-hour battery life',
            'price' => 2499.00,
            'rating' => 5,
            'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=400&fit=crop'
        ]);

        Product::create([
            'name' => 'Mechanical Keyboard',
            'details' => 'RGB backlit mechanical keyboard with blue switches',
            'price' => 3599.00,
            'rating' => 5,
            'image' => 'https://images.unsplash.com/photo-1541140532154-b024d705b90a?w=400&h=400&fit=crop'
        ]);

        Product::create([
            'name' => 'USB-C Hub',
            'details' => '7-in-1 USB-C hub with HDMI, USB 3.0, and SD card slots',
            'price' => 1799.00,
            'rating' => 4,
            'image' => 'https://images.unsplash.com/photo-1625842268584-8f3296236761?w=400&h=400&fit=crop'
        ]);

        Product::create([
            'name' => 'Wireless Charger',
            'details' => 'Fast 15W wireless charging pad compatible with all Qi devices',
            'price' => 899.00,
            'rating' => 4,
            'image' => 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?w=400&h=400&fit=crop'
        ]);

        Product::create([
            'name' => 'Laptop Stand',
            'details' => 'Adjustable aluminum laptop stand for better ergonomics',
            'price' => 1299.00,
            'rating' => 5,
            'image' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=400&h=400&fit=crop'
        ]);

        Product::create([
            'name' => 'Webcam HD',
            'details' => '1080p HD webcam with auto-focus and built-in microphone',
            'price' => 1599.00,
            'rating' => 4,
            'image' => 'https://images.unsplash.com/photo-1587825140708-dfaf72ae4b04?w=400&h=400&fit=crop'
        ]);

        Product::create([
            'name' => 'Portable SSD',
            'details' => '1TB portable SSD with USB 3.2 Gen 2 for ultra-fast transfers',
            'price' => 4999.00,
            'rating' => 5,
            'image' => 'https://images.unsplash.com/photo-1597872200969-2b65d56bd16b?w=400&h=400&fit=crop'
        ]);

        Product::create([
            'name' => 'Gaming Mouse Pad',
            'details' => 'Large extended gaming mouse pad with RGB lighting',
            'price' => 799.00,
            'rating' => 4,
            'image' => 'https://images.unsplash.com/photo-1612198188060-c7c2a3b66eae?w=400&h=400&fit=crop'
        ]);

        Product::create([
            'name' => 'Phone Stand',
            'details' => 'Adjustable phone stand for desk with cable management',
            'price' => 599.00,
            'rating' => 4,
            'image' => 'https://images.unsplash.com/photo-1512499617640-c74ae3a79d37?w=400&h=400&fit=crop'
        ]);

        Product::create([
            'name' => 'Bluetooth Speaker',
            'details' => 'Portable waterproof Bluetooth speaker with 12-hour battery',
            'price' => 1899.00,
            'rating' => 5,
            'image' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=400&h=400&fit=crop'
        ]);

        Product::create([
            'name' => 'Monitor Light Bar',
            'details' => 'LED monitor light bar with adjustable brightness and color temperature',
            'price' => 2199.00,
            'rating' => 5,
            'image' => 'https://images.unsplash.com/photo-1593640408182-31c70c8268f5?w=400&h=400&fit=crop'
        ]);

        Product::create([
            'name' => 'Cable Organizer',
            'details' => 'Desk cable management tray with multiple compartments',
            'price' => 399.00,
            'rating' => 3,
            'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=400&fit=crop'
        ]);

        Product::create([
            'name' => 'Desk Lamp',
            'details' => 'LED desk lamp with wireless charging base and USB ports',
            'price' => 2799.00,
            'rating' => 4,
            'image' => 'https://www.ikea.com/in/en/images/products/roedflik-desk-lamp-light-beige__1327054_pe944348_s5.jpg'
        ]);

        Product::create([
            'name' => 'Power Bank',
            'details' => '20,000mAh fast charging power bank with digital display',
            'price' => 1499.00,
            'rating' => 4,
            'image' => 'http://callmateindia.com/cdn/shop/products/Red_2_f6f1a1a2-e70b-4e98-bab3-48d4c60a4097.jpg?v=1721742266&width=1000'
        ]);
    }
}