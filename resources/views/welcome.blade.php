<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>VoteReview</title>

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#f8f9fa;
}
nav{
    padding:20px 50px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:white;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}
a{
    text-decoration:none;
    color:black;
    margin-left:15px;
}
.hero{
    padding:80px 50px;
}
h1{
    font-size:52px;
}
button{
    padding:12px 24px;
    border:none;
    background:black;
    color:white;
    border-radius:8px;
}
</style>
</head>
<body>

<nav>
    <h2>VoteReview</h2>

    <div>
        <a href="{{ route('login') }}">Masuk</a>
        <a href="{{ route('register') }}">Daftar</a>
    </div>
</nav>

<section class="hero">
    <h1>Sistem Voting dan Ulasan Terpercaya</h1>
    <p>Platform voting aman, transparan, dan modern.</p>

    <br>
    <a href="{{ route('login') }}">
        <button>Lihat Voting Aktif</button>
    </a>
</section>

</body>
</html>