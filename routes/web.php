<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('api/v2/config', function () {
    return [
        'id' => '100a2722-8571-4769-94ca-a3ce237ed8c7',
        'data' => [
            'tz' => 'Asia/Jakarta',
            'can_edit' => false,
            'can_delete' => false,
            'can_reply' => false,
            'tenor_key' => 'AIzaSyAfdtnqZhgdyVEUhNVa3cF9uZY7ayBA9g4',
            'is_confetti_animation' => true
        ],
        'error' => null
    ];
});

Route::get('api/v2/comment', function () {

    $respon_json = '{"id":"05510d71-107c-47ef-9647-91846d2557bd","data":{"count":9833,"lists":[{"uuid":"0a7df8b8-12af-438c-96e0-394244312525","name":"asdq","presence":true,"comment":"zzz","is_admin":false,"gif_url":null,"created_at":"1 minute ago.","is_parent":true,"like_count":0,"comments":[]},{"uuid":"e9f6c163-c31a-4619-a3c2-75f81638b76d","name":"asdq","presence":true,"comment":"aaa","is_admin":false,"gif_url":null,"created_at":"2 minute ago.","is_parent":true,"like_count":0,"comments":[]},{"uuid":"bce612a7-baf5-4a2c-b4d7-135f6fadde0f","name":"kaka","presence":false,"comment":"maaf berhalangan karena sakit perut","is_admin":false,"gif_url":null,"created_at":"57 minute ago.","is_parent":true,"like_count":1,"comments":[]},{"uuid":"0e9a924b-9234-4d71-ad64-a9b73ea915f7","name":"Teman teman semua","presence":true,"comment":"kk","is_admin":false,"gif_url":null,"created_at":"2 hour ago.","is_parent":true,"like_count":0,"comments":[]},{"uuid":"eac9f57e-5049-40f1-95a7-80eefe8a12e5","name":"Ini","presence":true,"comment":"Adalah","is_admin":false,"gif_url":null,"created_at":"3 hour ago.","is_parent":true,"like_count":0,"comments":[]},{"uuid":"9daf2ff8-bd45-434b-97e7-74a7942e60d7","name":"Halo guys","presence":true,"comment":"david disini","is_admin":false,"gif_url":null,"created_at":"3 hour ago.","is_parent":true,"like_count":0,"comments":[]},{"uuid":"3bd116e3-b77c-45a9-88e6-d6dad399b0b3","name":"Teman teman semua","presence":true,"comment":"a","is_admin":false,"gif_url":null,"created_at":"3 hour ago.","is_parent":true,"like_count":0,"comments":[]},{"uuid":"e541d249-64e0-47fa-8d78-c8ef14655109","name":"Teman teman semua lungvvv","presence":true,"comment":"Empire ","is_admin":false,"gif_url":null,"created_at":"16 hour ago.","is_parent":true,"like_count":0,"comments":[]},{"uuid":"a56db888-e28b-4fc6-bbbc-52342aa02d85","name":"Teman teman semua lung","presence":true,"comment":"Pagal","is_admin":false,"gif_url":null,"created_at":"16 hour ago.","is_parent":true,"like_count":0,"comments":[]},{"uuid":"04790468-9249-474f-8294-a70216e21942","name":"memew","presence":true,"comment":"walawwe","is_admin":false,"gif_url":null,"created_at":"1 day ago.","is_parent":true,"like_count":2,"comments":[]}]},"error":null}';
    return response()->json(json_decode($respon_json));
});

Route::post('api/comment', function () {

    return [
        "id" => "28e373be-f4fc-4b39-a69e-e831c861ee63",
        "data" => [
            "name" => "asdq",
            "presence" => true,
            "comment" => "zzz",
            "uuid" => "0a7df8b8-12af-438c-96e0-394244312525",
            "own" => "e447b94e-e3e8-44d5-b9d2-5d1c6ce1b4ee",
            "gif_url" => null,
            "created_at" => "just now."
        ],
        "error" => null
    ];
});
