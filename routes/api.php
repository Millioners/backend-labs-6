<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Тестові дані, щоб не робити модель/БД для лаби
$subscribers = [
    ['id' => 1, 'name' => 'Ivan', 'email' => 'ivan@test.com'],
    ['id' => 2, 'name' => 'Olena', 'email' => 'olena@test.com'],
];

Route::middleware('auth:api')->group(function () use ($subscribers) {

    // ТІЛЬКИ ПЕРЕГЛЯД - Viewer
    Route::get('/subscribers', function () use ($subscribers) {
        return response()->json($subscribers);
    })->middleware('role:SubscriberApiViewer');

    Route::get('/subscribers/{id}', function ($id) use ($subscribers) {
        $found = collect($subscribers)->firstWhere('id', (int) $id);
        if (!$found) return response()->json(['message' => 'Not found'], 404);
        return response()->json($found);
    })->middleware('role:SubscriberApiViewer');

    // ТІЛЬКИ РЕДАГУВАННЯ - Writer
    Route::post('/subscribers', function (Request $request) {
        return response()->json([
            'message' => 'Created',
            'data' => $request->all(),
        ], 201);
    })->middleware('role:SubscriberApiWriter');

    Route::put('/subscribers/{id}', function (Request $request, $id) {
        return response()->json([
            'message' => 'Updated ' . $id,
            'data' => $request->all(),
        ]);
    })->middleware('role:SubscriberApiWriter');

    Route::delete('/subscribers/{id}', function ($id) {
        return response()->json(['message' => 'Deleted ' . $id]);
    })->middleware('role:SubscriberApiWriter');
});