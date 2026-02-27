<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content='ie=edge'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
    <form action="/create"method='POST'>
        @csrf
        <div class="mb-3">
            <label for>Masukkan Nama Karyawan></label>
            <input type="text" name='nama_karyawan' placeholder='Masukkan Nama Karyawan disini'>
        </div>

        <div class="mb-3">
            <label for>Masukkan Umur Karyawan></label>
            <input type="text" name='umur_karyawan' placeholder='Masukkan Umur Karyawan disini'>   
        </div>

        <div class="mb-3">
             <label for>Masukkan Alamat Karyawan></label>
             <input type="text" name='alamat_karyawan' placeholder='Masukkan Alamat Karyawan disini'>
        </div>

        <div class="mb-3">
             <label for>Masukkan Nomor Telephon Karyawan></label>
             <input type="text" name='telp_karyawan' placeholder='Masukkan Nomor Telephon Karyawan disini'>
        </div>




        <button type='submit' class= 'btn btn-primary'>Submit</button>
    </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>