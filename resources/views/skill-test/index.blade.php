<!DOCTYPE html>
<html>
<head>
    <title>Skill Test Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <h1 class="mb-4">Skill Test Laravel (Web UI)</h1>

    @if(session('result'))
        <div class="alert alert-info">{{ session('result') }}</div>
    @endif

    <form method="POST" action="{{ route('skill-test.slug') }}" class="mb-3">
        @csrf
        <label>Slugify</label>
        <input type="text" name="text" class="form-control" placeholder="Masukkan teks">
        <button class="btn btn-primary mt-2">Proses</button>
    </form>

    <form method="POST" action="{{ route('skill-test.wordCount') }}" class="mb-3">
        @csrf
        <label>Word Count</label>
        <input type="text" name="sentence" class="form-control" placeholder="Masukkan kalimat">
        <button class="btn btn-primary mt-2">Proses</button>
    </form>

    <form method="POST" action="{{ route('skill-test.mostExpensive') }}" class="mb-3">
        @csrf
        <label>Most Expensive Product (input JSON)</label>
        <textarea name="products" class="form-control" placeholder='[{"name":"Laptop","price":1000},{"name":"Mouse","price":200}]'></textarea>
        <button class="btn btn-primary mt-2">Proses</button>
    </form>

    <form method="POST" action="{{ route('skill-test.factorial') }}" class="mb-3">
        @csrf
        <label>Factorial</label>
        <input type="number" name="n" class="form-control" placeholder="Masukkan angka">
        <button class="btn btn-primary mt-2">Proses</button>
    </form>

    <form method="POST" action="{{ route('skill-test.passwordStrong') }}" class="mb-3">
        @csrf
        <label>Password Strength</label>
        <input type="text" name="password" class="form-control" placeholder="Masukkan password">
        <button class="btn btn-primary mt-2">Proses</button>
    </form>

    <form method="POST" action="{{ route('skill-test.palindrome') }}" class="mb-3">
        @csrf
        <label>Palindrome</label>
        <input type="text" name="text" class="form-control" placeholder="Masukkan kata/kalimat">
        <button class="btn btn-primary mt-2">Proses</button>
    </form>

    <a href="{{ route('skill-test.fizzBuzz') }}" class="btn btn-primary mb-3">Jalankan FizzBuzz</a>

    <form method="POST" action="{{ route('skill-test.findPairSum') }}" class="mb-3">
        @csrf
        <label>Find Pair Sum (input JSON & target)</label>
        <textarea name="numbers" class="form-control" placeholder="[2,7,11,15]"></textarea>
        <input type="number" name="target" class="form-control mt-2" placeholder="Target">
        <button class="btn btn-primary mt-2">Proses</button>
    </form>
</body>
</html>
