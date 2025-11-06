<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>show</title>
</head>
<body>
    <hr>
    
    <h2>Perulangan dengan FOR</h2>
    @for ($i = 0; $i < count($produk); $i++)
        <p>No :{{ $i }}. Nama Produk: {{ $produk[$i] }}</p>
    @endfor

    <hr>

    <h2>Perulangan dengan FOREACH</h2>
    @foreach ($produk as $x => $v)
        <p>No :{{ $x }}. Nama Produk: {{ $v }}</p>
    @endforeach

    <hr>

    <h2>Perulangan dengan WHILE</h2>
    @php $no = 1; @endphp
    @while ($no <= 5)
        <p>Ini adalah perulangan ke {{ $no }}</p>
        @php $no++; @endphp
    @endwhile

</body>
</html>