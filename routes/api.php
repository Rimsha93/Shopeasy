<?php

Route::get('/check-product', function(Request $request) {
    $exists = Product::where('name', $request->name)
              ->orWhere('description', $request->description)
              ->exists();
              
    return response()->json(['exists' => $exists]);
});