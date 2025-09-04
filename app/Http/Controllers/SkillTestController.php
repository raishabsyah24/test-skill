<?php

namespace App\Http\Controllers;

use App\Services\SkillTestService;
use Illuminate\Http\Request;

class SkillTestController extends Controller
{
    // 1) /api/skill-test/slug?text=...
    public function slug(Request $request)
    {
        $request->validate(['text' => 'required|string']);
        return response()->json([
            'input' => $request->text,
            'slug'  => SkillTestService::toSlug($request->text),
        ]);
    }

    // 2) /api/skill-test/word-count?sentence=...
    public function wordCount(Request $request)
    {
        $request->validate(['sentence' => 'required|string']);
        return response()->json(SkillTestService::wordCount($request->sentence));
    }

    // 3) POST /api/skill-test/most-expensive  body: { "products": [ { "name": "...", "price": 1000 }, ... ] }
    public function mostExpensive(Request $request)
    {
        $data = $request->validate([
            'products'   => 'required|array',
            'products.*.name'  => 'required|string',
            'products.*.price' => 'required|numeric',
        ]);
        return response()->json([
            'most_expensive' => SkillTestService::findMostExpensiveProduct($data['products']),
        ]);
    }

    // 4) /api/skill-test/factorial?n=5
    public function factorial(Request $request)
    {
        $request->validate(['n' => 'required|integer|min:0']);
        return response()->json(['n' => (int)$request->n, 'factorial' => SkillTestService::factorial((int)$request->n)]);
    }

    // 5) /api/skill-test/password-strong?password=Laravel@123
    public function passwordStrong(Request $request)
    {
        $request->validate(['password' => 'required|string']);
        return response()->json(['strong' => SkillTestService::isStrongPassword($request->password)]);
    }

    // 6) /api/skill-test/palindrome?text=kasur%20ini%20rusak
    public function palindrome(Request $request)
    {
        $request->validate(['text' => 'required|string']);
        return response()->json(['palindrome' => SkillTestService::isPalindrome($request->text)]);
    }

    // 7) /api/skill-test/fizz-buzz
    public function fizzBuzz()
    {
        return response()->json(SkillTestService::fizzBuzz());
    }

    // 8) POST /api/skill-test/find-pair-sum  body: { "numbers": [2,7,11,15], "target": 9 }
    public function findPairSum(Request $request)
    {
        $data = $request->validate([
            'numbers' => 'required|array',
            'numbers.*' => 'required|integer',
            'target'  => 'required|integer',
        ]);
        return response()->json([
            'pair' => SkillTestService::findPairSum($data['numbers'], (int)$data['target']),
        ]);
    }
    public function index()
    {
        return view('skill-test.index');
    }

    public function slugWeb(Request $request)
    {
        $request->validate(['text' => 'required|string']);
        $slug = \App\Services\SkillTestService::toSlug($request->text);
        return back()->with('result', "Slug: $slug");
    }

    public function wordCountWeb(Request $request)
    {
        $request->validate(['sentence' => 'required|string']);
        $counts = \App\Services\SkillTestService::wordCount($request->sentence);
        return back()->with('result', 'Word Count: ' . json_encode($counts, JSON_PRETTY_PRINT));
    }

    public function mostExpensiveWeb(Request $request)
    {
        $request->validate([
            'products'   => 'required|string', // input JSON
        ]);
        $products = json_decode($request->products, true);
        $exp = \App\Services\SkillTestService::findMostExpensiveProduct($products);
        return back()->with('result', "Most Expensive: $exp");
    }

    public function factorialWeb(Request $request)
    {
        $request->validate(['n' => 'required|integer|min:0']);
        $res = \App\Services\SkillTestService::factorial((int)$request->n);
        return back()->with('result', "Factorial: $res");
    }

    public function passwordStrongWeb(Request $request)
    {
        $request->validate(['password' => 'required|string']);
        $isStrong = \App\Services\SkillTestService::isStrongPassword($request->password);
        return back()->with('result', $isStrong ? 'Password Kuat' : 'Password Lemah');
    }

    public function palindromeWeb(Request $request)
    {
        $request->validate(['text' => 'required|string']);
        $isPalin = \App\Services\SkillTestService::isPalindrome($request->text);
        return back()->with('result', $isPalin ? 'Palindrome' : 'Bukan Palindrome');
    }

    public function fizzBuzzWeb()
    {
        $res = \App\Services\SkillTestService::fizzBuzz();
        return back()->with('result', 'FizzBuzz: ' . implode(', ', $res));
    }

    public function findPairSumWeb(Request $request)
    {
        $request->validate([
            'numbers' => 'required|string', // input JSON array
            'target'  => 'required|integer',
        ]);
        $numbers = json_decode($request->numbers, true);
        $pair = \App\Services\SkillTestService::findPairSum($numbers, (int)$request->target);
        return back()->with('result', $pair ? 'Pair: [' . implode(', ', $pair) . ']' : 'Tidak ditemukan');
    }
}
