<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Phone;
use App\Models\Product;

class MainController extends Controller
{
    public function index()
    {
        echo 'Eloquent Relations';
    }

    public function OneToOne()
    {
        /* $client1 = Client::find(12)->phone;
        echo "Phone of the client ID " . $client1->client_id . ": " . $client1->phone_number;
        echo "<hr>"; */

        /* $client2 = Client::find(12);
        $phone = $client2->phone->phone_number;
        echo "Client Name: " . $client2->client_name . "<br>";
        echo "Client Phone: " . $phone;
        echo "<hr>"; */

        // $client3 = Client::with('phone')->find(12);
        // var_dump($client3->toArray()); die();
        // echo "Client Name: " . $client3->client_name . "<br>";
        // echo "Client Phone: " . $client3->phone->phone_number;
        // echo "<hr>"; 

        $clients = Client::with('phone')->get();
        foreach ($clients as $client) {
            echo '<br>';
            echo 'Client name: ' . $client->client_name . ' - Phone: ' . $client->phone->phone_number;
        }
    }

    public function OneToMany()
    {
        // find the client's id and his name and all of his phones
        /* $client1 = Client::find(10);
        $phones = $client1->phones;
        echo 'Client: ' . $client1->client_name . "<br>";
        echo 'Phones: <br>';
        foreach ($phones as $phone) {
            echo $phone->phone_number . '<br>';
        }  */

        /* $client2 = Client::with('phones')->find(10);
        echo 'Client: ' . $client2->client_name . "<br>";
        echo 'Phones: <br>';
        foreach ($client2->phones as $phone) {
            echo $phone->phone_number . '<br>';
        }  */

        $clients = Client::with('phones')->get();
        foreach ($clients as $client) {
            echo '<br>';
            echo 'Client: ' . $client->client_name . "<br>";
            echo 'Phones: <br>';
            foreach ($client->phones as $phone) {
                echo $phone->phone_number . '<br>';
            }
        }
    }

    public function BelongsTo()
    {
        /* $phone1 = Phone::find(10);
        $client = $phone1->client;
        echo 'Phone: ' . $phone1->phone_number . '<br>';
        echo 'Client: ' . $client->client_name; */

        $phone2 = Phone::with('client')->find(10);
        echo '<br>';
        echo 'Phone: ' . $phone2->phone_number . '<br>';
        echo 'Client: ' . $phone2->client->client_name;
    }

    public function ManyToMany()
    {
        // search a client and all of his orders
        /* $client1 = Client::find(1);
        $products = $client1->products;
        echo 'Client: ' . $client1->client_name . '<br>';
        echo 'Products: <br>';
        foreach($products as $product)
        {
            echo $product->product_name . '<br>';
        } */

        // search a product and all of his buyers
        $product1 = Product::find(1);
        $clients = $product1->clients;
        echo 'Product: ' . $product1->product_name . '<br>';
        echo 'Clients: <br>';
        foreach($clients as $client)
        {
            echo $client->client_name . '<br>';
        }
    }

    public function RunningQueries()
    {
        // Search a client and his phones, but we only want phones starting with 8
        /* $client1 = Client::find(1);
        $phones = $client1->phones()->where('phone_number', 'like', '8%')->get();
        echo 'Client: ' . $client1->client_name . '<br>';
        echo 'Phones: <br>';
        foreach($phones as $phone) {
            echo $phone->phone_number . '<br>';
        } */
       
        // Search for all the products a client has buyed, but we only want that cost more than 50
        /* $client2 = Client::find(1);
        $products = $client2->products()->where('price', '>', 50)->get();
        echo 'Client: ' . $client2->client_name . '<br>';
        echo 'Products: <br>';
        foreach($products as $product) {
            echo $product->product_name . ' - ' . $product->price . '<br>';
        } */

        // using order by to sort and distinct() to avoid duplicates
        $client2 = Client::find(1);
        $products = $client2->products()
                            ->where('price', '>', 50)
                            ->distinct()
                            ->orderBy('product_name')
                            ->get();
        echo 'Client: ' . $client2->client_name . '<br>';
        echo 'Products: <br>';
        foreach($products as $product) {
            echo $product->product_name . ' - ' . $product->price . '<br>';
        }
    }

    public function SameResults()
    {
        // Same results as the previous function, but without any relations
        /* $client1 = Client::find(1);
        $phones = Phone::where('client_id', $client1->id)->get();
        echo 'Client: ' . $client1->client_name . '<br>';
        echo 'Phones: <br>';
        foreach($phones as $phone) {
            echo $phone->phone_number . '<br>';
        } */

        // Search for all the products a client has buyed
        $client2 = Client::find(1);
        $products = Product::join('orders', 'products.id', '=', 'orders.product_id')
                            ->where('orders.client_id', $client2->id)
                            ->get();
        echo 'Client: ' . $client2->client_name . '<br>';
        echo 'Products: <br>';
        foreach($products as $product) {
            echo $product->product_name . ' - ' . $product->price . '<br>';
        }
    }

    public function Collections()
    {
        /* $clients = Client::take(5)->get();
        foreach($clients as $client)
        {
            echo $client->client_name.'<br>';
        } */

        // APPEND
        echo 'APPEND <br>';
        $clients = Client::take(5)->get();
        $clients->each->append(['client_name_uppercase', 'email_domain']);
        foreach($clients as $client)
        {
            $client->client_name_uppercase = strtoupper($client->client_name);
            $client->email_domain = explode('@', $client->email)[1];
        }

        foreach($clients as $client)
        {
            echo $client->client_name . ' - ' . $client->client_name_uppercase . ' - ' . $client->email_domain . '<br>';
        }

        // CONTAINS
        echo '<br>';
        echo 'CONTAINS <br>';
        $clients = Client::take(5)->get();
        $results = $clients->contains('client_name', 'Mirela Alice Lopes');
        var_dump($results);

        // DIFF
        echo '<br><br>';
        echo 'DIFF';
        $clients1 = Client::take(5)->get();
        $clients2 = Client::take(3)->get();
        $results = $clients1->diff($clients2)->toArray();
        $this->showData($results);

        // INTERSECT
        echo '<br><br>';
        echo 'INTERSECT';
        $clients1 = Client::take(5)->get();
        $clients2 = Client::where('id', '>', 3)->take(5)->get();
        $results = $clients1->intersect($clients2)->toArray();
        $this->showData($results);

        // MAKEHIDDEN
        echo '<br><br>';
        echo 'MAKEHIDDEN';
        $clients = Client::take(15)->get();
        $clients->makeHidden(['id', 'created_at', 'updated_at', 'deleted_at']);
        $this->showData($clients->toArray());
    }

    public function Serialization()
    {
        /* $clients = Client::take(10)->get();
        $clients = $clients->toArray();
        $this->showData($clients); */

        /* $clients = Client::take(10)->get()->toArray();
        $this->showData($clients); */

        // $client = Client::find(1)->toArray();
        // $this->showData($client);

        /* $clients = Client::take(10)->get()->toJson(JSON_PRETTY_PRINT);
        echo '<pre>';
        echo $clients; */

        /* $clients = Client::take(10)
                            ->get()
                            ->setHidden(['id', 'active', 'created_at', 'updated_at', 'deleted_at'])
                            ->toJson(JSON_PRETTY_PRINT);
        $this->showData($clients); */

        $clients = Client::take(10)
                            ->get()
                            ->setVisible(['client_name', 'email'])
                            ->toJson(JSON_PRETTY_PRINT);
        $this->showData($clients);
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
