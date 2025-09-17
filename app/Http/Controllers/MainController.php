<?php

namespace App\Http\Controllers;

use App\Models\Client;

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
