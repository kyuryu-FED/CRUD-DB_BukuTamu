<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
    <body> 
      <form action="proses.php" method="post" style="margin: 15px;">
       <div class="container">
         <h1>Input Buku Tamu</h1>
       <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">   </script>
    
       <div class="mb-3">
         <label for="exampleInputEmail1" class="form-label">Nama</label>
         <input type="text" class="form-control" id="nama" name="nama">
        </div>

       <div class="mb-3">
         <label for="exampleInputEmail1" class="form-label">Email</label>
         <input type="email" class="form-control" id="email" name="email">
       </div>

       <div class="mb-3">
         <label for="exampleInputPassword1" class="form-label">Komentar</label>
         <textarea  class="form-control" name="komentar" rows="5"></textarea>
       </div>
         <button type="submit" name="submit" class="btn btn-primary">Submit</button>
         <button type="reset" name="reset" class="btn btn-primary">Reset</button>

      </form>
    </body>
</html>