<?php

namespace App\Http\Controllers;
use Kreait\Firebase\Factory;

class FirebaseController extends Controller
{
    protected $firestore;

    public function __construct()
    {
        $factory = (new Factory)->withServiceAccount(config('services.firebase.credentials_file'));
        $this->firestore = $factory->createFirestore()->database();
    }

    public function getUsers()
    {
        $usersRef = $this->firestore->collection('users');
        $documents = $usersRef->documents();

        $data = [];
        foreach ($documents as $doc) {
            if ($doc->exists()) {
                $data[] = $doc->data();
            }
        }
        return response()->json($data);
    }
}
