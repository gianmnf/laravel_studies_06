<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        // get all the products data
        // $results = Product::all();

        // $results = Product::all()->toArray();

        // return the array results as an stdClass objects array
        //$results = $this->ArrayOfObjects(Product::all()->toArray());
        //$this->showData($results);

        // get products ordered by name
        /* $results = Product::orderBy('product_name')
                            ->get()
                            ->toArray(); */

        // get the first three products
        // $results = Product::limit(3)->get()->toArray();
        // $this->showData($results);

        // find by id
        // $results = Product::find(10)->toArray();

        // using where clause
        // $results = Product::where('price', '>=', 70)->get()->toArray();

        // First result only
        // $results = Product::where('price', '>=', 70)->first()->toArray();

        // find only the first element if it exists, if not return an empty array
        // $results = Product::where('price', '>=', 90)
        //     ->firstOr(function(){
        //         return [];
        //     });

        /* 
        $product = Product::find(10);
        echo $product->price;
        echo '<br>';

        $product->price = 200; // set a price (not on db)
        echo $product->price;
        echo '<br>';

        $product->refresh(); // reset original object
        echo $product->price;
        echo '<br>'; */

        // $this->showData($results);

        /* $product = Product::find(10);
        echo $product->product_name . '<br>';

        $product = Product::where('price', '>=', 70)->first();
        echo $product->product_name . ' have a price of ' . $product->price . '<br>';

        $product = Product::firstWhere('price', '>=', 60);
        echo $product->product_name . ' have a price of ' . $product->price . '<br>'; */

        /* $product = Product::findOr(90, function(){
            echo 'Product not found';
        });

       if ($product) {
         echo $product->product_name . ' have a price of ' . $product->price . '<br>';
       } */

        /* $product = Product::findOrFail(120);
        echo $product->product_name . ' have a price of ' . $product->price . '<br>'; */

        /* $total_products = Product::count();
        $product_max_price = Product::max('price');
        $product_min_price = Product::min('price');
        $product_avg_price = Product::avg('price');
        $product_sum_price = Product::sum('price');

        $results = [
            'total_products' => $total_products,
            'product_max_price' => $product_max_price,
            'product_min_price' => $product_min_price,
            'product_avg_price' => $product_avg_price,
            'product_sum_price' => $product_sum_price,
        ];

        $this->showData($results); */

        // INSERT

        // $new_product = new Product();
        // $new_product->product_name = 'New Product';
        // $new_product->price = 50;
        // $new_product->save();

        /* Product::insert([
            [
                'product_name' => 'Product 4',
                'price' => 40,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_name' => 'Product 5',
                'price' => 50,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_name' => 'Product 6',
                'price' => 60,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]); */

        // UPDATE
        /* $product = Product::find(10);
        $product->product_name = 'UPDATED PRODUCT';
        $product->price = 10;
        $product->save(); */

        /* Product::where('price', '<=', 10)->update([
            'price' => 150,
        ]); */

        // UPDATE OR CREATE
        // Product::updateOrCreate(
        //     ['product_name' => 'Syrup'],
        //     ['price' => 25]
        // );

        // HARD DELETE
        /* $product = Product::find(10);
        $product->delete();
        Product::destroy(1, 3, 5);
        Product::destroy([2, 4, 6]);  
        Product::where('price', '>=', 70)->delete();
        */
        
        // SOFT DELETE
        /* $product = Product::find(15);
        $product->delete(); */
        // Recover product with soft delete
        /* $product = Product::withTrashed()->find(15);
        $product->restore(); */
        
        // DELETE ALL - DANGEROUS!
        // Product::truncate();
    }

    private function showData($data)
    {
        echo '<pre>';
        print_r($data);
    }

    private function ArrayOfObjects($data)
    {
        $tmp = [];
        foreach ($data as $key => $value) {
            $tmp[] = (object) $value;
        }

        return $tmp;
    }
}
