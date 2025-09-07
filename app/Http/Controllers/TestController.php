<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class TestController extends Controller
{
    public function test1()
    {
        $result = $this->res();
        if (!$result) {
            return response()->noContent();
        } else {
            return response()->json($result, 200);
        }
    }

    public function test2()
    {
        $result = $this->res();
        if (!$result) {
            return response()->noContent();
        } else {
            return response()->json($result, 200);
        }
    }
    public function test3()
    {
        $result = $this->res();
        if (!$result) {
            return response()->noContent();
        } else {
            return response()->json($result, 200);
        }
    }

    public function test4()
    {
        $result = $this->res();
        if (!$result) {
            return response()->noContent();
        } else {
            return response()->json($result, 200);
        }
    }

    public function res()
    {
        if (random_int(1, 500) === 1) {
            return false;
        } else {
            $path = public_path('sample.json');
            $file = File::get($path);
            $res = json_decode($file, true);
            return $res;
        }
    }
}
